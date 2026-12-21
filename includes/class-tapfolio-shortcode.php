<?php
/**
 * Shortcode [tapfolio].
 *
 * @package Tapfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders a contact person card.
 *
 * Usage: [tapfolio ansprechpartner_id="123"] or [tapfolio abteilung="12"] (term ID or slug;
 * picks a random contact person of the department).
 */
class Tapfolio_Shortcode {

	const TAG = 'tapfolio';

	/**
	 * Hook up.
	 *
	 * @return void
	 */
	public static function init() {
		add_shortcode( self::TAG, array( __CLASS__, 'render' ) );
	}

	/**
	 * Default attributes.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'ansprechpartner_id' => '',
			'abteilung'          => '',
			'show_vorname_name'  => 'true',
			'color_vorname_name' => '',
			'show_position'      => 'false',
			'show_firma'         => 'false',
			'show_separator'     => 'true',
			'color_separator'    => '',
			'show_adresse'       => 'true',
			'color_adresse'      => '',
			'show_mobil'         => 'false',
			'show_fax'           => 'false',
			'show_vcard'         => 'true',
			'class'              => '',
		);
	}

	/**
	 * Example shortcode for a contact person.
	 *
	 * @param int $post_id Contact person ID.
	 * @return string
	 */
	public static function example( $post_id ) {
		return '[' . self::TAG . ' ansprechpartner_id="' . absint( $post_id ) . '"]';
	}

	/**
	 * Shortcode callback.
	 *
	 * @param array|string $atts Attributes.
	 * @return string HTML.
	 */
	public static function render( $atts ) {
		$atts = shortcode_atts( self::defaults(), $atts, self::TAG );

		// Title of the page the card is shown on (email subject), read before any query.
		$page_title = wp_strip_all_tags( get_the_title() );

		$department = null;
		$person_id  = 0;

		if ( '' !== trim( (string) $atts['abteilung'] ) ) {
			$department = Tapfolio_Departments::resolve( $atts['abteilung'] );
			if ( $department ) {
				$person_id = self::random_person( $department->term_id );
			}
		} elseif ( '' !== trim( (string) $atts['ansprechpartner_id'] ) ) {
			$post = get_post( absint( $atts['ansprechpartner_id'] ) );
			if ( $post && Tapfolio_Post_Type::POST_TYPE === $post->post_type && 'publish' === $post->post_status ) {
				$person_id = $post->ID;
			}
		}

		if ( ! $person_id ) {
			return '';
		}

		$contact = Tapfolio_Fields::get_contact( $person_id );

		$action = array(
			'mode'  => Tapfolio_Departments::MODE_CONTACT,
			'text'  => '',
			'class' => '',
			'url'   => '',
		);

		if ( $department ) {
			$settings = Tapfolio_Departments::get( $department->term_id );
			if ( '' !== $settings['email'] ) {
				$contact['email'] = $settings['email'];
			}
			if ( Tapfolio_Departments::MODE_BUTTON === $settings['mode'] && '' !== $settings['button_text'] ) {
				$action = array(
					'mode'  => Tapfolio_Departments::MODE_BUTTON,
					'text'  => $settings['button_text'],
					'class' => $settings['button_class'],
					'url'   => $settings['button_url'],
				);
			}
		}

		$email_href = '';
		if ( '' !== $contact['email'] ) {
			$email_href = 'mailto:' . $contact['email'];
			if ( '' !== $page_title ) {
				$email_href .= '?subject=' . rawurlencode( html_entity_decode( $page_title, ENT_QUOTES, get_bloginfo( 'charset' ) ) );
			}
		}

		$view = array(
			'contact'    => $contact,
			'department' => $department,
			'action'     => $action,
			'email_href' => $email_href,
			'phone_href' => Tapfolio_Fields::phone_href( $contact['telefon'] ),
			'mobil_href' => Tapfolio_Fields::phone_href( $contact['mobil'] ),
			'vcard_url'  => wp_validate_boolean( $atts['show_vcard'] ) ? Tapfolio_VCard::url( $person_id, $department ? $department->term_id : 0 ) : '',
			'vcard_text' => Tapfolio_VCard::label(),
			'show'       => array(
				'name'      => wp_validate_boolean( $atts['show_vorname_name'] ),
				'position'  => wp_validate_boolean( $atts['show_position'] ),
				'firma'     => wp_validate_boolean( $atts['show_firma'] ),
				'separator' => wp_validate_boolean( $atts['show_separator'] ),
				'adresse'   => wp_validate_boolean( $atts['show_adresse'] ),
				'mobil'     => wp_validate_boolean( $atts['show_mobil'] ),
				'fax'       => wp_validate_boolean( $atts['show_fax'] ),
			),
			'colors'     => array(
				'name'      => (string) sanitize_hex_color( $atts['color_vorname_name'] ),
				'separator' => (string) sanitize_hex_color( $atts['color_separator'] ),
				'adresse'   => (string) sanitize_hex_color( $atts['color_adresse'] ),
			),
			'class'      => Tapfolio_Departments::sanitize_classes( $atts['class'] ),
			'atts'       => $atts,
		);

		/**
		 * Filters the data passed to the contact person template.
		 *
		 * @param array $view Template data.
		 * @param array $atts Shortcode attributes.
		 */
		$view = apply_filters( 'tapfolio_template_data', $view, $atts );

		return self::render_template( $view );
	}

	/**
	 * Random published contact person of a department.
	 *
	 * @param int $term_id Department term ID.
	 * @return int Post ID or 0.
	 */
	private static function random_person( $term_id ) {
		$query = new WP_Query(
			array(
				'post_type'              => Tapfolio_Post_Type::POST_TYPE,
				'post_status'            => 'publish',
				'posts_per_page'         => 1,
				'orderby'                => 'rand',
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_term_cache' => false,
				'tax_query'              => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- single term lookup.
					array(
						'taxonomy' => Tapfolio_Post_Type::TAXONOMY,
						'field'    => 'term_id',
						'terms'    => absint( $term_id ),
					),
				),
			)
		);

		return empty( $query->posts ) ? 0 : (int) $query->posts[0];
	}

	/**
	 * Render the template. A theme can override it with tapfolio/ansprechpartner.php.
	 *
	 * @param array $view Template data.
	 * @return string
	 */
	private static function render_template( array $view ) {
		$template = locate_template( 'tapfolio/ansprechpartner.php' );
		if ( '' === $template ) {
			$template = TAPFOLIO_DIR . 'templates/ansprechpartner.php';
		}

		/**
		 * Filters the template file of the contact person card.
		 *
		 * @param string $template Absolute path.
		 * @param array  $view     Template data.
		 */
		$template = apply_filters( 'tapfolio_template', $template, $view );

		ob_start();
		$tapfolio = $view; // Available as $tapfolio inside the template.
		include $template;
		return (string) ob_get_clean();
	}
}
