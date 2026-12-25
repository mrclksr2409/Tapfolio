<?php
/**
 * Post type "ansprechpartner" and taxonomy "abteilung".
 *
 * @package Tapfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the post type and taxonomy. Names are unchanged from the original theme code,
 * so existing contact persons and departments keep working.
 */
class Tapfolio_Post_Type {

	const POST_TYPE = 'ansprechpartner';
	const TAXONOMY  = 'abteilung';

	/**
	 * Hook up.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ), 5 );
		add_action( 'init', array( __CLASS__, 'maybe_flush' ), 99 );
		add_action( 'parse_request', array( __CLASS__, 'block_listing' ) );
	}

	/**
	 * Register post type and taxonomy.
	 *
	 * @return void
	 */
	public static function register() {
		$public = Tapfolio_Options::public_pages();
		$slug   = Tapfolio_Options::get( 'slug' );
		$listed = $public && Tapfolio_Options::get( 'has_archive' );

		$labels = array(
			'name'                  => _x( 'Contact Persons', 'post type general name', 'tapfolio' ),
			'singular_name'         => _x( 'Contact Person', 'post type singular name', 'tapfolio' ),
			'menu_name'             => __( 'Contact Persons', 'tapfolio' ),
			'name_admin_bar'        => __( 'Contact Person', 'tapfolio' ),
			'archives'              => __( 'Contact Person Archive', 'tapfolio' ),
			'all_items'             => __( 'All Contact Persons', 'tapfolio' ),
			'add_new_item'          => __( 'Add New Contact Person', 'tapfolio' ),
			'add_new'               => __( 'Add New', 'tapfolio' ),
			'new_item'              => __( 'New Contact Person', 'tapfolio' ),
			'edit_item'             => __( 'Edit Contact Person', 'tapfolio' ),
			'update_item'           => __( 'Update Contact Person', 'tapfolio' ),
			'view_item'             => __( 'View Contact Person', 'tapfolio' ),
			'view_items'            => __( 'View Contact Persons', 'tapfolio' ),
			'search_items'          => __( 'Search Contact Persons', 'tapfolio' ),
			'not_found'             => __( 'No contact persons found.', 'tapfolio' ),
			'not_found_in_trash'    => __( 'No contact persons found in Trash.', 'tapfolio' ),
			'featured_image'        => __( 'Portrait', 'tapfolio' ),
			'set_featured_image'    => __( 'Set portrait', 'tapfolio' ),
			'remove_featured_image' => __( 'Remove portrait', 'tapfolio' ),
			'use_featured_image'    => __( 'Use as portrait', 'tapfolio' ),
			'items_list'            => __( 'Contact persons list', 'tapfolio' ),
			'items_list_navigation' => __( 'Contact persons list navigation', 'tapfolio' ),
			'filter_items_list'     => __( 'Filter contact persons list', 'tapfolio' ),
		);

		$args = array(
			'label'               => __( 'Contact Persons', 'tapfolio' ),
			'labels'              => $labels,
			'supports'            => array( 'title', 'thumbnail' ),
			'hierarchical'        => false,
			'public'              => $public,
			'publicly_queryable'  => $public,
			'exclude_from_search' => ! $listed, // Without an overview page, the site search must not list them either.
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 10,
			'menu_icon'           => 'dashicons-admin-users',
			'show_in_admin_bar'   => true,
			'show_in_nav_menus'   => $public,
			'can_export'          => true,
			'has_archive'         => $listed ? $slug : false,
			'rewrite'             => $public ? array(
				'slug'       => $slug,
				'with_front' => true,
				'pages'      => true,
				'feeds'      => true,
			) : false,
			'query_var'           => $public,
			'capability_type'     => 'page',
			'map_meta_cap'        => true,
			'show_in_rest'        => false,
		);

		/**
		 * Filters the arguments of the "ansprechpartner" post type.
		 *
		 * @param array $args Arguments for register_post_type().
		 */
		register_post_type( self::POST_TYPE, apply_filters( 'tapfolio_post_type_args', $args ) );

		$tax_labels = array(
			'name'                       => _x( 'Departments', 'taxonomy general name', 'tapfolio' ),
			'singular_name'              => _x( 'Department', 'taxonomy singular name', 'tapfolio' ),
			'menu_name'                  => __( 'Departments', 'tapfolio' ),
			'all_items'                  => __( 'All Departments', 'tapfolio' ),
			'new_item_name'              => __( 'New Department Name', 'tapfolio' ),
			'add_new_item'               => __( 'Add New Department', 'tapfolio' ),
			'edit_item'                  => __( 'Edit Department', 'tapfolio' ),
			'update_item'                => __( 'Update Department', 'tapfolio' ),
			'view_item'                  => __( 'View Department', 'tapfolio' ),
			'separate_items_with_commas' => __( 'Separate departments with commas', 'tapfolio' ),
			'add_or_remove_items'        => __( 'Add or remove departments', 'tapfolio' ),
			'choose_from_most_used'      => __( 'Choose from the most used departments', 'tapfolio' ),
			'popular_items'              => __( 'Popular Departments', 'tapfolio' ),
			'search_items'               => __( 'Search Departments', 'tapfolio' ),
			'not_found'                  => __( 'No departments found.', 'tapfolio' ),
			'no_terms'                   => __( 'No departments', 'tapfolio' ),
			'items_list'                 => __( 'Departments list', 'tapfolio' ),
			'items_list_navigation'      => __( 'Departments list navigation', 'tapfolio' ),
			'back_to_items'              => __( '&larr; Go to Departments', 'tapfolio' ),
		);

		$tax_args = array(
			'labels'             => $tax_labels,
			'hierarchical'       => false,
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_admin_column'  => true,
			'show_in_nav_menus'  => false,
			'show_tagcloud'      => false,
			'show_in_rest'       => false,
			'rewrite'            => false,
			'query_var'          => false,
		);

		/**
		 * Filters the arguments of the "abteilung" taxonomy.
		 *
		 * @param array $tax_args Arguments for register_taxonomy().
		 */
		register_taxonomy( self::TAXONOMY, array( self::POST_TYPE ), apply_filters( 'tapfolio_taxonomy_args', $tax_args ) );
	}

	/**
	 * Return 404 for lists of contact persons when the overview page is off.
	 *
	 * Without an archive, WordPress still answers /?post_type=ansprechpartner (also as feed or
	 * search) with a list of all entries. Requests for a single contact person are not affected.
	 *
	 * @param WP $wp Current request.
	 * @return void
	 */
	public static function block_listing( $wp ) {
		// The list table in the admin (edit.php) runs through the same action.
		if ( is_admin() ) {
			return;
		}

		$vars = $wp->query_vars;

		if ( empty( $vars['post_type'] ) || ! in_array( self::POST_TYPE, (array) $vars['post_type'], true ) ) {
			return;
		}

		$post_type = get_post_type_object( self::POST_TYPE );
		if ( ! $post_type || $post_type->has_archive ) {
			return;
		}

		$is_single = ! empty( $vars['name'] ) || ! empty( $vars[ self::POST_TYPE ] ) || ( isset( $vars['p'] ) && absint( $vars['p'] ) );
		if ( ! $is_single ) {
			$wp->query_vars = array( 'error' => '404' );
		}
	}

	/**
	 * Flush rewrite rules once after the URL settings changed.
	 *
	 * @return void
	 */
	public static function maybe_flush() {
		if ( get_option( Tapfolio_Options::FLUSH_FLAG ) ) {
			delete_option( Tapfolio_Options::FLUSH_FLAG );
			flush_rewrite_rules( false );
		}
	}
}
