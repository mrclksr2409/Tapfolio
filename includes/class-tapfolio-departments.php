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
 * Per-department email address and call-to-action.
 */
class Tapfolio_Departments {

	const NONCE = 'tapfolio_department';

	/**
	 * Display modes.
	 */
	const MODE_CONTACT = 'contact';
	const MODE_BUTTON  = 'button';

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
		add_filter( 'manage_edit-' . $tax . '_columns', array( __CLASS__, 'columns' ) );
		add_filter( 'manage_' . $tax . '_custom_column', array( __CLASS__, 'column_content' ), 10, 3 );
	}

	/**
	 * Default values of a department.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'email'        => '',
			'mode'         => self::MODE_CONTACT,
			'button_text'  => '',
			'button_class' => '',
			'button_url'   => '',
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
	 * Resolve a department given by ID or slug.
	 *
	 * @param string|int $department Term ID or slug.
	 * @return WP_Term|null
	 */
	public static function resolve( $department ) {
		$department = trim( (string) $department );
		if ( '' === $department ) {
			return null;
		}

		$field = ctype_digit( $department ) ? 'id' : 'slug';
		$term  = get_term_by( $field, $department, Tapfolio_Post_Type::TAXONOMY );

		return $term instanceof WP_Term ? $term : null;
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
		if ( '' === $values['mode'] ) {
			$values['mode'] = self::MODE_CONTACT;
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
			'email'        => array(
				'label'       => __( 'Department email', 'tapfolio' ),
				'type'        => 'email',
				'description' => __( 'Shown instead of the contact person\'s email when the shortcode selects this department. Empty: the email of the contact person is used.', 'tapfolio' ),
			),
			'mode'         => array(
				'label'       => __( 'Display', 'tapfolio' ),
				'type'        => 'select',
				'options'     => array(
					self::MODE_CONTACT => __( 'Email and phone', 'tapfolio' ),
					self::MODE_BUTTON  => __( 'Button', 'tapfolio' ),
				),
				'description' => __( 'What appears below the address when the shortcode selects this department.', 'tapfolio' ),
			),
			'button_text'  => array(
				'label'       => __( 'Button text', 'tapfolio' ),
				'type'        => 'text',
				'description' => __( 'E.g. "Apply now". Only used with the display "Button".', 'tapfolio' ),
			),
			'button_class' => array(
				'label'       => __( 'Button CSS class', 'tapfolio' ),
				'type'        => 'text',
				'description' => __( 'Extra CSS classes, e.g. to open a popup form of the theme. Separate several with spaces.', 'tapfolio' ),
			),
			'button_url'   => array(
				'label'       => __( 'Button link', 'tapfolio' ),
				'type'        => 'url',
				'description' => __( 'Optional. Without a link the button only triggers its CSS class (e.g. a popup).', 'tapfolio' ),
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

		if ( 'select' === $field['type'] ) {
			echo '<select name="' . esc_attr( $name ) . '" id="' . esc_attr( $id ) . '">';
			foreach ( $field['options'] as $option => $label ) {
				echo '<option value="' . esc_attr( $option ) . '"' . selected( $value, $option, false ) . '>' . esc_html( $label ) . '</option>';
			}
			echo '</select>';
			return;
		}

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
			'email'        => isset( $input['email'] ) ? sanitize_email( $input['email'] ) : '',
			'mode'         => isset( $input['mode'] ) && self::MODE_BUTTON === $input['mode'] ? self::MODE_BUTTON : self::MODE_CONTACT,
			'button_text'  => isset( $input['button_text'] ) ? sanitize_text_field( $input['button_text'] ) : '',
			'button_class' => isset( $input['button_class'] ) ? self::sanitize_classes( $input['button_class'] ) : '',
			'button_url'   => isset( $input['button_url'] ) ? esc_url_raw( trim( $input['button_url'] ) ) : '',
		);

		foreach ( $clean as $key => $value ) {
			if ( '' === $value ) {
				delete_term_meta( $term_id, 'tapfolio_' . $key );
			} else {
				update_term_meta( $term_id, 'tapfolio_' . $key, $value );
			}
		}
	}

	/**
	 * Sanitize a space-separated list of CSS classes.
	 *
	 * @param string $classes Raw classes.
	 * @return string
	 */
	public static function sanitize_classes( $classes ) {
		$list = array_filter( array_map( 'sanitize_html_class', preg_split( '/\s+/', (string) $classes ) ) );
		return implode( ' ', array_unique( $list ) );
	}

	/**
	 * Add an ID / shortcode column to the department list.
	 *
	 * @param array $columns Columns.
	 * @return array
	 */
	public static function columns( $columns ) {
		$columns['tapfolio_shortcode'] = __( 'Shortcode', 'tapfolio' );
		return $columns;
	}

	/**
	 * Content of the shortcode column.
	 *
	 * @param string $content Column content.
	 * @param string $column  Column name.
	 * @param int    $term_id Term ID.
	 * @return string
	 */
	public static function column_content( $content, $column, $term_id ) {
		if ( 'tapfolio_shortcode' !== $column ) {
			return $content;
		}
		return '<code>' . esc_html( '[' . Tapfolio_Shortcode::TAG . ' abteilung="' . absint( $term_id ) . '"]' ) . '</code>';
	}
}
