<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Response Class
 *
 * @version 2.4.3
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Response {
	public $code = 0;
	public $error = false;
	public $errors = array();
	public $messages = array();
	public $html = '';
	public $data = array();
	/**
	 * Marker to set data not in internal $data var, but set it as object parameters
	 */
	private $_ignoreShellData = false;

	/**
	 * getReqType.
	 *
	 * @version 2.4.3
	 */
	public function getReqType() {
		return WooBeWoo_CS_Req::getVar( 'reqType' );
	}

	public function isAjax() {
		return $this->getReqType() == 'ajax';
	}

	/**
	 * ajaxExec.
	 *
	 * @version 2.4.0
	 */
	public function ajaxExec( $forceAjax = false ) {
		$isAjax = $this->isAjax();
		if ( count( $this->errors ) > 0 ) {
			$this->error = true;
		}
		if ( $isAjax || $forceAjax ) {
			wp_send_json( $this, 200, JSON_UNESCAPED_UNICODE );
		}

		return $this;
	}

	/**
	 * mainRedirect.
	 *
	 * @version 2.4.3
	 */
	public function mainRedirect( $redirectUrl = '' ) {
		$redirectUrl  = empty( $redirectUrl ) ? WOOBEWOO_CS_SITE_URL : $redirectUrl;
		$redirectData = array();
		if ( ! empty( $this->errors ) ) {
			$redirectData['wcuErrors'] = $this->errors;
		}
		if ( ! empty( $this->messages ) ) {
			$redirectData['wcuMsgs'] = $this->messages;
		}

		return woobewoo_cs_redirect( $redirectUrl . ( strpos( $redirectUrl, '?' ) ? '&' : '?' ) . http_build_query( $redirectData ) );
	}

	public function error() {
		return $this->error;
	}

	public function addError( $error, $key = '' ) {
		if ( empty( $error ) ) {
			return;
		}
		$this->error = true;
		if ( is_array( $error ) ) {
			$this->errors = array_merge( $this->errors, $error );
		} else {
			if ( empty( $key ) ) {
				$this->errors[] = $error;
			} else {
				$this->errors[ $key ] = $error;
			}
		}
	}

	/**
	 * Alias for WooBeWoo_CS_Response::addError, @see addError method
	 *
	 * @version 2.4.3
	 */
	public function pushError( $error, $key = '' ) {
		return $this->addError( $error, $key );
	}

	public function addMessage( $msg ) {
		if ( empty( $msg ) ) {
			return;
		}
		if ( is_array( $msg ) ) {
			$this->messages = array_merge( $this->messages, $msg );
		} else {
			$this->messages[] = $msg;
		}
	}

	public function getMessages() {
		return $this->messages;
	}

	public function setHtml( $html ) {
		$this->html = $html;
	}

	public function addData( $data, $value = null ) {
		if ( empty( $data ) ) {
			return;
		}
		if ( $this->_ignoreShellData ) {
			if ( ! is_array( $data ) ) {
				$data = array( $data => $value );
			}
			foreach ( $data as $key => $val ) {
				$this->{$key} = $val;
			}
		} else {
			if ( is_array( $data ) ) {
				$this->data = array_merge( $this->data, $data );
			} else {
				$this->data[ $data ] = $value;
			}
		}
	}

	public function getErrors() {
		return $this->errors;
	}

	public function ignoreShellData() {
		$this->_ignoreShellData = true;
	}
}

