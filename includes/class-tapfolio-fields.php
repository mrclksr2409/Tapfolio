<?php
/**
 * Contact details of a contact person (replaces the former ACF field group).
 *
 * @package Tapfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Meta box, saving and reading of the contact fields.
 *
 * The meta keys are the ones ACF used for the field group "Ansprechpartner"
 * (group name + "_" + sub field name), so existing data is read without migration.
 */
class Tapfolio_Fields {

	const NONCE = 'tapfolio_fields';

	/**
	 * Field definitions: meta key => settings.
	 *
	 * @return array<string,array>
	 */
	public static function fields() {
		return array(
			'kontakt_vorname'      => array(
				'group'    => 'kontakt',
				'label'    => __( 'First name', 'tapfolio' ),
				'type'     => 'text',
				'required' => true,
				'width'    => 'half',
			),
			'kontakt_name'         => array(
				'group'    => 'kontakt',
				'label'    => __( 'Last name', 'tapfolio' ),
				'type'     => 'text',
				'required' => true,
				'width'    => 'half',
			),
			'kontakt_firma'        => array(
				'group' => 'kontakt',
				'label' => __( 'Company', 'tapfolio' ),
				'type'  => 'text',
			),
			'kontakt_position'     => array(
				'group' => 'kontakt',
				'label' => __( 'Position', 'tapfolio' ),
				'type'  => 'text',
			),
			'anschrift_strase'     => array(
				'group' => 'anschrift',
				'label' => __( 'Street', 'tapfolio' ),
				'type'  => 'text',
			),
			'anschrift_plz'        => array(
				'group' => 'anschrift',
				'label' => __( 'Postcode', 'tapfolio' ),
				'type'  => 'text',
				'width' => 'third',
			),
			'anschrift_ort'        => array(
				'group' => 'anschrift',
				'label' => __( 'City', 'tapfolio' ),
				'type'  => 'text',
				'width' => 'two-thirds',
			),
			'anschrift_bundesland' => array(
				'group' => 'anschrift',
				'label' => __( 'State', 'tapfolio' ),
				'type'  => 'text',
			),
			'telefon_rufnummer'    => array(
				'group' => 'telefon',
				'label' => __( 'Phone', 'tapfolio' ),
				'type'  => 'tel',
			),
			'telefon_mobil'        => array(
				'group' => 'telefon',
				'label' => __( 'Mobile', 'tapfolio' ),
				'type'  => 'tel',
			),
			'telefon_fax'          => array(
				'group' => 'telefon',
				'label' => __( 'Fax', 'tapfolio' ),
				'type'  => 'tel',
			),
			'e-mail_e-mail'        => array(
				'group' => 'e-mail',
				'label' => __( 'Email', 'tapfolio' ),
				'type'  => 'email',
			),
			'e-mail_webseite'      => array(
				'group' => 'e-mail',
				'label' => __( 'Website', 'tapfolio' ),
				'type'  => 'url',
			),
		);
	}

	/**
	 * Field groups shown as sections in the meta box.
	 *
	 * @return array<string,string>
	 */
	public static function groups() {
		return array(
			'kontakt'   => __( 'Contact', 'tapfolio' ),
			'anschrift' => __( 'Address', 'tapfolio' ),
			'telefon'   => __( 'Phone', 'tapfolio' ),
			'e-mail'    => __( 'Email & Web', 'tapfolio' ),
		);
	}

