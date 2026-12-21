<?php
/**
 * The vCard download of a contact person.
 *
 * @package Tapfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Serves a vCard 3.0 file (imports on iPhone, Android, Outlook and macOS) at ?tapfolio_vcard=ID.
 *
 * Version 3.0 is used on purpose: it is the version iOS and Android contacts import most reliably.
 */
class Tapfolio_VCard {

	const QUERY_VAR = 'tapfolio_vcard';

	/**
	 * Edge length of the embedded portrait in pixels.
	 */
	const PHOTO_SIZE = 400;

	/**
	 * Hook up.
	 *
	 * @return void
	 */
	public static function init() {
		add_filter( 'query_vars', array( __CLASS__, 'query_vars' ) );
		add_action( 'template_redirect', array( __CLASS__, 'maybe_serve' ), 1 );
	}

	/**
	 * Whether vCard downloads are enabled.
	 *
	 * @return bool
	 */
	public static function enabled() {
		/**
		 * Filters whether vCard downloads are offered.
		 *
		 * @param bool $enabled Value from the settings.
		 */
		return (bool) apply_filters( 'tapfolio_vcard_enabled', (bool) Tapfolio_Options::get( 'vcard_enabled' ) );
	}

	/**
	 * Link text of the download link.
	 *
	 * @return string
	 */
	public static function label() {
		$label = (string) Tapfolio_Options::get( 'vcard_label' );
		return '' !== $label ? $label : __( 'Save contact', 'tapfolio' );
	}

	/**
	 * Download URL of a contact person's vCard.
	 *
	 * @param int $post_id       Contact person ID.
	 * @param int $department_id Optional department whose email (and name) the vCard uses.
	 * @return string Empty if downloads are disabled.
	 */
	public static function url( $post_id, $department_id = 0 ) {
		if ( ! self::enabled() ) {
			return '';
		}
		$args = array( self::QUERY_VAR => absint( $post_id ) );
		if ( $department_id ) {
			$args['abteilung'] = absint( $department_id );
		}
		return add_query_arg( $args, home_url( '/' ) );
	}

	/**
	 * Register the query variable.
	 *
	 * @param array $vars Public query variables.
	 * @return array
	 */
	public static function query_vars( $vars ) {
		$vars[] = self::QUERY_VAR;
		return $vars;
	}

