<?php
/**
 * Department settings (term meta of the "abteilung" taxonomy).
 *
 * @package Tapfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Per-department email address.
 */
class Tapfolio_Departments {

	const NONCE = 'tapfolio_department';

	/**
	 * Hook up.
	 *
	 * @return void
	 */
	public static function init() {
		$tax = Tapfolio_Post_Type::TAXONOMY;

		add_action( 'init', array( __CLASS__, 'register_meta' ), 6 );
		add_action( $tax . '_add_form_fields', array( __CLASS__, 'render_add_fields' ) );
		add_action( $tax . '_edit_form_fields', array( __CLASS__, 'render_edit_fields' ) );
		add_action( 'created_' . $tax, array( __CLASS__, 'save' ) );
		add_action( 'edited_' . $tax, array( __CLASS__, 'save' ) );
	}

	/**
	 * Default values of a department.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'email' => '',
		);
	}

	/**
	 * Register the term meta keys.
	 *
	 * @return void
	 */
	public static function register_meta() {
		foreach ( array_keys( self::defaults() ) as $key ) {
			register_term_meta(
				Tapfolio_Post_Type::TAXONOMY,
				'tapfolio_' . $key,
				array(
					'type'         => 'string',
					'single'       => true,
					'show_in_rest' => false,
				)
			);
		}
	}

	/**
	 * Settings of a department.
	 *
	 * The email falls back to the term description (used for that before this plugin existed).
	 *
	 * @param int $term_id Term ID.
	 * @return array
	 */
	public static function get( $term_id ) {
		$term_id = absint( $term_id );
		$values  = array();
		foreach ( self::defaults() as $key => $default ) {
			$value          = (string) get_term_meta( $term_id, 'tapfolio_' . $key, true );
			$values[ $key ] = '' === $value ? $default : $value;
		}

		if ( '' === $values['email'] ) {
			$description = trim( wp_strip_all_tags( term_description( $term_id ) ) );
			if ( is_email( $description ) ) {
				$values['email'] = $description;
			}
		}

		return $values;
	}

	/**
	 * Fields on the "Add department" form.
	 *
	 * @return void
	 */
	public static function render_add_fields() {
		wp_nonce_field( self::NONCE, self::NONCE . '_nonce' );
		foreach ( self::field_definitions() as $key => $field ) {
			echo '<div class="form-field tapfolio-term-field tapfolio-term-field--' . esc_attr( $key ) . '">';
			echo '<label for="tapfolio-' . esc_attr( $key ) . '">' . esc_html( $field['label'] ) . '</label>';
			self::render_input( $key, $field, self::defaults()[ $key ] );
			echo '<p>' . esc_html( $field['description'] ) . '</p></div>';
		}
	}

	/**
	 * Fields on the "Edit department" form.
	 *
	 * @param WP_Term $term Term being edited.
	 * @return void
	 */
	public static function render_edit_fields( $term ) {
		$values = array();
		foreach ( array_keys( self::defaults() ) as $key ) {
			$values[ $key ] = (string) get_term_meta( $term->term_id, 'tapfolio_' . $key, true );
		}

		foreach ( self::field_definitions() as $key => $field ) {
			echo '<tr class="form-field tapfolio-term-field tapfolio-term-field--' . esc_attr( $key ) . '"><th scope="row"><label for="tapfolio-' . esc_attr( $key ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';
			if ( 'email' === $key ) {
				wp_nonce_field( self::NONCE, self::NONCE . '_nonce' );
			}
			self::render_input( $key, $field, $values[ $key ] );
			echo '<p class="description">' . esc_html( $field['description'] ) . '</p></td></tr>';
		}
	}

	/**
	 * Field definitions.
	 *
	 * @return array
	 */
	private static function field_definitions() {
		return array(
			'email' => array(
				'label'       => __( 'Department email', 'tapfolio' ),
				'type'        => 'email',
				'description' => __( 'Replaces the contact person\'s email in vCards requested for this department (link with &abteilung=ID). Empty: the email of the contact person is used.', 'tapfolio' ),
			),
		);
	}

	/**
	 * Print one input.
	 *
	 * @param string $key   Field key.
	 * @param array  $field Field definition.
	 * @param string $value Current value.
	 * @return void
	 */
	private static function render_input( $key, array $field, $value ) {
		$name = 'tapfolio_department[' . $key . ']';
		$id   = 'tapfolio-' . $key;

		printf(
			'<input type="%1$s" name="%2$s" id="%3$s" value="%4$s" />',
			esc_attr( $field['type'] ),
			esc_attr( $name ),
			esc_attr( $id ),
			'url' === $field['type'] ? esc_url( $value ) : esc_attr( $value )
		);
	}

	/**
	 * Save the term meta.
	 *
	 * @param int $term_id Term ID.
	 * @return void
	 */
	public static function save( $term_id ) {
		if ( ! isset( $_POST[ self::NONCE . '_nonce' ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ self::NONCE . '_nonce' ] ) ), self::NONCE ) ) {
			return;
		}
		$taxonomy = get_taxonomy( Tapfolio_Post_Type::TAXONOMY );
		if ( ! $taxonomy || ! current_user_can( $taxonomy->cap->edit_terms ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field below.
		$input = isset( $_POST['tapfolio_department'] ) && is_array( $_POST['tapfolio_department'] ) ? wp_unslash( $_POST['tapfolio_department'] ) : array();

		$clean = array(
			'email' => isset( $input['email'] ) ? sanitize_email( $input['email'] ) : '',
		);

		foreach ( $clean as $key => $value ) {
			if ( '' === $value ) {
				delete_term_meta( $term_id, 'tapfolio_' . $key );
			} else {
				update_term_meta( $term_id, 'tapfolio_' . $key, $value );
			}
		}
	}
}
