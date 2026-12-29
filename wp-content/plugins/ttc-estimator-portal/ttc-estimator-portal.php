<?php
/**
 * Plugin Name:       Theatre Compliance Staff Portal
 * Description:       Private staff portal for Theatre Compliance: site assessments, job reports, job applications and employee onboarding. Staff sign in at /estimator/ and switch between the tools from the top menu. Work saves on the device and syncs to this website; job reports become PDFs that can be emailed to clients.
 * Version:           2.6.4
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * License:           GPL-2.0-or-later
 * Text Domain:       ttc-estimator
 */

defined( 'ABSPATH' ) || exit;

define( 'TTC_EST_VERSION', '2.6.4' );
define( 'TTC_EST_FILE', __FILE__ );
define( 'TTC_EST_DIR', plugin_dir_path( __FILE__ ) );

// The address staff use: https://yoursite/estimator/ . Can be changed in wp-config.php
// with define( 'TTC_EST_SLUG', 'something-else' ); then re-save Settings > Permalinks.
if ( ! defined( 'TTC_EST_SLUG' ) ) {
	define( 'TTC_EST_SLUG', 'estimator' );
}

require_once TTC_EST_DIR . 'includes/class-ttc-est-apps.php';
require_once TTC_EST_DIR . 'includes/class-ttc-est-roles.php';
require_once TTC_EST_DIR . 'includes/class-ttc-est-store.php';
require_once TTC_EST_DIR . 'includes/class-ttc-est-portal.php';
require_once TTC_EST_DIR . 'includes/class-ttc-est-api.php';
require_once TTC_EST_DIR . 'includes/class-ttc-est-report.php';
require_once TTC_EST_DIR . 'includes/class-ttc-est-hr-schema.php';
require_once TTC_EST_DIR . 'includes/class-ttc-est-hr.php';
require_once TTC_EST_DIR . 'includes/class-ttc-est-quote.php';
require_once TTC_EST_DIR . 'includes/class-ttc-est-staff.php';
require_once TTC_EST_DIR . 'includes/class-ttc-est-admin.php';

TTC_Est_Roles::init();
TTC_Est_Store::init();
TTC_Est_Portal::init();
TTC_Est_API::init();
TTC_Est_Staff::init();
TTC_Est_Admin::init();
TTC_Est_HR::init();
TTC_Est_Quote::init();

register_activation_hook( __FILE__, array( 'TTC_Est_Portal', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'TTC_Est_Portal', 'deactivate' ) );
