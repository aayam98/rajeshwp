<?php
/**
 * Sync API used by the estimator and job report pages (WordPress REST API, logged-in staff only).
 * Reports use the same routes under ttc/v1/reports, plus POST ttc/v1/reports/{id}/send.
 *
 *  GET    ttc/v1/assessments                       list (own jobs; office sees all)
 *  GET    ttc/v1/assessments/{id}                  one job's data
 *  PUT    ttc/v1/assessments/{id}                  save a job (409 if changed elsewhere)
 *  DELETE ttc/v1/assessments/{id}                  move a job to the trash
 *  POST   ttc/v1/assessments/{id}/photos           upload one photo
 *  GET    ttc/v1/assessments/{id}/photos/{hash}    download one photo
 */

defined( 'ABSPATH' ) || exit;

class TTC_Est_API {

	const NS = 'ttc/v1';

	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
	}

	public static function routes() {
		$id   = '(?P<id>[A-Za-z0-9-]{6,64})';
		$auth = array( __CLASS__, 'permission' );
		foreach ( TTC_Est_Apps::all() as $app => $cfg ) {
			$base = '/' . $cfg['endpoint'];
			$wrap = function ( $method ) use ( $app ) {
				return function ( $request ) use ( $method, $app ) {
					$request->set_param( '_ttc_app', $app );
					return call_user_func( array( __CLASS__, $method ), $request );
				};
			};
			register_rest_route(
				self::NS,
				$base,
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => $wrap( 'list_items' ),
					'permission_callback' => $auth,
				)
			);
			register_rest_route(
				self::NS,
				$base . '/' . $id,
				array(
					array(
						'methods'             => WP_REST_Server::READABLE,
						'callback'            => $wrap( 'get_item' ),
						'permission_callback' => $auth,
					),
					array(
						'methods'             => 'PUT',
						'callback'            => $wrap( 'put_item' ),
						'permission_callback' => $auth,
					),
					array(
						'methods'             => WP_REST_Server::DELETABLE,
						'callback'            => $wrap( 'delete_item' ),
						'permission_callback' => $auth,
					),
				)
			);
			register_rest_route(
				self::NS,
				$base . '/' . $id . '/photos',
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => $wrap( 'post_photo' ),
					'permission_callback' => $auth,
				)
			);
			register_rest_route(
				self::NS,
				$base . '/' . $id . '/photos/(?P<hash>[a-f0-9]{64})',
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => $wrap( 'get_photo' ),
					'permission_callback' => $auth,
				)
			);
			register_rest_route(
				self::NS,
				$base . '/' . $id . '/number',
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => $wrap( 'set_number' ),
					'permission_callback' => $auth,
				)
			);
			if ( 'report' === $app ) {
				register_rest_route(
					self::NS,
					$base . '/' . $id . '/send',
					array(
						'methods'             => WP_REST_Server::CREATABLE,
						'callback'            => $wrap( 'send_item' ),
						'permission_callback' => $auth,
					)
				);
			}
		}
	}

	public static function admin_permission() {
		$ok = self::permission();
		if ( is_wp_error( $ok ) ) {
			return $ok;
		}
		if ( ! TTC_Est_Roles::can_manage_staff() ) {
			return new WP_Error( 'ttc_forbidden', 'Only Admins can update this setting.', array( 'status' => 403 ) );
		}
		return true;
	}

	private static function app( $request ) {
		$app = (string) $request->get_param( '_ttc_app' );
		return TTC_Est_Apps::get( $app ) ? $app : 'estimator';
	}

	public static function permission( $request = null ) {
		if ( ! is_user_logged_in() ) {
			return new WP_Error( 'ttc_login', 'Please sign in again.', array( 'status' => 401 ) );
		}
		if ( ! current_user_can( TTC_Est_Roles::CAP_USE ) ) {
			return new WP_Error( 'ttc_forbidden', 'Your account does not have access to the estimator.', array( 'status' => 403 ) );
		}
		$route = $request instanceof WP_REST_Request ? (string) $request->get_route() : '';
		if ( false !== strpos( $route, '/reports' ) && ! TTC_Est_Roles::can_open_beyond_estimator() ) {
			return new WP_Error( 'ttc_forbidden', 'Job reports are only available to Admins.', array( 'status' => 403 ) );
		}
		return true;
	}

	private static function no_cache( $response ) {
		$response = rest_ensure_response( $response );
		$response->header( 'Cache-Control', 'no-store, private' );
		return $response;
	}

	private static function load( $request ) {
		$post = TTC_Est_Store::find( (string) $request['id'], self::app( $request ) );
		if ( ! $post || 'trash' === $post->post_status ) {
			return new WP_Error( 'ttc_not_found', 'That could not be found. It may have been deleted.', array( 'status' => 404 ) );
		}
		if ( ! TTC_Est_Store::can_access( $post ) ) {
			return new WP_Error( 'ttc_forbidden', 'You do not have access to this.', array( 'status' => 403 ) );
		}
		return $post;
	}

	public static function list_items( $request ) {
		$cfg  = TTC_Est_Apps::get( self::app( $request ) );
		$args = array(
			'post_type'        => $cfg['post_type'],
			'post_status'      => array( 'private', 'publish' ),
			'posts_per_page'   => 1000,
			'orderby'          => 'modified',
			'order'            => 'DESC',
			'no_found_rows'    => true,
			'suppress_filters' => true,
		);
		if ( ! current_user_can( TTC_Est_Roles::CAP_VIEW_ALL ) ) {
			$args['author'] = get_current_user_id();
		}
		$out = array();
		foreach ( get_posts( $args ) as $post ) {
			$s = TTC_Est_Store::summary( $post );
			if ( TTC_Est_Store::valid_uuid( $s['id'] ) ) {
				$out[] = $s;
			}
		}
		return self::no_cache( $out );
	}

	public static function get_item( $request ) {
		$post = self::load( $request );
		if ( is_wp_error( $post ) ) {
			return $post;
		}
		$data          = TTC_Est_Store::summary( $post );
		$data['state'] = TTC_Est_Store::get_state( $post );
		return self::no_cache( $data );
	}

	public static function put_item( $request ) {
		$uuid = (string) $request['id'];
		$body = $request->get_json_params();
		if ( ! is_array( $body ) ) {
			return new WP_Error( 'ttc_bad_request', 'Nothing was sent.', array( 'status' => 400 ) );
		}
		$app   = self::app( $request );
		$state = TTC_Est_Store::sanitize_state( $body['state'] ?? null, $app );
		if ( is_wp_error( $state ) ) {
			return $state;
		}
		if ( strlen( (string) wp_json_encode( $state ) ) > TTC_Est_Store::MAX_STATE ) {
			return new WP_Error( 'ttc_too_large', 'There is too much text to save. Please shorten some notes.', array( 'status' => 413 ) );
		}
		$meta = is_array( $body['meta'] ?? null ) ? $body['meta'] : array();
		if ( 'report' === $app ) {
			$meta = TTC_Est_Report::meta_from_state( $state );
		}
		$post = TTC_Est_Store::save(
			$uuid,
			absint( $body['baseRev'] ?? 0 ),
			$state,
			$meta,
			! empty( $body['conflictCopy'] ),
			$app
		);
		if ( is_wp_error( $post ) ) {
			return $post;
		}
		$data            = TTC_Est_Store::summary( $post );
		$data['missing'] = TTC_Est_Store::missing_photos( $uuid, TTC_Est_Store::photo_hashes( $state ) );
		return self::no_cache( $data );
	}

	public static function delete_item( $request ) {
		$post = self::load( $request );
		if ( is_wp_error( $post ) ) {
			return $post;
		}
		wp_trash_post( $post->ID );
		return self::no_cache( array( 'deleted' => true ) );
	}

	public static function post_photo( $request ) {
		$post = self::load( $request );
		if ( is_wp_error( $post ) ) {
			return $post;
		}
		$body = $request->get_json_params();
		$res  = TTC_Est_Store::store_photo( $post, $body['hash'] ?? '', $body['data'] ?? '' );
		if ( is_wp_error( $res ) ) {
			return $res;
		}
		$response = self::no_cache( array( 'stored' => true ) );
		$response->set_status( 201 );
		return $response;
	}

	public static function send_item( $request ) {
		$post = self::load( $request );
		if ( is_wp_error( $post ) ) {
			return $post;
		}
		$res = TTC_Est_Report::send( $post, (array) $request->get_json_params() );
		return is_wp_error( $res ) ? $res : self::no_cache( $res );
	}

	public static function set_number( $request ) {
		$post = self::load( $request );
		if ( is_wp_error( $post ) ) {
			return $post;
		}
		$body = (array) $request->get_json_params();
		$n    = TTC_Est_Store::set_number( $post, $body['number'] ?? 0, self::app( $request ) );
		if ( is_wp_error( $n ) ) {
			return $n;
		}
		$data           = TTC_Est_Store::summary( $post );
		$data['number'] = $n;
		return self::no_cache( $data );
	}

	public static function get_photo( $request ) {
		$post = self::load( $request );
		if ( is_wp_error( $post ) ) {
			return $post;
		}
		$uuid = (string) get_post_meta( $post->ID, '_ttc_uuid', true );
		$path = TTC_Est_Store::photo_path( $uuid, (string) $request['hash'] );
		if ( ! $path ) {
			return new WP_Error( 'ttc_not_found', 'Photo not found.', array( 'status' => 404 ) );
		}
		$types = array_flip( TTC_Est_Store::PHOTO_TYPES );
		$mime  = $types[ pathinfo( $path, PATHINFO_EXTENSION ) ] ?? 'application/octet-stream';
		// Send the image itself rather than JSON.
		while ( ob_get_level() ) {
			ob_end_clean();
		}
		status_header( 200 );
		header( 'Content-Type: ' . $mime );
		header( 'Content-Length: ' . filesize( $path ) );
		header( 'Cache-Control: private, max-age=31536000, immutable' );
		header( 'X-Content-Type-Options: nosniff' );
		readfile( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}
}
