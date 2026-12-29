<?php
/**
 * Theatre Compliance job reports: saved data, the PDF, photo links and sending by email.
 */

defined( 'ABSPATH' ) || exit;

class TTC_Est_Report {

	const KEYS     = array( 'client', 'title', 'address', 'contact', 'phone', 'email', 'job', 'start', 'end', 'prepared', 'role', 'direct', 'office' );
	const PREPARED = array( 'prepared', 'role', 'direct', 'office' );
	const LABELS   = array(
		'client'  => 'Client / Facility',
		'title'   => 'Service Description',
		'address' => 'Property address',
		'contact' => 'Contact person',
		'phone'   => 'Client phone',
		'email'   => 'Client email',
		'job'     => 'Job number',
		'start'   => 'Start date',
		'end'     => 'Completion date',
	);
	const SEND_LIMIT = 40; // Emails per staff member per hour.

	/** Company details printed on the report. Change with the ttc_report_company filter. */
	public static function company() {
		return apply_filters(
			'ttc_report_company',
			array(
				'name'    => 'Theatre Compliance',
				'address' => 'Head Office: Ground Floor, 465 Victoria Avenue, Chatswood NSW 2067',
				'abn'     => 'ABN: 64 621 421 949',
				'contact' => '1800 112 708 · info@theatrecompliance.com.au',
				'footer'  => 'Theatre Compliance · Compliance for Life',
			)
		);
	}

	/* ---------- Saved data ---------- */

	public static function sanitize_state( $s ) {
		if ( ! is_array( $s ) ) {
			return new WP_Error( 'ttc_bad_state', 'The report data was not in the expected format.', array( 'status' => 400 ) );
		}
		$fields = array();
		$in     = is_array( $s['fields'] ?? null ) ? $s['fields'] : array();
		foreach ( self::KEYS as $k ) {
			$fields[ $k ] = TTC_Est_Store::clip( sanitize_text_field( (string) ( $in[ $k ] ?? '' ) ), 300 );
		}
		$sections = array();
		foreach ( array_slice( (array) ( $s['sections'] ?? array() ), 0, 60 ) as $sec ) {
			if ( ! is_array( $sec ) ) {
				continue;
			}
			$sections[] = array(
				'title' => TTC_Est_Store::clip( sanitize_text_field( (string) ( $sec['title'] ?? '' ) ), 200 ),
				'html'  => self::clean_html( TTC_Est_Store::clip( (string) ( $sec['html'] ?? '' ), 60000 ) ),
			);
		}
		$photos = array();
		foreach ( array_slice( (array) ( $s['photos'] ?? array() ), 0, 400 ) as $ph ) {
			$hash = is_array( $ph ) ? strtolower( (string) ( $ph['hash'] ?? '' ) ) : '';
			if ( ! preg_match( '/^[a-f0-9]{64}$/', $hash ) ) {
				continue;
			}
			$photos[] = array(
				'hash'    => $hash,
				'caption' => TTC_Est_Store::clip( sanitize_textarea_field( (string) ( $ph['caption'] ?? '' ) ), 600 ),
			);
		}
		return array(
			'v'        => 1,
			'fields'   => $fields,
			'sections' => $sections,
			'photos'   => $photos,
		);
	}

	/** True when the report has real content (not just Prepared-by defaults). */
	public static function has_content( $state ) {
		if ( ! is_array( $state ) ) {
			return false;
		}
		$fields = is_array( $state['fields'] ?? null ) ? $state['fields'] : array();
		foreach ( self::KEYS as $k ) {
			if ( in_array( $k, self::PREPARED, true ) ) {
				continue;
			}
			if ( '' !== trim( (string) ( $fields[ $k ] ?? '' ) ) ) {
				return true;
			}
		}
		if ( ! empty( $state['photos'] ) && is_array( $state['photos'] ) ) {
			return true;
		}
		foreach ( (array) ( $state['sections'] ?? array() ) as $sec ) {
			$html = is_array( $sec ) ? (string) ( $sec['html'] ?? '' ) : '';
			if ( '' !== trim( wp_strip_all_tags( $html ) ) ) {
				return true;
			}
		}
		return false;
	}

