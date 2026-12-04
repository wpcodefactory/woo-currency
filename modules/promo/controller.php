<?php
/**
 * WBW Currency Switcher for WooCommerce -  WooBeWoo_CS_Promo_Controller Class
 *
 * @version 2.4.3
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Promo_Controller extends WooBeWoo_CS_Controller { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound

	/**
	 * sendContact.
	 *
	 * @version 2.4.3
	 */
	public function sendContact() {
		check_ajax_referer( 'woobewoo_cs_ajax_nonce', '_wpnonce' );

		$res  = new WooBeWoo_CS_Response();
		if ( ! current_user_can( WooBeWoo_CS_Frame::_()->getModule( 'adminmenu' )->getMainCap() ) ) {
			$res->pushError( esc_html__( 'You are not allowed to perform this action.', 'woo-currency' ) );
			return $res->ajaxExec();
		}

		$time = time();
		$prevSendTime = (int) get_option(WOOBEWOO_CS_CODE. '_last__time_contact_send');
		if($prevSendTime && ($time - $prevSendTime) < 5 * 60) {	// Only one message per five minutes
			$res->pushError( __( 'Please don\'t send contact requests so often - wait for response for your previous requests.', 'woo-currency' ) );
			$res->ajaxExec();
		}
        $data = WooBeWoo_CS_Req::get('post');
        $fields = $this->getModule()->getContactFormFields();
		foreach($fields as $fName => $fData) {
			$validate = isset($fData['validate']) ? $fData['validate'] : false;
			$data[ $fName ] = isset($data[ $fName ]) ? trim($data[ $fName ]) : '';
			if($validate) {
				$error = '';
				foreach($validate as $v) {
					if(!empty($error))
						break;
					switch($v) {
						case 'notEmpty':
							if(empty($data[ $fName ])) {
								$error = $fData['html'] == 'selectbox' ?
									/* Translators: %s: Option. */
									__( 'Please select %s', 'woo-currency' ) :
									/* Translators: %s: Option. */
									__( 'Please enter %s', 'woo-currency' );
								$error = sprintf($error, $fData['label']);
							}
							break;
						case 'email':
							if(!is_email($data[ $fName ])) 
								$error = __('Please enter valid email address', 'woo-currency');
							break;
					}
					if(!empty($error)) {
						$res->pushError($error, $fName);
					}
				}
			}
		}
		if(!$res->error()) {
			$host = isset( $_SERVER['HTTP_HOST'] ) ?
				sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) :
				'';
			$msg = 'Message from: ' . get_bloginfo( 'name' ) . ', Host: ' . $host . '<br />';
			$msg .= 'Plugin: '. WOOBEWOO_CS_WP_PLUGIN_NAME. '<br />';
			foreach($fields as $fName => $fData) {
				if(in_array($fName, array('name', 'email', 'subject'))) continue;
				if($fName == 'category')
					$data[ $fName ] = $fData['options'][ $data[ $fName ] ];
                $msg .= '<b>'. $fData['label']. '</b>: '. nl2br($data[ $fName ]). '<br />';
            }
			if(WooBeWoo_CS_Frame::_()->getModule('mail')->send('support@woobewoo.zendesk.com', $data['subject'], $msg, $data['name'], $data['email'])) {
				update_option(WOOBEWOO_CS_CODE. '_last__time_contact_send', $time);
			} else {
				$res->pushError( WooBeWoo_CS_Frame::_()->getModule('mail')->getMailErrors() );
			}
			
		}
        $res->ajaxExec();
	}

	/**
	 * addNoticeAction.
	 *
	 * @version 2.4.3
	 */
	public function addNoticeAction() {
		check_ajax_referer( 'woobewoo_cs_ajax_nonce', '_wpnonce' );

		$res  = new WooBeWoo_CS_Response();
		if ( ! current_user_can( WooBeWoo_CS_Frame::_()->getModule( 'adminmenu' )->getMainCap() ) ) {
			$res->pushError( esc_html__( 'You are not allowed to perform this action.', 'woo-currency' ) );
			return $res->ajaxExec();
		}

		$code = WooBeWoo_CS_Req::getVar('code', 'post');
		$choice = WooBeWoo_CS_Req::getVar('choice', 'post');
		if(!empty($code) && !empty($choice)) {
			$optModel = WooBeWoo_CS_Frame::_()->getModule('options')->getModel();
			switch($choice) {
				case 'hide':
					$optModel->save('hide_'. $code, 1);
					break;
				case 'later':
					$optModel->save('later_'. $code, time());
					break;
				case 'done':
					$optModel->save('done_'. $code, 1);
					if($code == 'enb_promo_link_msg') {
						$optModel->save('add_love_link', 1);
					}
					break;
			}
		}
		$res->ajaxExec();
	}
	/**
	 * getPermissions.
	 *
	 * @version 2.4.3
	 * @see controller::getPermissions();
	 */
	public function getPermissions() {
		return array(
			WOOBEWOO_CS_USERLEVELS => array(
				WOOBEWOO_CS_ADMIN => array('sendContact', 'addNoticeAction')
			),
		);
	}
}