<?php
/**
 * Plugin Name: Simple SMTP (wp-config)
 * Description: Routes wp_mail() through SMTP using constants defined in wp-config.php.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Required in wp-config.php to enable:
 *   define( 'SMTP_HOST', 'smtp.example.com' );
 *   define( 'SMTP_USER', 'you@example.com' );
 *   define( 'SMTP_PASS', 'your-app-password' );
 *
 * Optional:
 *   define( 'SMTP_PORT', 587 );          // 587 TLS or 465 SSL
 *   define( 'SMTP_SECURE', 'tls' );      // 'tls', 'ssl', or ''
 *   define( 'SMTP_AUTH', true );
 *   define( 'SMTP_FROM', 'noreply@example.com' );
 *   define( 'SMTP_FROM_NAME', 'Green Facility' );
 *   define( 'SMTP_REPLY_TO', 'customer@example.com' );
 *   define( 'SMTP_DEBUG', false );       // true logs to PHP error log
 */
add_action(
	'phpmailer_init',
	static function ( $phpmailer ) {
		if ( ! defined( 'SMTP_HOST' ) || ! SMTP_HOST ) {
			return;
		}

		$phpmailer->isSMTP();
		$phpmailer->Host       = SMTP_HOST;
		$phpmailer->Port       = defined( 'SMTP_PORT' ) ? (int) SMTP_PORT : 587;
		$phpmailer->SMTPAuth   = defined( 'SMTP_AUTH' ) ? (bool) SMTP_AUTH : true;
		$phpmailer->SMTPSecure = defined( 'SMTP_SECURE' ) ? (string) SMTP_SECURE : 'tls';

		if ( $phpmailer->SMTPAuth ) {
			$phpmailer->Username = defined( 'SMTP_USER' ) ? (string) SMTP_USER : '';
			$phpmailer->Password = defined( 'SMTP_PASS' ) ? (string) SMTP_PASS : '';
		}

		if ( defined( 'SMTP_FROM' ) && is_email( SMTP_FROM ) ) {
			$phpmailer->From = SMTP_FROM;
			if ( empty( $phpmailer->Sender ) ) {
				$phpmailer->Sender = SMTP_FROM;
			}
		}

		if ( defined( 'SMTP_FROM_NAME' ) && SMTP_FROM_NAME ) {
			$phpmailer->FromName = SMTP_FROM_NAME;
		}

		// Default Reply-To for noreply sends. Leave alone if the mail already set one (e.g. staff PDF email).
		if ( defined( 'SMTP_REPLY_TO' ) && is_email( SMTP_REPLY_TO ) && empty( $phpmailer->getReplyToAddresses() ) ) {
			$phpmailer->addReplyTo(
				SMTP_REPLY_TO,
				defined( 'SMTP_FROM_NAME' ) ? (string) SMTP_FROM_NAME : ''
			);
		}

		if ( defined( 'SMTP_DEBUG' ) && SMTP_DEBUG ) {
			$phpmailer->SMTPDebug   = 2;
			$phpmailer->Debugoutput = static function ( $str ) {
				error_log( '[simple-smtp] ' . trim( (string) $str ) );
			};
		}
	}
);

add_filter(
	'wp_mail_from',
	static function ( $from ) {
		return ( defined( 'SMTP_FROM' ) && is_email( SMTP_FROM ) ) ? SMTP_FROM : $from;
	}
);

add_filter(
	'wp_mail_from_name',
	static function ( $name ) {
		return ( defined( 'SMTP_FROM_NAME' ) && SMTP_FROM_NAME ) ? SMTP_FROM_NAME : $name;
	}
);
