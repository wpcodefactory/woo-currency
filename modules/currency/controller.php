<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Currency_Controller Class
 *
 * @version 2.4.3
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Currency_Controller extends WooBeWoo_CS_Controller {

	/**
	 * saveCurrencyTab.
	 *
	 * @version 2.4.3
	 */
	public function saveCurrencyTab() {

		$res = new WooBeWoo_CS_Response();
		if ( ! current_user_can( WooBeWoo_CS_Frame::_()->getModule( 'adminmenu' )->getMainCap() ) ) {
			$res->pushError( esc_html__( 'You are not allowed to perform this action.', 'woo-currency' ) );
			return $res->ajaxExec();
		}
		check_ajax_referer( 'wbw_currency_nonce', '_wbw_currency_nonce' );


		$module = $this->getModule();
		$currencies = WooBeWoo_CS_Req::getVar($module->currencyDbOpt);
		$options = WooBeWoo_CS_Req::getVar($module->optionsDbOpt);

		$this->getModel()->saveCurrencies($currencies);

		$customSymbolsModule = WooBeWoo_CS_Frame::_()->getModule('custom_symbols');
		if ($customSymbolsModule) {
			$currenciesSymbols = WooBeWoo_CS_Req::getVar($customSymbolsModule->currencyDbOptSymbols);
			$customSymbolsModule->getModel('custom_symbols')->saveCurrenciesSymbols($currenciesSymbols);
		}

		$optionsProModule = WooBeWoo_CS_Frame::_()->getModule('options_pro');
		if ($optionsProModule) {
			$optionsPro = WooBeWoo_CS_Req::getVar($module->optionsDbOptPro);
			$optionsProModule->getModel()->saveOptionsProParams($optionsPro);
		}

		$this->getModel()->saveOptions($options);

		$updateRates = WooBeWoo_CS_Frame::_()->getModule('update_rates');
		$module->getModel()::$savedCurrencies = null;

		return $res->ajaxExec();
	}

	/**
	 * saveCurrenciesList.
	 *
	 * @version 2.4.3
	 */
	public function saveCurrenciesList() {
		check_ajax_referer( 'woobewoo_cs_ajax_nonce', '_wpnonce' );

		$res  = new WooBeWoo_CS_Response();
		if ( ! current_user_can( WooBeWoo_CS_Frame::_()->getModule( 'adminmenu' )->getMainCap() ) ) {
			$res->pushError( esc_html__( 'You are not allowed to perform this action.', 'woo-currency' ) );
			return $res->ajaxExec();
		}

		parse_str(WooBeWoo_CS_Req::getVar('currencies', 'all', ''), $currencies);

		$this->getModel()->saveCurrencies($currencies[$this->getModule()->currencyDbOpt]);

		return $res->ajaxExec();
	}

	/**
	 * getCurrencyRate.
	 *
	 * @version 2.4.3
	 */
	public function getCurrencyRate() {
		check_ajax_referer( 'woobewoo_cs_ajax_nonce', '_wpnonce' );

		$res  = new WooBeWoo_CS_Response();
		if ( ! current_user_can( WooBeWoo_CS_Frame::_()->getModule( 'adminmenu' )->getMainCap() ) ) {
			$res->pushError( esc_html__( 'You are not allowed to perform this action.', 'woo-currency' ) );
			return $res->ajaxExec();
		}

		$fromCurrency = WooBeWoo_CS_Req::getVar('default_currency');
		$toCurrency = WooBeWoo_CS_Req::getVar('currency_name');
		$rate = $this->getModel()->getCurrencyRate($fromCurrency, $toCurrency);

		if ($rate) {
			$res->addMessage(__('Done', 'woo-currency'));
			$res->addData('rate', $rate);
		} else {
			$res->pushError($this->getModel()->getErrors());
		}
		return $res->ajaxExec();
	}

	/**
	 * getPermissions.
	 *
	 * @version 2.4.3
	 */
	public function getPermissions() {
		return array(
			WOOBEWOO_CS_USERLEVELS => array(
				WOOBEWOO_CS_ADMIN => array(
					'saveCurrencyTab',
					'getCurrencyRate',
				)
			),
		);
	}

}