	/** Keeps simple formatting only: bold, italic, underline, lists, small headings and text size. */
	public static function clean_html( $html ) {
		$allowed = array(
			'b'      => array(),
			'strong' => array(),
			'i'      => array(),
			'em'     => array(),
			'u'      => array(),
			'p'      => array(),
			'div'    => array(),
			'br'     => array(),
			'ul'     => array(),
			'ol'     => array(),
			'li'     => array(),
			'h3'     => array(),
			'h4'     => array(),
			'span'   => array( 'style' => true ),
		);
		$html = wp_kses( $html, $allowed );
		return preg_replace_callback(
			'/<span\b[^>]*>/i',
			function ( $m ) {
				if ( preg_match( '/font-size:\s*(\d{1,2})px/i', $m[0], $size ) && (int) $size[1] >= 8 && (int) $size[1] <= 36 ) {
					return '<span style="font-size:' . (int) $size[1] . 'px">';
				}
				return '<span>';
			},
			$html
		);
	}

	public static function meta_from_state( $state ) {
		$f = $state['fields'];
		return array(
			'client'    => $f['client'],
			'site'      => $f['title'],
			'estimator' => $f['prepared'],
			'date'      => self::date_text( '' !== $f['end'] ? $f['end'] : $f['start'] ),
			'status'    => '',
		);
	}

	public static function date_text( $v ) {
		return preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', (string) $v, $m ) ? "$m[3]/$m[2]/$m[1]" : (string) $v;
	}

	/* ---------- Photo links (open without signing in, but cannot be guessed) ---------- */

	public static function signature( $uuid, $hash ) {
		return substr( hash_hmac( 'sha256', 'ttc-report-photo|' . $uuid . '|' . $hash, wp_salt( 'auth' ) ), 0, 32 );
	}

	public static function photo_link( $uuid, $hash ) {
		return add_query_arg(
			array(
				'ttc_img' => $uuid . '.' . $hash,
				's'       => self::signature( $uuid, $hash ),
			),
			TTC_Est_Portal::app_url()
		);
	}

	/** Serves one report photo full size to anyone holding a valid link from a PDF. */
	public static function serve_photo_link( $ref, $sig ) {
		$parts = explode( '.', (string) $ref );
		$uuid  = $parts[0] ?? '';
		$hash  = strtolower( $parts[1] ?? '' );
		$post  = ( TTC_Est_Store::valid_uuid( $uuid ) && preg_match( '/^[a-f0-9]{64}$/', $hash ) ) ? TTC_Est_Store::find( $uuid, 'report' ) : null;
		$path  = $post ? TTC_Est_Store::photo_path( $uuid, $hash ) : null;
		if ( ! $post || 'trash' === $post->post_status || ! $path || ! hash_equals( self::signature( $uuid, $hash ), (string) $sig ) ) {
			status_header( 404 );
			header( 'Content-Type: text/plain; charset=utf-8' );
			echo 'This photo is no longer available.';
			exit;
		}
		$types = array_flip( TTC_Est_Store::PHOTO_TYPES );
		$ext   = pathinfo( $path, PATHINFO_EXTENSION );
		status_header( 200 );
		header( 'Content-Type: ' . ( $types[ $ext ] ?? 'application/octet-stream' ) );
		header( 'Content-Length: ' . filesize( $path ) );
		header( 'Content-Disposition: inline; filename="report-photo.' . $ext . '"' );
		header( 'Cache-Control: public, max-age=86400' );
		header( 'X-Robots-Tag: noindex, nofollow' );
		header( 'X-Content-Type-Options: nosniff' );
		readfile( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}

	/* ---------- PDF ---------- */

	private static function load_dompdf() {
		if ( ! class_exists( '\Dompdf\Dompdf' ) ) {
			require_once TTC_EST_DIR . 'lib/vendor/autoload.php';
		}
	}

	public static function pdf_filename( $post ) {
		$state  = TTC_Est_Store::get_state( $post );
		$client = preg_replace( '/[^A-Za-z0-9 _-]+/', '', (string) ( $state['fields']['client'] ?? '' ) );
		$client = trim( preg_replace( '/\s+/', ' ', $client ) );
		// Client-facing PDF name: no internal TC-JR reference.
		$parts = array_filter( array( 'Theatre Compliance Job Report', substr( $client, 0, 50 ) ) );
		return implode( ' - ', $parts ) . '.pdf';
	}

	/** Builds the PDF and returns its bytes, or a WP_Error. */
	public static function pdf( $post ) {
		if ( function_exists( 'wp_raise_memory_limit' ) ) {
			wp_raise_memory_limit( 'image' );
		}
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 180 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		}
		self::load_dompdf();
		$uuid = (string) get_post_meta( $post->ID, '_ttc_uuid', true );
		$html = self::pdf_html( $post, $uuid );
		try {
			$options = new \Dompdf\Options();
			$options->set( 'isRemoteEnabled', false );
			$options->set( 'isHtml5ParserEnabled', true );
			$options->set( 'defaultFont', 'DejaVu Sans' );
			$options->set( 'tempDir', get_temp_dir() );
			$options->set( 'chroot', array( TTC_Est_Store::base_dir(), TTC_EST_DIR . 'app/assets' ) );
			$options->set( 'dpi', 96 );
			$dompdf = new \Dompdf\Dompdf( $options );
			$dompdf->setPaper( 'A4', 'portrait' );
			$dompdf->loadHtml( $html, 'UTF-8' );
			$dompdf->render();
			$canvas = $dompdf->getCanvas();
			$font   = $dompdf->getFontMetrics()->getFont( 'DejaVu Sans', 'normal' );
			$canvas->page_text( $canvas->get_width() - 105, $canvas->get_height() - 30, 'Page {PAGE_NUM} of {PAGE_COUNT}', $font, 7.5, array( 0.39, 0.46, 0.42 ) );
			return $dompdf->output();
		} catch ( \Throwable $e ) {
			return new WP_Error( 'ttc_pdf', 'The PDF could not be created: ' . $e->getMessage(), array( 'status' => 500 ) );
		}
	}

