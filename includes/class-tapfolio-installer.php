<?php
/**
 * Activation, deactivation and upgrades.
 *
 * @package Tapfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lifecycle handling.
 */
class Tapfolio_Installer {

	const VERSION_OPTION = 'tapfolio_db_version';

	/**
	 * Hook up.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'maybe_upgrade' ), 20 );
	}

	/**
	 * Activation: register the post type and rebuild the rewrite rules.
	 *
	 * @return void
	 */
	public static function activate() {
		Tapfolio_Post_Type::register();
		flush_rewrite_rules( false );
		update_option( self::VERSION_OPTION, TAPFOLIO_DB_VERSION, false );
	}

	/**
	 * Deactivation: remove the post type's rewrite rules.
	 *
	 * @return void
	 */
	public static function deactivate() {
		unregister_post_type( Tapfolio_Post_Type::POST_TYPE );
		flush_rewrite_rules( false );
	}

	/**
	 * Run upgrade routines after an update.
	 *
	 * @return void
	 */
	public static function maybe_upgrade() {
		$installed = (string) get_option( self::VERSION_OPTION, '' );
		if ( TAPFOLIO_DB_VERSION === $installed ) {
			return;
		}

		// Rewrite rules may have changed between versions.
		update_option( Tapfolio_Options::FLUSH_FLAG, 1, true );
		update_option( self::VERSION_OPTION, TAPFOLIO_DB_VERSION, false );
	}
}
