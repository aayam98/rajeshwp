<?php
/**
 * The questions on the Employment Application and the Employee Onboarding forms.
 * Used to check submissions, show them to the office and build their PDFs.
 *
 * Field types: text, tel, email, date, postcode, select, multi, textarea, check, file, signature.
 * "when" shows a field only when another field has one of the listed values.
 * "secret" fields are stored encrypted and only shown to office and admins.
 */

defined( 'ABSPATH' ) || exit;

class TTC_Est_HR_Schema {

	const YES_NO = array( 'Yes', 'No' );
	const HELD   = array( 'Yes', 'No', 'In progress', 'Not sure' );
	const STATES = array( 'NSW', 'ACT', 'VIC', 'QLD', 'SA', 'WA', 'TAS', 'NT' );
	const DOCS   = array( 'Available', 'Pending', 'Not available', 'Not applicable' );

	public static function application() {
		return array(
			'Personal details'             => array(
				'name'     => array( 'Full name', 'text', true ),
				'phone'    => array( 'Mobile number', 'tel', true ),
				'email'    => array( 'Email address', 'email', true ),
				'suburb'   => array( 'Suburb', 'text', true ),
				'postcode' => array( 'Postcode', 'postcode', true ),
			),
			'Employment eligibility'       => array(
				'rights'       => array( 'Australian working rights', 'select', true, array( 'Australian citizen', 'Permanent resident', 'Student visa', 'Other visa with work rights', 'No current work rights' ) ),
				'restrictions' => array( 'Visa work restrictions / permitted hours', 'text', false, null, array( 'rights', array( 'Student visa', 'Other visa with work rights' ) ) ),
				'licence'      => array( 'Full Australian driving licence', 'select', true, self::YES_NO ),
				'vehicle'      => array( 'Own vehicle', 'select', true, self::YES_NO ),
			),
			'Relevant experience'          => array(
				'experience'       => array( 'Relevant experience', 'select', true, array( 'No experience', 'Less than 1 year', '1–2 years', '2–5 years', 'More than 5 years' ) ),
				'services'         => array( 'Previous relevant experience', 'multi', false, array( 'Dry cleaning / textile care', 'Fire retardant treatment / spraying', 'Curtain / soft furnishing installation', 'Industrial sewing / alterations', 'Rigging / working at heights', 'Compliance inspection / certification', 'Warehouse / logistics', 'Customer service', 'Other' ) ),
				'other_experience' => array( 'Other relevant experience', 'text', false, null, array( 'services', array( 'Other' ) ) ),
			),
			'Availability and travel'      => array(
				'days'            => array( 'Available working days', 'multi', true, array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ) ),
				'hours'           => array( 'Available 8:00 am to 5:00 pm', 'select', true, array( 'Yes', 'No', 'Partially available' ) ),
				'available_hours' => array( 'Available working hours', 'text', true, null, array( 'hours', array( 'No', 'Partially available' ) ) ),
				'travel_sydney'   => array( 'Can travel across Sydney', 'select', true, self::YES_NO ),
				'travel_regional' => array( 'Travel outside Sydney', 'select', true, array( 'Yes – regional and interstate travel', 'Yes – day trips only', 'No – Sydney metropolitan areas only' ) ),
				'start'           => array( 'Can start', 'select', true, array( 'Immediately', 'Within 1 week', 'Within 2 weeks', 'Other' ) ),
				'start_date'      => array( 'Available start date', 'date', true, null, array( 'start', array( 'Other' ) ) ),
			),
			'Compliance'                   => array(
				'police' => array( 'Current police check', 'select', true, self::HELD ),
				'flu'    => array( 'Current flu vaccination certificate', 'select', true, self::HELD ),
				'covid'  => array( 'COVID-19 vaccination certificate', 'select', true, self::HELD ),
				'wwcc'   => array( 'Working With Children Check', 'select', true, self::HELD ),
			),
			'Additional information'       => array(
				'notes'  => array( 'Previous work experience and other information', 'textarea', false ),
				'source' => array( 'Heard about us from', 'select', false, array( 'Facebook', 'WhatsApp', 'Friend / employee referral', 'Website', 'Other' ) ),
			),
			'Declaration'                  => array(
				'declaration' => array( 'Confirms the information is accurate and consents to being contacted', 'check', true ),
			),
		);
	}

	public static function onboarding() {
		$docs = array(
			0 => 'Police check',
			1 => 'Current influenza vaccination certificate',
			2 => 'COVID-19 vaccination certificate',
			3 => 'Working With Children Check',
		);
		$compliance = array();
		foreach ( $docs as $i => $label ) {
			$compliance[ 'doc' . $i ]  = array( $label, 'select', true, self::DOCS );
			$compliance[ 'file' . $i ] = array( $label . ' (copy)', 'file', true, null, array( 'doc' . $i, array( 'Available' ) ) );
		}
		$acks = array(
			'I confirm that the information provided is accurate and complete.',
			'I will protect confidential company and client information and respect client privacy.',
			'I will follow workplace health and safety requirements and lawful safety instructions.',
			'I will follow company policies and procedures provided to me and seek clarification when required.',
			'I will maintain professional conduct at client facilities.',
			'I will promptly report incidents, injuries and hazards.',
			'I will take reasonable care of company equipment and property.',
			'I will notify HR of changes to my working rights, licence or personal and payroll details.',
			'I acknowledge that my information will be used for employment, payroll and applicable compliance purposes.',
		);
		$declaration = array();
		foreach ( $acks as $i => $text ) {
			$declaration[ 'ack' . $i ] = array( $text, 'check', true );
		}
		$declaration['signature']        = array( 'Signature', 'signature', true );
		$declaration['signatureConsent'] = array( 'Confirms the electronic signature', 'check', true );
		$declaration['signed']           = array( 'Date signed', 'date', true );

		$funds = array( 'My chosen fund', 'Self-managed super fund' );
		return array(
			'Personal details'           => array(
				'name'     => array( 'Full legal name', 'text', true ),
				'dob'      => array( 'Date of birth', 'date', true ),
				'phone'    => array( 'Mobile number', 'tel', true ),
				'email'    => array( 'Email address', 'email', true ),
				'address'  => array( 'Residential street address', 'text', true ),
				'suburb'   => array( 'Suburb', 'text', true ),
				'state'    => array( 'State / Territory', 'select', true, self::STATES ),
				'postcode' => array( 'Postcode', 'postcode', true ),
			),
			'Emergency contact'          => array(
				'emergency'      => array( 'Full name', 'text', true ),
				'relationship'   => array( 'Relationship', 'text', true ),
				'emergencyPhone' => array( 'Contact number', 'tel', true ),
			),
			'Employment details'         => array(
				'position' => array( 'Position', 'text', true ),
				'type'     => array( 'Employment type', 'select', true, array( 'Casual', 'Part-time', 'Full-time' ) ),
				'start'    => array( 'Commencement date', 'date', true ),
				'shirt'    => array( 'Shirt size', 'select', true, array( 'XS', 'S', 'M', 'L', 'XL', '2XL', '3XL', '4XL', 'Other' ) ),
			),
			'Working rights and licence' => array(
				'rights'      => array( 'Working rights status', 'select', true, array( 'Australian citizen', 'Permanent resident', 'Temporary visa', 'Other' ) ),
				'visaDetails' => array( 'Visa subclass / working restrictions', 'text', true, null, array( 'rights', array( 'Temporary visa', 'Other' ) ) ),
				'visaExpiry'  => array( 'Visa expiry date', 'date', false, null, array( 'rights', array( 'Temporary visa', 'Other' ) ) ),
				'visaFile'    => array( 'Working rights evidence', 'file', false, null, array( 'rights', array( 'Temporary visa', 'Other' ) ) ),
				'licence'     => array( 'Full Australian driving licence', 'select', true, self::YES_NO ),
				'licNo'       => array( 'Licence number', 'text', true, null, array( 'licence', array( 'Yes' ) ) ),
				'licState'    => array( 'Licence issuing state / territory', 'select', true, self::STATES, array( 'licence', array( 'Yes' ) ) ),
				'licExpiry'   => array( 'Licence expiry date', 'date', true, null, array( 'licence', array( 'Yes' ) ) ),
				'licFile'     => array( 'Licence copy', 'file', true, null, array( 'licence', array( 'Yes' ) ) ),
			),
			'Bank details'               => array(
				'account'   => array( 'Account holder name', 'text', true, null, null, true ),
				'bsb'       => array( 'BSB', 'bsb', true, null, null, true ),
				'accountNo' => array( 'Account number', 'account', true, null, null, true ),
			),
			'Tax and superannuation'     => array(
				'tfnStatus'   => array( 'TFN status', 'select', true, array( 'I have a TFN', 'I have applied for a TFN', 'I am claiming an exemption', 'I prefer not to provide my TFN here' ) ),
				'tfn'         => array( 'Tax File Number', 'tfn', true, null, array( 'tfnStatus', array( 'I have a TFN' ) ), true ),
				'superChoice' => array( 'Superannuation choice', 'select', true, array( 'My chosen fund', 'Employer to arrange super under applicable rules', 'Self-managed super fund' ) ),
				'fundName'    => array( 'Fund name', 'text', true, null, array( 'superChoice', $funds ) ),
				'fundABN'     => array( 'Fund ABN', 'text', true, null, array( 'superChoice', $funds ) ),
				'usi'         => array( 'USI', 'text', false, null, array( 'superChoice', $funds ) ),
				'member'      => array( 'Member number', 'text', false, null, array( 'superChoice', $funds ) ),
			),
			'Compliance documents'       => $compliance,
			'Employee declaration'       => $declaration,
		);
	}

	public static function get( $type ) {
		return 'onboarding' === $type ? self::onboarding() : self::application();
	}

	/** Flat list: key => [label, type, required, options, when, secret, section]. */
	public static function fields( $type ) {
		$out = array();
		foreach ( self::get( $type ) as $section => $fields ) {
			foreach ( $fields as $key => $f ) {
				$out[ $key ] = array(
					'label'    => $f[0],
					'type'     => $f[1],
					'required' => ! empty( $f[2] ),
					'options'  => $f[3] ?? null,
					'when'     => $f[4] ?? null,
					'secret'   => ! empty( $f[5] ),
					'section'  => $section,
				);
			}
		}
		return $out;
	}

	public static function active( $field, $values ) {
		if ( empty( $field['when'] ) ) {
			return true;
		}
		list( $other, $allowed ) = $field['when'];
		$v = $values[ $other ] ?? '';
		return is_array( $v ) ? (bool) array_intersect( $v, $allowed ) : in_array( $v, $allowed, true );
	}

	/** Australian Tax File Number check digit. */
	public static function valid_tfn( $tfn ) {
		if ( ! preg_match( '/^\d{8,9}$/', $tfn ) ) {
			return false;
		}
		$w = 8 === strlen( $tfn ) ? array( 10, 7, 8, 4, 6, 3, 5, 1 ) : array( 1, 4, 3, 7, 5, 8, 6, 9, 10 );
		$s = 0;
		foreach ( str_split( $tfn ) as $i => $d ) {
			$s += (int) $d * $w[ $i ];
		}
		return 0 === $s % 11;
	}

	/**
	 * Checks a submission. $files maps file field keys to stored file records.
	 * Returns array( clean values, errors by field ).
	 */
	public static function validate( $type, $in, $files = array() ) {
		$fields = self::fields( $type );
		$clean  = array();
		$errors = array();
		foreach ( $fields as $key => $f ) {
			if ( in_array( $f['type'], array( 'file', 'signature' ), true ) ) {
				continue;
			}
			$raw = $in[ $key ] ?? '';
			switch ( $f['type'] ) {
				case 'multi':
					$vals          = array_values( array_intersect( (array) $raw, $f['options'] ) );
					$clean[ $key ] = $vals;
					break;
				case 'check':
					$clean[ $key ] = ! empty( $raw ) && 'false' !== $raw ? 'Yes' : '';
					break;
				case 'textarea':
					$clean[ $key ] = TTC_Est_Store::clip( sanitize_textarea_field( (string) $raw ), 5000 );
					break;
				default:
					$clean[ $key ] = TTC_Est_Store::clip( sanitize_text_field( (string) $raw ), 300 );
			}
		}
		foreach ( $fields as $key => $f ) {
			$on = self::active( $f, $clean );
			if ( ! $on ) {
				if ( isset( $clean[ $key ] ) ) {
					$clean[ $key ] = is_array( $clean[ $key ] ) ? array() : '';
				}
				continue;
			}
			$v     = $clean[ $key ] ?? '';
			$empty = is_array( $v ) ? ! $v : '' === $v;
			if ( 'file' === $f['type'] ) {
				if ( $f['required'] && empty( $files[ $key ] ) ) {
					$errors[ $key ] = 'Add ' . lcfirst( $f['label'] ) . '.';
				}
				continue;
			}
			if ( 'signature' === $f['type'] ) {
				continue; // Checked separately.
			}
			if ( $empty ) {
				if ( $f['required'] ) {
					$errors[ $key ] = 'check' === $f['type'] ? 'Please tick this box.' : 'Please complete ' . lcfirst( $f['label'] ) . '.';
				}
				continue;
			}
			$bad = false;
			switch ( $f['type'] ) {
				case 'email':
					$bad = ! is_email( $v );
					break;
				case 'date':
					$bad = ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v );
					break;
				case 'postcode':
					$bad = ! preg_match( '/^\d{4}$/', $v );
					break;
				case 'select':
					$bad = ! in_array( $v, $f['options'], true );
					break;
				case 'bsb':
					$digits = preg_replace( '/\D+/', '', $v );
					$bad    = ! preg_match( '/^\d{6}$/', $digits );
					if ( ! $bad ) {
						$clean[ $key ] = substr( $digits, 0, 3 ) . '-' . substr( $digits, 3, 3 );
					}
					break;
				case 'account':
					$digits        = preg_replace( '/\D+/', '', $v );
					$clean[ $key ] = $digits;
					$bad           = ! preg_match( '/^\d{4,12}$/', $digits );
					break;
				case 'tfn':
					$v             = preg_replace( '/\s+/', '', $v );
					$clean[ $key ] = $v;
					$bad           = ! self::valid_tfn( $v );
					break;
				case 'tel':
					$digits = preg_replace( '/\D+/', '', $v );
					$bad    = strlen( $digits ) < 8;
					break;
			}
			if ( $bad ) {
				$messages = array(
					'tfn'     => 'That Tax File Number is not valid. Check the digits.',
					'bsb'     => 'BSB must be 6 digits (e.g. 062-000).',
					'account' => 'Account number must be 4–12 digits.',
					'tel'     => 'Enter a valid phone number.',
					'email'   => 'Enter a valid email address.',
					'postcode'=> 'Postcode must be 4 digits.',
				);
				$errors[ $key ] = $messages[ $f['type'] ] ?? ( 'Check ' . lcfirst( $f['label'] ) . '.' );
			}
		}
		return array( $clean, $errors );
	}
}
