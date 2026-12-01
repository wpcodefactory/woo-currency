<?php
/**
 * WBW Currency Switcher for WooCommerce - promoModelWcu Class
 *
 * @version 2.4.3
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class promoModelWcu extends modelWcu { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound
	public function getTourHst() {
		$hst = get_user_meta(get_current_user_id(), WCU_CODE . '-tour-hst', true);
		if(empty($hst))
			$hst = array();
		if(!isset($hst['passed']))
			$hst['passed'] = array();
		return $hst;
	}
	public function setTourHst( $hst ) {
		update_user_meta(get_current_user_id(), WCU_CODE . '-tour-hst', $hst);
	}
	public function clearTourHst() {
		delete_user_meta(get_current_user_id(), WCU_CODE . '-tour-hst');
	}

	/**
	 * addTourStep.
	 *
	 * @version 2.4.3
	 */
	public function addTourStep($d = array()) {
		$hst = $this->getTourHst();
		$hst['passed'][ $d['tourId']. '-'. $d['pointId'] ] = 1;
		$this->setTourHst( $hst );
		return true;
	}

	/**
	 * closeTour.
	 *
	 * @version 2.4.3
	 */
	public function closeTour($d = array()) {
		$hst = $this->getTourHst();
		$hst['closed'] = 1;
		$this->setTourHst( $hst );
		return true;
	}

	/**
	 * addTourFinish.
	 *
	 * @version 2.4.3
	 */
	public function addTourFinish($d = array()) {
		$hst = $this->getTourHst();
		$hst['finished'] = 1;
		$this->setTourHst( $hst );
		return true;
	}
}
