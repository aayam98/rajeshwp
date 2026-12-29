<?php
/**
 * Where assessments live: a private post type in the WordPress database,
 * with photos as files in a private uploads folder.
 */

defined( 'ABSPATH' ) || exit;

class TTC_Est_Store {

	const POST_TYPE   = 'ttc_assessment'; // Estimator jobs. Reports use ttc_report (see TTC_Est_Apps).
	const MAX_STATE   = 4194304;   // 4 MB of form data (photos are stored separately).
	const MAX_PHOTO   = 26214400;  // 25 MB per photo (photos are normally ~300 KB after the app shrinks them).
	const PHOTO_TYPES = array(
		'image/jpeg' => 'jpg',
		'image/png'  => 'png',
		'image/webp' => 'webp',
		'image/gif'  => 'gif',
	);

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_post_type' ) );
		add_action( 'before_delete_post', array( __CLASS__, 'delete_photos_with_post' ) );
	}

	public static function register_post_type() {
		$admin_only = 'manage_options';
		foreach ( TTC_Est_Apps::all() as $app ) {
			$plural = $app['plural'];
			register_post_type(
				$app['post_type'],
				array(
					'labels'              => array(
						'name'               => $plural,
						'singular_name'      => $app['singular'],
						'menu_name'          => $plural,
						'all_items'          => 'All ' . $plural,
						'search_items'       => 'Search',
						'not_found'          => 'Nothing saved yet.',
						'not_found_in_trash' => 'Nothing in the trash.',
					),
					'public'              => false,
					'publicly_queryable'  => false,
					'exclude_from_search' => true,
					'show_ui'             => true,
					'show_in_menu'        => true,
					'show_in_nav_menus'   => false,
					'show_in_admin_bar'   => false,
					'show_in_rest'        => false,
					'menu_position'       => $app['position'],
					'menu_icon'           => $app['icon'],
					'supports'            => array( 'title' ),
					'has_archive'         => false,
					'rewrite'             => false,
					'query_var'           => false,
					'map_meta_cap'        => true,
					'capabilities'        => array(
						'create_posts'           => 'do_not_allow',
						'edit_posts'             => $admin_only,
						'edit_others_posts'      => $admin_only,
						'edit_private_posts'     => $admin_only,
						'edit_published_posts'   => $admin_only,
						'publish_posts'          => 'do_not_allow',
						'read_private_posts'     => $admin_only,
						'delete_posts'           => $admin_only,
						'delete_private_posts'   => $admin_only,
						'delete_others_posts'    => $admin_only,
						'delete_published_posts' => $admin_only,
					),
				)
			);
		}
	}

	/* ---------- Lookups ---------- */

	public static function valid_uuid( $id ) {
		return is_string( $id ) && (bool) preg_match( '/^[A-Za-z0-9-]{6,64}$/', $id );
	}

	/** Finds a saved job or report by the id the app gave it (including ones in the trash). */
	public static function find( $uuid, $app = 'estimator' ) {
		$cfg = TTC_Est_Apps::get( $app );
		if ( ! self::valid_uuid( $uuid ) ) {
			return null;
		}
		$ids = get_posts(
			array(
				'post_type'        => $cfg ? $cfg['post_type'] : self::POST_TYPE,
				'post_status'      => array( 'private', 'publish', 'draft', 'pending', 'trash' ),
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

	public static function can_access( $post, $user_id = 0 ) {
		$user_id = $user_id ? $user_id : get_current_user_id();
		if ( ! $post || ! in_array( $post->post_type, TTC_Est_Apps::post_types(), true ) || ! $user_id ) {
			return false;
		}
		if ( ! user_can( $user_id, TTC_Est_Roles::CAP_USE ) ) {
			return false;
		}
		return user_can( $user_id, TTC_Est_Roles::CAP_VIEW_ALL ) || (int) $post->post_author === (int) $user_id;
	}

	/** Summary used by the app's list and the dashboard. */
	public static function summary( $post ) {
		$author = get_userdata( (int) $post->post_author );
		$by     = (int) get_post_meta( $post->ID, '_ttc_updated_by', true );
		$by_u   = $by ? get_userdata( $by ) : null;
		return array(
			'id'           => (string) get_post_meta( $post->ID, '_ttc_uuid', true ),
			'rev'          => (int) get_post_meta( $post->ID, '_ttc_rev', true ),
			'created'      => (int) get_post_meta( $post->ID, '_ttc_created', true ),
			'updated'      => (int) get_post_meta( $post->ID, '_ttc_updated', true ),
			'client'       => (string) get_post_meta( $post->ID, '_ttc_client', true ),
			'site'         => (string) get_post_meta( $post->ID, '_ttc_site', true ),
			'estimator'    => (string) get_post_meta( $post->ID, '_ttc_estimator', true ),
			'date'         => (string) get_post_meta( $post->ID, '_ttc_date', true ),
			'status'       => (string) get_post_meta( $post->ID, '_ttc_status', true ),
			'photos'       => (int) get_post_meta( $post->ID, '_ttc_photos', true ),
			'number'       => (int) get_post_meta( $post->ID, '_ttc_number', true ),
			'conflictCopy' => (bool) get_post_meta( $post->ID, '_ttc_conflict_copy', true ),
			'sent'         => self::last_sent( $post ),
			'author'       => $author ? $author->display_name : '',
			'updatedBy'    => $by_u ? $by_u->display_name : '',
			'calendar'     => self::calendar_share_url( self::get_state( $post ) ),
		);
	}

	/** A Google Calendar link for this job, ready to copy and share. */
	public static function calendar_share_url( $state ) {
		if ( ! is_array( $state ) ) {
			return '';
		}
		$booked = $state['meetingBooked'] ?? null;
		if ( is_array( $booked ) ) {
			$link = esc_url_raw( (string) ( $booked['htmlLink'] ?? '' ) );
			if ( $link && preg_match( '#^https://(www\.|calendar\.)?google\.com/#', $link ) ) {
				return $link;
			}
		}
		$meeting = is_array( $state['meeting'] ?? null ) ? $state['meeting'] : array();
		$date    = trim( (string) ( $meeting['Meeting date'] ?? '' ) );
		$time    = trim( (string) ( $meeting['Start time'] ?? '' ) );
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) || ! preg_match( '/^\d{2}:\d{2}$/', $time ) ) {
			return '';
		}
		$minutes = (int) ( $meeting['Length (minutes)'] ?? 60 );
		if ( $minutes < 15 ) {
			$minutes = 60;
		}
		try {
			$start = new DateTimeImmutable( $date . ' ' . $time, wp_timezone() );
			$end   = $start->modify( '+' . $minutes . ' minutes' );
		} catch ( Exception $e ) {
			return '';
		}
		$client = trim( (string) ( $state['client']['Client / Facility'] ?? '' ) );
		$site   = trim( (string) ( $state['client']['Site address'] ?? '' ) );
		return add_query_arg(
			array_filter(
				array(
					'action'   => 'TEMPLATE',
					'text'     => 'Site meeting' . ( '' !== $client ? ' — ' . $client : '' ),
					'dates'    => $start->setTimezone( new DateTimeZone( 'UTC' ) )->format( 'Ymd\THis\Z' ) . '/' . $end->setTimezone( new DateTimeZone( 'UTC' ) )->format( 'Ymd\THis\Z' ),
					'location' => $site,
				)
			),
			'https://calendar.google.com/calendar/render'
		);
	}

	/** The most recent time the report was emailed, or null. */
	public static function last_sent( $post ) {
		$log = get_post_meta( $post->ID, '_ttc_sent_log', true );
		if ( ! is_array( $log ) || ! $log ) {
			return null;
		}
		$last = end( $log );
		return array(
			'at' => (int) ( $last['at'] ?? 0 ),
			'to' => (string) ( $last['to'] ?? '' ),
		);
	}

	public static function get_state( $post ) {
		$json  = get_post_meta( $post->ID, '_ttc_state', true );
		$state = is_string( $json ) ? json_decode( $json, true ) : null;
		return is_array( $state ) ? $state : array();
	}

	/* ---------- Validation ---------- */

	/**
	 * Keeps only the expected shape: numbers, short text, true/false and photo references.
	 * Saved data is plain values only; it is never output as HTML.
	 */
	public static function sanitize_state( $s, $app = 'estimator' ) {
		if ( 'report' === $app ) {
			return TTC_Est_Report::sanitize_state( $s );
		}
		if ( ! is_array( $s ) ) {
			return new WP_Error( 'ttc_bad_state', 'The assessment data was not in the expected format.', array( 'status' => 400 ) );
		}
		// V15 internal quotation form (client/site/items/prices).
		if ( ! empty( $s['client'] ) || isset( $s['items'] ) || (int) ( $s['v'] ?? 0 ) >= 3 || (int) ( $s['version'] ?? 0 ) === 1 ) {
			return self::sanitize_estimator_v15( $s );
		}
		$areas = array();
		foreach ( array_slice( (array) ( $s['areas'] ?? array() ), 0, 80 ) as $n ) {
			$areas[] = max( 1, min( 999, absint( $n ) ) );
		}
		$values = array();
		foreach ( array_slice( (array) ( $s['values'] ?? array() ), 0, 10000 ) as $v ) {
			if ( is_bool( $v ) || null === $v ) {
				$values[] = $v;
			} elseif ( is_scalar( $v ) ) {
				$values[] = self::clip( wp_check_invalid_utf8( (string) $v, true ), 20000 );
			} else {
				$values[] = null;
			}
		}
		$open = array();
		foreach ( array_slice( (array) ( $s['open'] ?? array() ), 0, 500 ) as $o ) {
			$open[] = (bool) $o;
		}
		$photos = array();
		foreach ( (array) ( $s['photos'] ?? array() ) as $k => $list ) {
			if ( ! is_numeric( $k ) || (int) $k < 0 || (int) $k > 10000 || ! is_array( $list ) ) {
				continue;
			}
			foreach ( array_slice( $list, 0, 300 ) as $ph ) {
				$hash = is_array( $ph ) ? strtolower( (string) ( $ph['hash'] ?? '' ) ) : '';
				if ( ! preg_match( '/^[a-f0-9]{64}$/', $hash ) ) {
					continue;
				}
				$photos[ (string) (int) $k ][] = array(
					'name' => self::clip( sanitize_text_field( (string) ( $ph['name'] ?? 'photo' ) ), 200 ),
					'hash' => $hash,
				);
			}
		}
		return array(
			'v'      => absint( $s['v'] ?? 2 ),
			'areas'  => $areas,
			'values' => $values,
			'open'   => $open,
			'photos' => $photos,
		);
	}

	/** Sanitize Green Facility Internal Quotation Form (V15) state. */
	private static function sanitize_estimator_v15( $s ) {
		$map = function ( $obj ) {
			$out = array();
			if ( ! is_array( $obj ) ) {
				return $out;
			}
			foreach ( $obj as $k => $v ) {
				$key = self::clip( sanitize_text_field( (string) $k ), 200 );
				if ( '' === $key ) {
					continue;
				}
				if ( is_bool( $v ) ) {
					$out[ $key ] = $v;
				} elseif ( is_scalar( $v ) ) {
					$out[ $key ] = self::clip( wp_check_invalid_utf8( (string) $v, true ), 20000 );
				}
			}
			return $out;
		};
		$items = array();
		foreach ( array_slice( (array) ( $s['items'] ?? array() ), 0, 80 ) as $it ) {
			if ( ! is_array( $it ) ) {
				continue;
			}
			$photos = array();
			foreach ( array_slice( (array) ( $it['photos'] ?? array() ), 0, 300 ) as $ph ) {
				if ( ! is_array( $ph ) ) {
					continue;
				}
				$hash = strtolower( (string) ( $ph['hash'] ?? '' ) );
				if ( ! preg_match( '/^[a-f0-9]{64}$/', $hash ) ) {
					continue;
				}
				$photos[] = array(
					'hash'    => $hash,
					'caption' => self::clip( sanitize_textarea_field( (string) ( $ph['caption'] ?? '' ) ), 600 ),
				);
			}
			$items[] = array(
				'service' => self::clip( sanitize_text_field( (string) ( $it['service'] ?? '' ) ), 200 ),
				'key'     => self::clip( sanitize_text_field( (string) ( $it['key'] ?? '' ) ), 40 ),
				'values'  => $map( $it['values'] ?? array() ),
				'photos'  => $photos,
			);
		}
		$prices = array();
		foreach ( (array) ( $s['prices'] ?? array() ) as $k => $row ) {
			$key = self::clip( sanitize_text_field( (string) $k ), 40 );
			if ( '' === $key || ! is_array( $row ) ) {
				continue;
			}
			$prices[ $key ] = $map( $row );
		}
		return array(
			'v'                => 3,
			'version'          => 1,
			'assessmentStatus' => self::clip( sanitize_text_field( (string) ( $s['assessmentStatus'] ?? '' ) ), 80 ),
			'client'           => $map( $s['client'] ?? array() ),
			'site'             => $map( $s['site'] ?? array() ),
			'docs'             => $map( $s['docs'] ?? array() ),
			'office'           => $map( $s['office'] ?? array() ),
			'pricingMeta'      => $map( $s['pricingMeta'] ?? array() ),
			'prices'           => $prices,
			'items'            => $items,
			'meeting'          => $map( $s['meeting'] ?? array() ),
			'meetingBooked'    => $map( is_array( $s['meetingBooked'] ?? null ) ? $s['meetingBooked'] : array() ),
		);
	}

	/** Every photo reference ("hash") anywhere in the saved data, in order, repeats included. */
	public static function photo_refs( $state ) {
		$out  = array();
		$walk = function ( $node ) use ( &$walk, &$out ) {
			if ( ! is_array( $node ) ) {
				return;
			}
			if ( isset( $node['hash'] ) && is_string( $node['hash'] ) && preg_match( '/^[a-f0-9]{64}$/', $node['hash'] ) ) {
				$out[] = $node['hash'];
			}
			foreach ( $node as $k => $v ) {
				if ( 'hash' !== $k && is_array( $v ) ) {
					$walk( $v );
				}
			}
		};
		$walk( $state );
		return $out;
	}

	public static function photo_hashes( $state ) {
		return array_values( array_unique( self::photo_refs( $state ) ) );
	}

	public static function clip( $text, $len ) {
		return function_exists( 'mb_substr' ) ? mb_substr( $text, 0, $len ) : substr( $text, 0, $len );
	}

	/* ---------- Saving ---------- */

	/**
	 * Creates or updates an assessment. Returns the post or a WP_Error (409 when someone
	 * else saved a newer version since this device last synced).
	 */
	public static function save( $uuid, $base_rev, $state, $meta, $conflict_copy, $app = 'estimator' ) {
		$user_id = get_current_user_id();
		$cfg     = TTC_Est_Apps::get( $app );
		$post    = self::find( $uuid, $app );

		if ( $post ) {
			if ( ! self::can_access( $post, $user_id ) ) {
				return new WP_Error( 'ttc_forbidden', 'You do not have access to this.', array( 'status' => 403 ) );
			}
			$rev = (int) get_post_meta( $post->ID, '_ttc_rev', true );
			if ( 'trash' === $post->post_status ) {
				wp_untrash_post( $post->ID ); // Pending changes from a device bring a deleted job back rather than losing them.
			} elseif ( (int) $base_rev !== $rev ) {
				$s = self::summary( $post );
				return new WP_Error(
					'ttc_conflict',
					'This assessment was changed somewhere else since this device last synced.',
					array(
						'status'    => 409,
						'rev'       => $rev,
						'updated'   => $s['updated'],
						'updatedBy' => $s['updatedBy'],
					)
				);
			}
			$post_id = $post->ID;
		} else {
			$rev     = 0;
			$post_id = wp_insert_post(
				array(
					'post_type'   => $cfg['post_type'],
					'post_status' => 'private',
					'post_author' => $user_id,
					'post_title'  => 'Untitled',
				),
				true
			);
			if ( is_wp_error( $post_id ) ) {
				return $post_id;
			}
			add_post_meta( $post_id, '_ttc_uuid', $uuid, true );
			add_post_meta( $post_id, '_ttc_created', (int) round( microtime( true ) * 1000 ), true );
		}

		$clean = array();
		foreach ( array( 'client', 'site', 'estimator', 'date', 'status' ) as $k ) {
			$clean[ $k ] = self::clip( sanitize_text_field( (string) ( $meta[ $k ] ?? '' ) ), 200 );
		}
		$title = trim( implode( ', ', array_filter( array( $clean['client'], $clean['site'] ) ) ) );

		wp_update_post(
			array(
				'ID'          => $post_id,
				'post_title'  => '' !== $title ? $title : ( 'report' === $app ? 'Untitled report' : 'Untitled job' ),
				'post_status' => 'private',
			)
		);
		$photo_count = count( self::photo_refs( $state ) );
		update_post_meta( $post_id, '_ttc_state', wp_slash( wp_json_encode( $state ) ) );
		update_post_meta( $post_id, '_ttc_rev', $rev + 1 );
		update_post_meta( $post_id, '_ttc_updated', (int) round( microtime( true ) * 1000 ) );
		update_post_meta( $post_id, '_ttc_updated_by', $user_id );
		update_post_meta( $post_id, '_ttc_photos', $photo_count );
		update_post_meta( $post_id, '_ttc_conflict_copy', $conflict_copy ? 1 : 0 );
		foreach ( $clean as $k => $v ) {
			update_post_meta( $post_id, '_ttc_' . $k, $v );
		}
		// Job reports only get a GF-JR number once they have real content (blank shells do not burn numbers).
		if ( ! (int) get_post_meta( $post_id, '_ttc_number', true ) ) {
			$ready = 'report' !== $app || TTC_Est_Report::has_content( $state );
			if ( $ready ) {
				update_post_meta( $post_id, '_ttc_number', self::next_number( $post_id, $app ) );
			}
		}

		self::remove_unused_photos( $uuid, self::photo_hashes( $state ) );
		return get_post( $post_id );
	}

	/**
	 * Next job/report number. Estimator uses GF-E-3201+; job reports use GF-JR-2140+.
	 * Uses an atomic database update where supported, and checks uniqueness.
	 */
	public static function next_number( $post_id, $app = 'estimator' ) {
		global $wpdb;
		$cfg     = TTC_Est_Apps::get( $app );
		$counter = $cfg['counter'];
		$floor   = max( 0, TTC_Est_Apps::number_start( $app ) - 1 );
		add_option( $counter, 0, '', false );
		$cur = (int) get_option( $counter, 0 );
		if ( $cur < $floor ) {
			update_option( $counter, $floor, false );
			wp_cache_delete( $counter, 'options' );
			wp_cache_delete( 'alloptions', 'options' );
		}
		for ( $try = 0; $try < 10; $try++ ) {
			$n = 0;
			$quiet = $wpdb->suppress_errors( true );
			$ok    = $wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->options} SET option_value = LAST_INSERT_ID( option_value + 1 ) WHERE option_name = %s", $counter ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			if ( $ok ) {
				$n = (int) $wpdb->get_var( 'SELECT LAST_INSERT_ID()' ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			}
			$wpdb->suppress_errors( $quiet );
			if ( $n < 1 ) { // Databases without LAST_INSERT_ID(expr), such as SQLite.
				wp_cache_delete( $counter, 'options' );
				wp_cache_delete( 'notoptions', 'options' );
				wp_cache_delete( 'alloptions', 'options' );
				$n = (int) get_option( $counter, 0 ) + 1;
				update_option( $counter, $n, false );
			}
			$taken = get_posts(
				array(
					'post_type'        => $cfg['post_type'],
					'post_status'      => 'any',
					'meta_key'         => '_ttc_number',
					'meta_value'       => $n,
					'fields'           => 'ids',
					'posts_per_page'   => 1,
					'post__not_in'     => array( $post_id ),
					'no_found_rows'    => true,
					'suppress_filters' => true,
				)
			);
			if ( ! $taken ) {
				wp_cache_delete( $counter, 'options' );
				wp_cache_delete( 'alloptions', 'options' );
				return $n;
			}
		}
		return (int) get_option( $counter, 0 ) + 1;
	}

	/**
	 * Sets a manual job/report number (digits for GF-E- / GF-JR- labels). Must be unique for that app.
	 *
	 * @param WP_Post $post Post.
	 * @param int     $number Desired number.
	 * @param string  $app App key.
	 * @return int|WP_Error
	 */
	public static function set_number( $post, $number, $app = 'estimator' ) {
		$cfg = TTC_Est_Apps::get( $app );
		if ( ! $cfg || ! $post ) {
			return new WP_Error( 'ttc_bad_request', 'That could not be found.', array( 'status' => 404 ) );
		}
		$n = absint( $number );
		if ( $n < 1 || $n > 999999 ) {
			return new WP_Error( 'ttc_bad_request', 'Enter a number from 1 to 999999.', array( 'status' => 400 ) );
		}
		$taken = get_posts(
			array(
				'post_type'        => $cfg['post_type'],
				'post_status'      => array( 'private', 'publish', 'draft', 'pending', 'future' ),
				'meta_key'         => '_ttc_number', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'       => $n, // phpcs:ignore WordPress.DB.SlowDBQuery
				'fields'           => 'ids',
				'posts_per_page'   => 1,
				'post__not_in'     => array( $post->ID ),
				'no_found_rows'    => true,
				'suppress_filters' => true,
			)
		);
		if ( $taken ) {
			return new WP_Error( 'ttc_number_taken', 'That number is already used. Choose a different one.', array( 'status' => 409 ) );
		}
		update_post_meta( $post->ID, '_ttc_number', $n );
		$counter = $cfg['counter'];
		add_option( $counter, 0, '', false );
		$cur = (int) get_option( $counter, 0 );
		if ( $n > $cur ) {
			update_option( $counter, $n, false );
		}
		return $n;
	}

	/** Gives jobs saved before numbering existed a number, oldest first. */
	public static function number_existing() {
		foreach ( TTC_Est_Apps::all() as $key => $cfg ) {
			self::number_existing_for( $key, $cfg['post_type'] );
		}
	}

	private static function number_existing_for( $app, $post_type ) {
		$ids = get_posts(
			array(
				'post_type'        => $post_type,
				'post_status'      => 'any',
				'fields'           => 'ids',
				'posts_per_page'   => 2000,
				'orderby'          => 'date',
				'order'            => 'ASC',
				'meta_query'       => array( array( 'key' => '_ttc_number', 'compare' => 'NOT EXISTS' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
				'no_found_rows'    => true,
				'suppress_filters' => true,
			)
		);
		foreach ( $ids as $id ) {
			$post = get_post( $id );
			if ( ! $post ) {
				continue;
			}
			if ( 'report' === $app && ! TTC_Est_Report::has_content( self::get_state( $post ) ) ) {
				continue;
			}
			update_post_meta( $id, '_ttc_number', self::next_number( $id, $app ) );
		}
	}

	/* ---------- Photos (private folder) ---------- */

	public static function base_dir() {
		$up = wp_upload_dir( null, false );
		return trailingslashit( $up['basedir'] ) . 'ttc-estimator-private';
	}

	/** Creates the private folder and the files that stop web servers listing or serving it. */
	public static function protect_dir() {
		$dir = self::base_dir();
		if ( ! wp_mkdir_p( $dir ) ) {
			return false;
		}
		$files = array(
			'.htaccess'  => "# Green Facility portal: photos are only served through the logged-in staff app.\n<IfModule mod_authz_core.c>\n\tRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n\tOrder deny,allow\n\tDeny from all\n</IfModule>\nOptions -Indexes\n",
			'web.config' => "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<configuration><system.webServer><authorization><deny users=\"*\" /></authorization></system.webServer></configuration>\n",
			'index.php'  => "<?php\n// Silence is golden.\n",
		);
		foreach ( $files as $name => $body ) {
			if ( ! file_exists( "$dir/$name" ) ) {
				file_put_contents( "$dir/$name", $body ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			}
		}
		return true;
	}

	public static function photo_dir( $uuid ) {
		return self::base_dir() . '/' . $uuid;
	}

	public static function photo_path( $uuid, $hash ) {
		if ( ! self::valid_uuid( $uuid ) || ! preg_match( '/^[a-f0-9]{64}$/', $hash ) ) {
			return null;
		}
		foreach ( self::PHOTO_TYPES as $ext ) {
			$p = self::photo_dir( $uuid ) . "/$hash.$ext";
			if ( file_exists( $p ) ) {
				return $p;
			}
		}
		return null;
	}

	public static function missing_photos( $uuid, $hashes ) {
		$missing = array();
		foreach ( $hashes as $h ) {
			if ( ! self::photo_path( $uuid, $h ) ) {
				$missing[] = $h;
			}
		}
		return $missing;
	}

	/** Stores one photo sent as a data URL. The hash must match the content and be part of the saved assessment. */
	public static function store_photo( $post, $hash, $data_url ) {
		$uuid = (string) get_post_meta( $post->ID, '_ttc_uuid', true );
		$hash = strtolower( (string) $hash );
		if ( ! preg_match( '/^[a-f0-9]{64}$/', $hash ) || ! in_array( $hash, self::photo_hashes( self::get_state( $post ) ), true ) ) {
			return new WP_Error( 'ttc_bad_photo', 'That photo is not part of this assessment.', array( 'status' => 400 ) );
		}
		if ( self::photo_path( $uuid, $hash ) ) {
			return true;
		}
		if ( ! is_string( $data_url ) || ! preg_match( '#^data:image/[a-z+.-]+;base64,#i', $data_url, $m ) ) {
			return new WP_Error( 'ttc_bad_photo', 'The photo data was not readable.', array( 'status' => 400 ) );
		}
		$bin = base64_decode( substr( $data_url, strlen( $m[0] ) ), true ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
		if ( false === $bin || '' === $bin ) {
			return new WP_Error( 'ttc_bad_photo', 'The photo data was not readable.', array( 'status' => 400 ) );
		}
		if ( strlen( $bin ) > self::MAX_PHOTO ) {
			return new WP_Error( 'ttc_photo_too_large', 'That photo is too large to upload.', array( 'status' => 413 ) );
		}
		if ( ! hash_equals( $hash, hash( 'sha256', $bin ) ) ) {
			return new WP_Error( 'ttc_bad_photo', 'The photo did not upload completely. It will be retried.', array( 'status' => 400 ) );
		}
		$info = function_exists( 'getimagesizefromstring' ) ? @getimagesizefromstring( $bin ) : false; // phpcs:ignore WordPress.PHP.NoSilencedErrors
		$mime = $info && ! empty( $info['mime'] ) ? $info['mime'] : '';
		if ( ! isset( self::PHOTO_TYPES[ $mime ] ) ) {
			return new WP_Error( 'ttc_bad_photo', 'Only JPEG, PNG, WebP or GIF photos can be stored.', array( 'status' => 415 ) );
		}
		if ( ! self::protect_dir() || ! wp_mkdir_p( self::photo_dir( $uuid ) ) ) {
			return new WP_Error( 'ttc_storage', 'The website could not create its private photo folder. Check the uploads folder permissions.', array( 'status' => 500 ) );
		}
		$path = self::photo_dir( $uuid ) . "/$hash." . self::PHOTO_TYPES[ $mime ];
		$tmp  = $path . '.tmp' . wp_generate_password( 6, false );
		if ( false === file_put_contents( $tmp, $bin ) || ! rename( $tmp, $path ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
			@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
			return new WP_Error( 'ttc_storage', 'The website could not save the photo. Check the uploads folder permissions and free space.', array( 'status' => 500 ) );
		}
		return true;
	}

	public static function remove_unused_photos( $uuid, $keep ) {
		$dir = self::photo_dir( $uuid );
		if ( ! is_dir( $dir ) ) {
			return;
		}
		$keep = array_flip( $keep );
		foreach ( (array) glob( $dir . '/*' ) as $file ) {
			$name = basename( $file );
			$hash = strtok( $name, '.' );
			$old  = time() - filemtime( $file ) > HOUR_IN_SECONDS;
			if ( ( preg_match( '/^[a-f0-9]{64}$/', $hash ) && ! isset( $keep[ $hash ] ) ) || ( false !== strpos( $name, '.tmp' ) && $old ) ) {
				@unlink( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
			}
		}
	}

	public static function delete_photos_with_post( $post_id ) {
		$post = get_post( $post_id );
		if ( ! $post || ! in_array( $post->post_type, TTC_Est_Apps::post_types(), true ) ) {
			return;
		}
		$uuid = (string) get_post_meta( $post_id, '_ttc_uuid', true );
		if ( ! self::valid_uuid( $uuid ) ) {
			return;
		}
		$dir = self::photo_dir( $uuid );
		foreach ( (array) glob( $dir . '/*' ) as $file ) {
			@unlink( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		}
		@rmdir( $dir ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
}
