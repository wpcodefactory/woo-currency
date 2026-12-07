<?php
/**
 * WBW Currency Switcher for WooCommerce - Config
 *
 * @version 2.4.3
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

global $wpdb;

/**
 * Define WOOBEWOO_CS_WPLANG based on WPLANG.
 *
 * @version 2.4.0
 */
if ( ! defined( 'WPLANG' ) || '' === (string) WPLANG ) {
	define( 'WOOBEWOO_CS_WPLANG', 'en_GB' );
} else {
	define( 'WOOBEWOO_CS_WPLANG', WPLANG );
}

if ( ! defined( 'WOOBEWOO_CS_DS' ) ) {
	define( 'WOOBEWOO_CS_DS', DIRECTORY_SEPARATOR );
}

/**
 * Define plugin directories and paths.
 *
 * @version 2.4.3
 */
define( 'WOOBEWOO_CS_DIR', plugin_dir_path( __FILE__ ) );
define( 'WOOBEWOO_CS_PLUG_NAME', basename( WOOBEWOO_CS_DIR ) );
define( 'WOOBEWOO_CS_TPL_DIR', WOOBEWOO_CS_DIR . 'tpl' . WOOBEWOO_CS_DS );
define( 'WOOBEWOO_CS_CLASSES_DIR', WOOBEWOO_CS_DIR . 'classes' . WOOBEWOO_CS_DS );
define( 'WOOBEWOO_CS_TABLES_DIR', WOOBEWOO_CS_CLASSES_DIR . 'tables' . WOOBEWOO_CS_DS );
define( 'WOOBEWOO_CS_HELPERS_DIR', WOOBEWOO_CS_CLASSES_DIR . 'helpers' . WOOBEWOO_CS_DS );
define( 'WOOBEWOO_CS_LANG_DIR', WOOBEWOO_CS_DIR . 'languages' . WOOBEWOO_CS_DS );
define( 'WOOBEWOO_CS_IMG_DIR', WOOBEWOO_CS_DIR . 'img' . WOOBEWOO_CS_DS );
define( 'WOOBEWOO_CS_TEMPLATES_DIR', WOOBEWOO_CS_DIR . 'templates' . WOOBEWOO_CS_DS );
define( 'WOOBEWOO_CS_MODULES_DIR', WOOBEWOO_CS_DIR . 'modules' . WOOBEWOO_CS_DS );
define( 'WOOBEWOO_CS_FILES_DIR', WOOBEWOO_CS_DIR . 'files' . WOOBEWOO_CS_DS );
define( 'WOOBEWOO_CS_ADMIN_DIR', ABSPATH . 'wp-admin' . WOOBEWOO_CS_DS );

define( 'WOOBEWOO_CS_PLUGINS_URL', plugins_url() );
define( 'WOOBEWOO_CS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WOOBEWOO_CS_SITE_URL', get_bloginfo( 'wpurl' ) . '/' );
define( 'WOOBEWOO_CS_JS_PATH', WOOBEWOO_CS_PLUGIN_URL . 'js/' );
define( 'WOOBEWOO_CS_CSS_PATH', WOOBEWOO_CS_PLUGIN_URL . 'css/' );
define( 'WOOBEWOO_CS_IMG_PATH', WOOBEWOO_CS_PLUGIN_URL . 'img/' );
define( 'WOOBEWOO_CS_MODULES_PATH', WOOBEWOO_CS_PLUGIN_URL . 'modules/' );
define( 'WOOBEWOO_CS_TEMPLATES_PATH', WOOBEWOO_CS_PLUGIN_URL . 'templates/' );
define( 'WOOBEWOO_CS_JS_DIR', WOOBEWOO_CS_DIR . 'js/' );

define( 'WOOBEWOO_CS_URL', WOOBEWOO_CS_SITE_URL );

