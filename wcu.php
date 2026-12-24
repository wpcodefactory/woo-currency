<?php
/**
 * Plugin Name: Currency Switcher for WooCommerce by WBW
 * Description: Currency Switcher for WooCommerce by WBW allows the customers switch products prices to any currencies. Get rates converted in the real time with dynamic currency switcher.
 * Version: 2.5.1-dev
 * Author: woobewoo
 * Author URI: https://woobewoo.com
 * Requires at least: 6.1
 * Requires PHP: 7.4
 * WC tested up to: 11.4
 * Requires Plugins: woocommerce
 * Text Domain: woo-currency
 * Domain Path: /languages
 * License: GNU General Public License v3.0
 * License URI: http://www.gnu.org/licenses/gpl-3.0.html
 *
 * @package WooBeWoo\WC_Currency_Switcher
 */

defined( 'ABSPATH' ) || exit;

/**
 * Base config constants and functions.
 *
 * @version 2.4.0
 */
require_once __DIR__ . DIRECTORY_SEPARATOR . 'config.php';
require_once __DIR__ . DIRECTORY_SEPARATOR . 'functions.php';

/**
 * HPOS.
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);

/**
 * Connect all required core classes.
 *
 * @version 2.5.0
 */
woobewoo_cs_import_class( 'WooBeWoo_CS_Db' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Installer' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Base_Object' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Module' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Model' );
woobewoo_cs_import_class( 'WooBeWoo_CS_View' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Controller' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Helper' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Dispatcher' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Field' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Table' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Frame' );

/**
 * Deprecated.
 *
 * @version 2.5.0
 *
 * @deprecated since version 1.0.1.
 */
woobewoo_cs_import_class( 'WooBeWoo_CS_Lang' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Req' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Uri' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Html' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Response' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Field_Adapter' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Validator' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Errors' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Utils' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Mod_Installer' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Installer_Db_Updater' );
woobewoo_cs_import_class( 'WooBeWoo_CS_Date' );

/**
 * Register activation/deactivation/uninstall hooks.
 *
 * @version 2.4.1
 */
register_activation_hook( __FILE__, array( 'WooBeWoo_CS_Utils', 'activatePlugin' ) );
register_uninstall_hook( __FILE__, array( 'WooBeWoo_CS_Utils', 'deletePlugin' ) );
register_deactivation_hook( __FILE__, array( 'WooBeWoo_CS_Utils', 'deactivatePlugin' ) );

/**
 * Check plugin version - maybe we need to update database, and check global errors in request.
 */
WooBeWoo_CS_Installer::update();
WooBeWoo_CS_Errors::init();

/**
 * Start application after all plugins are loaded.
 *
 * @version 2.4.1
 */
add_action(
	'plugins_loaded',
	function () {
		WooBeWoo_CS_Frame::_()->parseRoute();
		WooBeWoo_CS_Frame::_()->init();
	}
);
