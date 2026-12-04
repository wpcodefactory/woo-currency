<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Currency_Switcher_Controller Class
 *
 * @version 2.4.3
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Currency_Switcher_Controller extends WooBeWoo_CS_Controller { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound

	/**
	 * drawCurrencySwitcherAjax.
	 *
	 * @version 2.4.3
	 */
	public function drawCurrencySwitcherAjax() {
		check_ajax_referer( 'woobewoo_cs_ajax_nonce', '_wpnonce' );

		$res  = new WooBeWoo_CS_Response();
		if ( ! current_user_can( WooBeWoo_CS_Frame::_()->getModule( 'adminmenu' )->getMainCap() ) ) {
			$res->pushError( esc_html__( 'You are not allowed to perform this action.', 'woo-currency' ) );
			return $res->ajaxExec();
		}

		$data = woobewoo_cs_esc_html_recursively( WooBeWoo_CS_Req::get( 'post' ) );

		if ( isset( $data ) && $data ) {
			$moduleResponse = WooBeWoo_CS_Frame::_()->getModule( 'currency' )->drawModuleAjax( 'currency_switcher', $data );
			$res->setHtml( $moduleResponse['html'] );
			$res->addData( 'assets', $moduleResponse['assets'] );
		} else {
			$res->pushError( $this->getModule( 'currency' )->getErrors() );
		}

		$res->ajaxExec();
	}

	/**
	 * getPermissions.
	 *
	 * @version 2.4.3
	 */
	public function getPermissions() {
		return array(
			WOOBEWOO_CS_USERLEVELS => array(
				WOOBEWOO_CS_ADMIN => array('drawCurrencySwitcherAjax')
			),
		);
	}
}
