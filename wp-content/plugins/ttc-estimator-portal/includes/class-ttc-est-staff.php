<?php
/**
 * Staff user management for the portal: create logins, set passwords, assign access.
 * Field Staff only see their own estimator jobs; office/admin see everyone's.
 */

defined( 'ABSPATH' ) || exit;

class TTC_Est_Staff {

	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
	}

	public static function routes() {
		$auth = array( __CLASS__, 'permission' );
		register_rest_route(
			'ttc/v1',
			'/staff',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( __CLASS__, 'list_staff' ),
					'permission_callback' => $auth,
				),
				array(
					'methods'             => 'POST',
					'callback'            => array( __CLASS__, 'create_staff' ),
					'permission_callback' => $auth,
				),
			)
		);
		$self = array( __CLASS__, 'self_permission' );
		register_rest_route(
			'ttc/v1',
			'/profile',
			array(
				'methods'             => 'GET',
				'callback'            => array( __CLASS__, 'profile' ),
				'permission_callback' => $self,
			)
		);
		register_rest_route(
			'ttc/v1',
			'/profile/password',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'change_password' ),
				'permission_callback' => $self,
			)
		);
		register_rest_route(
			'ttc/v1',
			'/staff/(?P<id>\d+)',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( __CLASS__, 'get_staff' ),
					'permission_callback' => $auth,
				),
				array(
					'methods'             => 'PUT',
					'callback'            => array( __CLASS__, 'update_staff' ),
					'permission_callback' => $auth,
				),
			)
		);
	}

	/** Any signed-in portal user, for their own profile. */
	public static function self_permission() {
		return TTC_Est_API::permission();
	}

	public static function profile() {
		$user   = wp_get_current_user();
		$access = TTC_Est_Roles::access_key( $user );
		$labels = array(
			'estimator' => TTC_Est_Roles::LABEL_FIELD,
			'office'    => 'Admin',
			'admin'     => 'Admin',
		);
		return self::no_cache(
			array(
				'name'     => $user->display_name,
				'username' => $user->user_login,
				'email'    => $user->user_email,
				'role'     => $labels[ $access ] ?? 'Staff',
			)
		);
	}

	public static function change_password( $request ) {
		$body    = $request->get_json_params();
		$current = (string) ( $body['current'] ?? '' );
		$next    = (string) ( $body['password'] ?? '' );
		$confirm = (string) ( $body['confirm'] ?? '' );
		$user    = wp_get_current_user();
		if ( '' === $current || ! wp_check_password( $current, $user->user_pass, $user->ID ) ) {
			return new WP_Error( 'ttc_password', 'Current password is incorrect.', array( 'status' => 403 ) );
		}
		if ( $next !== $confirm ) {
			return new WP_Error( 'ttc_password', 'New password and confirmation do not match.', array( 'status' => 422 ) );
		}
		$password = self::validate_password( $next, true );
		if ( is_wp_error( $password ) ) {
			return $password;
		}
		if ( $current === $password ) {
			return new WP_Error( 'ttc_password', 'Choose a password that is different from the current one.', array( 'status' => 422 ) );
		}
		wp_set_password( $password, $user->ID );
		wp_set_current_user( $user->ID );
		wp_set_auth_cookie( $user->ID, true );
		return self::no_cache(
			array(
				'ok'    => true,
				'nonce' => wp_create_nonce( 'wp_rest' ),
			)
		);
	}

	public static function permission() {
		if ( ! is_user_logged_in() ) {
			return new WP_Error( 'ttc_login', 'Please sign in again.', array( 'status' => 401 ) );
		}
		if ( ! TTC_Est_Roles::can_manage_staff() ) {
			return new WP_Error( 'ttc_forbidden', 'Only Admins can manage staff logins.', array( 'status' => 403 ) );
		}
		return true;
	}

	private static function no_cache( $response ) {
		$response = rest_ensure_response( $response );
		$response->header( 'Cache-Control', 'no-store, private' );
		return $response;
	}

	/** Users this UI can manage: portal staff, not WordPress site admins. */
	private static function is_manageable( $user ) {
		if ( ! $user instanceof WP_User ) {
			return false;
		}
		if ( user_can( $user, 'manage_options' ) ) {
			return false;
		}
		$access = TTC_Est_Roles::access_key( $user );
		return in_array( $access, array( 'estimator', 'office' ), true ) || TTC_Est_Roles::is_disabled( $user->ID );
	}

	private static function summary( $user ) {
		$access = TTC_Est_Roles::access_key( $user );
		if ( ! $access && TTC_Est_Roles::is_disabled( $user->ID ) ) {
			$access = 'estimator';
		}
		$labels = array(
			'estimator' => TTC_Est_Roles::LABEL_FIELD,
			'office'    => 'Admin',
			'admin'     => 'Admin',
		);
		return array(
			'id'          => (int) $user->ID,
			'username'    => $user->user_login,
			'email'       => $user->user_email,
			'name'        => $user->display_name,
			'access'      => $access,
			'accessLabel' => $labels[ $access ] ?? $access,
			'disabled'    => TTC_Est_Roles::is_disabled( $user->ID ),
			'ownDataOnly' => 'office' !== $access && 'admin' !== $access,
			'jobs'        => self::count_jobs( $user->ID ),
		);
	}

	private static function count_jobs( $user_id ) {
		$n = 0;
		foreach ( TTC_Est_Apps::post_types() as $type ) {
			$q = new WP_Query(
				array(
					'post_type'              => $type,
					'post_status'            => array( 'private', 'publish' ),
					'author'                 => (int) $user_id,
					'posts_per_page'         => 1,
					'fields'                 => 'ids',
					'no_found_rows'          => false,
					'update_post_meta_cache' => false,
					'update_post_term_cache' => false,
				)
			);
			$n += (int) $q->found_posts;
		}
		return $n;
	}

	public static function list_staff() {
		$users = get_users(
			array(
				'orderby'  => 'display_name',
				'order'    => 'ASC',
				'number'   => 500,
				'role__in' => array( TTC_Est_Roles::ROLE_ESTIMATOR, TTC_Est_Roles::ROLE_OFFICE ),
			)
		);
		// Also include disabled accounts that lost their role mapping edge-case via meta.
		$disabled_ids = get_users(
			array(
				'meta_key'   => TTC_Est_Roles::META_DISABLED,
				'meta_value' => '1',
				'fields'     => 'ID',
				'number'     => 200,
			)
		);
		$by_id = array();
		foreach ( $users as $u ) {
			$by_id[ $u->ID ] = $u;
		}
		foreach ( $disabled_ids as $id ) {
			if ( isset( $by_id[ $id ] ) ) {
				continue;
			}
			$u = get_userdata( (int) $id );
			if ( $u && self::is_manageable( $u ) ) {
				$by_id[ $u->ID ] = $u;
			}
		}
		$out = array();
		foreach ( $by_id as $u ) {
			if ( self::is_manageable( $u ) || TTC_Est_Roles::access_key( $u ) ) {
				if ( user_can( $u, 'manage_options' ) ) {
					continue;
				}
				$out[] = self::summary( $u );
			}
		}
		usort(
			$out,
			static function ( $a, $b ) {
				return strcasecmp( $a['name'], $b['name'] );
			}
		);
		return self::no_cache( $out );
	}

	public static function get_staff( $request ) {
		$user = get_userdata( (int) $request['id'] );
		if ( ! $user || ! self::is_manageable( $user ) ) {
			return new WP_Error( 'ttc_not_found', 'That staff login was not found.', array( 'status' => 404 ) );
		}
		return self::no_cache( self::summary( $user ) );
	}

	private static function validate_password( $password, $required ) {
		$password = (string) $password;
		if ( '' === $password ) {
			return $required ? new WP_Error( 'ttc_password', 'Enter a password.', array( 'status' => 422 ) ) : '';
		}
		if ( strlen( $password ) < 8 ) {
			return new WP_Error( 'ttc_password', 'Use at least 8 characters for the password.', array( 'status' => 422 ) );
		}
		return $password;
	}

	private static function validate_access( $access ) {
		$access = sanitize_key( (string) $access );
		if ( ! in_array( $access, array( 'estimator', 'office' ), true ) ) {
			return new WP_Error( 'ttc_access', 'Choose Field Staff or Admin access.', array( 'status' => 422 ) );
		}
		return $access;
	}

	private static function apply_access( $user_id, $access ) {
		$user = new WP_User( $user_id );
		$user->set_role( TTC_Est_Roles::role_slug( $access ) );
	}

	public static function create_staff( $request ) {
		$body = $request->get_json_params();
		if ( ! is_array( $body ) ) {
			return new WP_Error( 'ttc_bad_request', 'Nothing was sent.', array( 'status' => 400 ) );
		}
		$username = sanitize_user( (string) ( $body['username'] ?? '' ), true );
		$email    = sanitize_email( (string) ( $body['email'] ?? '' ) );
		$name     = sanitize_text_field( (string) ( $body['name'] ?? '' ) );
		$access   = self::validate_access( $body['access'] ?? 'estimator' );
		$password = self::validate_password( $body['password'] ?? '', true );
		if ( is_wp_error( $access ) ) {
			return $access;
		}
		if ( is_wp_error( $password ) ) {
			return $password;
		}
		if ( '' === $username || strlen( $username ) < 3 ) {
			return new WP_Error( 'ttc_username', 'Enter a username (at least 3 characters).', array( 'status' => 422 ) );
		}
		if ( ! is_email( $email ) ) {
			return new WP_Error( 'ttc_email', 'Enter a valid email address.', array( 'status' => 422 ) );
		}
		if ( username_exists( $username ) ) {
			return new WP_Error( 'ttc_username', 'That username is already in use.', array( 'status' => 422 ) );
		}
		if ( email_exists( $email ) ) {
			return new WP_Error( 'ttc_email', 'That email is already in use.', array( 'status' => 422 ) );
		}
		if ( '' === $name ) {
			$name = $username;
		}

		$user_id = wp_insert_user(
			array(
				'user_login'   => $username,
				'user_email'   => $email,
				'user_pass'    => $password,
				'display_name' => $name,
				'nickname'     => $name,
				'role'         => TTC_Est_Roles::role_slug( $access ),
			)
		);
		if ( is_wp_error( $user_id ) ) {
			return new WP_Error( 'ttc_create', $user_id->get_error_message(), array( 'status' => 400 ) );
		}
		TTC_Est_Roles::set_disabled( $user_id, false );
		self::apply_access( $user_id, $access );
		$user = get_userdata( $user_id );
		return self::no_cache( self::summary( $user ) );
	}

	public static function update_staff( $request ) {
		$user = get_userdata( (int) $request['id'] );
		if ( ! $user || ! self::is_manageable( $user ) ) {
			return new WP_Error( 'ttc_not_found', 'That staff login was not found.', array( 'status' => 404 ) );
		}
		if ( (int) $user->ID === (int) get_current_user_id() ) {
			// Allow password/name/email changes for self, but not disabling or demoting self.
		}
		$body = $request->get_json_params();
		if ( ! is_array( $body ) ) {
			return new WP_Error( 'ttc_bad_request', 'Nothing was sent.', array( 'status' => 400 ) );
		}

		$update = array( 'ID' => $user->ID );
		if ( array_key_exists( 'name', $body ) ) {
			$name = sanitize_text_field( (string) $body['name'] );
			if ( '' === $name ) {
				return new WP_Error( 'ttc_name', 'Enter a display name.', array( 'status' => 422 ) );
			}
			$update['display_name'] = $name;
			$update['nickname']     = $name;
		}
		if ( array_key_exists( 'email', $body ) ) {
			$email = sanitize_email( (string) $body['email'] );
			if ( ! is_email( $email ) ) {
				return new WP_Error( 'ttc_email', 'Enter a valid email address.', array( 'status' => 422 ) );
			}
			$other = email_exists( $email );
			if ( $other && (int) $other !== (int) $user->ID ) {
				return new WP_Error( 'ttc_email', 'That email is already in use.', array( 'status' => 422 ) );
			}
			$update['user_email'] = $email;
		}
		if ( ! empty( $body['password'] ) ) {
			$password = self::validate_password( $body['password'], false );
			if ( is_wp_error( $password ) ) {
				return $password;
			}
			if ( '' !== $password ) {
				$update['user_pass'] = $password;
			}
		}
		$result = wp_update_user( $update );
		if ( is_wp_error( $result ) ) {
			return new WP_Error( 'ttc_update', $result->get_error_message(), array( 'status' => 400 ) );
		}

		if ( array_key_exists( 'access', $body ) ) {
			if ( (int) $user->ID === (int) get_current_user_id() ) {
				return new WP_Error( 'ttc_self', 'You cannot change your own access level here.', array( 'status' => 422 ) );
			}
			$access = self::validate_access( $body['access'] );
			if ( is_wp_error( $access ) ) {
				return $access;
			}
			self::apply_access( $user->ID, $access );
		}

		if ( array_key_exists( 'disabled', $body ) ) {
			if ( (int) $user->ID === (int) get_current_user_id() ) {
				return new WP_Error( 'ttc_self', 'You cannot disable your own login.', array( 'status' => 422 ) );
			}
			TTC_Est_Roles::set_disabled( $user->ID, ! empty( $body['disabled'] ) );
		}

		$user = get_userdata( $user->ID );
		return self::no_cache( self::summary( $user ) );
	}
}
