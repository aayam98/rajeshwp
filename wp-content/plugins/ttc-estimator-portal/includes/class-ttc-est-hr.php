<?php
/**
 * Green Facility hiring: the public Employment Application, personal Onboarding links,
 * and the office-only screens that list and open submissions.
 *
 * Applications and onboarding forms are filled in by people outside the team, so these
 * pages work without signing in. Everything they send is visible only to office staff
 * and administrators. Tax File Numbers and bank details are stored encrypted.
 */

defined( 'ABSPATH' ) || exit;

class TTC_Est_HR {

	const TYPES = array(
		'application' => 'ttc_application',
		'onboarding'  => 'ttc_onboarding',
	);
	const APP_STATUSES = array( 'New', 'Contacted', 'Interview', 'Hired', 'Not suitable' );
	const MAX_FILE     = 12582912; // 12 MB per document.
	const FILE_TYPES   = array(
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
		foreach ( self::TYPES as $pt ) {
			add_filter( "manage_{$pt}_posts_columns", array( __CLASS__, 'columns' ) );
			add_action( "manage_{$pt}_posts_custom_column", array( __CLASS__, 'column' ), 10, 2 );
		}
		add_action( 'admin_post_ttc_hr_settings', array( __CLASS__, 'save_settings' ) );
	}

	/* ---------- WordPress admin lists ---------- */

	private static function kind_of( $post ) {
		$k = $post ? array_search( $post->post_type, self::TYPES, true ) : false;
		return false === $k ? null : $k;
	}