	/**
	 * Hook up.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_meta' ), 6 );
		add_action( 'add_meta_boxes_' . Tapfolio_Post_Type::POST_TYPE, array( __CLASS__, 'add_meta_box' ) );
		add_action( 'save_post_' . Tapfolio_Post_Type::POST_TYPE, array( __CLASS__, 'save' ) );
		add_filter( 'wp_insert_post_data', array( __CLASS__, 'default_title' ), 10, 2 );
		add_filter( 'enter_title_here', array( __CLASS__, 'title_placeholder' ), 10, 2 );
	}

	/**
	 * Register the meta keys (typed and sanitized, not exposed in the REST API).
	 *
	 * @return void
	 */
	public static function register_meta() {
		foreach ( self::fields() as $key => $field ) {
			register_post_meta(
				Tapfolio_Post_Type::POST_TYPE,
				$key,
				array(
					'type'              => 'string',
					'single'            => true,
					'show_in_rest'      => false,
					'sanitize_callback' => static function ( $value ) use ( $field ) {
						return Tapfolio_Fields::sanitize_value( $value, $field['type'] );
					},
					'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) {
						return current_user_can( 'edit_post', $post_id );
					},
				)
			);
		}
	}

	/**
	 * Sanitize one field value by type.
	 *
	 * @param mixed  $value Raw value.
	 * @param string $type  Field type.
	 * @return string
	 */
	public static function sanitize_value( $value, $type ) {
		$value = is_scalar( $value ) ? trim( (string) $value ) : '';

		switch ( $type ) {
			case 'email':
				return sanitize_email( $value );
			case 'url':
				return esc_url_raw( $value );
			default:
				return sanitize_text_field( $value );
		}
	}

	/**
	 * Add the meta box.
	 *
	 * @return void
	 */
	public static function add_meta_box() {
		add_meta_box(
			'tapfolio-contact',
			__( 'Contact Details', 'tapfolio' ),
			array( __CLASS__, 'render_meta_box' ),
			Tapfolio_Post_Type::POST_TYPE,
			'normal',
			'high'
		);
	}

	/**
	 * Render the meta box.
	 *
	 * @param WP_Post $post Current post.
	 * @return void
	 */
	public static function render_meta_box( $post ) {
		wp_nonce_field( self::NONCE, self::NONCE . '_nonce' );

		$fields = self::fields();
		echo '<div class="tapfolio-fields">';
		foreach ( self::groups() as $group => $group_label ) {
			echo '<fieldset class="tapfolio-fields__group"><legend>' . esc_html( $group_label ) . '</legend><div class="tapfolio-fields__grid">';
			foreach ( $fields as $key => $field ) {
				if ( $group !== $field['group'] ) {
					continue;
				}
				$id       = 'tapfolio-' . $key;
				$width    = isset( $field['width'] ) ? $field['width'] : 'full';
				$required = ! empty( $field['required'] );
				printf(
					'<p class="tapfolio-fields__field tapfolio-fields__field--%1$s"><label for="%2$s">%3$s%4$s</label><input type="%5$s" id="%2$s" name="tapfolio[%6$s]" value="%7$s" class="widefat"%8$s /></p>',
					esc_attr( $width ),
					esc_attr( $id ),
					esc_html( $field['label'] ),
					$required ? ' <span class="required" aria-hidden="true">*</span>' : '',
					esc_attr( $field['type'] ),
					esc_attr( $key ),
					'url' === $field['type'] ? esc_url( get_post_meta( $post->ID, $key, true ) ) : esc_attr( get_post_meta( $post->ID, $key, true ) ),
					$required ? ' required' : ''
				);
			}
			echo '</div></fieldset>';
		}
		echo '</div>';

		if ( 'auto-draft' !== $post->post_status ) {
			echo '<p class="tapfolio-fields__shortcode">' . esc_html__( 'Shortcode:', 'tapfolio' ) . ' <code class="tapfolio-copy">' . esc_html( Tapfolio_Shortcode::example( $post->ID ) ) . '</code>';
			$vcard = 'publish' === $post->post_status ? Tapfolio_VCard::url( $post->ID ) : '';
			if ( '' !== $vcard ) {
				echo ' · <a href="' . esc_url( $vcard ) . '" download>' . esc_html__( 'Download vCard', 'tapfolio' ) . '</a>';
			}
			echo '</p>';
		}
	}

	/**
	 * Save the meta box.
	 *
	 * @param int $post_id Post ID.
	 * @return void
	 */
	public static function save( $post_id ) {
		if ( ! isset( $_POST[ self::NONCE . '_nonce' ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ self::NONCE . '_nonce' ] ) ), self::NONCE ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field below.
		$input = isset( $_POST['tapfolio'] ) && is_array( $_POST['tapfolio'] ) ? wp_unslash( $_POST['tapfolio'] ) : array();

		foreach ( self::fields() as $key => $field ) {
			$value = isset( $input[ $key ] ) ? self::sanitize_value( $input[ $key ], $field['type'] ) : '';
			if ( '' === $value ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $value );
			}
		}
	}

	/**
	 * Use "First name Last name" as the title when no title was entered.
	 *
	 * @param array $data    Slashed post data.
	 * @param array $postarr Slashed raw post data.
	 * @return array
	 */
	public static function default_title( $data, $postarr ) {
		if ( Tapfolio_Post_Type::POST_TYPE !== $data['post_type'] || '' !== trim( (string) $data['post_title'] ) ) {
			return $data;
		}
		if ( ! isset( $postarr['tapfolio'] ) || ! is_array( $postarr['tapfolio'] ) ) {
			return $data;
		}
		$fields = wp_unslash( $postarr['tapfolio'] );
		$name   = trim(
			( isset( $fields['kontakt_vorname'] ) ? sanitize_text_field( $fields['kontakt_vorname'] ) : '' ) . ' ' .
			( isset( $fields['kontakt_name'] ) ? sanitize_text_field( $fields['kontakt_name'] ) : '' )
		);
		if ( '' !== $name ) {
			$data['post_title'] = wp_slash( $name );
		}
		return $data;
	}

	/**
	 * Placeholder of the title field.
	 *
	 * @param string  $text Default placeholder.
	 * @param WP_Post $post Current post.
	 * @return string
	 */
	public static function title_placeholder( $text, $post ) {
		if ( Tapfolio_Post_Type::POST_TYPE === $post->post_type ) {
			return __( 'Name (filled in automatically if left empty)', 'tapfolio' );
		}
		return $text;
	}

	/**
	 * Read all contact details of a contact person.
	 *
	 * @param int $post_id Post ID.
	 * @return array {
	 *     @type int    $id         Post ID.
	 *     @type string $vorname    First name.
	 *     @type string $name       Last name.
	 *     @type string $full_name  First and last name (falls back to the post title).
	 *     @type string $firma      Company.
	 *     @type string $position   Position.
	 *     @type string $strasse    Street.
	 *     @type string $plz        Postcode.
	 *     @type string $ort        City.
	 *     @type string $bundesland State.
	 *     @type string $telefon    Phone.
	 *     @type string $mobil      Mobile.
	 *     @type string $fax        Fax.
	 *     @type string $email      Email.
	 *     @type string $webseite   Website.
	 *     @type int    $image_id   Portrait attachment ID (0 if none).
	 * }
	 */
	public static function get_contact( $post_id ) {
		$post_id = absint( $post_id );
		$meta    = array();
		foreach ( array_keys( self::fields() ) as $key ) {
			$meta[ $key ] = (string) get_post_meta( $post_id, $key, true );
		}

		$full_name = trim( $meta['kontakt_vorname'] . ' ' . $meta['kontakt_name'] );

		$contact = array(
			'id'         => $post_id,
			'vorname'    => $meta['kontakt_vorname'],
			'name'       => $meta['kontakt_name'],
			'full_name'  => '' !== $full_name ? $full_name : get_the_title( $post_id ),
			'firma'      => $meta['kontakt_firma'],
			'position'   => $meta['kontakt_position'],
			'strasse'    => $meta['anschrift_strase'],
			'plz'        => $meta['anschrift_plz'],
			'ort'        => $meta['anschrift_ort'],
			'bundesland' => $meta['anschrift_bundesland'],
			'telefon'    => $meta['telefon_rufnummer'],
			'mobil'      => $meta['telefon_mobil'],
			'fax'        => $meta['telefon_fax'],
			'email'      => $meta['e-mail_e-mail'],
			'webseite'   => $meta['e-mail_webseite'],
			'image_id'   => (int) get_post_thumbnail_id( $post_id ),
		);

		/**
		 * Filters the contact details of a contact person.
		 *
		 * @param array $contact Contact details.
		 * @param int   $post_id Post ID.
		 */
		return apply_filters( 'tapfolio_contact', $contact, $post_id );
	}

	/**
	 * Digits and a leading plus of a phone number, for tel: links.
	 *
	 * @param string $number Formatted number.
	 * @return string
	 */
	public static function phone_href( $number ) {
		$number = preg_replace( '/[^0-9+]/', '', (string) $number );
		return '' === $number ? '' : 'tel:' . $number;
	}
}