	private static function e( $text ) {
		return esc_html( (string) $text );
	}

	/** Image size that fits a box without stretching, in millimetres. */
	private static function fit( $path, $max_w, $max_h ) {
		$size = @getimagesize( $path ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		if ( ! $size || ! $size[0] || ! $size[1] ) {
			return array( $max_w, $max_h );
		}
		$scale = min( $max_w / $size[0], $max_h / $size[1] );
		return array( round( $size[0] * $scale, 1 ), round( $size[1] * $scale, 1 ) );
	}

	public static function pdf_html( $post, $uuid ) {
		$state   = TTC_Est_Store::get_state( $post );
		$f       = wp_parse_args( (array) ( $state['fields'] ?? array() ), array_fill_keys( self::KEYS, '' ) );
		$co      = self::company();
		$logo    = TTC_EST_DIR . 'app/assets/logo.png';
		$dates   = implode( ' to ', array_filter( array( self::date_text( $f['start'] ), self::date_text( $f['end'] ) ) ) );
		$photos  = array_values( (array) ( $state['photos'] ?? array() ) );
		foreach ( $photos as $i => $ph ) {
			$photos[ $i ]['n'] = $i + 1;
		}
		$e       = array( __CLASS__, 'e' );

		ob_start();
		?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title><?php echo $e( self::pdf_filename( $post ) ); ?></title><style>
@page { margin: 15mm 14mm 20mm 14mm; }
body { font-family: "DejaVu Sans", sans-serif; font-size: 10pt; color: #24352c; line-height: 1.45; }
#footer { position: fixed; left: 0; right: 0; bottom: -12mm; height: 8mm; border-top: 1px solid #c8d5cc; padding-top: 2mm; font-size: 7.5pt; color: #64766a; }
.cover { text-align: center; page-break-after: always; }
.cover .brand { width: 178mm; margin-top: 4mm; }
.kicker { color: #477b43; font-weight: bold; letter-spacing: 0.5pt; }
.cover .kicker { font-size: 19pt; margin-top: 24mm; }
.cover .client { font-size: 25pt; font-weight: bold; margin-top: 8mm; color: #173e2b; }
.cover .service { font-size: 16pt; font-weight: bold; margin-top: 4mm; color: #235536; }
.cover .line2 { font-size: 11.5pt; margin-top: 3mm; }
.cover .company { position: absolute; left: 0; right: 0; bottom: 6mm; border-top: 3px solid #47843b; padding-top: 4mm; font-size: 10.5pt; }
.cover .company small { font-size: 9pt; color: #4d6253; }
.mini { width: 82mm; float: right; }
h2 { color: #235536; font-size: 14pt; margin: 0 0 3mm; }
.details-head { margin-bottom: 4mm; }
table.details { border-collapse: collapse; margin: 2mm 0 2mm; }
table.details td { padding: 1.2mm 4mm 1.2mm 0; vertical-align: top; }
table.details td.k { font-weight: bold; white-space: nowrap; }
.section { margin-top: 6mm; }
.section h2 { page-break-after: avoid; }
.section .body p, .section .body div { margin: 0 0 2mm; }
.section .body h3 { font-size: 11.5pt; margin: 3mm 0 1.5mm; }
.section .body h4 { font-size: 10.5pt; margin: 3mm 0 1.5mm; }
.section .body ul, .section .body ol { margin: 0 0 2mm 6mm; padding-left: 4mm; }
.prepared { margin-top: 8mm; border-top: 2px solid #47843b; padding-top: 3mm; page-break-inside: avoid; }
.photopage { page-break-before: always; }
.photopage .mini-left { width: 70mm; }
table.grid { width: 100%; border-collapse: collapse; margin-top: 3mm; }
table.grid td { width: 50%; padding: 2mm 2mm 4mm; vertical-align: top; }
.imgbox { height: 84mm; background: #f0f4f1; text-align: center; }
.imgbox a { text-decoration: none; }
.cap { margin-top: 1.5mm; font-size: 9pt; white-space: pre-wrap; }
.open { margin-top: 0.8mm; font-size: 8pt; }
.open a { color: #2a6a3a; }
.missing { color: #8a998f; font-size: 9pt; padding-top: 38mm; }
</style></head><body>
<div id="footer"><?php echo $e( $co['footer'] ); ?></div>

<div class="cover">
	<img class="brand" src="<?php echo $e( $logo ); ?>" alt="">
	<div class="kicker">JOB REPORT by THEATRE COMPLIANCE</div>
	<div class="client"><?php echo $e( '' !== $f['client'] ? $f['client'] : 'Client / Facility name' ); ?></div>
		<?php if ( '' !== $f['title'] ) : ?><div class="service"><?php echo $e( $f['title'] ); ?></div><?php endif; ?>
		<?php if ( '' !== $f['address'] ) : ?><div class="line2"><?php echo $e( $f['address'] ); ?></div><?php endif; ?>
		<?php if ( '' !== $dates ) : ?><div class="line2"><?php echo $e( $dates ); ?></div><?php endif; ?>
	<div class="company"><?php echo $e( $co['name'] ); ?><br><small><?php echo $e( $co['address'] ); ?><br><?php echo $e( $co['abn'] ?? '' ); ?><br><?php echo $e( $co['contact'] ); ?></small></div>
</div>

<div>
	<img class="mini" src="<?php echo $e( $logo ); ?>" alt="">
	<div class="details-head"><div class="kicker">JOB REPORT</div><h2>Client &amp; job details</h2></div>
	<div style="clear:both"></div>
	<table class="details">
		<?php
		foreach ( self::LABELS as $k => $label ) {
			if ( '' === $f[ $k ] ) {
				continue;
			}
			$val = in_array( $k, array( 'start', 'end' ), true ) ? self::date_text( $f[ $k ] ) : $f[ $k ];
			echo '<tr><td class="k">' . $e( $label ) . ':</td><td>' . $e( $val ) . '</td></tr>';
		}
		?>
	</table>
		<?php
		foreach ( (array) ( $state['sections'] ?? array() ) as $sec ) {
			$body = self::clean_html( (string) ( $sec['html'] ?? '' ) );
			if ( '' === trim( wp_strip_all_tags( $body ) ) ) {
				continue;
			}
			echo '<div class="section"><h2>' . $e( $sec['title'] ?? '' ) . '</h2><div class="body">' . $body . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- cleaned by clean_html().
		}
		$prep = array_filter( array( $f['prepared'], $f['role'], $f['direct'], $f['office'] ), 'strlen' );
		if ( $prep ) {
			echo '<div class="prepared"><h2>Prepared by</h2>';
			foreach ( $prep as $line ) {
				echo '<div>' . $e( $line ) . '</div>';
			}
			echo '</div>';
		}
		?>
</div>

		<?php
		foreach ( array_chunk( $photos, 4 ) as $group ) {
			echo '<div class="photopage"><img class="mini-left" src="' . $e( $logo ) . '" alt=""><div class="kicker">THEATRE COMPLIANCE</div><h2>Photographic documentation</h2><table class="grid">';
			foreach ( array_chunk( $group, 2 ) as $row ) {
				echo '<tr>';
				foreach ( array( 0, 1 ) as $c ) {
					echo '<td>';
					if ( isset( $row[ $c ] ) ) {
						$ph   = $row[ $c ];
						$n    = (int) $ph['n'];
						$path = TTC_Est_Store::photo_path( $uuid, $ph['hash'] );
						if ( $path ) {
							$link       = self::photo_link( $uuid, $ph['hash'] );
							list( $w, $h ) = self::fit( $path, 86, 82 );
							$pad        = max( 0, round( ( 84 - $h ) / 2, 1 ) );
							echo '<div class="imgbox"><a href="' . esc_url( $link ) . '" target="_blank"><img src="' . $e( $path ) . '" style="width:' . $w . 'mm;height:' . $h . 'mm;margin-top:' . $pad . 'mm" alt="Photo ' . (int) $n . '"></a></div>';
							if ( '' !== ( $ph['caption'] ?? '' ) ) {
								echo '<div class="cap">' . $e( $ph['caption'] ) . '</div>';
							}
							echo '<div class="open"><a href="' . esc_url( $link ) . '" target="_blank">Open full-size photo ' . (int) $n . '</a></div>';
						} else {
							echo '<div class="imgbox"><div class="missing">Photo ' . (int) $n . ' has not finished uploading.</div></div>';
						}
					}
					echo '</td>';
				}
				echo '</tr>';
			}
			echo '</table></div>';
		}
		?>
</body></html>
		<?php
		return (string) ob_get_clean();
	}

	/* ---------- Sending ---------- */

	public static function send( $post, $body ) {
		$user  = wp_get_current_user();
		$key   = 'ttc_send_' . $user->ID;
		$count = (int) get_transient( $key );
		if ( $count >= self::SEND_LIMIT ) {
			return new WP_Error( 'ttc_send_limit', 'Too many reports sent in the last hour. Try again later.', array( 'status' => 429 ) );
		}
		$clean_list = function ( $list ) {
			$out = array();
			foreach ( array_slice( (array) $list, 0, 10 ) as $addr ) {
				$addr = sanitize_email( (string) $addr );
				if ( $addr && is_email( $addr ) ) {
					$out[] = $addr;
				}
			}
			return array_values( array_unique( $out ) );
		};
		$to  = $clean_list( $body['to'] ?? array() );
		$cc  = $clean_list( $body['cc'] ?? array() );
		$bad = count( (array) ( $body['to'] ?? array() ) ) + count( (array) ( $body['cc'] ?? array() ) ) - count( $to ) - count( $cc );
		if ( ! $to ) {
			return new WP_Error( 'ttc_send_to', 'Add at least one valid email address.', array( 'status' => 400 ) );
		}
		if ( $bad > 0 ) {
			return new WP_Error( 'ttc_send_to', 'One of the email addresses is not valid.', array( 'status' => 400 ) );
		}
		$subject = TTC_Est_Store::clip( sanitize_text_field( (string) ( $body['subject'] ?? '' ) ), 200 );
		$message = TTC_Est_Store::clip( sanitize_textarea_field( (string) ( $body['message'] ?? '' ) ), 8000 );
		if ( '' === $subject ) {
			$subject = 'Job report';
		}

		$pdf = self::pdf( $post );
		if ( is_wp_error( $pdf ) ) {
			return $pdf;
		}
		$dir  = trailingslashit( get_temp_dir() ) . 'ttc-report-' . wp_generate_password( 12, false );
		$file = $dir . '/' . self::pdf_filename( $post );
		if ( ! wp_mkdir_p( $dir ) || false === file_put_contents( $file, $pdf ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
			return new WP_Error( 'ttc_send_file', 'The PDF could not be prepared for sending.', array( 'status' => 500 ) );
		}

		$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
		foreach ( $cc as $addr ) {
			$headers[] = 'Cc: ' . $addr;
		}
		if ( $user->user_email && is_email( $user->user_email ) ) {
			$headers[] = 'Reply-To: ' . $user->display_name . ' <' . $user->user_email . '>';
			if ( ! empty( $body['copyMe'] ) ) {
				$headers[] = 'Bcc: ' . $user->user_email;
			}
		}

		$error  = '';
		$listen = function ( $wp_error ) use ( &$error ) {
			$error = $wp_error instanceof WP_Error ? $wp_error->get_error_message() : 'unknown error';
		};
		add_action( 'wp_mail_failed', $listen );
		$ok = wp_mail( $to, $subject, $message, $headers, array( $file ) );
		remove_action( 'wp_mail_failed', $listen );
		@unlink( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		@rmdir( $dir ); // phpcs:ignore WordPress.PHP.NoSilencedErrors

		if ( ! $ok ) {
			return new WP_Error(
				'ttc_send_failed',
				'The website could not send the email' . ( $error ? ' (' . $error . ')' : '' ) . '. Check the site’s email settings; an SMTP plugin is recommended.',
				array( 'status' => 500 )
			);
		}

		set_transient( $key, $count + 1, HOUR_IN_SECONDS );
		$log   = get_post_meta( $post->ID, '_ttc_sent_log', true );
		$log   = is_array( $log ) ? $log : array();
		$log[] = array(
			'at' => (int) round( microtime( true ) * 1000 ),
			'to' => implode( ', ', array_merge( $to, $cc ) ),
			'by' => $user->ID,
		);
		update_post_meta( $post->ID, '_ttc_sent_log', array_slice( $log, -50 ) );
		return array( 'sent' => TTC_Est_Store::last_sent( $post ) );
	}
}
