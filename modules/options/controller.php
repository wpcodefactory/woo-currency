<?php
/**
 * WBW Currency Switcher for WooCommerce - optionsControllerWcu Class
 *
 * @version 2.4.3
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class optionsControllerWcu extends controllerWcu {

	/**
	 * saveGroup.
	 *
	 * @version 2.4.3
	 */
	public function saveGroup() {
		check_ajax_referer( 'woobewoo_cs_ajax_nonce', '_wpnonce' );

		$res  = new responseWcu();
		if ( ! current_user_can( frameWcu::_()->getModule( 'adminmenu' )->getMainCap() ) ) {
			$res->pushError( esc_html__( 'You are not allowed to perform this action.', 'woo-currency' ) );
			return $res->ajaxExec();
		}

		if($this->getModel()->saveGroup(reqWcu::get('post'))) {
			$res->addMessage(__('Done', 'woo-currency'));
		} else
			$res->pushError ($this->getModel('options')->getErrors());
		return $res->ajaxExec();
	}
	public function getPermissions() {
		return array(
			WCU_USERLEVELS => array(
				WCU_ADMIN => array('saveGroup')
			),
		);
	}
}

