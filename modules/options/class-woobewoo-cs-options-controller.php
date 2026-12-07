<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Options_Controller Class
 *
 * @version 2.5.0
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Options_Controller extends WooBeWoo_CS_Controller {

	/**
	 * saveGroup.
	 *
	 * @version 2.5.0
	 */
	public function saveGroup() {
		check_ajax_referer( 'woobewoo_cs_ajax_nonce', '_wpnonce' );

		$res  = new WooBeWoo_CS_Response();
		if ( ! current_user_can( WooBeWoo_CS_Frame::_()->getModule( 'adminmenu' )->getMainCap() ) ) {
			$res->pushError( esc_html__( 'You are not allowed to perform this action.', 'woo-currency' ) );
			return $res->ajaxExec();
		}

		if($this->getModel()->saveGroup(WooBeWoo_CS_Req::get('post'))) {
			$res->addMessage(__('Done', 'woo-currency'));
		} else
			$res->pushError ($this->getModel('options')->getErrors());
		return $res->ajaxExec();
	}

	/**
	 * getPermissions.
	 *
	 * @version 2.5.0
	 */
	public function getPermissions() {
		return array(
			WOOBEWOO_CS_USERLEVELS => array(
				WOOBEWOO_CS_ADMIN => array('saveGroup')
			),
		);
	}
}

