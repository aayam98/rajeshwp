<?php
/**
 * The two tools in the staff portal: the site assessment estimator and the Green Facility job report.
 */

defined( 'ABSPATH' ) || exit;

class TTC_Est_Apps {

	public static function all() {
		return array(
			'estimator' => array(
				'post_type' => 'ttc_assessment',
				'endpoint'  => 'assessments',
				'counter'   => 'ttc_est_last_number',
				'tab'       => 'Estimator',
				'template'  => 'estimator.php',
				'path'      => '',
				'plural'    => 'Estimator Jobs',
				'singular'  => 'Estimator Job',
				'icon'      => 'dashicons-clipboard',
				'position'  => 26,
			),
			'report'    => array(
				'post_type' => 'ttc_report',
				'endpoint'  => 'reports',
				'counter'   => 'ttc_report_last_number',
				'tab'       => 'Job reports',
				'template'  => 'report.php',
				'path'      => 'reports',
				'plural'    => 'Job Reports',
				'singular'  => 'Job Report',
				'icon'      => 'dashicons-media-document',
				'position'  => 27,
			),
		);
	}

	public static function get( $key ) {
		$all = self::all();
		return $all[ $key ] ?? null;
	}

	/** First auto-issued number for an app (estimator GF-E-3201+, reports GF-JR-2140+). */
	public static function number_start( $app ) {
		return 'report' === $app ? 2140 : 3201;
	}

	/** Staff-facing label, e.g. GF-E-3201 or GF-JR-2140. Empty when unnumbered. */
	public static function number_label( $n, $app = 'estimator' ) {
		$n = (int) $n;
		if ( $n < 1 ) {
			return '';
		}
		if ( 'report' === $app ) {
			return 'GF-JR-' . $n;
		}
		return 'GF-E-' . $n;
	}

	public static function by_post_type( $post_type ) {
		foreach ( self::all() as $key => $app ) {
			if ( $app['post_type'] === $post_type ) {
				return $key;
			}
		}
		return null;
	}

	public static function post_types() {
		return array_values( wp_list_pluck( self::all(), 'post_type' ) );
	}
}
