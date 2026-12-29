<?php
/**
 * Staff roles, and keeping estimator staff out of the WordPress dashboard.
 */

defined( 'ABSPATH' ) || exit;

class TTC_Est_Roles {

	const CAP_USE          = 'ttc_use_estimator';
	const CAP_VIEW_ALL     = 'ttc_view_all_assessments';
	const CAP_MANAGE_STAFF = 'ttc_manage_staff';
	const META_DISABLED    = '_ttc_staff_disabled';
	const ROLE_ESTIMATOR   = 'ttc_estimator';
	const ROLE_OFFICE      = 'ttc_office';
	const LABEL_FIELD      = 'Field Staff';

	public static function init() {
		add_action( 'admin_init', array( __CLASS__, 'block_dashboard' ), 1 );
		add_filter( 'show_admin_bar', array( __CLASS__, 'hide_admin_bar' ) );
		add_filter( 'login_redirect', array( __CLASS__, 'login_redirect' ), 20, 3 );
		add_filter( 'authenticate', array( __CLASS__, 'block_disabled_login' ), 30, 3 );
	}

	/** Creates the staff roles and gives administrators full access. Safe to run repeatedly. */
	public static function add_roles() {
		$moved = get_users(
			array(
				'role'   => 'ttc_field_staff',
				'fields' => 'ID',
				'number' => 500,
			)
		);
		foreach ( $moved as $id ) {
			$user = new WP_User( (int) $id );
			$user->set_role( self::ROLE_ESTIMATOR );
		}
		remove_role( 'ttc_field_staff' );
		remove_role( self::ROLE_ESTIMATOR );
		remove_role( self::ROLE_OFFICE );
		add_role(
			self::ROLE_ESTIMATOR,
			self::LABEL_FIELD,
			array(
				'read'        => true,
				self::CAP_USE => true,
			)
		);
		add_role(
			self::ROLE_OFFICE,
			'Green Facility Admin',
			array(
				'read'                 => true,
				self::CAP_USE          => true,
				self::CAP_VIEW_ALL     => true,
				self::CAP_MANAGE_STAFF => true,
			)
		);
		$admin = get_role( 'administrator' );
		if ( $admin ) {
			$admin->add_cap( self::CAP_USE );
			$admin->add_cap( self::CAP_VIEW_ALL );
			$admin->add_cap( self::CAP_MANAGE_STAFF );
		}
	}

	/** Field Staff use the estimator only. Admins can open the rest of the portal. */
	public static function can_open_beyond_estimator( $user = null ) {
		$user = $user ? $user : wp_get_current_user();
		return $user && $user->exists() && user_can( $user, self::CAP_VIEW_ALL );
	}

	/** Portal staff who may create and update Field Staff / Admin logins. */
	public static function can_manage_staff( $user = null ) {
		$user = $user ? $user : wp_get_current_user();
		return $user && $user->exists() && user_can( $user, self::CAP_MANAGE_STAFF );
	}

	public static function is_disabled( $user_id ) {
		return (bool) get_user_meta( (int) $user_id, self::META_DISABLED, true );
	}

	public static function set_disabled( $user_id, $disabled ) {
		$user_id = (int) $user_id;
		if ( $disabled ) {
			update_user_meta( $user_id, self::META_DISABLED, 1 );
		} else {
			delete_user_meta( $user_id, self::META_DISABLED );
		}
	}

	/** Stops disabled staff accounts from signing in. */
	public static function block_disabled_login( $user, $username, $password ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
		if ( $user instanceof WP_User && self::is_disabled( $user->ID ) && user_can( $user, self::CAP_USE ) && ! user_can( $user, 'manage_options' ) ) {
			return new WP_Error( 'ttc_disabled', 'This staff account has been disabled. Ask the office for help.' );
		}
		return $user;
	}

	/** Access level used in the staff users UI: estimator | office | admin. */
	public static function access_key( $user ) {
		if ( ! $user instanceof WP_User ) {
			$user = get_userdata( (int) $user );
		}
		if ( ! $user ) {
			return '';
		}
		if ( user_can( $user, 'manage_options' ) ) {
			return 'admin';
		}
		if ( user_can( $user, self::CAP_VIEW_ALL ) ) {
			return 'office';
		}
		if ( user_can( $user, self::CAP_USE ) ) {
			return 'estimator';
		}
		return '';
	}

	/** WordPress role slug for a staff-access key. */
	public static function role_slug( $access ) {
		return 'office' === $access ? self::ROLE_OFFICE : self::ROLE_ESTIMATOR;
	}

	/** True for staff who should only ever see the estimator (not editors/admins). */
	public static function is_estimator_only( $user = null ) {
		$user = $user ? $user : wp_get_current_user();
		if ( ! $user || ! $user->exists() ) {
			return false;
		}
		return user_can( $user, self::CAP_USE ) && ! user_can( $user, 'edit_posts' );
	}

	public static function block_dashboard() {
		if ( wp_doing_ajax() || ( defined( 'DOING_CRON' ) && DOING_CRON ) ) {
			return;
		}
		if ( self::is_estimator_only() ) {
			wp_safe_redirect( TTC_Est_Portal::app_url() );
			exit;
		}
	}

	public static function hide_admin_bar( $show ) {
		return self::is_estimator_only() ? false : $show;
	}

	public static function login_redirect( $redirect_to, $requested, $user ) {
		if ( $user instanceof WP_User && self::is_estimator_only( $user ) ) {
			return TTC_Est_Portal::app_url();
		}
		return $redirect_to;
	}
}
