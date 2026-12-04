<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Admin_Nav_View Class
 *
 * @version 2.4.3
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Admin_Nav_View extends WooBeWoo_CS_View { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound

	/**
	 * breadcrumbsList.
	 *
	 * @version 2.2.0
	 * @since   2.2.0
	 */
	public $breadcrumbsList;

	/**
	 * getBreadcrumbs.
	 *
	 * @version 2.4.3
	 */
	public function getBreadcrumbs() {
		$this->assign('breadcrumbsList', WooBeWoo_CS_Dispatcher::applyFilters('mainBreadcrumbs', $this->getModule()->getBreadcrumbsList()));
		return parent::getContent('adminNavBreadcrumbs');
	}

}
