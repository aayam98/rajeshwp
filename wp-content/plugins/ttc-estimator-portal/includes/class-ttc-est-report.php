<?php
/**
 * Green Facility job reports: cleaning saved data, the PDF, photo links and sending by email.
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
				'name'    => 'Green Facility Pty Ltd',
				'address' => 'Head Office: Ground Floor, 465 Victoria Avenue, Chatswood NSW 2067',
				'contact' => '1800 112 708 · customer@greenfacility.com.au',
				'footer'  => 'Green Facility Pty Ltd · Quality · Maintenance · Compliance',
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

	public static function pdf_filename( $post, $version = 1 ) {
		$state  = TTC_Est_Store::get_state( $post );
		$client = preg_replace( '/[^A-Za-z0-9 _-]+/', '', (string) ( $state['fields']['client'] ?? '' ) );
		$client = trim( preg_replace( '/\s+/', ' ', $client ) );
		// Client-facing PDF name: no internal GF-JR reference.
		$parts = array_filter( array( 'Green Facility Job Report', substr( $client, 0, 50 ) ) );
		$name  = implode( ' - ', $parts );
		if ( 2 === (int) $version ) {
			$name .= ' (v2)';
		}
		return $name . '.pdf';
	}

	/** Builds the PDF and returns its bytes, or a WP_Error. $version selects one of two designs (1 or 2), same data. */
	public static function pdf( $post, $version = 1 ) {
		$version = ( 2 === (int) $version ) ? 2 : 1;
		if ( function_exists( 'wp_raise_memory_limit' ) ) {
			wp_raise_memory_limit( 'image' );
		}
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 180 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		}
		self::load_dompdf();
		$uuid = (string) get_post_meta( $post->ID, '_ttc_uuid', true );
		$html = self::pdf_html( $post, $uuid, $version );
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
			$w      = $canvas->get_width();
			$h      = $canvas->get_height();
			$ink    = array( 0.35, 0.44, 0.39 );
			$co     = self::company();
			$canvas->page_script(
				static function ( $page, $pages, $pdf ) use ( $font, $ink, $w, $h, $co ) {
					$page = (int) $page;
					// Both designs open with a dedicated, full-bleed cover page that carries its own closing band: no running footer there.
					if ( 1 === $page ) {
						return;
					}
					$pdf->line( 40, $h - 36, $w - 40, $h - 36, array( 0.78, 0.86, 0.80 ), 0.7 );
					$pdf->text( 40, $h - 24, $co['footer'], $font, 8, $ink );
					$pdf->text( $w - 112, $h - 24, 'Page ' . $page . ' of ' . (int) $pages, $font, 8, $ink );
				}
			);
			$bytes = $dompdf->output();
			// Ask viewers that honour it to open photo links in a new tab.
			$stamped = preg_replace( '#(/S /URI\s*/URI \((?:\\\\.|[^\\\\)])*\))#', "$1\n/NewWindow true", $bytes );
			return is_string( $stamped ) ? $stamped : $bytes;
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

	/** Long date for the PDF only. The form still stores Y-m-d. */
	private static function pdf_date( $v ) {
		if ( preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', (string) $v, $m ) ) {
			$ts = gmmktime( 0, 0, 0, (int) $m[2], (int) $m[3], (int) $m[1] );
			return gmdate( 'j F Y', $ts );
		}
		return trim( (string) $v );
	}

	/** One particulars table. A pair with a blank side becomes a full-width row. */
	private static function pdf_spec( $rows, $heading = '' ) {
		$html = '';
		$i    = 0;
		foreach ( $rows as $row ) {
			$vals = array( $row['v'] ?? '', $row['v1'] ?? '', $row['v2'] ?? '' );
			$any  = false;
			foreach ( $vals as $val ) {
				if ( '' !== trim( (string) $val ) ) {
					$any = true;
					break;
				}
			}
			if ( ! $any ) {
				continue;
			}
			$band = ( 0 === $i % 2 ) ? 'a' : 'b';
			++$i;
			if ( ! empty( $row['full'] ) ) {
				$html .= '<tr><td class="k ' . $band . '">' . self::e( $row['k'] ) . '</td><td class="v ' . $band . '" colspan="3">' . self::e( $row['v'] ) . '</td></tr>';
				continue;
			}
			$html .= '<tr>'
				. '<td class="k ' . $band . '">' . self::e( $row['k1'] ) . '</td><td class="v ' . $band . '">' . self::e( $row['v1'] ) . '</td>'
				. '<td class="k ' . $band . '">' . self::e( $row['k2'] ) . '</td><td class="v ' . $band . '">' . self::e( $row['v2'] ) . '</td>'
				. '</tr>';
		}
		if ( '' === $html && '' === $heading ) {
			return '';
		}
		$head = '' !== $heading ? '<tr><td class="h" colspan="4">' . self::e( $heading ) . '</td></tr>' : '';
		$cls  = 'spec' . ( '' !== $heading ? ' sign' : '' );
		return '<table class="' . $cls . '"><colgroup><col style="width:34mm"><col><col style="width:34mm"><col></colgroup>' . $head . $html . '</table>';
	}

	private static function pdf_mast( $logo, $client ) {
		$who = '' !== $client ? $client : 'Job report';
		return '<table class="mast"><tr>'
			. '<td class="mast-logo"><img src="' . self::e( $logo ) . '" alt=""></td>'
			. '<td class="mast-meta"><div class="kicker">Job report</div><div class="mast-who">' . self::e( $who ) . '</div></td>'
			. '</tr></table><div class="rule"></div>';
	}

	/** $version 1 = Classic (cover page, boxed tables); 2 = Modern (banner, card layout). Same data either way. */
	public static function pdf_html( $post, $uuid, $version = 1 ) {
		return 2 === (int) $version ? self::pdf_html_v2( $post, $uuid ) : self::pdf_html_v1( $post, $uuid );
	}

	private static function pdf_html_v1( $post, $uuid ) {
		$state  = TTC_Est_Store::get_state( $post );
		$f      = wp_parse_args( (array) ( $state['fields'] ?? array() ), array_fill_keys( self::KEYS, '' ) );
		$logo   = TTC_EST_DIR . 'app/assets/gf_logo.png';
		$client  = trim( (string) $f['client'] );
		$service = trim( (string) preg_replace( '/\s*[—–-]\s*Job Progress Report\s*$/u', '', (string) $f['title'] ) );
		$start  = self::pdf_date( $f['start'] );
		$end    = self::pdf_date( $f['end'] );
		$photos = array_values( (array) ( $state['photos'] ?? array() ) );
		foreach ( $photos as $i => $ph ) {
			$photos[ $i ]['n'] = $i + 1;
		}
		$e = array( __CLASS__, 'e' );

		$spec_rows = array(
			array( 'full' => true, 'k' => 'Client / facility', 'v' => $client ),
			array( 'full' => true, 'k' => 'Service', 'v' => trim( (string) $f['title'] ) ),
			array( 'full' => true, 'k' => 'Property address', 'v' => trim( (string) $f['address'] ) ),
		);
		$pairs = array(
			array( 'Contact person', trim( (string) $f['contact'] ), 'Phone', trim( (string) $f['phone'] ) ),
			array( 'Email', trim( (string) $f['email'] ), 'Job number', trim( (string) $f['job'] ) ),
			array( 'Start date', self::pdf_date( $f['start'] ), 'Completion date', self::pdf_date( $f['end'] ) ),
		);
		foreach ( $pairs as $pair ) {
			$left  = '' !== $pair[1];
			$right = '' !== $pair[3];
			if ( ! $left && ! $right ) {
				continue;
			}
			if ( $left && $right ) {
				$spec_rows[] = array( 'k1' => $pair[0], 'v1' => $pair[1], 'k2' => $pair[2], 'v2' => $pair[3] );
			} else {
				$spec_rows[] = array( 'full' => true, 'k' => $left ? $pair[0] : $pair[2], 'v' => $left ? $pair[1] : $pair[3] );
			}
		}

		$sections = array();
		foreach ( (array) ( $state['sections'] ?? array() ) as $sec ) {
			$body = self::clean_html( (string) ( $sec['html'] ?? '' ) );
			if ( '' === trim( wp_strip_all_tags( $body ) ) ) {
				continue;
			}
			$title = trim( (string) ( $sec['title'] ?? '' ) );
			$sections[] = array(
				'title' => '' !== $title ? $title : 'Report',
				'html'  => $body,
			);
		}

		$prep_pairs = array(
			array( 'Name', trim( (string) $f['prepared'] ), 'Position', trim( (string) $f['role'] ) ),
			array( 'Direct phone', trim( (string) $f['direct'] ), 'Email', trim( (string) $f['office'] ) ),
		);
		$prep_rows = array();
		foreach ( $prep_pairs as $pair ) {
			$left  = '' !== $pair[1];
			$right = '' !== $pair[3];
			if ( ! $left && ! $right ) {
				continue;
			}
			if ( $left && $right ) {
				$prep_rows[] = array( 'k1' => $pair[0], 'v1' => $pair[1], 'k2' => $pair[2], 'v2' => $pair[3] );
			} else {
				$prep_rows[] = array( 'full' => true, 'k' => $left ? $pair[0] : $pair[2], 'v' => $left ? $pair[1] : $pair[3] );
			}
		}

		ob_start();
		?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title><?php echo $e( self::pdf_filename( $post ) ); ?></title><style>
@page { margin: 14mm 14mm 16mm 14mm; }
body { font-family: "DejaVu Sans", sans-serif; font-size: 10pt; color: #1a2b22; line-height: 1.45; }
img { border: 0; }
table { border-collapse: collapse; }
.kicker { font-size: 8pt; font-weight: bold; letter-spacing: 1.4pt; text-transform: uppercase; color: #47843b; }
.rule { border-top: 1.5pt solid #47843b; height: 0; margin: 0 0 4mm; }
.cover { page-break-after: always; }
table.cover-split { width: 100%; border-collapse: collapse; }
table.cover-split td.cs-mid { height: 258mm; background: #143526; text-align: center; vertical-align: middle; padding: 0 30mm; }
.cover-badge { display: block; width: 116mm; margin: 0 auto 9mm; background: #ffffff; padding: 7mm 9mm; }
.cover-logo { display: block; width: 98mm; height: 30.5mm; margin: 0 auto; }
.cover-rule { width: 24mm; height: 1.6pt; background: #8fd19e; margin: 7mm auto 0; }
.cover-kicker { margin: 7mm 0 0; font-size: 12pt; font-weight: bold; letter-spacing: 2.6pt; text-transform: uppercase; color: #8fd19e; }
.cover-client { margin: 6mm 0 0; font-size: 26pt; line-height: 1.22; font-weight: bold; color: #ffffff; }
.cover-service { margin: 4.5mm 0 0; font-size: 14.5pt; line-height: 1.3; font-weight: normal; color: #cdebd3; }
.cover-address { margin: 6mm 0 0; font-size: 11.5pt; line-height: 1.4; color: #d7e8da; }
.cover-dates { margin: 9mm 0 0; font-size: 9pt; letter-spacing: 0.8pt; text-transform: uppercase; color: #9fc3a8; }
.cover-co-name { margin: 14mm 0 0; font-size: 11.5pt; font-weight: bold; color: #ffffff; }
.cover-co-contact { margin: 2.5mm 0 0; font-size: 10pt; color: #cdebd3; }
table.spec { width: 100%; margin: 0 0 1mm; }
table.spec td { border: 0.6pt solid #d3e0d6; padding: 2.6mm 3.4mm; vertical-align: middle; }
table.spec td.k { width: 36mm; font-size: 8pt; font-weight: bold; letter-spacing: 0.3pt; color: #1c4632; }
table.spec td.v { font-size: 10pt; color: #1a2b22; }
table.spec td.a { background: #f4f7f5; }
table.spec td.b { background: #ffffff; }
table.mast { width: 100%; margin: 0 0 2mm; }
table.mast td { vertical-align: middle; }
.mast-logo { width: 72mm; }
.mast-logo img { width: 68mm; height: 21.2mm; }
.mast-meta { text-align: right; }
.mast-who { font-size: 11pt; font-weight: bold; color: #143526; margin-top: 0.8mm; }
h2 { font-size: 13pt; line-height: 1.2; font-weight: bold; color: #143526; margin: 0 0 1mm; padding: 0 0 1.2mm; border-bottom: 1.25pt solid #143526; page-break-after: avoid; }
.block { margin: 4mm 0 0; }
.block.keep { page-break-inside: avoid; }
.prose { font-size: 10pt; line-height: 1.35; color: #24352c; margin-top: 1.4mm; }
.prose p, .prose div { margin: 0 0 0.8mm; }
.prose h3 { font-size: 11pt; color: #1c4632; margin: 2mm 0 0.8mm; page-break-after: avoid; }
.prose h4 { font-size: 10.5pt; color: #1c4632; margin: 1.6mm 0 0.6mm; page-break-after: avoid; }
.prose ul, .prose ol { margin: 0.4mm 0 0.8mm; padding-left: 4.5mm; }
.prose li { margin: 0; padding: 0; }
table.sign { width: 100%; margin-top: 4mm; page-break-inside: avoid; }
table.sign td.h { background: #143526; color: #ffffff; font-size: 11pt; font-weight: bold; padding: 2.6mm 3.2mm; border: 0.6pt solid #143526; }
.sheet { page-break-inside: auto; }
.photopage { page-break-before: always; }
.photo-note { margin: 1.5mm 0 3mm; font-size: 9pt; color: #5c6f64; }
table.shots { width: 100%; }
table.shots td.shot { width: 33.33%; vertical-align: top; padding: 0 1.5mm 5mm; }
table.shots td.l { padding-left: 0; }
table.shots td.r { padding-right: 0; }
.frame { height: 52mm; background: #f7faf8; border: 0.6pt solid #d3e0d6; text-align: center; }
.cap { margin-top: 1.6mm; min-height: 6mm; font-size: 8.5pt; line-height: 1.35; color: #1a2b22; white-space: pre-wrap; }
.num { font-weight: bold; color: #1c4632; }
.open { margin-top: 0.8mm; font-size: 8pt; }
.open a { color: #2a6a3a; text-decoration: underline; }
.frame a { text-decoration: none; }
.missing { color: #7d9486; font-size: 9pt; padding-top: 20mm; }
</style></head><body>

<div class="cover">
	<table class="cover-split"><tr>
		<td class="cs-mid">
			<div class="cover-badge"><img class="cover-logo" src="<?php echo $e( $logo ); ?>" alt=""></div>
			<div class="cover-rule"></div>
			<div class="cover-kicker">Job Report</div>
			<div class="cover-client"><?php echo $e( '' !== $client ? $client : 'Client / facility' ); ?></div>
			<?php if ( '' !== $service ) : ?><div class="cover-service"><?php echo $e( $service ); ?></div><?php endif; ?>
			<?php if ( '' !== trim( (string) $f['address'] ) ) : ?><div class="cover-address"><?php echo $e( $f['address'] ); ?></div><?php endif; ?>
			<?php
			$cover_dates = trim( ( '' !== $start ? 'Started ' . $start : '' ) . ( '' !== $start && '' !== $end ? '   ·   ' : '' ) . ( '' !== $end ? 'Completed ' . $end : '' ) );
			?>
			<?php if ( '' !== $cover_dates ) : ?><div class="cover-dates"><?php echo $e( $cover_dates ); ?></div><?php endif; ?>
			<div class="cover-co-name"><?php echo $e( self::company()['name'] ); ?></div>
			<div class="cover-co-contact"><?php echo $e( self::company()['contact'] ); ?></div>
		</td>
	</tr></table>
</div>

		<?php
		$spec_html = self::pdf_spec( $spec_rows );
		$has_body  = '' !== $spec_html || $sections || $prep_rows;
		if ( $has_body ) {
			echo '<div class="sheet">';
			echo self::pdf_mast( $logo, $client ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pdf_mast().
			if ( '' !== $spec_html ) {
				echo '<h2>Client &amp; job details</h2>' . $spec_html; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pdf_spec().
			}
			foreach ( $sections as $sec ) {
				$html = preg_replace( '/<li\b([^>]*)>\s*(?:[-–—•]\s*)+/u', '<li$1>', $sec['html'] );
				$lines = preg_match_all( '/<(?:p|div|li|br|h3|h4)\b/i', $html );
				$keep  = ( strlen( wp_strip_all_tags( $html ) ) < 1600 && $lines < 22 ) ? ' keep' : '';
				echo '<div class="block' . $keep . '"><h2>' . $e( $sec['title'] ) . '</h2><div class="prose">' . $html . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- cleaned by clean_html().
			}
			if ( $prep_rows ) {
				echo self::pdf_spec( $prep_rows, 'Prepared by' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pdf_spec().
			}
			echo '</div>';
		}

		$pages = array_chunk( $photos, 6 );
		foreach ( $pages as $group ) {
			$from = (int) $group[0]['n'];
			$to   = (int) $group[ count( $group ) - 1 ]['n'];
			$span = $from === $to ? 'Photograph ' . $from : 'Photographs ' . $from . '–' . $to;
			echo '<div class="photopage">';
			echo self::pdf_mast( $logo, $client ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pdf_mast().
			echo '<h2>Photographic documentation</h2><div class="photo-note">' . $e( $span ) . '</div><table class="shots">';
			foreach ( array_chunk( $group, 3 ) as $row ) {
				echo '<tr>';
				foreach ( array( 0, 1, 2 ) as $c ) {
					$edge = 0 === $c ? 'l' : ( 2 === $c ? 'r' : 'm' );
					echo '<td class="shot ' . $edge . '">';
					if ( isset( $row[ $c ] ) ) {
						$ph   = $row[ $c ];
						$n    = (int) $ph['n'];
						$path = TTC_Est_Store::photo_path( $uuid, $ph['hash'] );
						$cap  = trim( (string) ( $ph['caption'] ?? '' ) );
						$link = self::photo_link( $uuid, $ph['hash'] );
						if ( $path ) {
							$box = 48;
							list( $iw, $ih ) = self::fit( $path, 54, $box );
							$pad = max( 0, round( ( 52 - $ih ) / 2, 1 ) );
							echo '<div class="frame"><a href="' . esc_url( $link ) . '" target="_blank"><img src="' . $e( $path ) . '" style="width:' . $iw . 'mm;height:' . $ih . 'mm;margin-top:' . $pad . 'mm" alt=""></a></div>';
						} else {
							echo '<div class="frame"><div class="missing">Photograph ' . $n . ' is not available yet.</div></div>';
						}
						echo '<div class="cap"><span class="num">' . sprintf( '%02d', $n ) . '</span>' . ( '' !== $cap ? '   ' . $e( $cap ) : '' ) . '</div>';
						if ( $path ) {
							echo '<div class="open"><a href="' . esc_url( $link ) . '" target="_blank">Open full-size photo ' . $n . '</a></div>';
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

	/** Design 2: banner-led single-flow layout (no separate cover page), borderless info grid, card-style sections. */
	private static function pdf_html_v2( $post, $uuid ) {
		$state   = TTC_Est_Store::get_state( $post );
		$f       = wp_parse_args( (array) ( $state['fields'] ?? array() ), array_fill_keys( self::KEYS, '' ) );
		$logo    = TTC_EST_DIR . 'app/assets/gf_logo.png';
		$client  = trim( (string) $f['client'] );
		$service = trim( (string) preg_replace( '/\s*[—–-]\s*Job Progress Report\s*$/u', '', (string) $f['title'] ) );
		$start   = self::pdf_date( $f['start'] );
		$end     = self::pdf_date( $f['end'] );
		$photos  = array_values( (array) ( $state['photos'] ?? array() ) );
		foreach ( $photos as $i => $ph ) {
			$photos[ $i ]['n'] = $i + 1;
		}
		$e = array( __CLASS__, 'e' );

		$grid_cells = array(
			array( 'label' => 'Contact person', 'value' => trim( (string) $f['contact'] ) ),
			array( 'label' => 'Phone', 'value' => trim( (string) $f['phone'] ) ),
			array( 'label' => 'Email', 'value' => trim( (string) $f['email'] ) ),
			array( 'label' => 'Job number', 'value' => trim( (string) $f['job'] ) ),
			array( 'label' => 'Start date', 'value' => self::pdf_date( $f['start'] ) ),
			array( 'label' => 'Completion date', 'value' => self::pdf_date( $f['end'] ) ),
		);

		$sections = array();
		foreach ( (array) ( $state['sections'] ?? array() ) as $sec ) {
			$body = self::clean_html( (string) ( $sec['html'] ?? '' ) );
			if ( '' === trim( wp_strip_all_tags( $body ) ) ) {
				continue;
			}
			$title      = trim( (string) ( $sec['title'] ?? '' ) );
			$sections[] = array(
				'title' => '' !== $title ? $title : 'Report',
				'html'  => $body,
			);
		}

		$prep_cells = array(
			array( 'label' => 'Prepared by', 'value' => trim( (string) $f['prepared'] ) ),
			array( 'label' => 'Position', 'value' => trim( (string) $f['role'] ) ),
			array( 'label' => 'Direct phone', 'value' => trim( (string) $f['direct'] ) ),
			array( 'label' => 'Email', 'value' => trim( (string) $f['office'] ) ),
		);

		ob_start();
		?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title><?php echo $e( self::pdf_filename( $post, 2 ) ); ?></title><style>
@page { margin: 14mm 14mm 16mm 14mm; }
body { font-family: "DejaVu Sans", sans-serif; font-size: 10pt; color: #1a2b22; line-height: 1.45; }
img { border: 0; }
table { border-collapse: collapse; }
.kicker { font-size: 8pt; font-weight: bold; letter-spacing: 1.8pt; text-transform: uppercase; color: #47843b; }
.rule { border-top: 1.5pt solid #47843b; height: 0; margin: 0 0 4mm; }
table.mast { width: 100%; margin: 0 0 4mm; }
table.mast td { vertical-align: middle; }
.mast-logo { width: 72mm; }
.mast-logo img { width: 62mm; height: 19.3mm; }
.mast-meta { text-align: right; }
.mast-who { font-size: 10.5pt; font-weight: bold; color: #143526; margin-top: 0.8mm; }
.cover2 { page-break-after: always; }
.cover2-badge { display: block; width: 116mm; margin: 0 auto 16mm; background: #ffffff; padding: 7mm 9mm; }
.cover2-logo { display: block; width: 98mm; height: 30.5mm; margin: 0 auto; }
table.cover2-mid { width: 100%; height: 258mm; border-collapse: collapse; background: #143526; }
table.cover2-mid td { height: 258mm; text-align: center; vertical-align: middle; padding: 0 26mm; }
.accent2 { text-align: left; padding-left: 8mm; border-left: 3pt solid #8fd19e; }
.kicker2 { font-size: 12pt; font-weight: bold; letter-spacing: 2.6pt; text-transform: uppercase; color: #8fd19e; margin: 0; }
.client2 { font-size: 26pt; font-weight: bold; line-height: 1.22; margin: 7mm 0 0; color: #ffffff; }
.service2 { font-size: 14.5pt; font-weight: normal; line-height: 1.3; margin: 4.5mm 0 0; color: #cdebd3; }
.address2 { font-size: 11pt; line-height: 1.4; margin: 6mm 0 0; color: #d7e8da; }
.dates2 { font-size: 9pt; letter-spacing: 0.8pt; text-transform: uppercase; margin: 9mm 0 0; color: #9fc3a8; }
.contact2 { text-align: left; margin: 14mm 0 0; font-size: 10pt; color: #cdebd3; }
.contact2 b { color: #ffffff; }
.address-line { font-size: 10.5pt; color: #3c4d42; margin: 0 0 5mm; }
.address-line b { color: #143526; }
table.grid2 { width: 100%; margin: 0 0 6mm; }
table.grid2 td { vertical-align: top; padding: 0 6mm 4mm 0; }
.g-label { font-size: 7.3pt; font-weight: bold; letter-spacing: 1.2pt; text-transform: uppercase; color: #8aa092; margin: 0 0 0.8mm; }
.g-val { font-size: 10.5pt; font-weight: bold; color: #1a2b22; }
.hr { border-top: 0.6pt solid #d8e4db; height: 0; margin: 0 0 6mm; }
.card { margin: 0 0 5mm; padding-left: 4.5mm; border-left: 2.4pt solid #47843b; page-break-inside: avoid; }
.card.flow { page-break-inside: auto; }
.card h2 { font-size: 11pt; font-weight: bold; letter-spacing: 0.4pt; text-transform: uppercase; color: #143526; margin: 0 0 1.6mm; }
.prose { font-size: 10pt; line-height: 1.4; color: #24352c; }
.prose p, .prose div { margin: 0 0 0.8mm; }
.prose h3 { font-size: 11pt; color: #1c4632; margin: 2mm 0 0.8mm; page-break-after: avoid; }
.prose h4 { font-size: 10.5pt; color: #1c4632; margin: 1.6mm 0 0.6mm; page-break-after: avoid; }
.prose ul, .prose ol { margin: 0.4mm 0 0.8mm; padding-left: 4.5mm; }
.prose li { margin: 0; padding: 0; }
.photopage { page-break-before: always; }
.photo-note { margin: -2mm 0 4mm; font-size: 9pt; color: #5c6f64; }
table.shots2 { width: 100%; }
table.shots2 td.shot { width: 50%; vertical-align: top; padding: 0 3mm 6mm 0; }
table.shots2 td.r { padding-right: 0; }
.frame2 { height: 70mm; background: #f7faf8; border: 0.6pt solid #d8e4db; text-align: center; }
.cap2 { margin-top: 2mm; font-size: 9pt; line-height: 1.4; color: #1a2b22; white-space: pre-wrap; }
.num2 { display: inline-block; min-width: 5.5mm; font-weight: bold; color: #ffffff; background: #143526; border-radius: 2mm; padding: 0.3mm 1.6mm; font-size: 8pt; margin-right: 1.6mm; }
.open2 { margin-top: 1mm; font-size: 8pt; }
.open2 a { color: #2a6a3a; text-decoration: underline; }
.frame2 a { text-decoration: none; }
.missing { color: #7d9486; font-size: 9pt; padding-top: 28mm; }
</style></head><body>

<div class="cover2">
	<table class="cover2-mid"><tr><td>
		<div class="cover2-badge"><img class="cover2-logo" src="<?php echo $e( $logo ); ?>" alt=""></div>
		<div class="accent2">
			<div class="kicker2">Job Report</div>
			<div class="client2"><?php echo $e( '' !== $client ? $client : 'Client / facility' ); ?></div>
			<?php if ( '' !== $service ) : ?><div class="service2"><?php echo $e( $service ); ?></div><?php endif; ?>
			<?php if ( '' !== trim( (string) $f['address'] ) ) : ?><div class="address2"><?php echo $e( $f['address'] ); ?></div><?php endif; ?>
			<?php
			$cover2_dates = trim( ( '' !== $start ? 'Started ' . $start : '' ) . ( '' !== $start && '' !== $end ? '   ·   ' : '' ) . ( '' !== $end ? 'Completed ' . $end : '' ) );
			?>
			<?php if ( '' !== $cover2_dates ) : ?><div class="dates2"><?php echo $e( $cover2_dates ); ?></div><?php endif; ?>
		</div>
		<div class="contact2"><b><?php echo $e( self::company()['name'] ); ?></b> &nbsp;·&nbsp; <?php echo $e( self::company()['contact'] ); ?></div>
	</td></tr></table>
</div>

<?php echo self::pdf_mast( $logo, $client ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pdf_mast(). ?>

<?php if ( '' !== trim( (string) $f['address'] ) ) : ?>
<div class="address-line"><b>Property address</b> &nbsp; <?php echo $e( $f['address'] ); ?></div>
<?php endif; ?>
<?php if ( '' !== $service ) : ?>
<div class="address-line"><b>Service</b> &nbsp; <?php echo $e( $service ); ?></div>
<?php endif; ?>

<?php echo self::pdf_grid_v2( $grid_cells ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pdf_grid_v2(). ?>
<div class="hr"></div>

<?php
foreach ( $sections as $sec ) :
	$html  = preg_replace( '/<li\b([^>]*)>\s*(?:[-–—•]\s*)+/u', '<li$1>', $sec['html'] );
	$lines = preg_match_all( '/<(?:p|div|li|br|h3|h4)\b/i', $html );
	$flow  = ( strlen( wp_strip_all_tags( $html ) ) >= 1600 || $lines >= 22 ) ? ' flow' : '';
	?>
<div class="card<?php echo $flow; ?>">
	<h2><?php echo $e( $sec['title'] ); ?></h2>
	<div class="prose"><?php echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- cleaned by clean_html(). ?></div>
</div>
<?php endforeach; ?>

<?php if ( array_filter( wp_list_pluck( $prep_cells, 'value' ) ) ) : ?>
<div class="hr"></div>
<?php echo self::pdf_grid_v2( $prep_cells, 4 ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pdf_grid_v2(). ?>
<?php endif; ?>

<?php
$pages = array_chunk( $photos, 4 );
foreach ( $pages as $group ) :
	$from = (int) $group[0]['n'];
	$to   = (int) $group[ count( $group ) - 1 ]['n'];
	$span = $from === $to ? 'Photograph ' . $from : 'Photographs ' . $from . '–' . $to;
	?>
<div class="photopage">
	<?php echo self::pdf_mast( $logo, $client ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pdf_mast(). ?>
	<div class="card"><h2>Photographic documentation</h2></div>
	<div class="photo-note"><?php echo $e( $span ); ?></div>
	<table class="shots2">
	<?php foreach ( array_chunk( $group, 2 ) as $row ) : ?>
		<tr>
		<?php
		foreach ( array( 0, 1 ) as $c ) :
			$edge = 0 === $c ? '' : 'r';
			?>
			<td class="shot <?php echo $edge; ?>">
			<?php if ( isset( $row[ $c ] ) ) : ?>
				<?php
				$ph   = $row[ $c ];
				$n    = (int) $ph['n'];
				$path = TTC_Est_Store::photo_path( $uuid, $ph['hash'] );
				$cap  = trim( (string) ( $ph['caption'] ?? '' ) );
				$link = self::photo_link( $uuid, $ph['hash'] );
				?>
				<?php if ( $path ) : ?>
					<?php
					list( $iw, $ih ) = self::fit( $path, 78, 66 );
					$pad              = max( 0, round( ( 70 - $ih ) / 2, 1 ) );
					?>
					<div class="frame2"><a href="<?php echo esc_url( $link ); ?>" target="_blank"><img src="<?php echo $e( $path ); ?>" style="width:<?php echo $iw; ?>mm;height:<?php echo $ih; ?>mm;margin-top:<?php echo $pad; ?>mm" alt=""></a></div>
				<?php else : ?>
					<div class="frame2"><div class="missing">Photograph <?php echo $n; ?> is not available yet.</div></div>
				<?php endif; ?>
				<div class="cap2"><span class="num2"><?php echo sprintf( '%02d', $n ); ?></span><?php echo $e( $cap ); ?></div>
				<?php if ( $path ) : ?><div class="open2"><a href="<?php echo esc_url( $link ); ?>" target="_blank">Open full-size photo <?php echo $n; ?></a></div><?php endif; ?>
			<?php endif; ?>
			</td>
		<?php endforeach; ?>
		</tr>
	<?php endforeach; ?>
	</table>
</div>
<?php endforeach; ?>

</body></html>
		<?php
		return (string) ob_get_clean();
	}

	/** Borderless label/value grid used by design 2. */
	private static function pdf_grid_v2( $cells, $cols = 3 ) {
		$cells = array_values(
			array_filter(
				$cells,
				static function ( $c ) {
					return '' !== trim( (string) ( $c['value'] ?? '' ) );
				}
			)
		);
		if ( ! $cells ) {
			return '';
		}
		$html = '<table class="grid2"><colgroup>' . str_repeat( '<col style="width:' . round( 100 / $cols, 2 ) . '%">', $cols ) . '</colgroup>';
		foreach ( array_chunk( $cells, $cols ) as $row ) {
			$html .= '<tr>';
			foreach ( $row as $c ) {
				$html .= '<td><div class="g-label">' . self::e( $c['label'] ) . '</div><div class="g-val">' . self::e( $c['value'] ) . '</div></td>';
			}
			for ( $i = count( $row ); $i < $cols; $i++ ) {
				$html .= '<td></td>';
			}
			$html .= '</tr>';
		}
		$html .= '</table>';
		return $html;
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

		$headers = array(
			'Content-Type: text/plain; charset=UTF-8',
			'From: Green Facility <noreply@greenfacility.com.au>',
		);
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
