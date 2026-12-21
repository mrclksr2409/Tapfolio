<?php
/**
 * Plugin bootstrap.
 *
 * @package Tapfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main plugin class.
 */
final class Tapfolio {

	/**
	 * Singleton instance.
	 *
	 * @var Tapfolio|null
	 */
	private static $instance = null;

	/**
	 * Get the instance.
	 *
	 * @return Tapfolio
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Wire up all components.
	 */
	private function __construct() {
		add_action( 'init', array( $this, 'load_textdomain' ), 1 );

		Tapfolio_Post_Type::init();
		Tapfolio_Fields::init();
		Tapfolio_Departments::init();
		Tapfolio_SEO::init();
		Tapfolio_VCard::init();
		Tapfolio_Shortcode::init();
		Tapfolio_WPBakery::init();
		Tapfolio_Installer::init();

		if ( is_admin() ) {
			new Tapfolio_Admin();
		}
	}

	/**
	 * Load translations.
	 *
	 * @return void
	 */
	public function load_textdomain() {
		load_plugin_textdomain( 'tapfolio', false, dirname( plugin_basename( TAPFOLIO_FILE ) ) . '/languages' );
	}
}
