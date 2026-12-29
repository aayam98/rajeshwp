<?php
/**
 * Public "Request a Quotation" form for Theatre Compliance, and the office-only
 * screen that lists and reviews submissions. Works the same way as the Employment
 * Application form: no sign-in needed to submit, visible only to office staff.
 */

defined( 'ABSPATH' ) || exit;

class TTC_Est_Quote {

	const POST_TYPE  = 'ttc_quotation';
	const STATUSES   = array( 'New', 'Contacted', 'Quoted', 'Won', 'Lost' );
	const MAX_FILE   = 12582912; // 12 MB per file.
	const FILE_TYPES = array(
		'image/jpeg'      => 'jpg',
		'image/png'       => 'png',
		'image/webp'      => 'webp',
		'image/gif'       => 'gif',
		'application/pdf' => 'pdf',
	);

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'init', array( __CLASS__, 'add_rewrite' ) );
		add_action( 'template_redirect', array( __CLASS__, 'public_route' ), 0 );
		add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
		add_action( 'before_delete_post', array( __CLASS__, 'delete_files_with_post' ) );
		add_filter( 'get_edit_post_link', array( __CLASS__, 'edit_link' ), 10, 2 );
		add_filter( 'post_row_actions', array( __CLASS__, 'row_actions' ), 10, 2 );
		add_action( 'load-post.php', array( __CLASS__, 'no_editor' ) );
		add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', array( __CLASS__, 'columns' ) );
		add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', array( __CLASS__, 'column' ), 10, 2 );
	}

	/* ---------- WordPress admin list (backup path; the portal screen is the main one) ---------- */

	public static function register() {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'              => array(
					'name'          => 'Quotation Requests',
					'singular_name' => 'Quotation Request',
					'menu_name'     => 'Quotation Requests',
					'all_items'     => 'Quotation Requests',
					'not_found'     => 'No quotation requests yet.',
				),
				'public'              => false,
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_nav_menus'   => false,
				'show_in_admin_bar'   => false,
				'show_in_rest'        => false,
				'menu_position'       => 30,
				'menu_icon'           => 'dashicons-media-text',
				'supports'            => array( 'title' ),
				'rewrite'             => false,
				'query_var'           => false,
				'map_meta_cap'        => true,
				'capabilities'        => array(
					'create_posts'           => 'do_not_allow',
					'edit_posts'             => 'manage_options',
					'edit_others_posts'      => 'manage_options',
					'edit_private_posts'     => 'manage_options',
					'edit_published_posts'   => 'manage_options',
					'publish_posts'          => 'do_not_allow',
					'read_private_posts'     => 'manage_options',
					'delete_posts'           => 'manage_options',
					'delete_private_posts'   => 'manage_options',
					'delete_others_posts'    => 'manage_options',
					'delete_published_posts' => 'manage_options',
				),
			)
		);
	}

	private static function kind_of( $post ) {
		return $post && self::POST_TYPE === $post->post_type;
	}

	public static function open_url( $post ) {
		return self::portal_url() . '#open=' . rawurlencode( (string) get_post_meta( $post->ID, '_ttc_uuid', true ) );
	}

	public static function edit_link( $link, $post_id ) {
		$post = get_post( $post_id );
		return ( self::kind_of( $post ) && 'trash' !== $post->post_status ) ? self::open_url( $post ) : $link;
	}

	public static function no_editor() {
		$post = isset( $_GET['post'] ) ? get_post( absint( $_GET['post'] ) ) : null; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( self::kind_of( $post ) ) {
			wp_safe_redirect( self::open_url( $post ) );
			exit;
		}
	}

	public static function row_actions( $actions, $post ) {
		if ( ! self::kind_of( $post ) ) {
			return $actions;
		}
		unset( $actions['edit'], $actions['inline hide-if-no-js'], $actions['view'] );
		if ( 'trash' !== $post->post_status ) {
			$actions = array( 'ttc_open' => '<a href="' . esc_url( self::open_url( $post ) ) . '">Open in portal</a>' ) + $actions;
		}
		return $actions;
	}

	public static function columns( $cols ) {
		return array(
			'cb'         => $cols['cb'] ?? '<input type="checkbox" />',
			'title'      => 'Client / Organisation',
			'ttc_status' => 'Status',
			'ttc_when'   => 'Received',
			'ttc_no'     => 'Ref',
		);
	}

	public static function column( $col, $post_id ) {
		if ( 'ttc_no' === $col ) {
			echo esc_html( self::ref( get_post( $post_id ) ) ?: '—' );
		} elseif ( 'ttc_status' === $col ) {
			echo esc_html( (string) get_post_meta( $post_id, '_ttc_status', true ) ?: 'New' );
		} elseif ( 'ttc_when' === $col ) {
			$ms = (int) get_post_meta( $post_id, '_ttc_submitted', true );
			echo esc_html( $ms ? wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) floor( $ms / 1000 ) ) : 'Not yet' );
		}
	}

	/* ---------- Public addresses ---------- */

	/** The public form's address. Change with the ttc_quote_public_slug filter, then re-save Settings › Permalinks. */
	public static function slug() {
		return apply_filters( 'ttc_quote_public_slug', 'request-a-quotation' );
	}

	public static function add_rewrite() {
		add_rewrite_rule( '^' . preg_quote( self::slug(), '/' ) . '/?$', 'index.php?ttc_est=quote', 'top' );
		add_rewrite_rule( '^' . preg_quote( TTC_EST_SLUG, '/' ) . '/quotes/?$', 'index.php?ttc_est=quotes', 'top' );
	}

	public static function public_url() {
		if ( get_option( 'permalink_structure' ) ) {
			return home_url( '/' . self::slug() . '/', 'https' === wp_parse_url( home_url(), PHP_URL_SCHEME ) ? 'https' : null );
		}
		return add_query_arg( 'ttc_est', 'quote', home_url( '/' ) );
	}

	public static function portal_url() {
		if ( get_option( 'permalink_structure' ) ) {
			return home_url( '/' . TTC_EST_SLUG . '/quotes/', 'https' === wp_parse_url( home_url(), PHP_URL_SCHEME ) ? 'https' : null );
		}
		return add_query_arg( 'ttc_est', 'quotes', home_url( '/' ) );
	}

	public static function public_asset_url( $name ) {
		$files = array(
			'logo'         => 'logo.png',
			'icon'         => 'icon.png',
			'portalcss'    => 'portal.css',
			'curtainguide' => 'curtain-guide.png',
		);
		$ver = TTC_EST_VERSION;
		if ( isset( $files[ $name ] ) ) {
			$path = TTC_EST_DIR . 'app/assets/' . $files[ $name ];
			if ( is_readable( $path ) ) {
				$ver .= '.' . filemtime( $path );
			}
		}
		return add_query_arg( array( 'ttc_asset' => $name, 'v' => $ver ), self::public_url() );
	}

	/** Logo, portal CSS and the curtain-identification guide — all allowed with no login. */
	private static function serve_public_asset( $name ) {
		$files = array(
			'logo'         => array( 'logo.png', 'image/png' ),
			'icon'         => array( 'icon.png', 'image/png' ),
			'portalcss'    => array( 'portal.css', 'text/css; charset=utf-8' ),
			'curtainguide' => array( 'curtain-guide.png', 'image/png' ),
		);
		if ( ! isset( $files[ $name ] ) ) {
			status_header( 404 );
			exit;
		}
		list( $file, $mime ) = $files[ $name ];
		$path = TTC_EST_DIR . 'app/assets/' . $file;
		if ( ! file_exists( $path ) ) {
			status_header( 404 );
			exit;
		}
		status_header( 200 );
		header( 'Content-Type: ' . $mime );
		header( 'Content-Length: ' . filesize( $path ) );
		header( 'Cache-Control: public, max-age=2592000' );
		readfile( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}

	/* ---------- Public form + submission ---------- */

	public static function public_route() {
		$route = get_query_var( 'ttc_est' );
		if ( 'quote' !== $route ) {
			return;
		}
		if ( ! is_ssl() && 'https' === wp_parse_url( home_url(), PHP_URL_SCHEME ) ) {
			$uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			wp_safe_redirect( 'https://' . wp_parse_url( home_url(), PHP_URL_HOST ) . $uri, 301 );
			exit;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( isset( $_GET['ttc_asset'] ) ) {
			self::serve_public_asset( sanitize_key( wp_unslash( $_GET['ttc_asset'] ) ) );
		}
		TTC_Est_HR::send_headers( true );
		if ( 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
			self::handle_post();
		} else {
			self::render_form();
		}
		exit;
	}

	private static function render_form() {
		$file = TTC_EST_DIR . 'app/quote.php';
		$html = file_exists( $file ) ? file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
		$html = substr( $html, strpos( $html, "\n" ) + 1 ); // Drop the guard line that blocks direct access to the file.
		$url   = self::public_url();
		$cfg   = array(
			'post'           => $url,
			'stamp'          => TTC_Est_HR::stamp(),
			'draftId'        => wp_generate_uuid4(),
			'quotePublicUrl' => $url,
		);
		if ( is_user_logged_in() && current_user_can( TTC_Est_Roles::CAP_USE ) && ! TTC_Est_Roles::is_disabled( get_current_user_id() ) ) {
			$user   = wp_get_current_user();
			$office = current_user_can( TTC_Est_Roles::CAP_VIEW_ALL );
			$access = TTC_Est_Roles::access_key( $user );
			$labels = array(
				'admin'     => 'Admin',
				'office'    => 'Admin',
				'estimator' => 'Estimator',
			);
			$cfg['nav']       = TTC_Est_Portal::nav();
			$cfg['userName']  = $user->display_name;
			$cfg['roleLabel'] = $labels[ $access ] ?? ( $office ? 'Admin' : 'Estimator' );
			$cfg['logoutUrl'] = TTC_Est_Portal::logout_url();
		}
		$tag   = '<script type="application/json" id="ttc-quote-config">' . wp_json_encode( $cfg, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES ) . '</script>';
		$logo  = self::public_asset_url( 'logo' );
		$guide = self::public_asset_url( 'curtainguide' );
		$css   = self::public_asset_url( 'portalcss' );
		$og    = '<link rel="canonical" href="' . esc_url( $url ) . '">'
			. '<meta property="og:type" content="website">'
			. '<meta property="og:url" content="' . esc_url( $url ) . '">'
			. '<meta property="og:title" content="Request a Quotation | Theatre Compliance">'
			. '<meta property="og:image" content="' . esc_url( $logo ) . '">';
		$html  = str_replace(
			array( '%%ASSET_LOGO%%', '%%ASSET_ICON%%', '%%ASSET_PORTALCSS%%', '%%ASSET_CURTAINGUIDE%%', '<!--TTC_QUOTE_CONFIG-->', '</head>' ),
			array( esc_url( $logo ), esc_url( self::public_asset_url( 'icon' ) ), esc_url( $css ), esc_url( $guide ), $tag, $og . '</head>' ),
			$html
		);
		status_header( 200 );
		header( 'Content-Type: text/html; charset=utf-8' );
		header( "Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; img-src 'self' data: blob:; connect-src 'self'; font-src 'self' data: https://fonts.gstatic.com; frame-ancestors 'self'; base-uri 'self'; form-action 'self'; object-src 'none'", true );
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- our own static page with escaped values inserted above.
	}

	private static function json( $data, $code = 200 ) {
		wp_send_json( $data, $code );
	}

	private static function handle_post() {
		$b      = TTC_Est_HR::body();
		$action = (string) ( $b['action'] ?? '' );
		if ( 'upload' === $action ) {
			self::upload( $b );
		}
		if ( 'submit' === $action ) {
			self::submit( $b );
		}
		self::json( array( 'ok' => false, 'message' => 'Unknown request.' ), 400 );
	}

	private static function draft_dir( $draft_id ) {
		return TTC_Est_Store::base_dir() . '/quote/' . $draft_id;
	}

	private static function decode_data_url( $data ) {
		if ( ! is_string( $data ) || ! preg_match( '#^data:([a-z0-9.+/-]+);base64,#i', $data, $m ) ) {
			return array( null, null );
		}
		$bin = base64_decode( substr( $data, strlen( $m[0] ) ), true ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
		if ( false === $bin || '' === $bin ) {
			return array( null, null );
		}
		if ( 0 === strpos( $bin, '%PDF-' ) ) {
			$mime = 'application/pdf';
		} else {
			$info = function_exists( 'getimagesizefromstring' ) ? @getimagesizefromstring( $bin ) : false; // phpcs:ignore WordPress.PHP.NoSilencedErrors
			$mime = $info['mime'] ?? '';
		}
		return isset( self::FILE_TYPES[ $mime ] ) ? array( $bin, $mime ) : array( null, null );
	}

	/** Saves one uploaded photo or document as soon as it is picked, so large forms never hit upload limits. */
	private static function upload( $b ) {
		if ( ! empty( $b['website'] ) || ! TTC_Est_HR::stamp_ok( $b['stamp'] ?? '' ) ) {
			self::json( array( 'ok' => false, 'message' => 'Please wait a moment and submit again.' ), 400 );
		}
		if ( TTC_Est_HR::limited( 'quote_upload', 120 ) ) {
			self::json( array( 'ok' => false, 'message' => 'Too many uploads. Please try again later.' ), 429 );
		}
		$draft_id = (string) ( $b['draftId'] ?? '' );
		if ( ! TTC_Est_Store::valid_uuid( $draft_id ) ) {
			self::json( array( 'ok' => false, 'message' => 'Your session has expired. Please reload the page.' ), 400 );
		}
		$key = TTC_Est_Store::clip( sanitize_text_field( (string) ( $b['key'] ?? 'file' ) ), 100 );
		list( $bin, $mime ) = self::decode_data_url( $b['data'] ?? '' );
		if ( ! $bin ) {
			self::json( array( 'ok' => false, 'message' => 'Please upload a photo (JPG, PNG, WebP or GIF) or a PDF.' ), 415 );
		}
		if ( strlen( $bin ) > self::MAX_FILE ) {
			self::json( array( 'ok' => false, 'message' => 'That file is larger than 12 MB. Please upload a smaller copy.' ), 413 );
		}
		$stage_key = 'ttc_quote_stage_' . $draft_id;
		$staging   = (array) get_transient( $stage_key );
		if ( count( $staging ) >= 80 ) {
			self::json( array( 'ok' => false, 'message' => 'Too many files were uploaded for this form.' ), 400 );
		}
		$dir = self::draft_dir( $draft_id );
		if ( ! TTC_Est_Store::protect_dir() || ! wp_mkdir_p( $dir ) ) {
			self::json( array( 'ok' => false, 'message' => 'The file could not be saved. Please try again.' ), 500 );
		}
		$id   = wp_generate_password( 24, false );
		$path = $dir . '/u-' . $id . '.' . self::FILE_TYPES[ $mime ];
		if ( false === file_put_contents( $path, $bin ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
			self::json( array( 'ok' => false, 'message' => 'The file could not be saved. Please try again.' ), 500 );
		}
		$staging[ $id ] = array(
			'key'  => $key,
			'name' => TTC_Est_Store::clip( sanitize_file_name( (string) ( $b['name'] ?? 'file' ) ), 120 ),
			'mime' => $mime,
			'size' => strlen( $bin ),
			'file' => basename( $path ),
		);
		set_transient( $stage_key, $staging, 2 * HOUR_IN_SECONDS );
		self::json( array( 'ok' => true, 'id' => $id ) );
	}

	/** Clips every string in the submitted fields object; caps array sizes and key/value lengths. */
	private static function clean_fields( $fields ) {
		$out = array();
		if ( ! is_array( $fields ) ) {
			return $out;
		}
		$n = 0;
		foreach ( $fields as $k => $v ) {
			if ( ++$n > 250 ) {
				break;
			}
			$key = TTC_Est_Store::clip( sanitize_text_field( (string) $k ), 150 );
			if ( '' === $key ) {
				continue;
			}
			if ( is_array( $v ) ) {
				$vals = array();
				foreach ( array_slice( $v, 0, 60 ) as $x ) {
					if ( is_scalar( $x ) ) {
						$vals[] = TTC_Est_Store::clip( sanitize_text_field( (string) $x ), 400 );
					}
				}
				$out[ $key ] = $vals;
			} elseif ( is_scalar( $v ) ) {
				$out[ $key ] = TTC_Est_Store::clip( sanitize_textarea_field( (string) $v ), 4000 );
			}
		}
		return $out;
	}

	/** Finalises the request: creates the record, attaches the already-uploaded files, and notifies the office. */
	private static function submit( $b ) {
		if ( ! empty( $b['website'] ) || ! TTC_Est_HR::stamp_ok( $b['stamp'] ?? '' ) ) {
			self::json( array( 'ok' => false, 'message' => 'Please wait a moment and submit again.' ), 400 );
		}
		if ( TTC_Est_HR::limited( 'quote_submit', 10 ) ) {
			self::json( array( 'ok' => false, 'message' => 'Too many requests from this connection. Please try again later.' ), 429 );
		}
		$draft_id = (string) ( $b['draftId'] ?? '' );
		if ( ! TTC_Est_Store::valid_uuid( $draft_id ) ) {
			self::json( array( 'ok' => false, 'message' => 'Your session has expired. Please reload the page and try again.' ), 400 );
		}
		$fields = self::clean_fields( $b['fields'] ?? array() );
		$org    = trim( (string) ( $fields['Organisation'] ?? '' ) );
		$email  = trim( (string) ( $fields['Email'] ?? '' ) );
		if ( '' === $org || '' === $email ) {
			self::json( array( 'ok' => false, 'message' => 'Please fill in the organisation name and email address.' ), 422 );
		}
		if ( ! is_email( $email ) ) {
			self::json( array( 'ok' => false, 'message' => 'Please enter a valid email address.' ), 422 );
		}

		$stage_key = 'ttc_quote_stage_' . $draft_id;
		$staging   = (array) get_transient( $stage_key );
		$files     = array();
		foreach ( (array) ( $b['files'] ?? array() ) as $field => $ids ) {
			$field = TTC_Est_Store::clip( sanitize_text_field( (string) $field ), 150 );
			foreach ( array_slice( (array) $ids, 0, 60 ) as $fid ) {
				$fid = (string) $fid;
				if ( isset( $staging[ $fid ] ) ) {
					$files[ $field ][] = $fid;
				}
			}
		}

		TTC_Est_Store::protect_dir();
		$id = wp_insert_post(
			array(
				'post_type'   => self::POST_TYPE,
				'post_status' => 'private',
				'post_title'  => $org,
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			self::json( array( 'ok' => false, 'message' => 'Your request could not be saved. Please try again.' ), 500 );
		}
		add_post_meta( $id, '_ttc_uuid', $draft_id, true );
		add_post_meta( $id, '_ttc_number', self::next_number(), true );
		update_post_meta( $id, '_ttc_submitted', (int) round( microtime( true ) * 1000 ) );
		update_post_meta( $id, '_ttc_status', 'New' );
		update_post_meta( $id, '_ttc_fields', wp_slash( wp_json_encode( $fields ) ) );

		$manifest = array();
		foreach ( $files as $field => $ids ) {
			foreach ( $ids as $fid ) {
				$manifest[ $fid ] = array_merge( $staging[ $fid ], array( 'field' => $field ) );
			}
		}
		update_post_meta( $id, '_ttc_files', wp_slash( wp_json_encode( $manifest ) ) );
		delete_transient( $stage_key );

		$post = get_post( $id );
		self::notify( $post, $org );
		self::json( array( 'ok' => true, 'ref' => self::ref( $post ) ) );
	}

	private static function next_number() {
		$opt = 'ttc_quote_last_number';
		add_option( $opt, 0, '', false );
		wp_cache_delete( $opt, 'options' );
		wp_cache_delete( 'alloptions', 'options' );
		$n = max( 1099, (int) get_option( $opt, 0 ) ) + 1;
		update_option( $opt, $n, false );
		return $n;
	}

	public static function ref( $post ) {
		$n = (int) get_post_meta( $post->ID, '_ttc_number', true );
		return $n < 1 ? '' : 'TC-RFQ-' . $n;
	}

	private static function notify( $post, $org ) {
		$to = array_filter( array_map( 'trim', explode( ',', TTC_Est_HR::notify_to() ) ), 'is_email' );
		if ( ! $to ) {
			return;
		}
		$subject = 'New quotation request ' . self::ref( $post ) . ': ' . $org;
		$body    = 'A new quotation request has been received from ' . $org . ".\n\nOpen it in the staff portal (office and admins only):\n" . self::portal_url() . '#open=' . get_post_meta( $post->ID, '_ttc_uuid', true );
		wp_mail( $to, $subject, $body );
	}

	public static function delete_files_with_post( $post_id ) {
		$post = get_post( $post_id );
		if ( ! $post || self::POST_TYPE !== $post->post_type ) {
			return;
		}
		$uuid = (string) get_post_meta( $post_id, '_ttc_uuid', true );
		if ( $uuid ) {
			self::rrmdir( self::draft_dir( $uuid ) );
		}
	}

	private static function rrmdir( $dir ) {
		if ( ! is_dir( $dir ) ) {
			return;
		}
		foreach ( (array) glob( $dir . '/*' ) as $file ) {
			@unlink( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		}
		@rmdir( $dir ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}

	/* ---------- Office API (office and admins only) ---------- */

	public static function routes() {
		$ns   = 'ttc/v1';
		$auth = array( 'TTC_Est_HR', 'office_only' );
		$id   = '(?P<id>[A-Za-z0-9-]{6,64})';
		register_rest_route(
			$ns,
			'/quote',
			array(
				'methods'             => 'GET',
				'callback'            => array( __CLASS__, 'api_list' ),
				'permission_callback' => $auth,
			)
		);
		register_rest_route(
			$ns,
			'/quote/' . $id,
			array(
				array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'api_get' ), 'permission_callback' => $auth ),
				array( 'methods' => 'PUT', 'callback' => array( __CLASS__, 'api_update' ), 'permission_callback' => $auth ),
				array( 'methods' => 'DELETE', 'callback' => array( __CLASS__, 'api_delete' ), 'permission_callback' => $auth ),
			)
		);
		register_rest_route(
			$ns,
			'/quote/' . $id . '/file/(?P<fid>[A-Za-z0-9]{1,40})',
			array(
				'methods'             => 'GET',
				'callback'            => array( __CLASS__, 'api_file' ),
				'permission_callback' => $auth,
			)
		);
	}

	private static function find( $uuid ) {
		if ( ! TTC_Est_Store::valid_uuid( (string) $uuid ) ) {
			return null;
		}
		$ids = get_posts(
			array(
				'post_type'        => self::POST_TYPE,
				'post_status'      => array( 'private', 'trash' ),
				'meta_key'         => '_ttc_uuid',
				'meta_value'       => $uuid,
				'fields'           => 'ids',
				'posts_per_page'   => 1,
				'no_found_rows'    => true,
				'suppress_filters' => true,
			)
		);
		return $ids ? get_post( $ids[0] ) : null;
	}

	private static function fields( $post ) {
		$v = json_decode( (string) get_post_meta( $post->ID, '_ttc_fields', true ), true );
		return is_array( $v ) ? $v : array();
	}

	private static function files_meta( $post ) {
		$v = json_decode( (string) get_post_meta( $post->ID, '_ttc_files', true ), true );
		return is_array( $v ) ? $v : array();
	}

	private static function summary( $post ) {
		$fields = self::fields( $post );
		return array(
			'id'        => (string) get_post_meta( $post->ID, '_ttc_uuid', true ),
			'number'    => (int) get_post_meta( $post->ID, '_ttc_number', true ),
			'name'      => (string) ( $fields['Organisation'] ?? '' ),
			'contact'   => (string) ( $fields['Contact person'] ?? '' ),
			'suburb'    => (string) ( $fields['Suburb'] ?? '' ),
			'services'  => (array) ( $fields['Services[]'] ?? array() ),
			'status'    => (string) get_post_meta( $post->ID, '_ttc_status', true ) ?: 'New',
			'submitted' => (int) get_post_meta( $post->ID, '_ttc_submitted', true ),
		);
	}

	public static function api_list() {
		$ids = get_posts(
			array(
				'post_type'        => self::POST_TYPE,
				'post_status'      => 'private',
				'posts_per_page'   => 300,
				'orderby'          => 'date',
				'order'            => 'DESC',
				'fields'           => 'ids',
				'no_found_rows'    => true,
				'suppress_filters' => true,
			)
		);
		return array_map(
			static function ( $id ) {
				return self::summary( get_post( $id ) );
			},
			$ids
		);
	}

	private static function row( $label, $value ) {
		if ( is_array( $value ) ) {
			$value = implode( ', ', $value );
		}
		return array( 'label' => $label, 'value' => (string) $value );
	}

	public static function api_get( $request ) {
		$post = self::find( $request['id'] );
		if ( ! $post || 'trash' === $post->post_status ) {
			return new WP_Error( 'ttc_not_found', 'That request could not be found.', array( 'status' => 404 ) );
		}
		$fields   = self::fields( $post );
		$files    = self::files_meta( $post );
		$by_field = array();
		foreach ( $files as $fid => $f ) {
			$by_field[ $f['field'] ][] = array_merge( $f, array( 'id' => $fid ) );
		}
		$top   = array();
		$areas = array();
		foreach ( $fields as $key => $value ) {
			if ( preg_match( '/^Area (\d+) - (.+)$/', $key, $m ) ) {
				$areas[ (int) $m[1] ][ $m[2] ] = $value;
			} else {
				$top[ $key ] = $value;
			}
		}
		$has_text = static function ( $v ) {
			return '' !== trim( is_array( $v ) ? implode( '', $v ) : (string) $v );
		};
		$rows = array();
		foreach ( $top as $k => $v ) {
			if ( $has_text( $v ) ) {
				$rows[] = self::row( preg_replace( '/\[\]$/', '', $k ), $v );
			}
		}
		$sections = array( array( 'title' => 'Your details & services', 'rows' => $rows ) );
		ksort( $areas );
		foreach ( $areas as $num => $data ) {
			$rows = array();
			foreach ( $data as $k => $v ) {
				if ( $has_text( $v ) ) {
					$rows[] = self::row( preg_replace( '/\[\]$/', '', $k ), $v );
				}
			}
			foreach ( ( $by_field[ 'area_' . $num . '_photos[]' ] ?? array() ) as $f ) {
				$rows[] = array( 'label' => 'Photo', 'value' => $f['name'], 'file' => $f['id'], 'mime' => $f['mime'] );
			}
			foreach ( ( $by_field[ 'area_' . $num . '_hooks[]' ] ?? array() ) as $f ) {
				$rows[] = array( 'label' => 'Hook photo', 'value' => $f['name'], 'file' => $f['id'], 'mime' => $f['mime'] );
			}
			if ( $rows ) {
				$sections[] = array( 'title' => 'Area ' . $num, 'rows' => $rows );
			}
		}
		foreach ( array(
			'tag_photos[]'   => 'Curtain tag photo',
			'certificates[]' => 'Fire retardant certificate',
		) as $field_key => $label ) {
			$items = $by_field[ $field_key ] ?? array();
			if ( $items ) {
				$rows = array();
				foreach ( $items as $f ) {
					$rows[] = array( 'label' => $label, 'value' => $f['name'], 'file' => $f['id'], 'mime' => $f['mime'] );
				}
				$sections[] = array( 'title' => $label . 's', 'rows' => $rows );
			}
		}
		return array_merge(
			self::summary( $post ),
			array(
				'notes'    => (string) get_post_meta( $post->ID, '_ttc_notes', true ),
				'sections' => $sections,
			)
		);
	}

	public static function api_update( $request ) {
		$post = self::find( $request['id'] );
		if ( ! $post || 'trash' === $post->post_status ) {
			return new WP_Error( 'ttc_not_found', 'That request could not be found.', array( 'status' => 404 ) );
		}
		$body = $request->get_json_params();
		if ( isset( $body['status'] ) && in_array( $body['status'], self::STATUSES, true ) ) {
			update_post_meta( $post->ID, '_ttc_status', $body['status'] );
		}
		if ( isset( $body['notes'] ) ) {
			update_post_meta( $post->ID, '_ttc_notes', TTC_Est_Store::clip( sanitize_textarea_field( (string) $body['notes'] ), 4000 ) );
		}
		return self::summary( $post );
	}

	public static function api_delete( $request ) {
		$post = self::find( $request['id'] );
		if ( ! $post ) {
			return new WP_Error( 'ttc_not_found', 'That request could not be found.', array( 'status' => 404 ) );
		}
		wp_trash_post( $post->ID );
		return array( 'ok' => true );
	}

	public static function api_file( $request ) {
		$post = self::find( $request['id'] );
		if ( ! $post || 'trash' === $post->post_status ) {
			return new WP_Error( 'ttc_not_found', 'That request could not be found.', array( 'status' => 404 ) );
		}
		$files = self::files_meta( $post );
		$fid   = (string) $request['fid'];
		if ( ! isset( $files[ $fid ] ) ) {
			return new WP_Error( 'ttc_not_found', 'That file could not be found.', array( 'status' => 404 ) );
		}
		$uuid = (string) get_post_meta( $post->ID, '_ttc_uuid', true );
		$path = self::draft_dir( $uuid ) . '/' . basename( (string) $files[ $fid ]['file'] );
		if ( ! file_exists( $path ) ) {
			return new WP_Error( 'ttc_not_found', 'That file is no longer available.', array( 'status' => 404 ) );
		}
		while ( ob_get_level() ) {
			ob_end_clean();
		}
		status_header( 200 );
		header( 'Content-Type: ' . $files[ $fid ]['mime'] );
		header( 'Content-Length: ' . filesize( $path ) );
		header( 'Content-Disposition: inline; filename="' . str_replace( '"', '', (string) $files[ $fid ]['name'] ) . '"' );
		header( 'Cache-Control: no-store, private' );
		header( 'X-Content-Type-Options: nosniff' );
		readfile( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}
}
