<?php
/**
 * The /estimator/ page: staff login, the estimator itself and its images.
 */

defined( 'ABSPATH' ) || exit;

class TTC_Est_Portal {

	const MAX_TRIES   = 5;    // Failed logins per username + device before a pause.
	const MAX_IP      = 20;   // Failed logins per network address before a pause.
	const LOCK_PERIOD = 900;  // 15 minutes.

	/** The tool being shown on this request (estimator or report). */
	private static $current = 'estimator';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'add_rewrite' ) );
		add_filter( 'query_vars', array( __CLASS__, 'query_vars' ) );
		add_action( 'template_redirect', array( __CLASS__, 'route' ), 1 );
		add_filter( 'redirect_canonical', array( __CLASS__, 'no_canonical' ) );
		add_action( 'init', array( __CLASS__, 'maybe_upgrade' ), 20 );
	}

	/* ---------- Setup ---------- */

	public static function activate() {
		TTC_Est_Roles::add_roles();
		TTC_Est_Store::register_post_type();
		TTC_Est_Store::protect_dir();
		TTC_Est_Store::number_existing();
		self::add_rewrite();
		TTC_Est_HR::register();
		TTC_Est_HR::add_rewrite();
		flush_rewrite_rules();
		update_option( 'ttc_est_version', TTC_EST_VERSION, false );
	}

	public static function deactivate() {
		flush_rewrite_rules();
	}

	public static function maybe_upgrade() {
		if ( get_option( 'ttc_est_version' ) !== TTC_EST_VERSION ) {
			self::activate();
		}
	}

	public static function add_rewrite() {
		add_rewrite_rule( '^' . preg_quote( TTC_EST_SLUG, '/' ) . '/?$', 'index.php?ttc_est=app', 'top' );
		add_rewrite_rule( '^' . preg_quote( TTC_EST_SLUG, '/' ) . '/reports/?$', 'index.php?ttc_est=reports', 'top' );
		add_rewrite_rule( '^' . preg_quote( TTC_EST_SLUG, '/' ) . '/schedule/?$', 'index.php?ttc_est=schedule', 'top' );
		add_rewrite_rule( '^' . preg_quote( TTC_EST_SLUG, '/' ) . '/users/?$', 'index.php?ttc_est=users', 'top' );
		add_rewrite_rule( '^' . preg_quote( TTC_EST_SLUG, '/' ) . '/profile/?$', 'index.php?ttc_est=profile', 'top' );
	}

	public static function query_vars( $vars ) {
		$vars[] = 'ttc_est';
		return $vars;
	}

	public static function no_canonical( $url ) {
		return get_query_var( 'ttc_est' ) ? false : $url;
	}

	/** Address of a tool: the estimator (default) or the job reports. */
	public static function app_url( $app = 'estimator' ) {
		if ( in_array( $app, array( 'applications', 'onboarding' ), true ) ) {
			return TTC_Est_HR::portal_url( $app );
		}
		if ( in_array( $app, array( 'users', 'schedule', 'profile' ), true ) ) {
			if ( get_option( 'permalink_structure' ) ) {
				return home_url( '/' . TTC_EST_SLUG . '/' . $app . '/', 'https' === wp_parse_url( home_url(), PHP_URL_SCHEME ) ? 'https' : null );
			}
			return add_query_arg( 'ttc_est', $app, home_url( '/' ) );
		}
		$cfg  = TTC_Est_Apps::get( $app );
		$path = $cfg && $cfg['path'] ? $cfg['path'] . '/' : '';
		if ( get_option( 'permalink_structure' ) ) {
			return home_url( '/' . TTC_EST_SLUG . '/' . $path, 'https' === wp_parse_url( home_url(), PHP_URL_SCHEME ) ? 'https' : null );
		}
		return add_query_arg( 'ttc_est', $path ? 'reports' : 'app', home_url( '/' ) );
	}

	/* ---------- Routing ---------- */

	public static function route() {
		$route = get_query_var( 'ttc_est' );
		$pages = array(
			'app'          => 'estimator',
			'reports'      => 'report',
			'schedule'     => 'schedule',
			'applications' => 'applications',
			'onboarding'   => 'onboarding',
			'users'        => 'users',
			'profile'      => 'profile',
		);
		if ( ! isset( $pages[ $route ] ) ) {
			return;
		}
		$app           = $pages[ $route ];
		self::$current = $app;

		// Always use the secure address when the site has one.
		if ( ! is_ssl() && 'https' === wp_parse_url( home_url(), PHP_URL_SCHEME ) ) {
			$uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			wp_safe_redirect( 'https://' . wp_parse_url( home_url(), PHP_URL_HOST ) . $uri, 301 );
			exit;
		}

		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true ); // Page-cache plugins must never store this page.
		}
		do_action( 'litespeed_control_set_nocache', 'TTC estimator is private' );
		header( 'X-Robots-Tag: noindex, nofollow', true );
		header( 'X-Content-Type-Options: nosniff', true );
		header( 'X-Frame-Options: SAMEORIGIN', true );
		header( 'Referrer-Policy: same-origin', true );

		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		if ( isset( $_GET['ttc_img'], $_GET['s'] ) ) {
			// Full-size report photo opened from a PDF. Works without signing in; the link is signed.
			TTC_Est_Report::serve_photo_link( sanitize_text_field( wp_unslash( $_GET['ttc_img'] ) ), sanitize_text_field( wp_unslash( $_GET['s'] ) ) );
		}
		if ( isset( $_GET['ttc_asset'] ) ) {
			self::serve_asset( sanitize_key( wp_unslash( $_GET['ttc_asset'] ) ) );
		}
		if ( isset( $_GET['ttc_nonce'] ) ) {
			self::serve_nonce();
		}
		if ( isset( $_GET['ttc_logout'] ) ) {
			$n = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';
			if ( is_user_logged_in() && wp_verify_nonce( $n, 'ttc_logout' ) ) {
				wp_logout();
			}
			wp_safe_redirect( self::app_url() );
			exit;
		}
		// phpcs:enable

		if ( isset( $_GET['ttc_report_pdf'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			self::serve_report_pdf(); // Answers 401 when the sign-in has expired.
		}
		if ( isset( $_GET['ttc_hr_pdf'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			TTC_Est_HR::serve_pdf();
		}
		nocache_headers();

		if ( 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) && isset( $_POST['ttc_login'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			self::handle_login();
		}

		if ( ! is_user_logged_in() ) {
			self::render_login();
		}
		if ( TTC_Est_Roles::is_disabled( get_current_user_id() ) && ! current_user_can( 'manage_options' ) ) {
			wp_logout();
			self::render_login( 'This staff account has been disabled. Ask the office for help.' );
		}
		if ( ! current_user_can( TTC_Est_Roles::CAP_USE ) ) {
			self::render_message(
				'No access to the estimator',
				'Your account is signed in but does not have portal access. Ask an Admin to give you the Field Staff or Admin role.',
				true
			);
		}
		if ( in_array( $app, array( 'report', 'applications', 'onboarding' ), true ) && ! TTC_Est_Roles::can_open_beyond_estimator() ) {
			wp_safe_redirect( self::app_url() );
			exit;
		}
		if ( 'users' === $app && ! TTC_Est_Roles::can_manage_staff() ) {
			self::render_message(
				'Admin only',
				'Staff logins can only be managed by Admins.',
				false
			);
		}
		if ( 'schedule' === $app && isset( $_GET['ttc_gcal_cb'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			TTC_Est_Schedule::handle_oauth_callback();
		}
		if ( 'schedule' === $app && ! self::calendar_visible() ) {
			wp_safe_redirect( self::app_url() );
			exit;
		}
		if ( 'schedule' === $app && isset( $_GET['connect'] ) && ! TTC_Est_Roles::can_manage_staff() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			wp_safe_redirect( self::app_url( 'schedule' ) );
			exit;
		}
		self::render_app( $app );
	}

	/* ---------- The estimator ---------- */

	public static function logout_url() {
		return add_query_arg(
			array(
				'ttc_logout' => '1',
				'_wpnonce'   => wp_create_nonce( 'ttc_logout' ),
			),
			self::app_url()
		);
	}

	/** Google Calendar stays connected, and is hidden from the portal for now. */
	private static function calendar_visible() {
		return false;
	}

	/**
	 * Side-menu groups for the staff portal.
	 * Each group: { id, label, items: [ { key, label, url } ] }
	 */
	private static function nav() {
		$work = array();
		foreach ( TTC_Est_Apps::all() as $key => $cfg ) {
			if ( 'estimator' !== $key && ! TTC_Est_Roles::can_open_beyond_estimator() ) {
				continue;
			}
			$work[] = array(
				'key'   => $key,
				'label' => $cfg['tab'],
				'url'   => self::app_url( $key ),
			);
		}
		if ( self::calendar_visible() ) {
			$work[] = array(
				'key'   => 'schedule',
				'label' => 'Google Calendar',
				'url'   => self::app_url( 'schedule' ),
			);
		}
		$groups = array(
			array(
				'id'    => 'work',
				'label' => 'Work',
				'items' => $work,
			),
		);
		if ( TTC_Est_Roles::can_open_beyond_estimator() ) {
			$groups[] = array(
				'id'    => 'hiring',
				'label' => 'Hiring',
				'items' => array(
					array(
						'key'   => 'applications',
						'label' => 'Applications',
						'url'   => TTC_Est_HR::portal_url( 'applications' ),
					),
					array(
						'key'   => 'onboarding',
						'label' => 'Onboarding',
						'url'   => TTC_Est_HR::portal_url( 'onboarding' ),
					),
				),
			);
		}
		if ( TTC_Est_Roles::can_manage_staff() ) {
			$groups[] = array(
				'id'    => 'admin',
				'label' => 'Admin',
				'items' => array(
					array(
						'key'   => 'users',
						'label' => 'Staff users',
						'url'   => self::app_url( 'users' ),
					),
				),
			);
		}
		$groups[] = array(
			'id'    => 'account',
			'label' => 'Account',
			'items' => array(
				array(
					'key'   => 'profile',
					'label' => 'Profile',
					'url'   => self::app_url( 'profile' ),
				),
			),
		);
		return $groups;
	}

	/** Builds a report's PDF for signed-in staff. */
	private static function serve_report_pdf() {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		$uuid    = isset( $_GET['id'] ) ? sanitize_text_field( wp_unslash( $_GET['id'] ) ) : '';
		$dl      = ! empty( $_GET['dl'] );
		$version = ( isset( $_GET['v'] ) && 2 === (int) $_GET['v'] ) ? 2 : 1;
		// phpcs:enable
		if ( ! is_user_logged_in() ) {
			wp_send_json( array( 'code' => 'ttc_login', 'message' => 'Please sign in again.' ), 401 );
		}
		if ( ! current_user_can( TTC_Est_Roles::CAP_VIEW_ALL ) ) {
			wp_send_json( array( 'code' => 'ttc_forbidden', 'message' => 'Job reports are only available to Admins.' ), 403 );
		}
		$post = TTC_Est_Store::find( $uuid, 'report' );
		if ( ! $post || 'trash' === $post->post_status || ! TTC_Est_Store::can_access( $post ) ) {
			wp_send_json( array( 'code' => 'ttc_not_found', 'message' => 'That report could not be found.' ), 404 );
		}
		$pdf = TTC_Est_Report::pdf( $post, $version );
		if ( is_wp_error( $pdf ) ) {
			wp_send_json( array( 'code' => $pdf->get_error_code(), 'message' => $pdf->get_error_message() ), 500 );
		}
		$name = TTC_Est_Report::pdf_filename( $post, $version );
		nocache_headers();
		status_header( 200 );
		header( 'Content-Type: application/pdf' );
		header( 'Content-Length: ' . strlen( $pdf ) );
		header( 'Content-Disposition: ' . ( $dl ? 'attachment' : 'inline' ) . '; filename="' . str_replace( '"', '', $name ) . '"' );
		echo $pdf; // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	}

	private static function asset_url( $name ) {
		return add_query_arg(
			array(
				'ttc_asset' => $name,
				'v'         => TTC_EST_VERSION,
			),
			self::app_url()
		);
	}

	private static function render_app( $app ) {
		$cfg = TTC_Est_Apps::get( $app );
		if ( 'users' === $app ) {
			$file = TTC_EST_DIR . 'app/users.php';
		} elseif ( 'profile' === $app ) {
			$file = TTC_EST_DIR . 'app/profile.php';
		} elseif ( 'schedule' === $app ) {
			$file = TTC_EST_DIR . 'app/calendar.php';
		} elseif ( $cfg ) {
			$file = TTC_EST_DIR . 'app/' . $cfg['template'];
		} else {
			$file = TTC_EST_DIR . 'app/hr.php';
		}
		$html = file_exists( $file ) ? file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
		$html = substr( $html, strpos( $html, "\n" ) + 1 ); // Drop the guard line that blocks direct access to the file.

		$user   = wp_get_current_user();
		$office = current_user_can( TTC_Est_Roles::CAP_VIEW_ALL );
		$access = TTC_Est_Roles::access_key( $user );
		$labels = array(
			'admin'     => 'Admin',
			'office'    => 'Admin',
			'estimator' => TTC_Est_Roles::LABEL_FIELD,
		);
		$config = array(
			'api'            => esc_url_raw( rest_url( 'ttc/v1/' ) ),
			'nonce'          => wp_create_nonce( 'wp_rest' ),
			'nonceUrl'       => add_query_arg( 'ttc_nonce', '1', self::app_url() ),
			'loginUrl'       => self::app_url( $app ),
			'logoutUrl'      => self::logout_url(),
			'userKey'        => 'u' . $user->ID . '-' . substr( md5( wp_salt( 'auth' ) . get_current_blog_id() ), 0, 6 ),
			'userId'         => (int) $user->ID,
			'userName'       => $user->display_name,
			'userEmail'      => $user->user_email,
			'roleLabel'      => $labels[ $access ] ?? ( $office ? 'Admin' : TTC_Est_Roles::LABEL_FIELD ),
			'canViewAll'     => $office,
			'canManageStaff' => TTC_Est_Roles::can_manage_staff(),
			'app'            => $app,
			'nav'            => self::nav(),
		);
		if ( 'report' === $app ) {
			$config['reportPdfUrl'] = add_query_arg( 'ttc_report_pdf', '1', self::app_url( 'report' ) );
			$config['company']      = TTC_Est_Report::company();
		}
		if ( ! $cfg && ! in_array( $app, array( 'users', 'schedule', 'profile' ), true ) ) {
			$config['hrApi']    = esc_url_raw( rest_url( 'ttc/v1/hr/' ) );
			$config['pdfUrl']   = add_query_arg( 'ttc_hr_pdf', '1', TTC_Est_HR::portal_url( $app ) );
			$config['applyUrl'] = TTC_Est_HR::public_url( 'apply' );
			$config['loginUrl'] = TTC_Est_HR::portal_url( $app );
		}
		if ( in_array( $app, array( 'users', 'schedule', 'profile' ), true ) ) {
			$config['loginUrl'] = self::app_url( $app );
		}
		$config_tag = '<script type="application/json" id="ttc-config">'
			. wp_json_encode( $config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES )
			. '</script>';

		$html = str_replace(
			array( '%%ASSET_LOGO%%', '%%ASSET_GUIDE%%', '%%ASSET_ICON%%', '%%ASSET_GFLOGO%%', '%%ASSET_GFICON%%', '%%ASSET_PORTALCSS%%', '<!--TTC_CONFIG-->' ),
			array( esc_url( self::asset_url( 'logo' ) ), esc_url( self::asset_url( 'guide' ) ), esc_url( self::asset_url( 'icon' ) ), esc_url( self::asset_url( 'gflogo' ) ), esc_url( self::asset_url( 'gficon' ) ), esc_url( self::asset_url( 'portalcss' ) ), $config_tag ),
			$html
		);

		$csp = "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; img-src 'self' data: blob:; connect-src 'self'; font-src 'self' data: https://fonts.gstatic.com; frame-ancestors 'self'; base-uri 'self'; form-action 'self'; object-src 'none'";
		header( 'Content-Type: text/html; charset=utf-8' );
		header( 'Content-Security-Policy: ' . $csp, true );
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- Our own static page with escaped values inserted above.
		exit;
	}

	private static function serve_asset( $name ) {
		$files = array(
			'logo'      => array( 'logo.png', 'image/png', true ),
			'gflogo'    => array( 'gf_logo.png', 'image/png', true ),
			'gficon'    => array( 'gf_icon.png', 'image/png', true ),
			'icon'      => array( 'icon.png', 'image/png', true ),
			'guide'     => array( 'guide.jpg', 'image/jpeg', false ),
			'portalcss' => array( 'portal.css', 'text/css; charset=utf-8', true ),
		);
		if ( ! isset( $files[ $name ] ) ) {
			status_header( 404 );
			exit;
		}
		list( $file, $mime, $public ) = $files[ $name ];
		if ( ! $public && ! current_user_can( TTC_Est_Roles::CAP_USE ) ) {
			status_header( 403 );
			exit;
		}
		$path = TTC_EST_DIR . 'app/assets/' . $file;
		if ( ! file_exists( $path ) ) {
			status_header( 404 );
			exit;
		}
		status_header( 200 );
		header( 'Content-Type: ' . $mime );
		header( 'Content-Length: ' . filesize( $path ) );
		header( 'Cache-Control: ' . ( $public ? 'public' : 'private' ) . ', max-age=2592000' );
		readfile( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}

	/** Gives the open estimator a fresh security token (they expire after about a day). */
	private static function serve_nonce() {
		nocache_headers();
		if ( ! is_user_logged_in() || ! current_user_can( TTC_Est_Roles::CAP_USE ) ) {
			wp_send_json( array( 'code' => 'ttc_login' ), 401 );
		}
		$user = wp_get_current_user();
		wp_send_json(
			array(
				'nonce'   => wp_create_nonce( 'wp_rest' ),
				'userKey' => 'u' . $user->ID . '-' . substr( md5( wp_salt( 'auth' ) . get_current_blog_id() ), 0, 6 ),
			)
		);
	}

	/* ---------- Login ---------- */

	private static function client_ip() {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		return $ip ? $ip : 'unknown';
	}

	private static function handle_login() {
		// phpcs:disable WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$nonce    = isset( $_POST['_ttcnonce'] ) ? sanitize_text_field( wp_unslash( $_POST['_ttcnonce'] ) ) : '';
		$login    = isset( $_POST['log'] ) ? sanitize_user( wp_unslash( $_POST['log'] ) ) : '';
		$password = isset( $_POST['pwd'] ) ? (string) wp_unslash( $_POST['pwd'] ) : '';
		$remember = ! empty( $_POST['rememberme'] );
		// phpcs:enable

		if ( ! wp_verify_nonce( $nonce, 'ttc_login' ) ) {
			self::render_login( 'This page was open too long. Sign in again.', $login );
		}
		if ( '' === $login || '' === $password ) {
			self::render_login( 'Enter your username or email and your password.', $login );
		}

		$ip      = self::client_ip();
		$key_ip  = 'ttc_login_ip_' . md5( $ip );
		$key_usr = 'ttc_login_u_' . md5( $ip . '|' . strtolower( $login ) );
		if ( (int) get_transient( $key_usr ) >= self::MAX_TRIES || (int) get_transient( $key_ip ) >= self::MAX_IP ) {
			self::render_login( 'Too many failed attempts. Wait 15 minutes, or use Forgot your password.', $login );
		}

		$user = wp_signon(
			array(
				'user_login'    => $login,
				'user_password' => $password,
				'remember'      => $remember,
			),
			is_ssl()
		);

		if ( is_wp_error( $user ) ) {
			set_transient( $key_usr, (int) get_transient( $key_usr ) + 1, self::LOCK_PERIOD );
			set_transient( $key_ip, (int) get_transient( $key_ip ) + 1, self::LOCK_PERIOD );
			self::render_login( 'Incorrect username or password.', $login );
		}

		delete_transient( $key_usr );
		wp_safe_redirect( self::app_url( self::$current ) );
		exit;
	}

	private static function page_start( $title, $login_shell = false ) {
		nocache_headers();
		header( 'Content-Type: text/html; charset=utf-8' );
		header( "Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; img-src 'self' data:; connect-src 'self'; font-src 'self' data: https://fonts.gstatic.com; frame-ancestors 'self'; base-uri 'self'; form-action 'self'; object-src 'none'", true );
		$body_class = $login_shell ? 'gf-login' : 'gf-login';
		?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><meta name="theme-color" content="#143526">
<title><?php echo esc_html( $title ); ?> | Green Facility</title>
<link rel="apple-touch-icon" href="<?php echo esc_url( self::asset_url( 'gficon' ) ); ?>"><link rel="icon" href="<?php echo esc_url( self::asset_url( 'gficon' ) ); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo esc_url( self::asset_url( 'portalcss' ) ); ?>">
</head><body class="<?php echo esc_attr( $body_class ); ?>"><main class="gf-login-card">
		<?php
	}

	private static function page_end() {
		echo '</main></body></html>';
		exit;
	}

	private static function render_login( $error = '', $login = '' ) {
		status_header( 200 );
		self::page_start( 'Staff sign in', true );
		?>
<img class="brand" src="<?php echo esc_url( self::asset_url( 'gflogo' ) ); ?>" alt="Green Facility">
<h1>Staff sign in</h1>
<p class="sub">Estimator, job reports, applications and onboarding. Authorised staff only.</p>
		<?php if ( $error ) : ?>
<div class="err" role="alert"><?php echo esc_html( $error ); ?></div>
		<?php endif; ?>
<form id="ttc-form" method="post" action="<?php echo esc_url( self::app_url( self::$current ) ); ?>" autocomplete="on">
	<?php wp_nonce_field( 'ttc_login', '_ttcnonce', false ); ?>
	<input type="hidden" name="ttc_login" value="1">
	<label for="ttc-log">Username or email</label>
	<input type="text" id="ttc-log" name="log" value="<?php echo esc_attr( $login ); ?>" autocomplete="username" autocapitalize="off" autocorrect="off" spellcheck="false" required>
	<label for="ttc-pwd">Password</label>
	<input type="password" id="ttc-pwd" name="pwd" autocomplete="current-password" required>
	<label class="remember"><input type="checkbox" name="rememberme" value="1" checked> Keep me signed in on this device</label>
	<button type="submit">Sign in</button>
</form>
<div class="links"><a href="<?php echo esc_url( wp_lostpassword_url( self::app_url( self::$current ) ) ); ?>">Forgot your password?</a></div>
<script>/* Keep a job link (#open= or #pdf=) through sign-in. */if(/^#(open|pdf)=[A-Za-z0-9-]{6,64}$/.test(location.hash)){var f=document.getElementById('ttc-form');f.action=f.action.split('#')[0]+location.hash;}</script>
		<?php
		self::page_end();
	}

	private static function render_message( $title, $text, $logout ) {
		status_header( 403 );
		self::page_start( $title, true );
		echo '<img class="brand" src="' . esc_url( self::asset_url( 'gflogo' ) ) . '" alt="Green Facility">';
		echo '<h1>' . esc_html( $title ) . '</h1><p class="sub">' . esc_html( $text ) . '</p>';
		if ( $logout ) {
			echo '<div class="links"><a href="' . esc_url( self::logout_url() ) . '">Sign out</a></div>';
		}
		self::page_end();
	}
}