	public static function open_url( $post ) {
		$kind = self::kind_of( $post );
		return self::portal_url( 'application' === $kind ? 'applications' : 'onboarding' ) . '#open=' . rawurlencode( (string) get_post_meta( $post->ID, '_ttc_uuid', true ) );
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
			$actions = array( 'ttc_open' => '<a href="' . esc_url( self::open_url( $post ) ) . '">' . esc_html( 'Open in portal' ) . '</a>' ) + $actions;
		}
		return $actions;
	}

	public static function columns( $cols ) {
		return array(
			'cb'         => $cols['cb'] ?? '<input type="checkbox" />',
			'title'      => 'Name',
			'ttc_status' => 'Status',
			'ttc_when'   => 'Received',
			'ttc_no'     => 'Ref',
		);
	}

	public static function column( $col, $post_id ) {
		$post = get_post( $post_id );
		if ( 'ttc_no' === $col ) {
			$lab = self::ref( $post );
			echo $lab ? '<span style="color:#646970;font-weight:500">' . esc_html( $lab ) . '</span>' : '—';
		} elseif ( 'ttc_status' === $col ) {
			echo esc_html( self::status_of( $post ) );
		} elseif ( 'ttc_when' === $col ) {
			$ms = (int) get_post_meta( $post_id, '_ttc_submitted', true );
			echo esc_html( $ms ? wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) floor( $ms / 1000 ) ) : 'Not yet' );
		}
	}

	public static function save_settings() {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'ttc_hr_settings' ) ) {
			wp_die( 'Not allowed.' );
		}
		$list = array();
		foreach ( explode( ',', (string) wp_unslash( $_POST['ttc_hr_notify'] ?? '' ) ) as $a ) {
			$a = sanitize_email( trim( $a ) );
			if ( $a && is_email( $a ) ) {
				$list[] = $a;
			}
		}
		update_option( 'ttc_hr_notify', implode( ', ', $list ), false );
		wp_safe_redirect( add_query_arg( 'saved', '1', wp_get_referer() ? wp_get_referer() : admin_url() ) );
		exit;
	}

	/* ---------- Setup ---------- */

	public static function register() {
		$admin = 'manage_options';
		foreach ( array(
			'ttc_application' => array( 'Job Applications', 'Job Application', 'dashicons-id', 28 ),
			'ttc_onboarding'  => array( 'Onboarding', 'Onboarding form', 'dashicons-id-alt', 29 ),
		) as $pt => $l ) {
			register_post_type(
				$pt,
				array(
					'labels'              => array(
						'name'          => $l[0],
						'singular_name' => $l[1],
						'menu_name'     => $l[0],
						'all_items'     => $l[0],
						'not_found'     => 'Nothing received yet.',
					),
					'public'              => false,
					'publicly_queryable'  => false,
					'exclude_from_search' => true,
					'show_ui'             => true,
					'show_in_menu'        => true,
					'show_in_nav_menus'   => false,
					'show_in_admin_bar'   => false,
					'show_in_rest'        => false,
					'menu_position'       => $l[3],
					'menu_icon'           => $l[2],
					'supports'            => array( 'title' ),
					'rewrite'             => false,
					'query_var'           => false,
					'map_meta_cap'        => true,
					'capabilities'        => array(
						'create_posts'           => 'do_not_allow',
						'edit_posts'             => $admin,
						'edit_others_posts'      => $admin,
						'edit_private_posts'     => $admin,
						'edit_published_posts'   => $admin,
						'publish_posts'          => 'do_not_allow',
						'read_private_posts'     => $admin,
						'delete_posts'           => $admin,
						'delete_private_posts'   => $admin,
						'delete_others_posts'    => $admin,
						'delete_published_posts' => $admin,
					),
				)
			);
		}
	}

	/** Public addresses. Change with the ttc_hr_public_slugs filter, then re-save Settings › Permalinks. */
	public static function slugs() {
		return apply_filters(
			'ttc_hr_public_slugs',
			array(
				'apply'   => 'job-application',
				'onboard' => 'employee-onboarding',
			)
		);
	}

	public static function add_rewrite() {
		$s = self::slugs();
		add_rewrite_rule( '^' . preg_quote( $s['apply'], '/' ) . '/?$', 'index.php?ttc_est=apply', 'top' );
		add_rewrite_rule( '^' . preg_quote( $s['onboard'], '/' ) . '/?$', 'index.php?ttc_est=onboard', 'top' );
		add_rewrite_rule( '^' . preg_quote( TTC_EST_SLUG, '/' ) . '/applications/?$', 'index.php?ttc_est=applications', 'top' );
		add_rewrite_rule( '^' . preg_quote( TTC_EST_SLUG, '/' ) . '/onboarding/?$', 'index.php?ttc_est=onboarding', 'top' );
	}

	public static function public_url( $which ) {
		$s = self::slugs();
		if ( get_option( 'permalink_structure' ) ) {
			return home_url( '/' . $s[ $which ] . '/', 'https' === wp_parse_url( home_url(), PHP_URL_SCHEME ) ? 'https' : null );
		}
		return add_query_arg( 'ttc_est', $which, home_url( '/' ) );
	}

	/** Public form asset URL — never points at /estimator/ (staff login). */
	public static function public_asset_url( $name, $which = 'apply' ) {
		return add_query_arg(
			array(
				'ttc_asset' => $name,
				'v'         => TTC_EST_VERSION,
			),
			self::public_url( $which )
		);
	}

	/** Logo and icons allowed on the public apply/onboarding pages (no login). */
	private static function serve_public_asset( $name ) {
		$files = array(
			'gflogo'    => array( 'gf_logo.png', 'image/png' ),
			'gficon'    => array( 'gf_icon.png', 'image/png' ),
			'portalcss' => array( 'portal.css', 'text/css; charset=utf-8' ),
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

	public static function portal_url( $which ) {
		if ( get_option( 'permalink_structure' ) ) {
			return home_url( '/' . TTC_EST_SLUG . '/' . $which . '/', 'https' === wp_parse_url( home_url(), PHP_URL_SCHEME ) ? 'https' : null );
		}
		return add_query_arg( 'ttc_est', $which, home_url( '/' ) );
	}

	public static function notify_to() {
		$v = (string) get_option( 'ttc_hr_notify', '' );
		return '' !== trim( $v ) ? $v : (string) get_option( 'admin_email' );
	}

	/* ---------- Encryption (TFN and bank details) ---------- */

	private static function key() {
		$secret = defined( 'TTC_HR_KEY' ) ? TTC_HR_KEY : wp_salt( 'secure_auth' ) . wp_salt( 'auth' );
		return hash( 'sha256', 'ttc-hr-v1|' . $secret, true );
	}

	public static function encrypt( $plain ) {
		$plain = (string) $plain;
		if ( function_exists( 'sodium_crypto_secretbox' ) ) {
			$nonce = random_bytes( SODIUM_CRYPTO_SECRETBOX_NONCEBYTES );
			return 's1:' . base64_encode( $nonce . sodium_crypto_secretbox( $plain, $nonce, self::key() ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
		}
		$iv  = random_bytes( 12 );
		$tag = '';
		$c   = openssl_encrypt( $plain, 'aes-256-gcm', self::key(), OPENSSL_RAW_DATA, $iv, $tag );
		return 'o1:' . base64_encode( $iv . $tag . $c ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
	}

	public static function decrypt( $box ) {
		$box = (string) $box;
		$raw = base64_decode( substr( $box, 3 ), true ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
		if ( false === $raw ) {
			return null;
		}
		if ( 0 === strpos( $box, 's1:' ) && function_exists( 'sodium_crypto_secretbox_open' ) ) {
			$n   = substr( $raw, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES );
			$out = sodium_crypto_secretbox_open( substr( $raw, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES ), $n, self::key() );
			return false === $out ? null : $out;
		}
		if ( 0 === strpos( $box, 'o1:' ) ) {
			$out = openssl_decrypt( substr( $raw, 28 ), 'aes-256-gcm', self::key(), OPENSSL_RAW_DATA, substr( $raw, 0, 12 ), substr( $raw, 12, 16 ) );
			return false === $out ? null : $out;
		}
		return null;
	}

	/* ---------- Records ---------- */

	public static function find( $kind, $uuid ) {
		if ( ! isset( self::TYPES[ $kind ] ) || ! TTC_Est_Store::valid_uuid( (string) $uuid ) ) {
			return null;
		}
		$ids = get_posts(
			array(
				'post_type'        => self::TYPES[ $kind ],
				'post_status'      => array( 'private', 'draft', 'trash' ),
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

	private static function uuid() {
		return wp_generate_uuid4();
	}

	private static function now_ms() {
		return (int) round( microtime( true ) * 1000 );
	}

	private static function json_meta( $post_id, $key ) {
		$v = json_decode( (string) get_post_meta( $post_id, $key, true ), true );
		return is_array( $v ) ? $v : array();
	}

	private static function set_json_meta( $post_id, $key, $value ) {
		update_post_meta( $post_id, $key, wp_slash( wp_json_encode( $value ) ) );
	}

	/** First auto-issued number: applications GF-JA-5100+, onboarding GF-EO-3120+. */
	private static function number_start( $kind ) {
		return 'onboarding' === $kind ? 3120 : 5100;
	}

	/** Next number for applications or onboarding, counted separately. */
	private static function next_number( $kind ) {
		$opt   = 'ttc_hr_last_' . $kind;
		$floor = max( 0, self::number_start( $kind ) - 1 );
		add_option( $opt, 0, '', false );
		wp_cache_delete( $opt, 'options' );
		wp_cache_delete( 'alloptions', 'options' );
		$cur = (int) get_option( $opt, 0 );
		if ( $cur < $floor ) {
			$cur = $floor;
		}
		$n = $cur + 1;
		update_option( $opt, $n, false );
		return $n;
	}

	public static function dir( $uuid ) {
		return TTC_Est_Store::base_dir() . '/hr/' . $uuid;
	}

	private static function create( $kind, $title, $author = 0 ) {
		TTC_Est_Store::protect_dir();
		$id = wp_insert_post(
			array(
				'post_type'   => self::TYPES[ $kind ],
				'post_status' => 'private',
				'post_author' => $author,
				'post_title'  => '' !== $title ? $title : 'Untitled',
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			return $id;
		}
		$uuid = self::uuid();
		add_post_meta( $id, '_ttc_uuid', $uuid, true );
		add_post_meta( $id, '_ttc_number', self::next_number( $kind ), true );
		add_post_meta( $id, '_ttc_created', self::now_ms(), true );
		return get_post( $id );
	}

	private static function save_values( $post, $kind, $values ) {
		$fields = TTC_Est_HR_Schema::fields( $kind );
		$plain  = array();
		$secret = array();
		foreach ( $values as $k => $v ) {
			if ( ! empty( $fields[ $k ]['secret'] ) ) {
				$secret[ $k ] = $v;
			} else {
				$plain[ $k ] = $v;
			}
		}
		self::set_json_meta( $post->ID, '_ttc_data', $plain );
		update_post_meta( $post->ID, '_ttc_secret', $secret ? self::encrypt( wp_json_encode( $secret ) ) : '' );
	}

	/** All answers, with TFN and bank details decrypted. Only for office staff. */
	public static function values( $post ) {
		$values = self::json_meta( $post->ID, '_ttc_data' );
		$box    = (string) get_post_meta( $post->ID, '_ttc_secret', true );
		if ( '' !== $box ) {
			$plain  = self::decrypt( $box );
			$secret = null === $plain ? null : json_decode( $plain, true );
			if ( is_array( $secret ) ) {
				$values = array_merge( $values, $secret );
			} else {
				$values['_secret_error'] = 'Bank and tax details could not be decrypted. The site’s security keys may have changed.';
			}
		}
		return $values;
	}

	/* ---------- Public pages ---------- */

	private static function client_ip() {
		return isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	}

	private static function limited( $what, $max ) {
		$key = 'ttc_hr_' . $what . '_' . md5( self::client_ip() );
		$n   = (int) get_transient( $key );
		if ( $n >= $max ) {
			return true;
		}
		set_transient( $key, $n + 1, HOUR_IN_SECONDS );
		return false;
	}

	private static function stamp() {
		$t = (string) time();
		return $t . '.' . substr( hash_hmac( 'sha256', 'ttc-hr-form|' . $t, wp_salt( 'nonce' ) ), 0, 20 );
	}

	/** Rejects robots: a form submitted within 3 seconds of loading, or with a forged or stale timestamp. */
	private static function stamp_ok( $stamp ) {
		$parts = explode( '.', (string) $stamp );
		if ( 2 !== count( $parts ) || ! ctype_digit( $parts[0] ) ) {
			return false;
		}
		$good = substr( hash_hmac( 'sha256', 'ttc-hr-form|' . $parts[0], wp_salt( 'nonce' ) ), 0, 20 );
		$age  = time() - (int) $parts[0];
		return hash_equals( $good, $parts[1] ) && $age >= 3 && $age <= 7 * DAY_IN_SECONDS;
	}

	private static function body() {
		$raw = file_get_contents( 'php://input' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$v   = json_decode( (string) $raw, true );
		return is_array( $v ) ? $v : array();
	}

	private static function send_headers( $noindex ) {
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
		do_action( 'litespeed_control_set_nocache', 'TTC HR form' );
		nocache_headers();
		header( 'X-Content-Type-Options: nosniff', true );
		header( 'X-Frame-Options: SAMEORIGIN', true );
		header( 'Referrer-Policy: same-origin', true );
		if ( $noindex ) {
			header( 'X-Robots-Tag: noindex, nofollow', true );
		}
	}

	public static function public_route() {
		$route = get_query_var( 'ttc_est' );
		if ( 'apply' !== $route && 'onboard' !== $route ) {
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
		self::send_headers( 'onboard' === $route );
		$post = 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' );
		if ( 'apply' === $route ) {
			$post ? self::submit_application() : self::render_public( 'apply', array() );
		} else {
			$post ? self::onboarding_post() : self::render_onboarding();
		}
		exit;
	}

	private static function render_public( $which, $extra ) {
		$file = TTC_EST_DIR . 'app/' . ( 'apply' === $which ? 'apply.php' : 'onboard.php' );
		$html = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$html = substr( $html, strpos( $html, "\n" ) + 1 );
		$url  = 'apply' === $which ? self::public_url( 'apply' ) : self::public_url( 'onboard' );
		$cfg  = array_merge(
			array(
				'post'  => $url,
				'stamp' => self::stamp(),
			),
			$extra
		);
		$tag  = '<script type="application/json" id="ttc-form-config">' . wp_json_encode( $cfg, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES ) . '</script>';
		$logo = self::public_asset_url( 'gflogo', 'apply' === $which ? 'apply' : 'onboard' );
		$og   = '<link rel="canonical" href="' . esc_url( $url ) . '">'
			. '<meta property="og:type" content="website">'
			. '<meta property="og:url" content="' . esc_url( $url ) . '">'
			. '<meta property="og:title" content="' . esc_attr( 'apply' === $which ? 'Employment Application | Green Facility' : 'Employee onboarding | Green Facility' ) . '">'
			. '<meta property="og:image" content="' . esc_url( $logo ) . '">';
		$css = self::public_asset_url( 'portalcss', 'apply' === $which ? 'apply' : 'onboard' );
		$html = str_replace(
			array( '%%ASSET_GFLOGO%%', '%%ASSET_PORTALCSS%%', '<!--TTC_FORM_CONFIG-->', '</head>' ),
			array( esc_url( $logo ), esc_url( $css ), $tag, $og . '</head>' ),
			$html
		);
		status_header( 200 );
		header( 'Content-Type: text/html; charset=utf-8' );
		header( "Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; img-src 'self' data: blob:; connect-src 'self'; font-src 'self' data: https://fonts.gstatic.com; frame-ancestors 'self'; base-uri 'self'; form-action 'self'; object-src 'none'", true );
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- our own static page.
		exit;
	}

	private static function json( $data, $code = 200 ) {
		wp_send_json( $data, $code );
	}

	private static function submit_application() {
		$b = self::body();
		if ( ! empty( $b['website'] ) || ! self::stamp_ok( $b['stamp'] ?? '' ) ) {
			self::json( array( 'ok' => false, 'message' => 'Please wait a moment and submit again.' ), 400 );
		}
		if ( self::limited( 'apply', 10 ) ) {
			self::json( array( 'ok' => false, 'message' => 'Too many applications from this connection. Please try again later.' ), 429 );
		}
		list( $values, $errors ) = TTC_Est_HR_Schema::validate( 'application', (array) ( $b['fields'] ?? array() ) );
		if ( $errors ) {
			self::json( array( 'ok' => false, 'errors' => $errors, 'message' => 'Please check the highlighted answers.' ), 422 );
		}
		$post = self::create( 'application', $values['name'] );
		if ( is_wp_error( $post ) ) {
			self::json( array( 'ok' => false, 'message' => 'Your application could not be saved. Please try again.' ), 500 );
		}
		self::save_values( $post, 'application', $values );
		update_post_meta( $post->ID, '_ttc_hr_status', 'New' );
		update_post_meta( $post->ID, '_ttc_submitted', self::now_ms() );
		self::notify( 'application', $post, $values['name'] );
		self::json( array( 'ok' => true, 'ref' => self::ref( $post ) ) );
	}

	public static function ref( $post ) {
		$n    = (int) get_post_meta( $post->ID, '_ttc_number', true );
		$kind = self::kind_of( $post );
		if ( $n < 1 || ! $kind ) {
			return '';
		}
		if ( 'onboarding' === $kind ) {
			return 'GF-EO-' . $n;
		}
		return 'GF-JA-' . $n;
	}

	/* ---------- Onboarding links ---------- */

	private static function token_hash( $token ) {
		return hash_hmac( 'sha256', (string) $token, wp_salt( 'auth' ) );
	}

	/** The onboarding record for a link, plus why it cannot be used (or ''). */
	private static function by_token( $token ) {
		if ( ! is_string( $token ) || ! preg_match( '/^[A-Za-z0-9]{32,64}$/', $token ) ) {
			return array( null, 'invalid' );
		}
		$ids = get_posts(
			array(
				'post_type'        => 'ttc_onboarding',
				'post_status'      => array( 'private', 'trash' ),
				'meta_key'         => '_ttc_token_hash',
				'meta_value'       => self::token_hash( $token ),
				'fields'           => 'ids',
				'posts_per_page'   => 1,
				'no_found_rows'    => true,
				'suppress_filters' => true,
			)
		);
		$post = $ids ? get_post( $ids[0] ) : null;
		if ( ! $post || 'trash' === $post->post_status ) {
			return array( null, 'invalid' );
		}
		$status = (string) get_post_meta( $post->ID, '_ttc_hr_status', true );
		if ( 'Revoked' === $status ) {
			return array( $post, 'revoked' );
		}
		if ( 'Link sent' !== $status ) {
			return array( $post, 'used' );
		}
		if ( (int) get_post_meta( $post->ID, '_ttc_expires', true ) < time() ) {
			return array( $post, 'expired' );
		}
		return array( $post, '' );
	}

	private static function render_onboarding() {
		$token            = isset( $_GET['t'] ) ? sanitize_text_field( wp_unslash( $_GET['t'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		list( $post, $why ) = self::by_token( $token );
		if ( $why ) {
			$text = array(
				'invalid' => 'This onboarding link is not valid. Please use the exact link Green Facility sent you, or contact the office for a new one.',
				'revoked' => 'This onboarding link has been cancelled. Please contact the Green Facility office for a new link.',
				'used'    => 'This onboarding form has already been submitted. Thank you. If something needs to change, please contact the Green Facility office.',
				'expired' => 'This onboarding link has expired. Please contact the Green Facility office for a new link.',
			);
			self::message_page( 'Employee onboarding', $text[ $why ] );
		}
		$inv = self::json_meta( $post->ID, '_ttc_invite' );
		self::render_public(
			'onboard',
			array(
				'token'   => $token,
				'prefill' => array(
					'name'     => (string) ( $inv['name'] ?? '' ),
					'email'    => (string) ( $inv['email'] ?? '' ),
					'position' => (string) ( $inv['position'] ?? '' ),
				),
				'expires' => wp_date( 'j F Y', (int) get_post_meta( $post->ID, '_ttc_expires', true ) ),
			)
		);
	}

	private static function message_page( $title, $text ) {
		status_header( 200 );
		header( 'Content-Type: text/html; charset=utf-8' );
		$logo = self::public_asset_url( 'gflogo', 'onboard' );
		echo '<!DOCTYPE html><html lang="en-AU"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>' . esc_html( $title ) . ' | Green Facility</title><style>body{margin:0;background:#f3f6f4;color:#26352d;font:17px/1.55 system-ui,Arial,sans-serif}main{max-width:620px;margin:8vh auto;background:#fff;border:1px solid #dce5df;border-radius:12px;padding:36px}img{width:min(100%,360px);height:auto}h1{color:#174b32;font-size:26px}</style></head><body><main><img alt="Green Facility" src="' . esc_url( $logo ) . '"><h1>' . esc_html( $title ) . '</h1><p>' . esc_html( $text ) . '</p></main></body></html>';
		exit;
	}

	/** Saves one uploaded document as soon as it is picked, so large forms never hit upload limits. */
	private static function onboarding_post() {
		$b                  = self::body();
		list( $post, $why ) = self::by_token( $b['t'] ?? '' );
		if ( $why ) {
			self::json( array( 'ok' => false, 'message' => 'used' === $why ? 'This form has already been submitted.' : 'This link is no longer valid. Contact the office for a new one.' ), 403 );
		}
		if ( 'upload' === ( $b['action'] ?? '' ) ) {
			self::upload( $post, $b );
		}
		if ( 'submit' === ( $b['action'] ?? '' ) ) {
			self::submit_onboarding( $post, $b );
		}
		self::json( array( 'ok' => false, 'message' => 'Unknown request.' ), 400 );
	}

	private static function decode_data_url( $data, $allowed ) {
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
			$info = @getimagesizefromstring( $bin ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
			$mime = $info['mime'] ?? '';
		}
		return isset( $allowed[ $mime ] ) ? array( $bin, $mime ) : array( null, null );
	}

	private static function upload( $post, $b ) {
		if ( self::limited( 'upload', 80 ) ) {
			self::json( array( 'ok' => false, 'message' => 'Too many uploads. Please try again later.' ), 429 );
		}
		$fields = TTC_Est_HR_Schema::fields( 'onboarding' );
		$key    = (string) ( $b['key'] ?? '' );
		if ( ! isset( $fields[ $key ] ) || 'file' !== $fields[ $key ]['type'] ) {
			self::json( array( 'ok' => false, 'message' => 'Unknown document.' ), 400 );
		}
		list( $bin, $mime ) = self::decode_data_url( $b['data'] ?? '', self::FILE_TYPES );
		if ( ! $bin ) {
			self::json( array( 'ok' => false, 'message' => 'Please upload a photo (JPG or PNG) or a PDF.' ), 415 );
		}
		if ( strlen( $bin ) > self::MAX_FILE ) {
			self::json( array( 'ok' => false, 'message' => 'That file is larger than 12 MB. Please upload a smaller copy or a photo.' ), 413 );
		}
		$staging = self::json_meta( $post->ID, '_ttc_staging' );
		if ( count( $staging ) >= 30 ) {
			self::json( array( 'ok' => false, 'message' => 'Too many files were uploaded for this form.' ), 400 );
		}
		$uuid = (string) get_post_meta( $post->ID, '_ttc_uuid', true );
		$dir  = self::dir( $uuid );
		if ( ! wp_mkdir_p( $dir ) ) {
			self::json( array( 'ok' => false, 'message' => 'The file could not be saved. Please try again.' ), 500 );
		}
		$id   = wp_generate_password( 24, false );
		$path = $dir . '/u-' . $id . '.' . self::FILE_TYPES[ $mime ];
		if ( false === file_put_contents( $path, $bin ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
			self::json( array( 'ok' => false, 'message' => 'The file could not be saved. Please try again.' ), 500 );
		}
		$staging[ $id ] = array(
			'key'  => $key,
			'name' => TTC_Est_Store::clip( sanitize_file_name( (string) ( $b['name'] ?? 'document' ) ), 120 ),
			'mime' => $mime,
			'size' => strlen( $bin ),
			'file' => basename( $path ),
		);
		self::set_json_meta( $post->ID, '_ttc_staging', $staging );
		self::json( array( 'ok' => true, 'id' => $id ) );
	}

	private static function submit_onboarding( $post, $b ) {
		if ( self::limited( 'onboard', 20 ) ) {
			self::json( array( 'ok' => false, 'message' => 'Too many attempts. Please try again later.' ), 429 );
		}
		$uuid    = (string) get_post_meta( $post->ID, '_ttc_uuid', true );
		$staging = self::json_meta( $post->ID, '_ttc_staging' );
		$chosen  = array();
		foreach ( (array) ( $b['files'] ?? array() ) as $key => $id ) {
			$id = (string) $id;
			if ( isset( $staging[ $id ] ) && $staging[ $id ]['key'] === $key ) {
				$chosen[ $key ] = $staging[ $id ];
			}
		}
		list( $values, $errors ) = TTC_Est_HR_Schema::validate( 'onboarding', (array) ( $b['fields'] ?? array() ), $chosen );

		$sig    = (array) ( $b['signature'] ?? array() );
		$method = 'type' === ( $sig['method'] ?? '' ) ? 'type' : 'draw';
		$sigrec = null;
		if ( 'type' === $method ) {
			$text = TTC_Est_Store::clip( sanitize_text_field( (string) ( $sig['value'] ?? '' ) ), 120 );
			if ( '' !== $text ) {
				$sigrec = array(
					'method' => 'type',
					'text'   => $text,
				);
			}
		} else {
			list( $png, $mime ) = self::decode_data_url( $sig['value'] ?? '', array( 'image/png' => 'png' ) );
			if ( $png && strlen( $png ) < 2097152 ) {
				$sigrec = array(
					'method' => 'draw',
					'png'    => $png,
				);
			}
		}
		if ( ! $sigrec ) {
			$errors['signature'] = 'Please provide your signature.';
		}
		if ( $errors ) {
			self::json( array( 'ok' => false, 'errors' => $errors, 'message' => 'Please check the highlighted answers.' ), 422 );
		}

		// Keep the chosen documents under final names; remove anything else that was uploaded.
		$files = array();
		$dir   = self::dir( $uuid );
		foreach ( TTC_Est_HR_Schema::fields( 'onboarding' ) as $key => $f ) {
			if ( 'file' !== $f['type'] || empty( $chosen[ $key ] ) || ! TTC_Est_HR_Schema::active( $f, $values ) ) {
				continue;
			}
			$rec   = $chosen[ $key ];
			$final = 'f-' . $key . '-' . wp_generate_password( 16, false ) . '.' . self::FILE_TYPES[ $rec['mime'] ];
			if ( @rename( $dir . '/' . $rec['file'], $dir . '/' . $final ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors
				$rec['file']   = $final;
				$files[ $key ] = $rec;
			}
		}
		foreach ( (array) glob( $dir . '/u-*' ) as $left ) {
			@unlink( $left ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		}
		delete_post_meta( $post->ID, '_ttc_staging' );
		if ( 'draw' === $sigrec['method'] ) {
			$name = 'sig-' . wp_generate_password( 16, false ) . '.png';
			file_put_contents( $dir . '/' . $name, $sigrec['png'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			$sigrec = array(
				'method' => 'draw',
				'file'   => $name,
			);
		}

		self::save_values( $post, 'onboarding', $values );
		self::set_json_meta( $post->ID, '_ttc_files', $files );
		self::set_json_meta( $post->ID, '_ttc_signature', $sigrec );
		update_post_meta( $post->ID, '_ttc_hr_status', 'Submitted' );
		update_post_meta( $post->ID, '_ttc_submitted', self::now_ms() );
		delete_post_meta( $post->ID, '_ttc_token' ); // The link works only once (its status is now Submitted).
		wp_update_post(
			array(
				'ID'         => $post->ID,
				'post_title' => $values['name'],
			)
		);
		self::notify( 'onboarding', $post, $values['name'] );
		self::json( array( 'ok' => true, 'ref' => self::ref( $post ) ) );
	}

	/* ---------- Emails ---------- */

	private static function notify( $kind, $post, $name ) {
		$to = array_filter( array_map( 'trim', explode( ',', self::notify_to() ) ), 'is_email' );
		if ( ! $to ) {
			return;
		}
		$is_app  = 'application' === $kind;
		$what    = $is_app ? 'job application' : 'onboarding form';
		$ref     = self::ref( $post );
		$url     = self::portal_url( $is_app ? 'applications' : 'onboarding' ) . '#open=' . rawurlencode( (string) get_post_meta( $post->ID, '_ttc_uuid', true ) );
		$subject = 'New ' . $what . ( $ref ? ' ' . $ref : '' ) . ': ' . $name;
		$plain   = 'A new ' . $what . ' has been received from ' . $name . '.' . ( $ref ? "\nReference: " . $ref : '' ) . "\n\nOpen it in the staff portal (office and admins only):\n" . $url . "\n\nFor privacy, personal details are not included in this email.";
		$html    = self::notify_html(
			array(
				'kicker' => $is_app ? 'New job application' : 'New onboarding form',
				'name'   => $name,
				'ref'    => $ref,
				'url'    => $url,
				'when'   => wp_date( 'j M Y, g:i a' ),
			)
		);
		$alt = static function ( $phpmailer ) use ( $plain ) {
			$phpmailer->AltBody = $plain;
		};
		add_action( 'phpmailer_init', $alt );
		wp_mail( $to, $subject, $html, array( 'Content-Type: text/html; charset=UTF-8' ) );
		remove_action( 'phpmailer_init', $alt );
	}

	/** Staff notice. Name and reference only — no personal details. */
	private static function notify_html( $d ) {
		$kicker = esc_html( $d['kicker'] );
		$name   = esc_html( $d['name'] );
		$ref    = esc_html( $d['ref'] );
		$when   = esc_html( $d['when'] );
		$url    = esc_url( $d['url'] );
		$refrow = $ref ? '<p style="margin:0 0 18px;font:600 14px/1.4 Arial,Helvetica,sans-serif;color:#1c4632;">Reference <span style="letter-spacing:.02em;">' . $ref . '</span></p>' : '';
		return '<!DOCTYPE html><html lang="en"><body style="margin:0;padding:0;background:#e7efe9;">'
			. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#e7efe9;padding:28px 12px;"><tr><td align="center">'
			. '<table role="presentation" width="560" cellpadding="0" cellspacing="0" style="width:560px;max-width:560px;background:#fcfdfb;border:1px solid #d5e3da;border-radius:16px;overflow:hidden;">'
			. '<tr><td style="background:#143526;padding:22px 28px;">'
			. '<p style="margin:0;font:700 18px/1.2 Georgia,\'Times New Roman\',serif;color:#ffffff;">Green Facility</p>'
			. '<p style="margin:4px 0 0;font:500 12px/1.4 Arial,Helvetica,sans-serif;color:#c5e2ad;">Quality · Maintenance · Compliance</p>'
			. '</td></tr>'
			. '<tr><td style="padding:28px 28px 8px;">'
			. '<p style="margin:0 0 8px;font:700 12px/1.3 Arial,Helvetica,sans-serif;letter-spacing:.08em;text-transform:uppercase;color:#47843b;">' . $kicker . '</p>'
			. '<h1 style="margin:0 0 8px;font:700 26px/1.25 Georgia,\'Times New Roman\',serif;color:#143526;">' . $name . '</h1>'
			. '<p style="margin:0 0 16px;font:400 15px/1.5 Arial,Helvetica,sans-serif;color:#5a7162;">Received ' . $when . '. Open the full record in the staff portal. This email does not include personal details.</p>'
			. $refrow
			. '</td></tr>'
			. '<tr><td style="padding:0 28px 28px;">'
			. '<a href="' . $url . '" style="display:inline-block;background:#143526;color:#ffffff;text-decoration:none;font:700 15px/1 Arial,Helvetica,sans-serif;padding:14px 22px;border-radius:10px;">Open in the staff portal</a>'
			. '<p style="margin:16px 0 0;font:400 13px/1.5 Arial,Helvetica,sans-serif;color:#5a7162;word-break:break-all;">If the button does not open, use this link:<br><a href="' . $url . '" style="color:#1c4632;">' . esc_html( $d['url'] ) . '</a></p>'
			. '</td></tr>'
			. '<tr><td style="padding:16px 28px 22px;border-top:1px solid #e1ebe4;">'
			. '<p style="margin:0;font:400 12px/1.5 Arial,Helvetica,sans-serif;color:#7d9486;">Office and admins only. For privacy, personal details are not included in this email.</p>'
			. '</td></tr></table></td></tr></table></body></html>';
	}

	/* ---------- Office API (office and admins only) ---------- */

	public static function routes() {
		$ns   = 'ttc/v1';
		$auth = array( __CLASS__, 'office_only' );
		$id   = '(?P<id>[A-Za-z0-9-]{6,64})';
		$kind = '(?P<kind>applications|onboarding)';
		register_rest_route( $ns, '/hr/' . $kind, array(
			array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'api_list' ), 'permission_callback' => $auth ),
			array( 'methods' => 'POST', 'callback' => array( __CLASS__, 'api_invite' ), 'permission_callback' => $auth ),
		) );
		register_rest_route( $ns, '/hr/' . $kind . '/' . $id, array(
			array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'api_get' ), 'permission_callback' => $auth ),
			array( 'methods' => 'PUT', 'callback' => array( __CLASS__, 'api_update' ), 'permission_callback' => $auth ),
			array( 'methods' => 'DELETE', 'callback' => array( __CLASS__, 'api_delete' ), 'permission_callback' => $auth ),
		) );
		register_rest_route( $ns, '/hr/onboarding/' . $id . '/(?P<act>email|revoke|extend)', array(
			'methods'             => 'POST',
			'callback'            => array( __CLASS__, 'api_action' ),
			'permission_callback' => $auth,
		) );
		register_rest_route( $ns, '/hr/onboarding/' . $id . '/file/(?P<key>[A-Za-z0-9]{1,20})', array(
			'methods'             => 'GET',
			'callback'            => array( __CLASS__, 'api_file' ),
			'permission_callback' => $auth,
		) );
	}

	public static function office_only() {
		if ( ! is_user_logged_in() ) {
			return new WP_Error( 'ttc_login', 'Please sign in again.', array( 'status' => 401 ) );
		}
		if ( ! TTC_Est_Roles::can_open_beyond_estimator() ) {
			return new WP_Error( 'ttc_forbidden', 'Applications and onboarding are only available to Admins.', array( 'status' => 403 ) );
		}
		return true;
	}

	private static function kind( $request ) {
		return 'onboarding' === $request['kind'] ? 'onboarding' : 'application';
	}

	private static function nocache( $data ) {
		$r = rest_ensure_response( $data );
		$r->header( 'Cache-Control', 'no-store, private' );
		return $r;
	}

	private static function status_of( $post ) {
		$s = (string) get_post_meta( $post->ID, '_ttc_hr_status', true );
		if ( 'Link sent' === $s && (int) get_post_meta( $post->ID, '_ttc_expires', true ) < time() ) {
			return 'Expired';
		}
		return '' !== $s ? $s : 'New';
	}

	public static function summary( $post, $kind ) {
		$d   = self::json_meta( $post->ID, '_ttc_data' );
		$inv = self::json_meta( $post->ID, '_ttc_invite' );
		$out = array(
			'id'        => (string) get_post_meta( $post->ID, '_ttc_uuid', true ),
			'number'    => (int) get_post_meta( $post->ID, '_ttc_number', true ),
			'name'      => (string) ( $d['name'] ?? ( $inv['name'] ?? $post->post_title ) ),
			'email'     => (string) ( $d['email'] ?? ( $inv['email'] ?? '' ) ),
			'phone'     => (string) ( $d['phone'] ?? '' ),
			'status'    => self::status_of( $post ),
			'created'   => (int) get_post_meta( $post->ID, '_ttc_created', true ),
			'submitted' => (int) get_post_meta( $post->ID, '_ttc_submitted', true ),
			'notes'     => (string) get_post_meta( $post->ID, '_ttc_notes', true ),
		);
		if ( 'application' === $kind ) {
			$out['suburb']     = (string) ( $d['suburb'] ?? '' );
			$out['experience'] = (string) ( $d['experience'] ?? '' );
			$out['start']      = (string) ( $d['start'] ?? '' );
		} else {
			$out['position'] = (string) ( $d['position'] ?? ( $inv['position'] ?? '' ) );
			$out['expires']  = (int) get_post_meta( $post->ID, '_ttc_expires', true );
			$by              = get_userdata( (int) $post->post_author );
			$out['invitedBy'] = $by ? $by->display_name : '';
			if ( 'Link sent' === (string) get_post_meta( $post->ID, '_ttc_hr_status', true ) ) {
				$tok         = self::decrypt( (string) get_post_meta( $post->ID, '_ttc_token', true ) );
				$out['link'] = $tok ? add_query_arg( 't', $tok, self::public_url( 'onboard' ) ) : '';
			}
			$out['emailedAt'] = (int) get_post_meta( $post->ID, '_ttc_emailed', true );
		}
		return $out;
	}

	public static function api_list( $request ) {
		$kind  = self::kind( $request );
		$posts = get_posts(
			array(
				'post_type'        => self::TYPES[ $kind ],
				'post_status'      => 'private',
				'posts_per_page'   => 1000,
				'orderby'          => 'date',
				'order'            => 'DESC',
				'no_found_rows'    => true,
				'suppress_filters' => true,
			)
		);
		return self::nocache( array_map( function ( $p ) use ( $kind ) {
			return self::summary( $p, $kind );
		}, $posts ) );
	}

	private static function load( $request ) {
		$post = self::find( self::kind( $request ), (string) $request['id'] );
		if ( ! $post || 'trash' === $post->post_status ) {
			return new WP_Error( 'ttc_not_found', 'That could not be found. It may have been deleted.', array( 'status' => 404 ) );
		}
		return $post;
	}

	/** Answers grouped by section, as label and value, ready to show. */
	public static function sections( $post, $kind, $mask_secret ) {
		$values = self::values( $post );
		$files  = self::json_meta( $post->ID, '_ttc_files' );
		$out    = array();
		foreach ( TTC_Est_HR_Schema::get( $kind ) as $section => $fields ) {
			$rows = array();
			foreach ( TTC_Est_HR_Schema::fields( $kind ) as $key => $f ) {
				if ( $f['section'] !== $section || 'signature' === $f['type'] || ! TTC_Est_HR_Schema::active( $f, $values ) ) {
					continue;
				}
				if ( 'file' === $f['type'] ) {
					if ( ! empty( $files[ $key ] ) ) {
						$rows[] = array(
							'label' => $f['label'],
							'file'  => $key,
							'value' => $files[ $key ]['name'],
							'mime'  => $files[ $key ]['mime'],
						);
					}
					continue;
				}
				$v = $values[ $key ] ?? '';
				if ( is_array( $v ) ) {
					$v = implode( ', ', $v );
				}
				if ( '' === $v ) {
					continue;
				}
				if ( 'date' === $f['type'] ) {
					$v = TTC_Est_Report::date_text( $v );
				}
				$row = array(
					'label' => $f['label'],
					'value' => $v,
				);
				if ( $f['secret'] ) {
					$row['secret'] = true;
					if ( $mask_secret && 'tfn' === $f['type'] ) {
						$row['value'] = str_repeat( '•', max( 0, strlen( $v ) - 3 ) ) . substr( $v, -3 );
					}
				}
				if ( 'check' === $f['type'] ) {
					$row['check'] = true;
				}
				$rows[] = $row;
			}
			if ( $rows ) {
				$out[] = array(
					'title' => $section,
					'rows'  => $rows,
				);
			}
		}
		return array( $out, $values['_secret_error'] ?? '' );
	}

	public static function api_get( $request ) {
		$kind = self::kind( $request );
		$post = self::load( $request );
		if ( is_wp_error( $post ) ) {
			return $post;
		}
		list( $sections, $err ) = self::sections( $post, $kind, false );
		$data                   = self::summary( $post, $kind );
		$data['sections']       = $sections;
		$data['secretError']    = $err;
		if ( 'onboarding' === $kind ) {
			$sig               = self::json_meta( $post->ID, '_ttc_signature' );
			$data['signature'] = $sig ? array(
				'method' => $sig['method'],
				'text'   => $sig['text'] ?? '',
				'file'   => ! empty( $sig['file'] ),
			) : null;
			// Keep a record of who opened bank and tax details.
			$log   = self::json_meta( $post->ID, '_ttc_access_log' );
			$log[] = array(
				'at' => time(),
				'by' => get_current_user_id(),
			);
			self::set_json_meta( $post->ID, '_ttc_access_log', array_slice( $log, -200 ) );
		}
		return self::nocache( $data );
	}

	public static function api_update( $request ) {
		$kind = self::kind( $request );
		$post = self::load( $request );
		if ( is_wp_error( $post ) ) {
			return $post;
		}
		$b = (array) $request->get_json_params();
		if ( isset( $b['notes'] ) ) {
			update_post_meta( $post->ID, '_ttc_notes', TTC_Est_Store::clip( sanitize_textarea_field( (string) $b['notes'] ), 5000 ) );
		}
		if ( isset( $b['status'] ) ) {
			$allowed = 'application' === $kind ? self::APP_STATUSES : array( 'Submitted', 'Processed' );
			$current = (string) get_post_meta( $post->ID, '_ttc_hr_status', true );
			if ( in_array( $b['status'], $allowed, true ) && ( 'application' === $kind || in_array( $current, array( 'Submitted', 'Processed' ), true ) ) ) {
				update_post_meta( $post->ID, '_ttc_hr_status', $b['status'] );
			}
		}
		return self::nocache( self::summary( get_post( $post->ID ), $kind ) );
	}

	public static function api_delete( $request ) {
		$post = self::load( $request );
		if ( is_wp_error( $post ) ) {
			return $post;
		}
		wp_trash_post( $post->ID );
		return self::nocache( array( 'deleted' => true ) );
	}

	/** Creates a personal onboarding link (optionally from an application) and can email it. */
	public static function api_invite( $request ) {
		if ( 'onboarding' !== self::kind( $request ) ) {
			return new WP_Error( 'ttc_bad_request', 'Not available here.', array( 'status' => 400 ) );
		}
		$b        = (array) $request->get_json_params();
		$name     = TTC_Est_Store::clip( sanitize_text_field( (string) ( $b['name'] ?? '' ) ), 120 );
		$email    = sanitize_email( (string) ( $b['email'] ?? '' ) );
		$position = TTC_Est_Store::clip( sanitize_text_field( (string) ( $b['position'] ?? '' ) ), 120 );
		$days     = in_array( (int) ( $b['days'] ?? 14 ), array( 3, 7, 14, 30 ), true ) ? (int) $b['days'] : 14;
		if ( '' === $name ) {
			return new WP_Error( 'ttc_bad_request', 'Add the new employee’s name.', array( 'status' => 400 ) );
		}
		if ( '' !== $email && ! is_email( $email ) ) {
			return new WP_Error( 'ttc_bad_request', 'That email address is not valid.', array( 'status' => 400 ) );
		}
		$post = self::create( 'onboarding', $name, get_current_user_id() );
		if ( is_wp_error( $post ) ) {
			return $post;
		}
		$token = wp_generate_password( 40, false );
		update_post_meta( $post->ID, '_ttc_token_hash', self::token_hash( $token ) );
		update_post_meta( $post->ID, '_ttc_token', self::encrypt( $token ) );
		update_post_meta( $post->ID, '_ttc_expires', time() + $days * DAY_IN_SECONDS );
		update_post_meta( $post->ID, '_ttc_hr_status', 'Link sent' );
		self::set_json_meta(
			$post->ID,
			'_ttc_invite',
			array(
				'name'     => $name,
				'email'    => $email,
				'position' => $position,
				'from'     => TTC_Est_Store::valid_uuid( (string) ( $b['application'] ?? '' ) ) ? (string) $b['application'] : '',
			)
		);
		$app = self::find( 'application', (string) ( $b['application'] ?? '' ) );
		if ( $app ) {
			update_post_meta( $app->ID, '_ttc_hr_status', 'Hired' );
		}
		$data = self::summary( get_post( $post->ID ), 'onboarding' );
		if ( ! empty( $b['send'] ) && '' !== $email ) {
			$sent = self::email_link( get_post( $post->ID ), (string) ( $b['message'] ?? '' ) );
			if ( is_wp_error( $sent ) ) {
				$data['emailError'] = $sent->get_error_message();
			} else {
				$data['emailedAt'] = (int) get_post_meta( $post->ID, '_ttc_emailed', true );
			}
		}
		return self::nocache( $data );
	}

	/** Optional invite note only — strips pasted greetings/sign-offs so the template is not duplicated. */
	private static function clean_invite_note( $message ) {
		$extra = trim( sanitize_textarea_field( (string) $message ) );
		if ( '' === $extra ) {
			return '';
		}
		$extra = preg_replace( '/^(hi|hello|dear)\s+[^,\n]+,?\s*/iu', '', $extra );
		$extra = preg_replace( '/^welcome to green facility\.?\s*/iu', '', $extra );
		$extra = preg_replace( '/\n*(kind\s+regards|best\s+regards|regards|thanks|thank you|cheers|best|sincerely)[,.]?\s*\n[\s\S]*$/iu', '', $extra );
		return trim( (string) $extra );
	}

	private static function invite_sign_off( $user ) {
		$name    = trim( (string) $user->display_name );
		$company = 'Green Facility Pty Ltd';
		if ( '' === $name || 0 === strcasecmp( $name, 'Green Facility' ) || 0 === strcasecmp( $name, $company ) ) {
			return "Kind regards,\n" . $company;
		}
		return "Kind regards,\n" . $name . "\n" . $company;
	}

	private static function email_link( $post, $message ) {
		$inv  = self::json_meta( $post->ID, '_ttc_invite' );
		$tok  = self::decrypt( (string) get_post_meta( $post->ID, '_ttc_token', true ) );
		$user = wp_get_current_user();
		if ( ! $tok || empty( $inv['email'] ) ) {
			return new WP_Error( 'ttc_bad_request', 'There is no email address or the link is no longer active.', array( 'status' => 400 ) );
		}
		$link    = add_query_arg( 't', $tok, self::public_url( 'onboard' ) );
		$expires = wp_date( 'j F Y', (int) get_post_meta( $post->ID, '_ttc_expires', true ) );
		$first   = trim( strtok( (string) $inv['name'], ' ' ) );
		$extra   = self::clean_invite_note( $message );

		$body  = 'Hi ' . $first . ",\n\n";
		$body .= "Welcome to Green Facility. Please complete your employee onboarding form using your private link below:\n\n";
		$body .= $link . "\n\n";
		$body .= 'The form asks for your contact details, emergency contact, bank, tax and super details, and copies of any documents required for your role. The link can be used once and expires on ' . $expires . ".\n\n";
		if ( '' !== $extra ) {
			$body .= "Note from the office:\n" . $extra . "\n\n";
		}
		$body .= self::invite_sign_off( $user );

		$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
		if ( $user->user_email && is_email( $user->user_email ) ) {
			$headers[] = 'Reply-To: ' . $user->display_name . ' <' . $user->user_email . '>';
		}
		if ( ! wp_mail( $inv['email'], 'Your Green Facility onboarding form', $body, $headers ) ) {
			return new WP_Error( 'ttc_send_failed', 'The website could not send the email. Copy the link and send it yourself, and check the site’s email settings.', array( 'status' => 500 ) );
		}
		update_post_meta( $post->ID, '_ttc_emailed', self::now_ms() );
		return true;
	}

	public static function api_action( $request ) {
		$request->set_param( 'kind', 'onboarding' );
		$post = self::load( $request );
		if ( is_wp_error( $post ) ) {
			return $post;
		}
		$status = (string) get_post_meta( $post->ID, '_ttc_hr_status', true );
		if ( 'Link sent' !== $status ) {
			return new WP_Error( 'ttc_bad_request', 'This link has already been used or cancelled.', array( 'status' => 400 ) );
		}
		switch ( $request['act'] ) {
			case 'email':
				$b = (array) $request->get_json_params();
				if ( ! empty( $b['email'] ) ) {
					$email = sanitize_email( (string) $b['email'] );
					if ( ! is_email( $email ) ) {
						return new WP_Error( 'ttc_bad_request', 'That email address is not valid.', array( 'status' => 400 ) );
					}
					$inv          = self::json_meta( $post->ID, '_ttc_invite' );
					$inv['email'] = $email;
					self::set_json_meta( $post->ID, '_ttc_invite', $inv );
				}
				if ( (int) get_post_meta( $post->ID, '_ttc_expires', true ) < time() ) {
					update_post_meta( $post->ID, '_ttc_expires', time() + 14 * DAY_IN_SECONDS );
				}
				$sent = self::email_link( $post, (string) ( $b['message'] ?? '' ) );
				if ( is_wp_error( $sent ) ) {
					return $sent;
				}
				break;
			case 'extend':
				update_post_meta( $post->ID, '_ttc_expires', time() + 14 * DAY_IN_SECONDS );
				break;
			case 'revoke':
				update_post_meta( $post->ID, '_ttc_hr_status', 'Revoked' );
				delete_post_meta( $post->ID, '_ttc_token' );
				break;
		}
		return self::nocache( self::summary( get_post( $post->ID ), 'onboarding' ) );
	}

	public static function api_file( $request ) {
		$request->set_param( 'kind', 'onboarding' );
		$post = self::load( $request );
		if ( is_wp_error( $post ) ) {
			return $post;
		}
		$key  = (string) $request['key'];
		$uuid = (string) get_post_meta( $post->ID, '_ttc_uuid', true );
		if ( 'signature' === $key ) {
			$sig  = self::json_meta( $post->ID, '_ttc_signature' );
			$rec  = ! empty( $sig['file'] ) ? array( 'file' => $sig['file'], 'mime' => 'image/png', 'name' => 'signature.png' ) : null;
		} else {
			$files = self::json_meta( $post->ID, '_ttc_files' );
			$rec   = $files[ $key ] ?? null;
		}
		$path = $rec ? self::dir( $uuid ) . '/' . basename( (string) $rec['file'] ) : '';
		if ( ! $rec || ! file_exists( $path ) ) {
			return new WP_Error( 'ttc_not_found', 'File not found.', array( 'status' => 404 ) );
		}
		while ( ob_get_level() ) {
			ob_end_clean();
		}
		status_header( 200 );
		header( 'Content-Type: ' . $rec['mime'] );
		header( 'Content-Length: ' . filesize( $path ) );
		header( 'Content-Disposition: inline; filename="' . str_replace( '"', '', (string) $rec['name'] ) . '"' );
		header( 'Cache-Control: no-store, private' );
		header( 'X-Content-Type-Options: nosniff' );
		readfile( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}

	/* ---------- PDF ---------- */

	public static function pdf( $kind, $post ) {
		if ( function_exists( 'wp_raise_memory_limit' ) ) {
			wp_raise_memory_limit( 'image' );
		}
		if ( ! class_exists( '\Dompdf\Dompdf' ) ) {
			require_once TTC_EST_DIR . 'lib/vendor/autoload.php';
		}
		list( $sections ) = self::sections( $post, $kind, true );
		$uuid             = (string) get_post_meta( $post->ID, '_ttc_uuid', true );
		$sig              = 'onboarding' === $kind ? self::json_meta( $post->ID, '_ttc_signature' ) : array();
		$title            = 'application' === $kind ? 'Employment Application' : 'Employee Onboarding & Declaration';
		$logo             = TTC_EST_DIR . 'app/assets/gf_logo.png';
		$submitted        = (int) get_post_meta( $post->ID, '_ttc_submitted', true );
		$e                = function ( $t ) {
			return esc_html( (string) $t );
		};
		ob_start();
		echo '<!DOCTYPE html><html><head><meta charset="utf-8"><style>@page{margin:15mm 14mm 18mm}body{font-family:"DejaVu Sans",sans-serif;font-size:9.5pt;color:#26352d;line-height:1.4}#footer{position:fixed;left:0;right:0;bottom:-11mm;font-size:7.5pt;color:#64766a;border-top:1px solid #c8d5cc;padding-top:2mm}.logo{width:80mm}h1{color:#174b32;font-size:17pt;margin:6mm 0 1mm}.meta{color:#53645a;margin-bottom:4mm}h2{color:#174b32;font-size:12pt;border-top:1px solid #dce5df;padding-top:3mm;margin:5mm 0 2mm;page-break-after:avoid}table{width:100%;border-collapse:collapse}td{padding:1.2mm 3mm 1.2mm 0;vertical-align:top}td.k{width:62mm;font-weight:bold;color:#3c4d43}.sig{margin-top:4mm}.sig img{width:70mm;border-bottom:1px solid #aabbb0}.sigtext{font-size:18pt;font-style:italic;color:#174b32}.conf{background:#f0f5f1;padding:2mm 3mm;border-left:2px solid #174b32;font-size:8.5pt}</style></head><body>';
		echo '<div id="footer">Green Facility Pty Ltd · ' . $e( $title ) . ' ' . $e( self::ref( $post ) ) . ( 'onboarding' === $kind ? ' · Confidential' : '' ) . '</div>';
		echo '<img class="logo" src="' . $e( $logo ) . '" alt=""><h1>' . $e( $title ) . ' ' . $e( self::ref( $post ) ) . '</h1>';
		echo '<div class="meta">' . ( $submitted ? 'Submitted ' . $e( wp_date( 'j F Y, g:i a', (int) floor( $submitted / 1000 ) ) ) : 'Not submitted yet' ) . '</div>';
		if ( 'onboarding' === $kind ) {
			echo '<div class="conf">Confidential. For authorised HR use only. The Tax File Number is partly hidden in this PDF; the full number is available to office staff in the staff portal.</div>';
		}
		foreach ( $sections as $sec ) {
			echo '<h2>' . $e( $sec['title'] ) . '</h2><table>';
			foreach ( $sec['rows'] as $r ) {
				$val = ! empty( $r['file'] ) ? 'Attached in the staff portal: ' . $r['value'] : ( ! empty( $r['check'] ) ? 'Confirmed' : $r['value'] );
				echo '<tr><td class="k">' . $e( $r['label'] ) . '</td><td>' . nl2br( $e( $val ) ) . '</td></tr>';
			}
			echo '</table>';
		}
		if ( $sig ) {
			echo '<div class="sig"><strong>Signature</strong><br>';
			if ( ! empty( $sig['file'] ) && file_exists( self::dir( $uuid ) . '/' . basename( $sig['file'] ) ) ) {
				echo '<img src="' . $e( self::dir( $uuid ) . '/' . basename( $sig['file'] ) ) . '" alt="">';
			} elseif ( ! empty( $sig['text'] ) ) {
				echo '<div class="sigtext">' . $e( $sig['text'] ) . '</div><small>Typed signature</small>';
			}
			echo '</div>';
		}
		echo '</body></html>';
		$html = (string) ob_get_clean();
		try {
			$o = new \Dompdf\Options();
			$o->set( 'isRemoteEnabled', false );
			$o->set( 'defaultFont', 'DejaVu Sans' );
			$o->set( 'tempDir', get_temp_dir() );
			$o->set( 'chroot', array( TTC_Est_Store::base_dir(), TTC_EST_DIR . 'app/assets' ) );
			$d = new \Dompdf\Dompdf( $o );
			$d->setPaper( 'A4', 'portrait' );
			$d->loadHtml( $html, 'UTF-8' );
			$d->render();
			$c = $d->getCanvas();
			$c->page_text( $c->get_width() - 105, $c->get_height() - 30, 'Page {PAGE_NUM} of {PAGE_COUNT}', $d->getFontMetrics()->getFont( 'DejaVu Sans', 'normal' ), 7.5, array( 0.39, 0.46, 0.42 ) );
			return $d->output();
		} catch ( \Throwable $ex ) {
			return new WP_Error( 'ttc_pdf', 'The PDF could not be created: ' . $ex->getMessage() );
		}
	}

	public static function serve_pdf() {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		$kind = isset( $_GET['kind'] ) && 'onboarding' === $_GET['kind'] ? 'onboarding' : 'application';
		$uuid = isset( $_GET['id'] ) ? sanitize_text_field( wp_unslash( $_GET['id'] ) ) : '';
		// phpcs:enable
		if ( ! is_user_logged_in() ) {
			wp_send_json( array( 'code' => 'ttc_login', 'message' => 'Please sign in again.' ), 401 );
		}
		if ( ! TTC_Est_Roles::can_open_beyond_estimator() ) {
			wp_send_json( array( 'code' => 'ttc_forbidden', 'message' => 'Applications and onboarding are only available to Admins.' ), 403 );
		}
		$post = self::find( $kind, $uuid );
		if ( ! $post || 'trash' === $post->post_status ) {
			wp_send_json( array( 'code' => 'ttc_not_found', 'message' => 'Not found.' ), 404 );
		}
		$pdf = self::pdf( $kind, $post );
		if ( is_wp_error( $pdf ) ) {
			wp_send_json( array( 'code' => 'ttc_pdf', 'message' => $pdf->get_error_message() ), 500 );
		}
		$name = ( 'application' === $kind ? 'Employment Application ' : 'Onboarding ' ) . self::ref( $post ) . ' - ' . preg_replace( '/[^A-Za-z0-9 _-]+/', '', (string) $post->post_title ) . '.pdf';
		nocache_headers();
		header( 'Content-Type: application/pdf' );
		header( 'Content-Length: ' . strlen( $pdf ) );
		header( 'Content-Disposition: ' . ( empty( $_GET['dl'] ) ? 'inline' : 'attachment' ) . '; filename="' . str_replace( '"', '', $name ) . '"' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		echo $pdf; // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	}

	public static function delete_files_with_post( $post_id ) {
		$post = get_post( $post_id );
		if ( ! $post || ! in_array( $post->post_type, self::TYPES, true ) ) {
			return;
		}
		$uuid = (string) get_post_meta( $post_id, '_ttc_uuid', true );
		if ( ! TTC_Est_Store::valid_uuid( $uuid ) ) {
			return;
		}
		$dir = self::dir( $uuid );
		foreach ( (array) glob( $dir . '/*' ) as $f ) {
			@unlink( $f ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		}
		@rmdir( $dir ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
}
