<?php
/**
 * WPBakery Page Builder element.
 *
 * @package Tapfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Maps the shortcode as a WPBakery element (only when WPBakery is active).
 */
class Tapfolio_WPBakery {

	/**
	 * Hook up.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'vc_before_init', array( __CLASS__, 'map' ) );
	}

	/**
	 * Register the element.
	 *
	 * @return void
	 */
	public static function map() {
		if ( ! function_exists( 'vc_map' ) ) {
			return;
		}

		$show_hide = array(
			__( 'Show', 'tapfolio' ) => 'true',
			__( 'Hide', 'tapfolio' ) => 'false',
		);
		$hide_show = array(
			__( 'Hide', 'tapfolio' ) => 'false',
			__( 'Show', 'tapfolio' ) => 'true',
		);

		vc_map(
			array(
				'name'                    => __( 'Contact Person', 'tapfolio' ),
				'description'             => __( 'Contact person card (Tapfolio)', 'tapfolio' ),
				'base'                    => Tapfolio_Shortcode::TAG,
				'icon'                    => 'dashicons dashicons-admin-users',
				'show_settings_on_create' => true,
				'category'                => __( 'Tapfolio', 'tapfolio' ),
				'params'                  => array(
					array(
						'type'        => 'dropdown',
						'heading'     => __( 'Contact person', 'tapfolio' ),
						'param_name'  => 'ansprechpartner_id',
						'value'       => self::person_options(),
						'group'       => __( 'Selection', 'tapfolio' ),
						'admin_label' => true,
					),
					array(
						'type'        => 'dropdown',
						'heading'     => __( 'Department', 'tapfolio' ),
						'param_name'  => 'abteilung',
						'value'       => self::department_options(),
						'description' => __( 'Shows a random contact person of the department. Takes precedence over the contact person selection.', 'tapfolio' ),
						'group'       => __( 'Selection', 'tapfolio' ),
						'admin_label' => true,
					),
					self::dropdown( 'show_vorname_name', __( 'Show first and last name', 'tapfolio' ), $show_hide ),
					self::color( 'color_vorname_name', __( 'Name text color', 'tapfolio' ) ),
					self::dropdown( 'show_position', __( 'Show position', 'tapfolio' ), $hide_show ),
					self::dropdown( 'show_firma', __( 'Show company', 'tapfolio' ), $hide_show ),
					self::dropdown( 'show_separator', __( 'Show separator', 'tapfolio' ), $show_hide ),
					self::color( 'color_separator', __( 'Separator color', 'tapfolio' ) ),
					self::dropdown( 'show_adresse', __( 'Show address', 'tapfolio' ), $show_hide ),
					self::color( 'color_adresse', __( 'Address text color', 'tapfolio' ) ),
					self::dropdown( 'show_mobil', __( 'Show mobile number', 'tapfolio' ), $hide_show ),
					self::dropdown( 'show_fax', __( 'Show fax number', 'tapfolio' ), $hide_show ),
					self::dropdown( 'show_vcard', __( 'Show vCard download', 'tapfolio' ), $show_hide ),
					array(
						'type'       => 'textfield',
						'heading'    => __( 'Extra CSS class', 'tapfolio' ),
						'param_name' => 'class',
						'group'      => __( 'Design', 'tapfolio' ),
					),
				),
			)
		);
	}

	/**
	 * Dropdown parameter in the "Design" group.
	 *
	 * @param string $name    Parameter name.
	 * @param string $heading Label.
	 * @param array  $values  Label => value.
	 * @return array
	 */
	private static function dropdown( $name, $heading, array $values ) {
		return array(
			'type'       => 'dropdown',
			'heading'    => $heading,
			'param_name' => $name,
			'value'      => $values,
			'group'      => __( 'Design', 'tapfolio' ),
		);
	}

	/**
	 * Color picker parameter in the "Design" group.
	 *
	 * @param string $name    Parameter name.
	 * @param string $heading Label.
	 * @return array
	 */
	private static function color( $name, $heading ) {
		return array(
			'type'       => 'colorpicker',
			'heading'    => $heading,
			'param_name' => $name,
			'group'      => __( 'Design', 'tapfolio' ),
		);
	}

	/**
	 * Contact persons for the dropdown (only built in the editor).
	 *
	 * @return array Label => ID.
	 */
	private static function person_options() {
		$options = array( __( '— Select —', 'tapfolio' ) => '' );
		if ( ! is_admin() && ! ( function_exists( 'vc_is_inline' ) && vc_is_inline() ) ) {
			return $options;
		}

		$posts = get_posts(
			array(
				'post_type'      => Tapfolio_Post_Type::POST_TYPE,
				'post_status'    => 'publish',
				'posts_per_page' => 500, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- editor dropdown only.
				'orderby'        => 'title',
				'order'          => 'ASC',
				'no_found_rows'  => true,
			)
		);
		foreach ( $posts as $post ) {
			$options[ sprintf( '%1$s (#%2$d)', get_the_title( $post ), $post->ID ) ] = (string) $post->ID;
		}
		return $options;
	}

	/**
	 * Departments for the dropdown.
	 *
	 * @return array Label => term ID.
	 */
	private static function department_options() {
		$options = array( __( '— None —', 'tapfolio' ) => '' );
		if ( ! is_admin() && ! ( function_exists( 'vc_is_inline' ) && vc_is_inline() ) ) {
			return $options;
		}

		$terms = get_terms(
			array(
				'taxonomy'   => Tapfolio_Post_Type::TAXONOMY,
				'hide_empty' => false,
			)
		);
		if ( is_array( $terms ) ) {
			foreach ( $terms as $term ) {
				$options[ sprintf( '%1$s (#%2$d)', $term->name, $term->term_id ) ] = (string) $term->term_id;
			}
		}
		return $options;
	}
}
