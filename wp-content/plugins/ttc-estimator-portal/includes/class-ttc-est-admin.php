<?php
/**
 * WordPress dashboard: lists of estimator jobs and job reports (with PDF links) and a help page.
 */

defined( 'ABSPATH' ) || exit;

class TTC_Est_Admin {

	public static function init() {
		foreach ( TTC_Est_Apps::post_types() as $pt ) {
			add_filter( "manage_{$pt}_posts_columns", array( __CLASS__, 'columns' ) );
			add_action( "manage_{$pt}_posts_custom_column", array( __CLASS__, 'column' ), 10, 2 );
			add_filter( "manage_edit-{$pt}_sortable_columns", array( __CLASS__, 'sortable' ) );
			add_filter( "bulk_actions-edit-{$pt}", array( __CLASS__, 'bulk_actions' ) );
		}
		add_filter( 'post_row_actions', array( __CLASS__, 'row_actions' ), 10, 2 );
		add_filter( 'get_edit_post_link', array( __CLASS__, 'edit_link' ), 10, 2 );
		add_action( 'load-post.php', array( __CLASS__, 'no_editor' ) );
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'pre_get_posts', array( __CLASS__, 'sort_query' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( TTC_EST_FILE ), array( __CLASS__, 'plugin_links' ) );
		add_filter( 'display_post_states', array( __CLASS__, 'post_states' ), 10, 2 );
	}

	private static function ours( $post ) {
		return $post && in_array( $post->post_type, TTC_Est_Apps::post_types(), true );
	}

	private static function is_report( $post ) {
		return $post && 'ttc_report' === $post->post_type;
	}

	private static function job_url( $post, $mode ) {
		$uuid = (string) get_post_meta( $post->ID, '_ttc_uuid', true );
		if ( self::is_report( $post ) && 'pdf' === $mode ) {
			return add_query_arg(
				array(
					'ttc_report_pdf' => '1',
					'id'             => $uuid,
				),
				TTC_Est_Portal::app_url( 'report' )
			);
		}
		return TTC_Est_Portal::app_url( self::is_report( $post ) ? 'report' : 'estimator' ) . '#' . $mode . '=' . rawurlencode( $uuid );
	}

	public static function columns( $cols ) {
		global $typenow;
		if ( 'ttc_report' === $typenow ) {
			return array(
				'cb'          => $cols['cb'] ?? '<input type="checkbox" />',
				'title'       => 'Client and service',
				'ttc_date'    => 'Completed',
				'ttc_prep'    => 'Prepared by',
				'ttc_photos'  => 'Photos',
				'ttc_sent'    => 'Sent',
				'ttc_by'      => 'Saved by',
				'ttc_updated' => 'Last saved',
				'ttc_no'      => 'Ref',
				'ttc_pdf'     => 'PDF',
			);
		}
		return array(
			'cb'            => $cols['cb'] ?? '<input type="checkbox" />',
			'ttc_no'        => 'No.',
			'title'         => 'Client and venue',
			'ttc_estimator' => 'Estimator',
			'ttc_date'      => 'Assessment date',
			'ttc_status'    => 'Quotation status',
			'ttc_photos'    => 'Photos',
			'ttc_by'        => 'Saved by',
			'ttc_updated'   => 'Last saved',
			'ttc_pdf'       => 'PDF',
		);
	}

