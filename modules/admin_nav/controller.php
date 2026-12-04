<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Admin_Nav_Controller Class
 *
 * @version 2.4.3
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Admin_Nav_Controller extends WooBeWoo_CS_Controller { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound

	/**
	 * getPermissions.
	 *
	 * @version 2.4.3
	 */
	public function getPermissions() {
		return array(
			WOOBEWOO_CS_USERLEVELS => array(
				WOOBEWOO_CS_ADMIN => array()
			),
		);
	}
}