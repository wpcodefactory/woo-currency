<?php
/**
 * WBW Currency Switcher for WooCommerce - currency_switcherControllerWcu Class
 *
 * @version 2.4.3
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class currency_switcherControllerWcu extends controllerWcu { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound

	/**
	 * drawCurrencySwitcherAjax.
	 *
	 * @version 2.4.3
	 */
	public function drawCurrencySwitcherAjax() {
		check_ajax_referer( 'woobewoo_cs_ajax_nonce', '_wpnonce' );

		$res  = new responseWcu();
		if ( ! current_user_can( frameWcu::_()->getModule( 'adminmenu' )->getMainCap() ) ) {
			$res->pushError( esc_html__( 'You are not allowed to perform this action.', 'woo-currency' ) );
			return $res->ajaxExec();
		}

		$data = escHtmlRecursively( reqWcu::get( 'post' ) );

		if ( isset( $data ) && $data ) {
			$moduleResponse = frameWcu::_()->getModule( 'currency' )->drawModuleAjax( 'currency_switcher', $data );
			$res->setHtml( $moduleResponse['html'] );
			$res->addData( 'assets', $moduleResponse['assets'] );
		} else {
			$res->pushError( $this->getModule( 'currency' )->getErrors() );
		}

		$res->ajaxExec();
	}

	public function getPermissions() {
		return array(
			WCU_USERLEVELS => array(
				WCU_ADMIN => array('drawCurrencySwitcherAjax')
			),
		);
	}
}
