<?php
/**
 * WBW Currency Switcher for WooCommerce - currencyControllerWcu Class
 *
 * @version 2.4.3
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class currencyControllerWcu extends controllerWcu {

	/**
	 * saveCurrencyTab.
	 *
	 * @version 2.2.6
	 */
	public function saveCurrencyTab() {

		$res = new responseWcu();
		if ( ! current_user_can( frameWcu::_()->getModule( 'adminmenu' )->getMainCap() ) ) {
			$res->pushError( esc_html__( 'You are not allowed to perform this action.', 'woo-currency' ) );
			return $res->ajaxExec();
		}
		check_ajax_referer( 'wbw_currency_nonce', '_wbw_currency_nonce' );


		$module = $this->getModule();
		$currencies = reqWcu::getVar($module->currencyDbOpt);
		$options = reqWcu::getVar($module->optionsDbOpt);

		$this->getModel()->saveCurrencies($currencies);

		$customSymbolsModule = frameWcu::_()->getModule('custom_symbols');
		if ($customSymbolsModule) {
			$currenciesSymbols = reqWcu::getVar($customSymbolsModule->currencyDbOptSymbols);
			$customSymbolsModule->getModel('custom_symbols')->saveCurrenciesSymbols($currenciesSymbols);
		}

		$optionsProModule = frameWcu::_()->getModule('options_pro');
		if ($optionsProModule) {
			$optionsPro = reqWcu::getVar($module->optionsDbOptPro);
			$optionsProModule->getModel()->saveOptionsProParams($optionsPro);
		}

		$this->getModel()->saveOptions($options);

		$updateRates = frameWcu::_()->getModule('update_rates');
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

		$res  = new responseWcu();
		if ( ! current_user_can( frameWcu::_()->getModule( 'adminmenu' )->getMainCap() ) ) {
			$res->pushError( esc_html__( 'You are not allowed to perform this action.', 'woo-currency' ) );
			return $res->ajaxExec();
		}

		parse_str(reqWcu::getVar('currencies', 'all', ''), $currencies);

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

		$res  = new responseWcu();
		if ( ! current_user_can( frameWcu::_()->getModule( 'adminmenu' )->getMainCap() ) ) {
			$res->pushError( esc_html__( 'You are not allowed to perform this action.', 'woo-currency' ) );
			return $res->ajaxExec();
		}

		$fromCurrency = reqWcu::getVar('default_currency');
		$toCurrency = reqWcu::getVar('currency_name');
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
	 * @version 2.3.1
	 */
	public function getPermissions() {
		return array(
			WCU_USERLEVELS => array(
				WCU_ADMIN => array(
					'saveCurrencyTab',
					'getCurrencyRate',
				)
			),
		);
	}

}
