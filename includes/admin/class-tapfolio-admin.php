<?php
/**
 * Admin: settings page, list columns, notices and assets.
 *
 * @package Tapfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin screens.
 */
class Tapfolio_Admin {

	const SLUG       = 'tapfolio-settings';
	const CAPABILITY = 'manage_options';

	/**
	 * Hook up.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_init', array( $this, 'register_setting' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_notices', array( $this, 'acf_notice' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( TAPFOLIO_FILE ), array( $this, 'action_links' ) );

		$post_type = Tapfolio_Post_Type::POST_TYPE;
		add_filter( 'manage_' . $post_type . '_posts_columns', array( $this, 'columns' ) );
		add_action( 'manage_' . $post_type . '_posts_custom_column', array( $this, 'column_content' ), 10, 2 );
		add_filter( 'post_row_actions', array( $this, 'row_actions' ), 10, 2 );

		wpb_admin_ui_register( array( 'pages' => array( self::SLUG ) ) );
	}

	/**
	 * Settings page URL.
	 *
	 * @param array $args Extra query arguments.
	 * @return string
	 */
	public static function url( array $args = array() ) {
		return add_query_arg(
			array_merge(
				array(
					'post_type' => Tapfolio_Post_Type::POST_TYPE,
					'page'      => self::SLUG,
				),
				$args
			),
			admin_url( 'edit.php' )
		);
	}

	/**
	 * Add the settings page below the post type menu.
	 *
	 * @return void
	 */
	public function register_menu() {
		add_submenu_page(
			'edit.php?post_type=' . Tapfolio_Post_Type::POST_TYPE,
			__( 'Tapfolio Settings', 'tapfolio' ),
			__( 'Settings', 'tapfolio' ),
			self::CAPABILITY,
			self::SLUG,
			array( $this, 'render_settings' )
		);
	}