define( 'WOOBEWOO_CS_LOADER_IMG', WOOBEWOO_CS_IMG_PATH . 'loading.gif' );
define( 'WOOBEWOO_CS_TIME_FORMAT', 'H:i:s' );
define( 'WOOBEWOO_CS_DATE_DL', '/' );
define( 'WOOBEWOO_CS_DATE_FORMAT', 'm/d/Y' );
define( 'WOOBEWOO_CS_DATE_FORMAT_HIS', 'm/d/Y (' . WOOBEWOO_CS_TIME_FORMAT . ')' );
define( 'WOOBEWOO_CS_DATE_FORMAT_JS', 'mm/dd/yy' );
define( 'WOOBEWOO_CS_DATE_FORMAT_CONVERT', '%m/%d/%Y' );
define( 'WOOBEWOO_CS_WPDB_PREF', $wpdb->prefix );
define( 'WOOBEWOO_CS_DB_PREF', 'wcu_' );
define( 'WOOBEWOO_CS_MAIN_FILE', 'wcu.php' );

define( 'WOOBEWOO_CS_DEFAULT', 'default' );
define( 'WOOBEWOO_CS_CURRENT', 'current' );

define( 'WOOBEWOO_CS_EOL', "\n" );

define( 'WOOBEWOO_CS_PLUGIN_INSTALLED', true );
define( 'WOOBEWOO_CS_VERSION', '2.4.3-dev-20261207-0740' );
define( 'WOOBEWOO_CS_DEV_VER', 1 );
define( 'WOOBEWOO_CS_USER', 'user' );

define( 'WOOBEWOO_CS_CLASS_PREFIX', 'wcuc' );
define( 'WOOBEWOO_CS_FREE_VERSION', false );
define( 'WOOBEWOO_CS_TEST_MODE', true );

define( 'WOOBEWOO_CS_SUCCESS', 'Success' );
define( 'WOOBEWOO_CS_FAILED', 'Failed' );
define( 'WOOBEWOO_CS_ERRORS', 'wcuErrors' );

define( 'WOOBEWOO_CS_ADMIN', 'admin' );
define( 'WOOBEWOO_CS_LOGGED', 'logged' );
define( 'WOOBEWOO_CS_GUEST', 'guest' );

define( 'WOOBEWOO_CS_ALL', 'all' );

define( 'WOOBEWOO_CS_METHODS', 'methods' );
define( 'WOOBEWOO_CS_USERLEVELS', 'userlevels' );

/**
 * Framework instance code.
 */
define( 'WOOBEWOO_CS_CODE', 'wcu' );

define( 'WOOBEWOO_CS_LANG_CODE', 'woo-currency' );

/**
 * Plugin name.
 */
define( 'WOOBEWOO_CS_WP_PLUGIN_NAME', 'WooCurrency' );

/**
 * Allow minification.
 */
define( 'WOOBEWOO_CS_MINIFY_ASSETS', false );

/**
 * Custom defined for plugin.
 */
define( 'WOOBEWOO_CS_COMMON', 'common' );
define( 'WOOBEWOO_CS_FB_LIKE', 'fb_like' );
define( 'WOOBEWOO_CS_VIDEO', 'video' );
define( 'WOOBEWOO_CS_HOME_PAGE_ID', 0 );

define( 'WOOBEWOO_CS_SHORTCODE_FRONTEND_SWITCHER', 'woo-currency-frontend-switcher' );
define( 'WOOBEWOO_CS_SHORTCODE_FRONTEND_SWITCHER_EXTENDED', 'woo-currency-frontend-switcher-extended' );
define( 'WOOBEWOO_CS_SHORTCODE_SWITCHER', 'woo-currency-switcher' );
define( 'WOOBEWOO_CS_SHORTCODE_CONVERTER', 'woo-currency-converter' );
define( 'WOOBEWOO_CS_SHORTCODE_RATES', 'woo-currency-rates' );

define( 'WOOBEWOO_CS_DEFAULT_CURRENCY', 'USD' );
