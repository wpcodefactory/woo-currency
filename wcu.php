<?php
/**
 * Plugin Name: Currency Switcher for WooCommerce by WBW
 * Description: Currency Switcher for WooCommerce by WBW allows the customers switch products prices to any currencies. Get rates converted in the real time with dynamic currency switcher.
 * Version: 2.4.3-dev
 * Author: woobewoo
 * Author URI: https://woobewoo.com
 * WC tested up to: 11.3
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
 */
importClassWcu( 'WooBeWoo_CS_Db' );
importClassWcu( 'WooBeWoo_CS_Installer' );
importClassWcu( 'WooBeWoo_CS_Base_Object' );
importClassWcu( 'WooBeWoo_CS_Module' );
importClassWcu( 'WooBeWoo_CS_Model' );
importClassWcu( 'WooBeWoo_CS_View' );
importClassWcu( 'WooBeWoo_CS_Controller' );
importClassWcu( 'WooBeWoo_CS_Helper' );
importClassWcu( 'WooBeWoo_CS_Dispatcher' );
importClassWcu( 'WooBeWoo_CS_Field' );
importClassWcu( 'WooBeWoo_CS_Table' );
importClassWcu( 'WooBeWoo_CS_Frame' );

/**
 * Deprecated.
 *
 * @deprecated since version 1.0.1.
 */
importClassWcu( 'WooBeWoo_CS_Lang' );
importClassWcu( 'WooBeWoo_CS_Req' );
importClassWcu( 'WooBeWoo_CS_Uri' );
importClassWcu( 'WooBeWoo_CS_Html' );
importClassWcu( 'WooBeWoo_CS_Response' );
importClassWcu( 'WooBeWoo_CS_Field_Adapter' );
importClassWcu( 'WooBeWoo_CS_Validator' );
importClassWcu( 'WooBeWoo_CS_Errors' );
importClassWcu( 'WooBeWoo_CS_Utils' );
importClassWcu( 'WooBeWoo_CS_Mod_Installer' );
importClassWcu( 'WooBeWoo_CS_Installer_Db_Updater' );
importClassWcu( 'WooBeWoo_CS_Date' );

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