	/**
	 * Register the option (Settings API).
	 *
	 * @return void
	 */
	public function register_setting() {
		register_setting(
			'tapfolio',
			Tapfolio_Options::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( 'Tapfolio_Options', 'sanitize' ),
				'default'           => Tapfolio_Options::defaults(),
				'show_in_rest'      => false,
			)
		);
	}

	/**
	 * Settings link in the plugin list.
	 *
	 * @param array $links Action links.
	 * @return array
	 */
	public function action_links( $links ) {
		array_unshift( $links, '<a href="' . esc_url( self::url() ) . '">' . esc_html__( 'Settings', 'tapfolio' ) . '</a>' );
		return $links;
	}

	/**
	 * Styles for the meta box and term fields.
	 *
	 * @return void
	 */
	public function enqueue_assets() {
		$screen = get_current_screen();
		if ( ! $screen || ( Tapfolio_Post_Type::POST_TYPE !== $screen->post_type && Tapfolio_Post_Type::TAXONOMY !== $screen->taxonomy ) ) {
			return;
		}
		wp_enqueue_style( 'tapfolio-admin', TAPFOLIO_URL . 'assets/css/admin.css', array(), TAPFOLIO_VERSION );
		wp_enqueue_script( 'tapfolio-admin', TAPFOLIO_URL . 'assets/js/admin.js', array(), TAPFOLIO_VERSION, true );
	}

	/**
	 * Warn when an ACF field group still targets the post type (two sets of fields would be saved).
	 *
	 * @return void
	 */
	public function acf_notice() {
		if ( ! function_exists( 'acf_get_field_groups' ) || ! current_user_can( self::CAPABILITY ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( ! $screen || Tapfolio_Post_Type::POST_TYPE !== $screen->post_type ) {
			return;
		}
		$groups = acf_get_field_groups( array( 'post_type' => Tapfolio_Post_Type::POST_TYPE ) );
		if ( empty( $groups ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p>' . esc_html(
			sprintf(
				/* translators: %s: comma-separated ACF field group titles. */
				__( 'Tapfolio now manages the contact details itself. Please deactivate the ACF field group(s) %s for contact persons; the existing data is kept and read by Tapfolio.', 'tapfolio' ),
				implode( ', ', wp_list_pluck( $groups, 'title' ) )
			)
		) . '</p></div>';
	}

	/**
	 * Columns of the contact person list.
	 *
	 * @param array $columns Columns.
	 * @return array
	 */
	public function columns( $columns ) {
		$new = array();
		foreach ( $columns as $key => $label ) {
			if ( 'title' === $key ) {
				$new['tapfolio_portrait'] = '<span class="screen-reader-text">' . esc_html__( 'Portrait', 'tapfolio' ) . '</span>';
			}
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['tapfolio_email']     = __( 'Email', 'tapfolio' );
				$new['tapfolio_phone']     = __( 'Phone', 'tapfolio' );
				$new['tapfolio_shortcode'] = __( 'Shortcode', 'tapfolio' );
			}
		}
		return $new;
	}

	/**
	 * Column content.
	 *
	 * @param string $column  Column name.
	 * @param int    $post_id Post ID.
	 * @return void
	 */
	public function column_content( $column, $post_id ) {
		switch ( $column ) {
			case 'tapfolio_portrait':
				echo get_the_post_thumbnail( $post_id, array( 48, 48 ), array( 'class' => 'tapfolio-portrait' ) );
				break;
			case 'tapfolio_email':
				$email = (string) get_post_meta( $post_id, 'e-mail_e-mail', true );
				echo '' === $email ? '—' : '<a href="' . esc_url( 'mailto:' . $email ) . '">' . esc_html( $email ) . '</a>';
				break;
			case 'tapfolio_phone':
				$phone = (string) get_post_meta( $post_id, 'telefon_rufnummer', true );
				echo '' === $phone ? '—' : esc_html( $phone );
				break;
			case 'tapfolio_shortcode':
				echo '<code class="tapfolio-copy" title="' . esc_attr__( 'Click to copy', 'tapfolio' ) . '">' . esc_html( Tapfolio_Shortcode::example( $post_id ) ) . '</code>';
				break;
		}
	}

	/**
	 * "Download vCard" row action.
	 *
	 * @param array   $actions Row actions.
	 * @param WP_Post $post    Post.
	 * @return array
	 */
	public function row_actions( $actions, $post ) {
		if ( Tapfolio_Post_Type::POST_TYPE !== $post->post_type || 'publish' !== $post->post_status ) {
			return $actions;
		}
		$url = Tapfolio_VCard::url( $post->ID );
		if ( '' !== $url ) {
			$actions['tapfolio_vcard'] = '<a href="' . esc_url( $url ) . '" download>' . esc_html__( 'Download vCard', 'tapfolio' ) . '</a>';
		}
		return $actions;
	}

	/**
	 * Settings tabs.
	 *
	 * @return array<string,string>
	 */
	public static function tabs() {
		return array(
			'general' => __( 'URL', 'tapfolio' ),
			'seo'     => __( 'Search Engines', 'tapfolio' ),
			'vcard'   => __( 'vCard', 'tapfolio' ),
			'misc'    => __( 'Updates', 'tapfolio' ),
			'help'    => __( 'Shortcode', 'tapfolio' ),
		);
	}

	/**
	 * Render the settings page.
	 *
	 * @return void
	 */
	public function render_settings() {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- navigation only.
		$tab  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general';
		$tabs = self::tabs();
		if ( ! isset( $tabs[ $tab ] ) ) {
			$tab = 'general';
		}

		$settings = Tapfolio_Options::get();

		echo '<div class="wrap tapfolio-wrap">';
		WPB_Admin_UI::header(
			array(
				'title'    => __( 'Tapfolio', 'tapfolio' ),
				'subtitle' => __( 'Contact persons, departments and their pages', 'tapfolio' ),
				'icon'     => 'dashicons-admin-users',
				'version'  => TAPFOLIO_VERSION,
				'actions'  => array(
					array(
						'label' => __( 'Contact persons', 'tapfolio' ),
						'url'   => admin_url( 'edit.php?post_type=' . Tapfolio_Post_Type::POST_TYPE ),
					),
					array(
						'label' => __( 'Departments', 'tapfolio' ),
						'url'   => admin_url( 'edit-tags.php?taxonomy=' . Tapfolio_Post_Type::TAXONOMY . '&post_type=' . Tapfolio_Post_Type::POST_TYPE ),
					),
				),
			)
		);
		settings_errors();
		WPB_Admin_UI::tabs(
			$tabs,
			$tab,
			array(
				'base_url'  => self::url(),
				'query_arg' => 'tab',
			)
		);

		if ( 'help' === $tab ) {
			include TAPFOLIO_DIR . 'includes/admin/views/settings-help.php';
		} else {
			echo '<form method="post" action="options.php">';
			settings_fields( 'tapfolio' );
			echo '<input type="hidden" name="' . esc_attr( Tapfolio_Options::OPTION ) . '[_tab]" value="' . esc_attr( $tab ) . '" />';
			include TAPFOLIO_DIR . 'includes/admin/views/settings-' . $tab . '.php';
			submit_button();
			echo '</form>';
		}

		echo '</div>';
	}

	/**
	 * Name attribute of a setting field.
	 *
	 * @param string $key Setting key.
	 * @return string
	 */
	public static function field_name( $key ) {
		return Tapfolio_Options::OPTION . '[' . $key . ']';
	}
}
