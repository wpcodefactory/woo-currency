<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Pages_View Class
 *
 * @version 2.4.3
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Pages_View extends WooBeWoo_CS_View { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound
    /**
     * displayDeactivatePage.
     *
     * @version 2.4.3
     */
    public function displayDeactivatePage() {
        $this->assign('GET', WooBeWoo_CS_Req::get('get'));
        $this->assign('POST', WooBeWoo_CS_Req::get('post'));
        $this->assign('REQUEST_METHOD', strtoupper(WooBeWoo_CS_Req::getVar('REQUEST_METHOD', 'server')));
        $this->assign('REQUEST_URI', basename(WooBeWoo_CS_Req::getVar('REQUEST_URI', 'server')));
        parent::display('deactivatePage');
    }
}