	public static function column( $col, $post_id ) {
		$post = get_post( $post_id );
		switch ( $col ) {
			case 'ttc_prep':
			case 'ttc_estimator':
				echo esc_html( get_post_meta( $post_id, '_ttc_estimator', true ) );
				break;
			case 'ttc_date':
				echo esc_html( get_post_meta( $post_id, '_ttc_date', true ) );
				break;
			case 'ttc_status':
				echo esc_html( get_post_meta( $post_id, '_ttc_status', true ) );
				if ( get_post_meta( $post_id, '_ttc_conflict_copy', true ) ) {
					echo '<br><em>' . esc_html( 'Conflict copy' ) . '</em>';
				}
				break;
			case 'ttc_no':
				$n   = (int) get_post_meta( $post_id, '_ttc_number', true );
				$app = TTC_Est_Apps::by_post_type( get_post_type( $post_id ) ) ?: 'estimator';
				$lab = TTC_Est_Apps::number_label( $n, $app );
				echo $lab ? '<span style="color:#646970;font-weight:500">' . esc_html( $lab ) . '</span>' : '—';
				break;
			case 'ttc_photos':
				echo (int) get_post_meta( $post_id, '_ttc_photos', true );
				break;
			case 'ttc_by':
				$u = get_userdata( (int) $post->post_author );
				echo esc_html( $u ? $u->display_name : '' );
				$by = (int) get_post_meta( $post_id, '_ttc_updated_by', true );
				if ( $by && $by !== (int) $post->post_author ) {
					$bu = get_userdata( $by );
					echo '<br><small>' . esc_html( 'Last edit: ' . ( $bu ? $bu->display_name : 'unknown' ) ) . '</small>';
				}
				break;
			case 'ttc_updated':
				$ms = (int) get_post_meta( $post_id, '_ttc_updated', true );
				echo esc_html( $ms ? wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) floor( $ms / 1000 ) ) : '' );
				break;
			case 'ttc_sent':
				$sent = TTC_Est_Store::last_sent( $post );
				if ( $sent && $sent['at'] ) {
					echo esc_html( wp_date( get_option( 'date_format' ), (int) floor( $sent['at'] / 1000 ) ) ) . '<br><small>' . esc_html( $sent['to'] ) . '</small>';
				}
				break;
			case 'ttc_pdf':
				if ( 'trash' !== $post->post_status ) {
					echo '<a class="button button-small" target="_blank" rel="noopener" href="' . esc_url( self::job_url( $post, 'pdf' ) ) . '">' . esc_html( self::is_report( $post ) ? 'View PDF' : 'View / Save PDF' ) . '</a>';
				}
				break;
		}
	}

	public static function sortable( $cols ) {
		$cols['ttc_updated'] = 'ttc_updated';
		$cols['ttc_date']    = 'ttc_date';
		$cols['ttc_no']      = 'ttc_no';
		return $cols;
	}

	public static function sort_query( $q ) {
		if ( ! is_admin() || ! $q->is_main_query() || ! in_array( $q->get( 'post_type' ), TTC_Est_Apps::post_types(), true ) ) {
			return;
		}
		$orderby = $q->get( 'orderby' );
		if ( 'ttc_updated' === $orderby || '' === $orderby ) {
			$q->set( 'meta_key', '_ttc_updated' );
			$q->set( 'orderby', 'meta_value_num' );
			if ( '' === $orderby ) {
				$q->set( 'order', 'DESC' );
			}
		} elseif ( 'ttc_no' === $orderby ) {
			$q->set( 'meta_key', '_ttc_number' );
			$q->set( 'orderby', 'meta_value_num' );
		} elseif ( 'ttc_date' === $orderby ) {
			$q->set( 'meta_key', '_ttc_date' );
			$q->set( 'orderby', 'meta_value' );
		}
	}

	public static function row_actions( $actions, $post ) {
		if ( ! self::ours( $post ) ) {
			return $actions;
		}
		unset( $actions['edit'], $actions['inline hide-if-no-js'], $actions['view'] );
		if ( 'trash' === $post->post_status ) {
			return $actions;
		}
		return array_merge(
			array(
				'ttc_open' => '<a target="_blank" rel="noopener" href="' . esc_url( self::job_url( $post, 'open' ) ) . '">' . esc_html( self::is_report( $post ) ? 'Open report' : 'Open in estimator' ) . '</a>',
				'ttc_pdf'  => '<a target="_blank" rel="noopener" href="' . esc_url( self::job_url( $post, 'pdf' ) ) . '">' . esc_html( self::is_report( $post ) ? 'View PDF' : 'View / Save PDF' ) . '</a>',
			),
			$actions
		);
	}

	/** Clicking a job's title opens it in the estimator instead of the post editor. */
	public static function edit_link( $link, $post_id ) {
		$post = get_post( $post_id );
		if ( self::ours( $post ) && 'trash' !== $post->post_status ) {
			return self::job_url( $post, 'open' );
		}
		return $link;
	}

	/** Every job is private, so the "Private" label after each title adds nothing. */
	public static function post_states( $states, $post ) {
		if ( self::ours( $post ) || in_array( $post->post_type, TTC_Est_HR::TYPES, true ) ) {
			unset( $states['private'] );
		}
		return $states;
	}

	public static function bulk_actions( $actions ) {
		unset( $actions['edit'] );
		return $actions;
	}

	public static function no_editor() {
		$id   = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$post = $id ? get_post( $id ) : null;
		if ( self::ours( $post ) ) {
			wp_safe_redirect( self::job_url( $post, 'open' ) );
			exit;
		}
	}

	public static function menu() {
		add_submenu_page(
			'edit.php?post_type=' . TTC_Est_Store::POST_TYPE,
			'Estimator setup & help',
			'Setup & help',
			'manage_options',
			'ttc-estimator-help',
			array( __CLASS__, 'help_page' )
		);
	}

	public static function plugin_links( $links ) {
		$links[] = '<a href="' . esc_url( admin_url( 'edit.php?post_type=' . TTC_Est_Store::POST_TYPE . '&page=ttc-estimator-help' ) ) . '">Setup &amp; help</a>';
		return $links;
	}

	public static function help_page() {
		$url        = TTC_Est_Portal::app_url();
		$estimators = count( get_users( array( 'role' => 'ttc_estimator', 'fields' => 'ID' ) ) );
		$office     = count( get_users( array( 'role' => 'ttc_office', 'fields' => 'ID' ) ) );
		$https      = 'https' === wp_parse_url( home_url(), PHP_URL_SCHEME );
		$dir_ok     = TTC_Est_Store::protect_dir() && wp_is_writable( TTC_Est_Store::base_dir() );
		?>
<div class="wrap">
	<h1>Staff portal: setup and help</h1>

	<h2>Addresses</h2>
	<p>Estimator: <a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><code><?php echo esc_html( $url ); ?></code></a><br>
	Job reports: <a href="<?php echo esc_url( TTC_Est_Portal::app_url( 'report' ) ); ?>" target="_blank" rel="noopener"><code><?php echo esc_html( TTC_Est_Portal::app_url( 'report' ) ); ?></code></a></p>
	<p>Send staff either link. After signing in they switch between the two tools from the menu at the top, and never see the rest of the WordPress dashboard.</p>

	<h2>Checks</h2>
	<ul style="list-style:disc;padding-left:20px">
		<li><?php echo $https ? 'OK: the site uses HTTPS.' : 'Fix: the site address is not HTTPS. Install an SSL certificate and set the WordPress and Site Address (Settings › General) to https://.'; ?></li>
		<li><?php echo $dir_ok ? 'OK: the private photo folder is ready.' : 'Fix: the private photo folder could not be created in wp-content/uploads. Check folder permissions.'; ?></li>
		<li>Email: reports are sent through the site’s normal email. If a test report does not arrive, install an SMTP plugin (for example WP Mail SMTP) so mail comes from a real mailbox.</li>
		<li><?php echo get_option( 'permalink_structure' ) ? 'OK: pretty permalinks are on.' : 'Note: plain permalinks are in use, so the address above uses ?ttc_est=app. That works, but Settings › Permalinks › “Post name” gives the tidier /' . esc_html( TTC_EST_SLUG ) . '/ address.'; ?></li>
	</ul>

	<h2>Adding staff</h2>
	<p>Prefer the portal page <a href="<?php echo esc_url( TTC_Est_Portal::app_url( 'users' ) ); ?>">Admin › Staff users</a> (<?php echo (int) $estimators; ?> estimators, <?php echo (int) $office; ?> admins). There you can create a login, set a password, and choose access:</p>
	<ul style="list-style:disc;padding-left:20px">
		<li><strong>Theatre Compliance Admin</strong> — sees every job, hiring, and can create Estimator logins.</li>
		<li><strong>Theatre Compliance Estimator</strong> — fills in assessments and job reports; sees only their own jobs. Does not see applications, onboarding or quotation requests.</li>
	</ul>
	<p>You can still use <a href="<?php echo esc_url( admin_url( 'user-new.php' ) ); ?>">Users › Add New</a> in WordPress if needed. Estimator/Admin staff cannot open the WordPress dashboard; they are sent to the portal. To remove access, disable the login in Staff users or change their WordPress role.</p>

	<h2>Job reports</h2>
	<p><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=ttc_report' ) ); ?>">Job Reports</a> lists every report synced to the site, with a View PDF link. In the portal, staff can preview a report, download it as a PDF and email it to the client with the PDF attached. Every photo in the PDF links to a full-size copy that opens in the browser without signing in. The links cannot be guessed, and they stop working if the report is deleted.</p>
	<p>The company name, address and footer printed on reports can be changed by a developer with the <code>ttc_report_company</code> filter.</p>

	<h2>Job applications and onboarding</h2>
	<p>Public job application form (no login — safe to share by email or WhatsApp): <a href="<?php echo esc_url( TTC_Est_HR::public_url( 'apply' ) ); ?>" target="_blank" rel="noopener"><code><?php echo esc_html( TTC_Est_HR::public_url( 'apply' ) ); ?></code></a>. Do <strong>not</strong> share <code>/estimator/</code> — that is the staff sign-in. Applications appear in the portal under <strong>Applications</strong>.</p>
	<p>For onboarding, office staff create a private link for each approved employee under <strong>Onboarding</strong> in the portal. Each link works once and expires. Tax File Numbers and bank details are stored encrypted using this site’s security keys. If the keys in wp-config.php are ever changed, stored TFN and bank details can no longer be read, so first add <code>define( 'TTC_HR_KEY', 'a long random phrase' );</code> to wp-config.php if you plan to change them, and keep that line.</p>
	<p>Largest upload this server accepts: <?php echo esc_html( size_format( wp_max_upload_size() ) ); ?>. Documents are sent one at a time, so each must be under this size (12 MB at most).</p>
	<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?><div class="notice notice-success"><p>Saved.</p></div><?php endif; ?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="ttc_hr_settings"><?php wp_nonce_field( 'ttc_hr_settings' ); ?>
		<p><label for="ttc_hr_notify"><strong>Email new applications and onboarding forms to</strong></label><br>
		<input id="ttc_hr_notify" name="ttc_hr_notify" type="text" class="regular-text" value="<?php echo esc_attr( (string) get_option( 'ttc_hr_notify', '' ) ); ?>" placeholder="<?php echo esc_attr( (string) get_option( 'admin_email' ) ); ?>"><br>
		<span class="description">Separate several addresses with commas. Left empty, the site admin email is used. The email only says something arrived and links to the portal; it never includes personal, bank or tax details.</span></p>
		<?php submit_button( 'Save', 'secondary', 'submit', false ); ?>
	</form>

	<h2>Estimator jobs and PDFs</h2>
	<p><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . TTC_Est_Store::POST_TYPE ) ); ?>">Estimator Jobs</a> lists every job synced to the site. View / Save PDF opens the job and its print window. Choose <em>Save as PDF</em> there. Deleted jobs go to the trash first and can be restored.</p>
	<p>Jobs and reports save on each device as staff type and sync here when the device is online. Photos are kept in <code>wp-content/uploads/ttc-estimator-private/</code>, which is blocked from direct web access on Apache/LiteSpeed/IIS. On an Nginx server, also add: <code>location ^~ /wp-content/uploads/ttc-estimator-private/ { deny all; }</code></p>
</div>
		<?php
	}
}
