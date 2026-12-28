<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Currency_Model Class
 *
 * @version 2.5.1
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Currency_Model extends WooBeWoo_CS_Model {

	public static $savedCurrencies = null;

	/**
	 * saveCurrencies.
	 *
	 * @version 2.5.0
	 *
	 * @param $data
	 *
	 * @return bool
	 */
	public function saveCurrencies($data) {
		$currencies = array();

		if(!empty($data['name'])) {
			foreach($data['name'] as $key => $name) {
				$currencies[sanitize_text_field(wp_unslash($name))] = array('index' => absint($key),);
			}

			foreach($data as $key => $item) {
				foreach($currencies as $index => $cur) {
					$currencies[$index][$key] = isset($item[$currencies[$index]['index']]) ? $item[$currencies[$index]['index']] : '';
				}
			}

			foreach($currencies as $key => $c) {
				$currencies[$key]['title'] = WooBeWoo_CS_Utils::escape($currencies[$key]['title']);
				if($currencies[$key]['rate'] == 1) {
					$currencyCode = sanitize_text_field(wp_unslash($currencies[$key]['name']));
					update_option( 'woocommerce_currency', $currencyCode );
					if ( class_exists( 'GFForms' ) ) {
						update_option( 'rg_gforms_currency', $currencyCode );
					}
				}
				if (isset($currencies[$key]['symbol'])) {
					$currencies[$key]['symbol'] = apply_filters('woobewoo_cs_get_change_custom_symbol', sanitize_text_field(wp_unslash($currencies[$key]['symbol'])), $key);
				}
			}
		}
		return update_option($this->getModule()->currencyDbOpt, $currencies);
	}

	/**
	 * getCurrencies.
	 *
	 * @version 2.5.0
	 */
	public function getCurrencies() {
		if (!is_null(self::$savedCurrencies)) {
			return self::$savedCurrencies;
		}
		$currencies = get_option($this->getModule()->currencyDbOpt, array());
		if(empty($currencies) || !is_array($currencies)) {
			$currencies = $this->getDefaultCurrency();
		}
		foreach ($currencies as $key => $value) {
			$currencies[$key]['rate'] = !empty($currencies[$key]['rate_custom']) ? $currencies[$key]['rate_custom'] : $currencies[$key]['rate'];
		}

		self::$savedCurrencies = apply_filters('woobewoo_cs_get_currencies_data', $currencies);

		return self::$savedCurrencies;
	}

	/**
	 * getDefaultCurrency.
	 *
	 * @version 2.5.1
	 */
	public function getDefaultCurrency() {
		$wcCurrency = get_option('woocommerce_currency', 'USD');
		$wcCurrencyPos = get_option('woocommerce_currency_pos', 'left');
		$currencies = array();

		$currencies[$wcCurrency] = array(
			'name'        => $wcCurrency,
			'title'       => $wcCurrency,
			'symbol'      => $this->getCurrencySymbol($wcCurrency),
			'show_cents'  => $wcCurrency,
			'decimals'    => absint( get_option( 'woocommerce_price_num_decimals', 2 ) ),
			'position'    => $wcCurrencyPos,
			'etalon'      => 1,
			'rate'        => 1,
			'rate_custom' => '',
			'sort_order'  => 1,
		);
		return $currencies;
	}

	public function getCurrencySymbol($currency) {
		$currencySymbols = $this->getModule()->getCurrencySymbols();

		return isset($currencySymbols[$currency]) ? $currencySymbols[$currency] : $currencySymbols['USD'];
	}

	public function getCurrencyPriceFormat($format) {
		$currencies = $this->getCurrencies();
		$currentCurrency = $this->getModule()->currentCurrency;

		if(isset($currencies[$currentCurrency])) {
			switch($currencies[$currentCurrency]['position']) {
				case 'left':
					$format = '%1$s%2$s';
					break;
				case 'right':
					$format = '%2$s%1$s';
					break;
				case 'left_space':
					$format = '%1$s&nbsp;%2$s';
					break;
				case 'right_space':
					$format = '%2$s&nbsp;%1$s';
					break;
				default:
					break;
			}
		}
		return $format;
	}

	/**
	 * getCurrencyPrice.
	 *
	 * @version 2.5.0
	 */
	public function getCurrencyPrice($price, $product = null) {
		$module           = $this->getModule();
		$currencies       = $this->getCurrencies();
		$defaultCurrency  = $module->getDefaultCurrency();
		$currentCurrency  = $module->getCurrentCurrency();
		$cryptoCurrencies = $module->getCryptoCurrencyList();
		$decimalSep       = $module->decimalSep;
		$priceNumDecimals = $module->priceNumDecimals;
		$precision        = $currentCurrency != $defaultCurrency
			? $this->_getPriceDecimalsCount($currentCurrency, $priceNumDecimals, $currencies)
			: $this->_getPriceDecimalsCount($defaultCurrency, $priceNumDecimals, $currencies);
		$exchangeFeeSign  = isset($currencies[$currentCurrency]['exchange_fee_sign']) ? $currencies[$currentCurrency]['exchange_fee_sign'] : 0;
		$exchangeFee      = isset($currencies[$currentCurrency]['exchange_fee']) ? $currencies[$currentCurrency]['exchange_fee'] : 0;

		if($currentCurrency != $defaultCurrency) {
			$newPrice = WooBeWoo_CS_Dispatcher::applyFilters('getManualPrice', $price, $currentCurrency, $product);
			if ($newPrice !== false) {
				if ($newPrice === true) {
					return $price;
				}
				if ($newPrice != $price) {
					return $newPrice;
				}
			}
			// Rewrite manual rate
			if ( !empty($currencies[$currentCurrency]['rate_custom']) ) {
				$currencies[$currentCurrency]['rate'] = $currencies[$currentCurrency]['rate_custom'];
			} elseif ( $exchangeFee ) {
				$exchangeFee = $exchangeFeeSign ? $exchangeFee * (-1) : $exchangeFee;
				$currencies[$currentCurrency]['rate'] += $exchangeFee;
			}
		}
			// Edited this line to set default converting of currency
		if ( !array_key_exists( $currentCurrency, $cryptoCurrencies ) ) {
			if ($currentCurrency != $defaultCurrency) {
				$price = isset($currencies[$currentCurrency]) && $currencies[$currentCurrency] != null
					? floatval((float) $price * (float) $currencies[$currentCurrency]['rate'])
					: floatval((float) $price * (float) $currencies[$defaultCurrency]['rate']);
			} else {
				$price = (float) $price;
			}

			if (empty($currencies[$currentCurrency]['decimals'])) {
				$price = floor($price);
			} else if ($currencies[$currentCurrency]['decimals'] == 1) {
				$price = number_format(round($price), $precision, $decimalSep, '');
			} else {
				$price = number_format($price, $precision, $decimalSep, '');
			}
		} else {
			$price = isset($currencies[$currentCurrency]) && $currencies[$currentCurrency] != null
			? floatval((float) $price * (float) $currencies[$currentCurrency]['rate'])
			: floatval((float) $price * (float) $currencies[$currentCurrency]['rate']);
		}

		return $price;
		//some hints for price rounding
		//http://stackoverflow.com/questions/11692770/rounding-to-nearest-50-cents
		//$price = round($price * 2, 0) / 2;
		//return round ( $price , 0 ,PHP_ROUND_HALF_EVEN );
		//return number_format ($price, $priceNumDecimals, $decimalSep, $this->thousands_sep);
	}

	public function getCurrencyVariationPrices($pricesArr) {
		// lets sort arrays by values to avoid wrong price displaying on the front
		if(!empty($pricesArr) && is_array($pricesArr)) {
			foreach($pricesArr as $key => $arrvals) {
				asort($arrvals);
				$pricesArr[$key] = $arrvals;
			}
		}
		// another way displaying of price range is not correct
		if(empty($pricesArr['sale_price'])) {
			if(isset($pricesArr['regular_price'])) {
				$pricesArr['price'] = $pricesArr['regular_price'];
			}
		}
		return $pricesArr;
	}

	/**
	 * getCurrencyRate.
	 *
	 * @version 2.5.0
	 *
	 * @todo Is `ratesapi` the same as `ecb`?
	 */
	public function getCurrencyRate($fromCurrency, $toCurrency) {

		$options                      = $this->getOptions();
		$mode                         = !empty($options['options']['converter_type']) ? $options['options']['converter_type'] : 'cryptocompare';
		$freeConverterApiKey          = !empty($options['options']['free_converter_apikey']) ? $options['options']['free_converter_apikey'] : 'a4472cb452c8fb230db0';

		$fromCurrency                 = urlencode($fromCurrency);
		$toCurrency                   = urlencode($toCurrency);
		if (!$fromCurrency) {
			$errorMsg = sprintf(__("set main currency", 'woo-currency'), $fromCurrency);
		} else {
			$errorMsg = sprintf(
				/* Translators: %s: Currency code. */
				__( "no data for %s", 'woo-currency' ),
				$toCurrency
			);
		}

		switch ( $mode ) {
			case 'free_converter':
				//http://free.currencyconverterapi.com/api/v6/convert?apiKey=sample-api-key&q=EUR_USD&compact=y
				$queryStr = sprintf("%s_%s", $fromCurrency, $toCurrency);
				$url = "http://free.currencyconverterapi.com/api/v6/convert?apiKey={$freeConverterApiKey}&q={$queryStr}&compact=y";
				$res = function_exists('curl_init') ? $this->_fileGetContentsCurl($url) : file_get_contents($url);
				$currencyData = json_decode($res, true);
				$rate = !empty($currencyData[$queryStr]['val']) ? $currencyData[$queryStr]['val'] : $errorMsg;
				break;
			case 'currencyapi':
				//https://api.currencyapi.com/v3/latest?apikey=APIKEY&base_currency=USD&currencies=EUR
				$accessKey = ! empty( $options['options']['currencyapi_apikey'] ) ? $options['options']['currencyapi_apikey'] : '1d47d4f973a69d43edb9f8b4bb7cd4c8';
				$queryStr  = sprintf( '?apikey=%s&base_currency=%s&currencies=%s', $accessKey, $fromCurrency, $toCurrency );
				$url = 'https://api.currencyapi.com/v3/latest' . $queryStr;
				$res = function_exists('curl_init') ? $this->_fileGetContentsCurl($url) : file_get_contents($url);
				$currencyData = json_decode($res, true);
				$rate = !empty($currencyData['data']) && !empty($currencyData['data'][$toCurrency]) && !empty($currencyData['data'][$toCurrency]['value']) ? $currencyData['data'][$toCurrency]['value'] : $errorMsg;
				break;

			case 'cryptocompare':
				//https://min-api.cryptocompare.com/data/price?fsym=ETH&tsyms=BTC
				$queryStr = sprintf("?fsym=%s&tsyms=%s", $fromCurrency, $toCurrency);
				$url = "https://min-api.cryptocompare.com/data/price" . $queryStr;
				$res = function_exists('curl_init') ? $this->_fileGetContentsCurl($url) : file_get_contents($url);
				$currencyData = json_decode($res, true);
				$rate = !empty($currencyData[$toCurrency]) ? $currencyData[$toCurrency] : $errorMsg;
				break;

			default:
				$rate = WooBeWoo_CS_Dispatcher::applyFilters(
					'woobewoo_cs_get_pro_currency_rate',
					false,
					$mode,
					$fromCurrency,
					$toCurrency,
					$options,
					$errorMsg,
				);
				break;
		}

		return false !== $rate ? $rate : $errorMsg;
	}

	/**
	 * saveOptions.
	 *
	 * @version 2.5.0
	 */
	public function saveOptions($options) {
		return update_option($this->getModule()->optionsDbOpt, woobewoo_cs_esc_html_recursively($options));
	}

	public function getOptions() {
		$options = get_option($this->getModule()->optionsDbOpt, array());
		if(empty($options) || !is_array($options)) {
			$options = $this->getModule()->getDefaultOptions();
		}
		return $options;
	}

	public function _getPriceDecimalsCount($currency, $val = 2, $currencies = array()) {
		if ($this->getModule()->nowCalcCartTotals || $this->getModule()->nowCalcOrderTotals) {
			$currency = $this->getModule()->defaultCurrency;
		}
		return $this->_getRealPriceDecimalsCount($currency, $val, $currencies);
	}

	public function _getRealPriceDecimalsCount($currency, $val = 2, $currencies = array()) {
		$currencies = $this->getCurrencies();
		if( isset($currencies[$currency]['decimals']) && ($currencies[$currency]['decimals'] != 0) ) {
			$val = isset($currencies[$currency]['after_point'])
				? $currencies[$currency]['after_point']
				: $currencies[$currency]['decimals'];
			return intval($val);
		} else {
			if (isset($currencies[$currency]['decimals'])) {
				$val = 0;
			}
			return intval($val);
		}
	}

	/**
	 * _fileGetContentsCurl.
	 *
	 * @version 2.5.0
	 */
	public function _fileGetContentsCurl( $url ) {
		$response = wp_remote_get(
			$url,
			array(
				'timeout'     => 15,
				'redirection' => 3,
			)
		);

		if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
			return false;
		}

		return wp_remote_retrieve_body( $response );
	}
}
