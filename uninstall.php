<?php
/**
 * Uninstall Tapfolio: remove the plugin settings.
 *
 * Contact persons, departments and their data are kept on purpose: they are content,
 * and the data was created before this plugin existed (former ACF fields).
 *
 * @package Tapfolio
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'tapfolio_settings' );
delete_option( 'tapfolio_flush_rewrite' );
delete_option( 'tapfolio_db_version' );
delete_site_option( 'external_updates-tapfolio' );
