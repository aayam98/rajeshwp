<?php
/**
 * Google Calendar meeting scheduler for the Green Facility staff portal.
 * Supports direct Google Calendar API (OAuth 2.0) with automatic Google Meet links
 * and calendar invitations, plus a zero-setup Google Calendar pre-filled link fallback.
 */

defined( 'ABSPATH' ) || exit;

class TTC_Est_Schedule {

	const OPT_SETTINGS = 'ttc_est_gcal_settings';
	const OPT_EVENTS   = 'ttc_est_schedule_events';
	const SCOPE        = 'https://www.googleapis.com/auth/calendar.events https://www.googleapis.com/auth/userinfo.email';

	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
	}

	public static function routes() {
		$auth  = array( 'TTC_Est_API', 'permission' );
		$admin = array( 'TTC_Est_API', 'admin_permission' );

		register_rest_route(
			TTC_Est_API::NS,
			'/schedule',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( __CLASS__, 'get_overview' ),
				'permission_callback' => $auth,
			)
		);
		register_rest_route(
			TTC_Est_API::NS,
			'/schedule/agenda',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( __CLASS__, 'agenda' ),
				'permission_callback' => $auth,
			)
		);
		register_rest_route(
			TTC_Est_API::NS,
			'/schedule/events',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( __CLASS__, 'create_event' ),
				'permission_callback' => $auth,
			)
		);
		register_rest_route(
			TTC_Est_API::NS,
			'/schedule/settings',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( __CLASS__, 'save_settings' ),
				'permission_callback' => $admin,
			)
		);
		register_rest_route(
			TTC_Est_API::NS,
			'/schedule/disconnect',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( __CLASS__, 'disconnect' ),
				'permission_callback' => $admin,
			)
		);
	}

	public static function settings() {
		$s = get_option( self::OPT_SETTINGS, array() );
		return wp_parse_args(
			is_array( $s ) ? $s : array(),
			array(
				'client_id'       => '',
				'client_secret'   => '',
				'calendar_id'     => 'primary',
				'access_token'    => '',
				'refresh_token'   => '',
				'expires_at'      => 0,
				'connected_email' => '',
			)
		);
	}

	public static function redirect_uri() {
		return add_query_arg( 'ttc_gcal_cb', '1', TTC_Est_Portal::app_url( 'schedule' ) );
	}

	public static function is_connected( $s = null ) {
		if ( null === $s ) {
			$s = self::settings();
		}
		return '' !== $s['client_id'] && '' !== $s['client_secret'] && '' !== $s['refresh_token'];
	}

	public static function auth_url( $s = null ) {
		if ( null === $s ) {
			$s = self::settings();
		}
		if ( '' === $s['client_id'] || '' === $s['client_secret'] ) {
			return '';
		}
		$state = wp_create_nonce( 'ttc_gcal_oauth' );
		return add_query_arg(
			array(
				'client_id'     => $s['client_id'],
				'redirect_uri'  => self::redirect_uri(),
				'response_type' => 'code',
				'scope'         => self::SCOPE,
				'access_type'   => 'offline',
				'prompt'        => 'consent',
				'state'         => $state,
			),
			'https://accounts.google.com/o/oauth2/v2/auth'
		);
	}

	/** Handles the OAuth 2.0 callback on /estimator/schedule/?ttc_gcal_cb=1 */
	public static function handle_oauth_callback() {
		if ( ! is_user_logged_in() || ! TTC_Est_Roles::can_manage_staff() ) {
			wp_safe_redirect( TTC_Est_Portal::app_url() );
			exit;
		}
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		$code  = isset( $_GET['code'] ) ? sanitize_text_field( wp_unslash( $_GET['code'] ) ) : '';
		$state = isset( $_GET['state'] ) ? sanitize_text_field( wp_unslash( $_GET['state'] ) ) : '';
		$err   = isset( $_GET['error'] ) ? sanitize_text_field( wp_unslash( $_GET['error'] ) ) : '';
		// phpcs:enable

		$base = TTC_Est_Portal::app_url( 'schedule' );
		if ( '' !== $err || '' === $code || ! wp_verify_nonce( $state, 'ttc_gcal_oauth' ) ) {
			wp_safe_redirect( add_query_arg( 'gcal', 'error', $base ) );
			exit;
		}

		$s   = self::settings();
		$res = wp_remote_post(
			'https://oauth2.googleapis.com/token',
			array(
				'timeout' => 20,
				'body'    => array(
					'code'          => $code,
					'client_id'     => $s['client_id'],
					'client_secret' => $s['client_secret'],
					'redirect_uri'  => self::redirect_uri(),
					'grant_type'    => 'authorization_code',
				),
			)
		);
		if ( is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ) {
			wp_safe_redirect( add_query_arg( 'gcal', 'error', $base ) );
			exit;
		}
		$data = json_decode( wp_remote_retrieve_body( $res ), true );
		if ( empty( $data['access_token'] ) ) {
			wp_safe_redirect( add_query_arg( 'gcal', 'error', $base ) );
			exit;
		}

		$s['access_token'] = (string) $data['access_token'];
		if ( ! empty( $data['refresh_token'] ) ) {
			$s['refresh_token'] = (string) $data['refresh_token'];
		}
		$s['expires_at'] = time() + max( 60, (int) ( $data['expires_in'] ?? 3500 ) - 60 );

		// Fetch connected Google account email for display.
		$me = wp_remote_get(
			'https://www.googleapis.com/oauth2/v2/userinfo',
			array(
				'timeout' => 15,
				'headers' => array( 'Authorization' => 'Bearer ' . $s['access_token'] ),
			)
		);
		if ( ! is_wp_error( $me ) && 200 === wp_remote_retrieve_response_code( $me ) ) {
			$info = json_decode( wp_remote_retrieve_body( $me ), true );
			if ( ! empty( $info['email'] ) ) {
				$s['connected_email'] = sanitize_email( (string) $info['email'] );
			}
		}

		update_option( self::OPT_SETTINGS, $s, false );
		wp_safe_redirect( add_query_arg( 'gcal', 'connected', $base ) );
		exit;
	}

	private static function access_token() {
		$s = self::settings();
		if ( ! self::is_connected( $s ) ) {
			return new WP_Error( 'ttc_gcal_disconnected', 'Google Calendar is not connected yet.', array( 'status' => 400 ) );
		}
		if ( '' !== $s['access_token'] && time() < (int) $s['expires_at'] ) {
			return $s['access_token'];
		}
		$res = wp_remote_post(
			'https://oauth2.googleapis.com/token',
			array(
				'timeout' => 20,
				'body'    => array(
					'client_id'     => $s['client_id'],
					'client_secret' => $s['client_secret'],
					'refresh_token' => $s['refresh_token'],
					'grant_type'    => 'refresh_token',
				),
			)
		);
		if ( is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ) {
			return new WP_Error( 'ttc_gcal_token', 'Could not refresh the Google Calendar connection. Ask an Admin to reconnect.', array( 'status' => 502 ) );
		}
		$data = json_decode( wp_remote_retrieve_body( $res ), true );
		if ( empty( $data['access_token'] ) ) {
			return new WP_Error( 'ttc_gcal_token', 'Google did not return an access token. Ask an Admin to reconnect.', array( 'status' => 502 ) );
		}
		$s['access_token'] = (string) $data['access_token'];
		$s['expires_at']   = time() + max( 60, (int) ( $data['expires_in'] ?? 3500 ) - 60 );
		update_option( self::OPT_SETTINGS, $s, false );
		return $s['access_token'];
	}

	private static function staff_list() {
		$users = get_users(
			array(
				'role__in' => array( 'administrator', TTC_Est_Roles::ROLE_OFFICE, TTC_Est_Roles::ROLE_ESTIMATOR ),
				'orderby'  => 'display_name',
				'order'    => 'ASC',
			)
		);
		$out   = array();
		foreach ( $users as $u ) {
			if ( TTC_Est_Roles::is_disabled( $u->ID ) && ! user_can( $u, 'manage_options' ) ) {
				continue;
			}
			if ( ! $u->user_email || ! is_email( $u->user_email ) ) {
				continue;
			}
			$out[] = array(
				'id'    => (int) $u->ID,
				'name'  => $u->display_name,
				'email' => $u->user_email,
			);
		}
		return $out;
	}

	private static function saved_events() {
		$list = get_option( self::OPT_EVENTS, array() );
		if ( ! is_array( $list ) ) {
			return array();
		}
		// Keep the 60 most recent events, newest start first.
		usort(
			$list,
			function ( $a, $b ) {
				return strcmp( (string) ( $b['start'] ?? '' ), (string) ( $a['start'] ?? '' ) );
			}
		);
		return array_slice( $list, 0, 60 );
	}

	public static function get_overview() {
		$s = self::settings();
		return rest_ensure_response(
			array(
				'connected'      => self::is_connected( $s ),
				'connectedEmail' => $s['connected_email'],
				'calendarId'     => $s['calendar_id'] ? $s['calendar_id'] : 'primary',
				'hasClient'      => '' !== $s['client_id'] && '' !== $s['client_secret'],
				'clientId'       => TTC_Est_Roles::can_manage_staff() ? $s['client_id'] : '',
				'redirectUri'    => self::redirect_uri(),
				'authUrl'        => TTC_Est_Roles::can_manage_staff() ? self::auth_url( $s ) : '',
				'timezone'       => wp_timezone_string(),
				'staff'          => self::staff_list(),
			)
		);
	}

	public static function save_settings( $request ) {
		$body = $request->get_json_params();
		$s    = self::settings();

		$client_id = sanitize_text_field( trim( (string) ( $body['clientId'] ?? '' ) ) );
		$secret    = sanitize_text_field( trim( (string) ( $body['clientSecret'] ?? '' ) ) );
		$cal_id    = sanitize_text_field( trim( (string) ( $body['calendarId'] ?? 'primary' ) ) );

		$s['client_id']   = $client_id;
		$s['calendar_id'] = '' !== $cal_id ? $cal_id : 'primary';
		if ( '' !== $secret ) {
			$s['client_secret'] = $secret;
		}
		update_option( self::OPT_SETTINGS, $s, false );

		return rest_ensure_response(
			array(
				'saved'       => true,
				'connected'   => self::is_connected( $s ),
				'authUrl'     => self::auth_url( $s ),
				'redirectUri' => self::redirect_uri(),
			)
		);
	}

	public static function disconnect() {
		$s                    = self::settings();
		$s['access_token']    = '';
		$s['refresh_token']   = '';
		$s['expires_at']      = 0;
		$s['connected_email'] = '';
		update_option( self::OPT_SETTINGS, $s, false );
		return rest_ensure_response( array( 'connected' => false ) );
	}

	/** Meetings on the company calendar that belong to the signed-in person. */
	public static function agenda( $request ) {
		$start = sanitize_text_field( (string) $request->get_param( 'start' ) );
		$end   = sanitize_text_field( (string) $request->get_param( 'end' ) );
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $start ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $end ) ) {
			return new WP_Error( 'ttc_bad_date', 'Choose a valid month.', array( 'status' => 400 ) );
		}
		$user   = wp_get_current_user();
		$source = 'local';
		$warn   = '';
		$list   = array();
		if ( self::is_connected() ) {
			$google = self::google_events( $start, $end );
			if ( is_wp_error( $google ) ) {
				$warn = $google->get_error_message();
			} else {
				$list   = $google;
				$source = 'google';
			}
		}
		if ( 'google' !== $source ) {
			$list = self::local_events( $start, $end );
		}
		$mine = array();
		foreach ( $list as $event ) {
			if ( self::event_for_user( $event, $user ) ) {
				$mine[] = $event;
			}
		}
		return rest_ensure_response(
			array(
				'connected' => self::is_connected(),
				'source'    => $source,
				'warning'   => $warn,
				'events'    => $mine,
			)
		);
	}

	private static function google_events( $start, $end ) {
		$token = self::access_token();
		if ( is_wp_error( $token ) ) {
			return $token;
		}
		$s   = self::settings();
		$tz  = wp_timezone();
		try {
			$from = new DateTimeImmutable( $start . ' 00:00:00', $tz );
			$to   = new DateTimeImmutable( $end . ' 00:00:00', $tz );
		} catch ( Exception $e ) {
			return new WP_Error( 'ttc_bad_date', 'Could not read that month.', array( 'status' => 400 ) );
		}
		$cal_id = rawurlencode( $s['calendar_id'] ? $s['calendar_id'] : 'primary' );
		$url    = 'https://www.googleapis.com/calendar/v3/calendars/' . $cal_id . '/events?' . http_build_query(
			array(
				'timeMin'      => $from->format( DateTimeInterface::ATOM ),
				'timeMax'      => $to->format( DateTimeInterface::ATOM ),
				'singleEvents' => 'true',
				'orderBy'      => 'startTime',
				'maxResults'   => '250',
			),
			'',
			'&',
			PHP_QUERY_RFC3986
		);
		$res = wp_remote_get(
			$url,
			array(
				'timeout' => 25,
				'headers' => array( 'Authorization' => 'Bearer ' . $token ),
			)
		);
		if ( is_wp_error( $res ) ) {
			return new WP_Error( 'ttc_gcal_net', 'Could not reach Google Calendar.', array( 'status' => 502 ) );
		}
		$code = wp_remote_retrieve_response_code( $res );
		$data = json_decode( wp_remote_retrieve_body( $res ), true );
		if ( $code < 200 || $code >= 300 || ! is_array( $data ) ) {
			$msg = isset( $data['error']['message'] ) ? (string) $data['error']['message'] : 'Google Calendar could not be read.';
			return new WP_Error( 'ttc_gcal_api', $msg, array( 'status' => 502 ) );
		}
		$out = array();
		foreach ( (array) ( $data['items'] ?? array() ) as $item ) {
			if ( ! is_array( $item ) || ( $item['status'] ?? '' ) === 'cancelled' ) {
				continue;
			}
			$private   = isset( $item['extendedProperties']['private'] ) && is_array( $item['extendedProperties']['private'] ) ? $item['extendedProperties']['private'] : array();
			$attendees = array();
			foreach ( (array) ( $item['attendees'] ?? array() ) as $person ) {
				if ( is_array( $person ) && ! empty( $person['email'] ) ) {
					$attendees[] = sanitize_email( (string) $person['email'] );
				}
			}
			$meet = '';
			if ( ! empty( $item['hangoutLink'] ) ) {
				$meet = (string) $item['hangoutLink'];
			}
			$out[] = array(
				'id'           => (string) ( $item['id'] ?? '' ),
				'title'        => (string) ( $item['summary'] ?? 'Meeting' ),
				'start'        => (string) ( $item['start']['dateTime'] ?? ( $item['start']['date'] ?? '' ) ),
				'end'          => (string) ( $item['end']['dateTime'] ?? ( $item['end']['date'] ?? '' ) ),
				'location'     => (string) ( $item['location'] ?? '' ),
				'meetUrl'      => $meet,
				'htmlLink'     => (string) ( $item['htmlLink'] ?? '' ),
				'attendees'    => $attendees,
				'creatorId'    => (string) ( $private['ttcUserId'] ?? '' ),
				'creatorEmail' => (string) ( $private['ttcEmail'] ?? '' ),
				'createdBy'    => '',
			);
		}
		return $out;
	}

	private static function local_events( $start, $end ) {
		$out = array();
		foreach ( self::saved_events() as $event ) {
			if ( ! is_array( $event ) ) {
				continue;
			}
			$when = substr( (string) ( $event['start'] ?? '' ), 0, 10 );
			if ( $when < $start || $when >= $end ) {
				continue;
			}
			$out[] = $event;
		}
		return $out;
	}

	private static function event_for_user( $event, $user ) {
		if ( ! $user || ! $user->exists() ) {
			return false;
		}
		$email = strtolower( (string) $user->user_email );
		$id    = (string) $user->ID;
		$name  = strtolower( trim( (string) $user->display_name ) );
		foreach ( (array) ( $event['attendees'] ?? array() ) as $addr ) {
			$addr = is_array( $addr ) ? (string) ( $addr['email'] ?? '' ) : (string) $addr;
			if ( $email && strtolower( $addr ) === $email ) {
				return true;
			}
		}
		if ( $id && (string) ( $event['creatorId'] ?? '' ) === $id ) {
			return true;
		}
		if ( $email && strtolower( (string) ( $event['creatorEmail'] ?? '' ) ) === $email ) {
			return true;
		}
		$by = strtolower( trim( (string) ( $event['createdBy'] ?? '' ) ) );
		return '' !== $name && $by === $name;
	}

	public static function create_event( $request ) {
		$body     = $request->get_json_params();
		$title    = TTC_Est_Store::clip( sanitize_text_field( trim( (string) ( $body['title'] ?? '' ) ) ), 200 );
		$date     = sanitize_text_field( trim( (string) ( $body['date'] ?? '' ) ) );
		$time     = sanitize_text_field( trim( (string) ( $body['time'] ?? '' ) ) );
		$duration = max( 15, min( 480, (int) ( $body['duration'] ?? 60 ) ) );
		$location = TTC_Est_Store::clip( sanitize_text_field( trim( (string) ( $body['location'] ?? '' ) ) ), 300 );
		$notes    = TTC_Est_Store::clip( sanitize_textarea_field( trim( (string) ( $body['notes'] ?? '' ) ) ), 4000 );
		$add_meet = ! empty( $body['addMeet'] );

		if ( '' === $title ) {
			return new WP_Error( 'ttc_bad_title', 'Enter a meeting title.', array( 'status' => 400 ) );
		}
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) || ! preg_match( '/^\d{2}:\d{2}$/', $time ) ) {
			return new WP_Error( 'ttc_bad_date', 'Choose a valid date and start time.', array( 'status' => 400 ) );
		}

		$raw_attendees = is_array( $body['attendees'] ?? null ) ? $body['attendees'] : array();
		$attendees     = array();
		foreach ( array_slice( $raw_attendees, 0, 30 ) as $addr ) {
			$addr = sanitize_email( trim( (string) $addr ) );
			if ( $addr && is_email( $addr ) ) {
				$attendees[] = $addr;
			}
		}
		$attendees = array_values( array_unique( $attendees ) );

		$tz = wp_timezone();
		try {
			$start_dt = new DateTimeImmutable( $date . ' ' . $time . ':00', $tz );
		} catch ( Exception $e ) {
			return new WP_Error( 'ttc_bad_date', 'Could not parse the selected date and time.', array( 'status' => 400 ) );
		}
		$end_dt = $start_dt->modify( '+' . $duration . ' minutes' );

		$user    = wp_get_current_user();
		$creator = $user ? $user->display_name : '';

		// Pre-filled Google Calendar URL (used when API is not connected, and also as fallback).
		$utc_start    = $start_dt->setTimezone( new DateTimeZone( 'UTC' ) )->format( 'Ymd\THis\Z' );
		$utc_end      = $end_dt->setTimezone( new DateTimeZone( 'UTC' ) )->format( 'Ymd\THis\Z' );
		$template_url = add_query_arg(
			array_filter(
				array(
					'action'   => 'TEMPLATE',
					'text'     => $title,
					'dates'    => $utc_start . '/' . $utc_end,
					'details'  => $notes,
					'location' => $location,
					'add'      => implode( ',', $attendees ),
				)
			),
			'https://calendar.google.com/calendar/render'
		);

		$s = self::settings();
		if ( ! self::is_connected( $s ) ) {
			$record = array(
				'id'          => wp_generate_uuid4(),
				'title'       => $title,
				'start'       => $start_dt->format( DateTimeInterface::ATOM ),
				'end'         => $end_dt->format( DateTimeInterface::ATOM ),
				'location'    => $location,
				'notes'       => $notes,
				'attendees'    => $attendees,
				'createdBy'    => $creator,
				'creatorId'    => $user ? (string) $user->ID : '',
				'creatorEmail' => $user ? (string) $user->user_email : '',
				'meetUrl'      => '',
				'htmlLink'    => $template_url,
				'mode'        => 'link',
			);
			$events = self::saved_events();
			array_unshift( $events, $record );
			update_option( self::OPT_EVENTS, array_slice( $events, 0, 60 ), false );

			return rest_ensure_response(
				array(
					'mode'        => 'link',
					'calendarUrl' => $template_url,
					'event'       => $record,
				)
			);
		}

		$token = self::access_token();
		if ( is_wp_error( $token ) ) {
			return $token;
		}

		$payload = array(
			'summary'     => $title,
			'description' => $notes,
			'location'    => $location,
			'start'       => array(
				'dateTime' => $start_dt->format( DateTimeInterface::ATOM ),
				'timeZone' => $tz->getName(),
			),
			'end'         => array(
				'dateTime' => $end_dt->format( DateTimeInterface::ATOM ),
				'timeZone' => $tz->getName(),
			),
		);
		if ( $attendees ) {
			$payload['attendees'] = array_map(
				function ( $email ) {
					return array( 'email' => $email );
				},
				$attendees
			);
		}
		if ( $user && $user->exists() ) {
			$payload['extendedProperties'] = array(
				'private' => array(
					'ttcUserId' => (string) $user->ID,
					'ttcEmail'  => (string) $user->user_email,
				),
			);
		}
		if ( $add_meet ) {
			$payload['conferenceData'] = array(
				'createRequest' => array(
					'requestId'             => wp_generate_uuid4(),
					'conferenceSolutionKey' => array( 'type' => 'hangoutsMeet' ),
				),
			);
		}

		$cal_id   = rawurlencode( $s['calendar_id'] ? $s['calendar_id'] : 'primary' );
		$endpoint = 'https://www.googleapis.com/calendar/v3/calendars/' . $cal_id . '/events?sendUpdates=all' . ( $add_meet ? '&conferenceDataVersion=1' : '' );

		$res = wp_remote_post(
			$endpoint,
			array(
				'timeout' => 25,
				'headers' => array(
					'Authorization' => 'Bearer ' . $token,
					'Content-Type'  => 'application/json',
				),
				'body'    => wp_json_encode( $payload ),
			)
		);

		if ( is_wp_error( $res ) ) {
			return new WP_Error( 'ttc_gcal_net', 'Could not reach Google Calendar: ' . $res->get_error_message(), array( 'status' => 502 ) );
		}
		$code = wp_remote_retrieve_response_code( $res );
		$data = json_decode( wp_remote_retrieve_body( $res ), true );
		if ( $code < 200 || $code >= 300 || empty( $data['id'] ) ) {
			$msg = isset( $data['error']['message'] ) ? (string) $data['error']['message'] : 'Google Calendar rejected the event.';
			return new WP_Error( 'ttc_gcal_api', $msg, array( 'status' => 502 ) );
		}

		$meet_url = '';
		if ( ! empty( $data['hangoutLink'] ) ) {
			$meet_url = (string) $data['hangoutLink'];
		} elseif ( ! empty( $data['conferenceData']['entryPoints'] ) && is_array( $data['conferenceData']['entryPoints'] ) ) {
			foreach ( $data['conferenceData']['entryPoints'] as $ep ) {
				if ( 'video' === ( $ep['entryPointType'] ?? '' ) && ! empty( $ep['uri'] ) ) {
					$meet_url = (string) $ep['uri'];
					break;
				}
			}
		}

		$record = array(
			'id'        => (string) $data['id'],
			'title'     => $title,
			'start'     => $start_dt->format( DateTimeInterface::ATOM ),
			'end'       => $end_dt->format( DateTimeInterface::ATOM ),
			'location'  => $location,
			'notes'     => $notes,
			'attendees'    => $attendees,
			'createdBy'    => $creator,
			'creatorId'    => $user ? (string) $user->ID : '',
			'creatorEmail' => $user ? (string) $user->user_email : '',
			'meetUrl'      => $meet_url,
			'htmlLink'  => (string) ( $data['htmlLink'] ?? $template_url ),
			'mode'      => 'api',
		);

		$events = self::saved_events();
		array_unshift( $events, $record );
		update_option( self::OPT_EVENTS, array_slice( $events, 0, 60 ), false );

		return rest_ensure_response(
			array(
				'mode'  => 'api',
				'event' => $record,
			)
		);
	}
}
