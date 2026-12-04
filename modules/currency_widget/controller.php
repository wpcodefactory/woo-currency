<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Currency_Widget_Controller Class
 *
 * @version 2.4.3
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Currency_Widget_Controller extends WooBeWoo_CS_Controller { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound

	/**
	 * getCurrencyRate.
	 *
	 * @version 2.4.3
	 */
	public function getCurrencyRate() {
		$res = new WooBeWoo_CS_Response();
		$amount = WooBeWoo_CS_Req::getVar('amount');
		$fromCurrency = WooBeWoo_CS_Req::getVar('currency_from');
		$toCurrency = WooBeWoo_CS_Req::getVar('currency_to');
		$currencyModel = WooBeWoo_CS_Frame::_()->getModule('currency')->getModel();
		$currencies = $currencyModel->getCurrencies();
		$defaultCurrency = WooBeWoo_CS_Frame::_()->getModule('currency')->getDefaultCurrency();

		if(!empty($currencies) && isset($currencies[$toCurrency]) && isset($currencies[$fromCurrency])) {
			$rateFrom = isset($currencies[$fromCurrency]['rate']) && is_numeric($currencies[$fromCurrency]['rate'])
				? $currencies[$fromCurrency]['rate']
				: $currencyModel->getCurrencyRate($defaultCurrency, $fromCurrency);
			$rateTo = isset($currencies[$toCurrency]['rate']) && is_numeric($currencies[$toCurrency]['rate'])
				? $currencies[$toCurrency]['rate']
				: $currencyModel->getCurrencyRate($defaultCurrency, $toCurrency);

			$res->addMessage(__('Done', 'woo-currency'));
			$res->addData('result', round($amount * $rateTo / $rateFrom, 7));
		} else {
			$res->pushError(
				sprintf(
					/* Translators: %s: Currency code. */
					__( 'no data for %s', 'woo-currency' ),
					$toCurrency
				)
			);
		}


		return $res->ajaxExec();
	}

	/**
	 * woobewoo_cs_get_currency_rates_list.
	 *
	 * @version 2.4.3
	 */
	public function woobewoo_cs_get_currency_rates_list() {
		$res = new WooBeWoo_CS_Response();
		$exclude = WooBeWoo_CS_Req::getVar('exclude');
		$exclude = !empty($exclude) ? array_filter(array_map('trim', explode(',', $exclude))) : array();
		$current = WooBeWoo_CS_Req::getVar('current');
		$currencyModel = WooBeWoo_CS_Frame::_()->getModule('currency')->getModel();
		$currencies = $currencyModel->getCurrencies();
		$defaultCurrency = WooBeWoo_CS_Frame::_()->getModule('currency')->getDefaultCurrency();
		$cryptoCurrencyList = WooBeWoo_CS_Frame::_()->getModule('currency')->getCryptoCurrencyList();
		$rates = array();

		$proModule = WooBeWoo_CS_Frame::_()->getModule('options_pro');
		$rounding = false;
		if($proModule){
			$options = $proModule->getModel()->getOptionsPro();
			if (isset($options['currency_rates']) && isset($options['currency_rates']['design_tab'])) {
				$ratesSettings = $options['currency_rates']['design_tab'];
        		if (isset($ratesSettings['cr_rounding']) && $ratesSettings['cr_rounding'] == '1') {
        			$decimal = isset($ratesSettings['cr_decimal']) ? (int) $ratesSettings['cr_decimal'] : 0;
       				$rounding = true;
       			}
       		}
		}

		if(!empty($currencies) && isset($currencies[$current])) {
			foreach($currencies as $c) {
				if(in_array($c['name'], $exclude)) continue;
				$currencyRate = isset($currencies[$c['name']]['rate']) && is_numeric($currencies[$c['name']]['rate'])
					? $currencies[$c['name']]['rate']
					: $currencyModel->getCurrencyRate($defaultCurrency, $c['name']);

				$currentCurrencyRate = isset($currencies[$current]['rate']) && is_numeric($currencies[$current]['rate'])
					? $currencies[$current]['rate']
					: $currencyModel->getCurrencyRate($defaultCurrency, $currencies[$current]['name']);

				$rate = $currencyRate / $currentCurrencyRate;
				// $pos = strrpos($rate, '.');
				// $rates[$c['name']] = substr($rate, 0, $pos + 1 + 4);
				$rates[ $c['name'] ] = $rounding ? round( $rate, $decimal ) : ( ctype_digit( (string) $rate ) ? number_format( $rate, 2 ) : $rate );
			}
		}
		$res->addMessage(__('Done', 'woo-currency'));
		$res->addData('rates', $rates);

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
				WOOBEWOO_CS_ADMIN  => array(
					'woobewoo_cs_get_currency_rates_list',
					'getCurrencyRate',
				),
				WOOBEWOO_CS_LOGGED => array(
					'woobewoo_cs_get_currency_rates_list',
					'getCurrencyRate',
				),
				WOOBEWOO_CS_GUEST  => array(
					'woobewoo_cs_get_currency_rates_list',
					'getCurrencyRate',
				)
			),
		);
	}
}
