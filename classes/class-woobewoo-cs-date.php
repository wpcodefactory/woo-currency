<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Date Class
 *
 * @version 2.4.3
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Date {

	/**
	 * _.
	 *
	 * @version 2.4.3
	 */
	static public function _($time = NULL) {
		if(is_null($time)) {
			$time = time();
		}
		return gmdate(WOOBEWOO_CS_DATE_FORMAT_HIS, $time);
	}
}