<?php
/**
 * Plugin Name:       Tapfolio
 * Plugin URI:        https://github.com/mrclksr2409/Tapfolio
 * Description:       Contact persons (Ansprechpartner) with departments, a shortcode and a WPBakery element. Configurable URL and search engine indexing.
 * Version:           1.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Marcel Kaiser
 * Author URI:        https://github.com/mrclksr2409
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       tapfolio
 * Domain Path:       /languages
 *
 * @package Tapfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TAPFOLIO_VERSION', '1.1.0' );
define( 'TAPFOLIO_DB_VERSION', '1' );
define( 'TAPFOLIO_FILE', __FILE__ );
define( 'TAPFOLIO_DIR', plugin_dir_path( __FILE__ ) );
define( 'TAPFOLIO_URL', plugin_dir_url( __FILE__ ) );

/**
 * WP-Backend UI — shared admin design system.
 * The loader resolves version conflicts itself if another plugin bundles it too.
 */
require_once TAPFOLIO_DIR . 'libraries/wp-backend-ui/wp-backend-ui.php';

require_once TAPFOLIO_DIR . 'includes/class-tapfolio-options.php';
require_once TAPFOLIO_DIR . 'includes/class-tapfolio-post-type.php';
require_once TAPFOLIO_DIR . 'includes/class-tapfolio-fields.php';
require_once TAPFOLIO_DIR . 'includes/class-tapfolio-departments.php';
require_once TAPFOLIO_DIR . 'includes/class-tapfolio-seo.php';
require_once TAPFOLIO_DIR . 'includes/class-tapfolio-vcard.php';
require_once TAPFOLIO_DIR . 'includes/class-tapfolio-shortcode.php';
require_once TAPFOLIO_DIR . 'includes/class-tapfolio-wpbakery.php';
require_once TAPFOLIO_DIR . 'includes/class-tapfolio-installer.php';
require_once TAPFOLIO_DIR . 'includes/admin/class-tapfolio-admin.php';
require_once TAPFOLIO_DIR . 'includes/class-tapfolio.php';

/**
 * Plugin Update Checker — pulls updates from GitHub.
 * Stable channel: GitHub Releases of the `main` branch. Beta channel: head of the `beta` branch.
 */
require_once TAPFOLIO_DIR . 'plugin-update-checker/plugin-update-checker.php';

$tapfolio_update_checker = YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(
	'https://github.com/mrclksr2409/Tapfolio/',
	__FILE__,
	'tapfolio'
);
$tapfolio_update_checker->setBranch( 'beta' === Tapfolio_Options::get( 'update_channel' ) ? 'beta' : 'main' );
$tapfolio_update_checker->getVcsApi()->enableReleaseAssets( '/\.zip($|[?&#])/i' );

register_activation_hook( __FILE__, array( 'Tapfolio_Installer', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'Tapfolio_Installer', 'deactivate' ) );

Tapfolio::instance();