	/**
	 * Send the vCard when requested.
	 *
	 * @return void
	 */
	public static function maybe_serve() {
		$post_id = absint( get_query_var( self::QUERY_VAR ) );
		if ( ! $post_id ) {
			return;
		}

		$post = get_post( $post_id );
		if ( ! self::enabled() || ! $post || Tapfolio_Post_Type::POST_TYPE !== $post->post_type || 'publish' !== $post->post_status || post_password_required( $post ) ) {
			status_header( 404 );
			nocache_headers();
			header( 'X-Robots-Tag: noindex, nofollow', true );
			exit;
		}

		$department = null;
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public, read-only download.
		$department_id = isset( $_GET['abteilung'] ) ? absint( wp_unslash( $_GET['abteilung'] ) ) : 0;
		if ( $department_id && has_term( $department_id, Tapfolio_Post_Type::TAXONOMY, $post ) ) {
			$department = get_term( $department_id, Tapfolio_Post_Type::TAXONOMY );
		}

		$vcard    = self::build( $post->ID, $department instanceof WP_Term ? $department : null );
		$filename = self::filename( $post->ID );

		status_header( 200 );
		header( 'Content-Type: text/vcard; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . $filename . '"; filename*=UTF-8\'\'' . rawurlencode( $filename ) );
		header( 'Content-Length: ' . strlen( $vcard ) );
		header( 'X-Robots-Tag: noindex, nofollow', true );
		header( 'X-Content-Type-Options: nosniff' );
		header( 'Cache-Control: private, max-age=0, must-revalidate' );

		echo $vcard; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plain text vCard, values escaped per RFC 2426.
		exit;
	}

	/**
	 * File name of the vCard, e.g. "Max-Mustermann.vcf".
	 *
	 * @param int $post_id Contact person ID.
	 * @return string
	 */
	public static function filename( $post_id ) {
		$contact = Tapfolio_Fields::get_contact( $post_id );
		$name    = sanitize_file_name( remove_accents( str_replace( ' ', '-', $contact['full_name'] ) ) );
		return ( '' !== $name ? $name : 'kontakt-' . absint( $post_id ) ) . '.vcf';
	}

	/**
	 * Build the vCard.
	 *
	 * @param int          $post_id    Contact person ID.
	 * @param WP_Term|null $department Department selected by the shortcode (its email replaces the personal one).
	 * @return string vCard with CRLF line endings.
	 */
	public static function build( $post_id, $department = null ) {
		$contact = Tapfolio_Fields::get_contact( $post_id );

		if ( ! $department ) {
			$terms      = get_the_terms( $post_id, Tapfolio_Post_Type::TAXONOMY );
			$department = is_array( $terms ) && $terms ? $terms[0] : null;
		} else {
			$settings = Tapfolio_Departments::get( $department->term_id );
			if ( '' !== $settings['email'] ) {
				$contact['email'] = $settings['email'];
			}
		}

		$lines   = array( 'BEGIN:VCARD', 'VERSION:3.0' );
		$lines[] = 'N:' . self::join( array( $contact['name'], $contact['vorname'], '', '', '' ) );
		$lines[] = 'FN:' . self::escape( $contact['full_name'] );

		$org = array_filter( array( $contact['firma'], $department ? $department->name : '' ), 'strlen' );
		if ( $org ) {
			// ORG needs the company first; without company the department stands alone.
			$lines[] = 'ORG:' . self::join( array_values( $org ) );
		}
		if ( '' !== $contact['position'] ) {
			$lines[] = 'TITLE:' . self::escape( $contact['position'] );
		}

		$country = (string) Tapfolio_Options::get( 'vcard_country' );
		if ( '' !== $contact['strasse'] . $contact['plz'] . $contact['ort'] . $contact['bundesland'] ) {
			$lines[] = 'ADR;TYPE=WORK:' . self::join( array( '', '', $contact['strasse'], $contact['ort'], $contact['bundesland'], $contact['plz'], $country ) );
		}

		if ( '' !== $contact['telefon'] ) {
			$lines[] = 'TEL;TYPE=WORK,VOICE:' . self::escape( $contact['telefon'] );
		}
		if ( '' !== $contact['mobil'] ) {
			$lines[] = 'TEL;TYPE=CELL,VOICE:' . self::escape( $contact['mobil'] );
		}
		if ( '' !== $contact['fax'] ) {
			$lines[] = 'TEL;TYPE=WORK,FAX:' . self::escape( $contact['fax'] );
		}
		if ( '' !== $contact['email'] ) {
			$lines[] = 'EMAIL;TYPE=INTERNET,WORK:' . self::escape( $contact['email'] );
		}
		if ( '' !== $contact['webseite'] ) {
			// URI values are not text-escaped (commas are valid in URLs).
			$lines[] = 'URL;TYPE=WORK:' . str_replace( array( "\r", "\n" ), '', $contact['webseite'] );
		}

		if ( Tapfolio_Options::get( 'vcard_photo' ) && $contact['image_id'] ) {
			$photo = self::photo( $contact['image_id'] );
			if ( '' !== $photo ) {
				$lines[] = 'PHOTO;ENCODING=b;TYPE=JPEG:' . $photo;
			}
		}

		$lines[] = 'REV:' . gmdate( 'Y-m-d\TH:i:s\Z', (int) get_post_modified_time( 'U', true, $post_id ) );
		$lines[] = 'UID:' . self::escape( 'tapfolio-' . $post_id . '@' . wp_parse_url( home_url(), PHP_URL_HOST ) );
		$lines[] = 'END:VCARD';

		/**
		 * Filters the vCard lines (unfolded, without line endings).
		 *
		 * @param string[]     $lines      vCard properties.
		 * @param array        $contact    Contact details.
		 * @param WP_Term|null $department Department.
		 */
		$lines = apply_filters( 'tapfolio_vcard_lines', $lines, $contact, $department );

		return implode( "\r\n", array_map( array( __CLASS__, 'fold' ), $lines ) ) . "\r\n";
	}

	/**
	 * Escape a text value (RFC 2426): backslash, comma, semicolon and line breaks.
	 *
	 * @param string $value Value.
	 * @return string
	 */
	public static function escape( $value ) {
		$value = str_replace( array( "\r\n", "\r" ), "\n", (string) $value );
		return str_replace( array( '\\', ',', ';', "\n" ), array( '\\\\', '\\,', '\\;', '\\n' ), $value );
	}

	/**
	 * Join escaped components with semicolons (structured properties N, ORG, ADR).
	 *
	 * @param string[] $parts Components.
	 * @return string
	 */
	private static function join( array $parts ) {
		return implode( ';', array_map( array( __CLASS__, 'escape' ), $parts ) );
	}

	/**
	 * Fold a line to at most 75 octets without splitting UTF-8 characters.
	 *
	 * @param string $line Unfolded line.
	 * @return string
	 */
	public static function fold( $line ) {
		if ( strlen( $line ) <= 75 ) {
			return $line;
		}

		$out    = '';
		$length = 0;
		$limit  = 75;
		$chars  = preg_split( '//u', $line, -1, PREG_SPLIT_NO_EMPTY );
		foreach ( (array) $chars as $char ) {
			$bytes = strlen( $char );
			if ( $length + $bytes > $limit ) {
				$out   .= "\r\n ";
				$length = 1;
				$limit  = 75;
			}
			$out    .= $char;
			$length += $bytes;
		}
		return $out;
	}

	/**
	 * Portrait as base64 JPEG, cropped to a square.
	 *
	 * @param int $attachment_id Attachment ID.
	 * @return string Base64 data or empty.
	 */
	private static function photo( $attachment_id ) {
		$file = get_attached_file( $attachment_id );
		if ( ! $file || ! file_exists( $file ) ) {
			return '';
		}

		$cache_key = 'tapfolio_vcard_photo_' . $attachment_id . '_' . filemtime( $file );
		$cached    = get_transient( $cache_key );
		if ( is_string( $cached ) ) {
			return $cached;
		}

		$data   = '';
		$editor = wp_get_image_editor( $file );
		if ( ! is_wp_error( $editor ) ) {
			$editor->resize( self::PHOTO_SIZE, self::PHOTO_SIZE, true );
			$editor->set_quality( 85 );
			$tmp   = trailingslashit( get_temp_dir() ) . 'tapfolio-vcard-' . wp_generate_password( 12, false ) . '.jpg';
			$saved = $editor->save( $tmp, 'image/jpeg' );
			if ( ! is_wp_error( $saved ) && ! empty( $saved['path'] ) && file_exists( $saved['path'] ) ) {
				$data = base64_encode( (string) file_get_contents( $saved['path'] ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode, WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- vCard PHOTO needs base64 of a local file.
				wp_delete_file( $saved['path'] );
			}
			if ( file_exists( $tmp ) ) {
				wp_delete_file( $tmp );
			}
		}

		set_transient( $cache_key, $data, WEEK_IN_SECONDS );
		return $data;
	}
}
