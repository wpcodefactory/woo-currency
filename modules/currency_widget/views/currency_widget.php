<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Currency_Widget_View Class
 *
 * @version 2.4.3
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Currency_Widget_View extends WooBeWoo_CS_View { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound
	public function displayForm($data, $widget, $template) {
		$this->addCommonValidation();
		$this->addCommonAdminAssets();
		$this->displayWidgetForm($data, $widget, $template . 'Form');
	}

	/**
	 * displayWidget.
	 *
	 * @version 2.4.3
	 */
	public function displayWidget($instance, $template) {
		if(class_exists('WooCommerce')) {
			wp_enqueue_script( 'wp-color-picker' );
			wp_enqueue_style( 'wp-color-picker' );
			WooBeWoo_CS_Frame::_()->getModule('templates')->loadCoreJs();
			WooBeWoo_CS_Frame::_()->addScript( 'frontend-currency-widget', $this->getModule()->getModPath() . 'js/frontend-currency-widget.js' );

			$show = false;
			$showOn = !empty($instance['show_on']) ? $instance['show_on'] : 'both';

			switch ($showOn) {
                case 'both':
                    $show = true;
                    break;
                case 'mobile':
                    if (wp_is_mobile()) {
                        $show = true;
                    }
                    break;
                case 'desktops':
                    if (!wp_is_mobile()) {
                        $show = true;
                    }
                    break;
            }

			if ($show) {

				$labelType = isset($instance['currency_display']) ? $instance['currency_display'] : 'name';

				$showAs = isset($instance['show_as']) ? $instance['show_as'] : false;
				$showFlagDropdown = isset($instance['show_flag_dropdown']) ? $instance['show_flag_dropdown'] : false;
				$showFlagCurrencyList = isset($instance['show_flag_currency_list']) ? $instance['show_flag_currency_list'] : false;

				$showFlags = false;
				$moduleFlags = false;

				if (!empty(WooBeWoo_CS_Frame::_()->getModule('flags'))) {
					if ( ($showAs === 'flags') || $showFlagDropdown || $showFlagCurrencyList ) {
						$showFlags = true;
					}
					$moduleFlags = true;
				}

				$currenciesOpts = $this->getCurrenciesOpts($template, $labelType, $showFlags);

				$exclude = !empty($instance['exclude']) ? $instance['exclude'] : array();

				$randId = wp_rand( 1, 99999 );

				foreach($currenciesOpts as $key => $opt) {
					if(in_array($key, $exclude)) {
						unset($currenciesOpts[$key]);
					}
				}

				$this->assign('instance', $instance);
				$this->assign('currenciesOpts', $currenciesOpts);
				$this->assign('moduleFlags', $moduleFlags);
				$this->assign('showFlags', $showFlags);
				$this->assign('randId', $randId);
				$this->assign('currentCurrency', WooBeWoo_CS_Frame::_()->getModule('currency')->getCurrentCurrency());
				WooBeWoo_CS_Frame::_()->getModule('templates')->loadFontAwesome();
				WooBeWoo_CS_Frame::_()->addStyle('widget.' . $template, $this->getModule()->getModPath(). 'css/widget.' . $template . '.css');

				return parent::getContent($template . 'Widget');

			}

		}
	}
	/**
	 * addCommonAdminAssets.
	 *
	 * @version 2.4.3
	 */
	public function addCommonAdminAssets() {
		WooBeWoo_CS_Frame::_()->addStyle('wcu.widgets', $this->getModule()->getModPath(). 'css/wcu.widgets.css');
	}
	/**
	 * addCommonValidation.
	 *
	 * @version 2.4.0
	 */
	public function addCommonValidation() {
		if(!class_exists('WooCommerce')) {
			echo "<div class='notice'>" . esc_html__('Warning: Woocommerce is not activated!', 'woo-currency') . "</div>";
		}
		return false;
	}
	/**
	 * getCurrenciesOpts.
	 *
	 * @version 2.4.3
	 */
	public function getCurrenciesOpts($template, $labelType, $showFlags) {
		$currencies = WooBeWoo_CS_Frame::_()->getModule('currency')->getModel()->getCurrencies();
		$currencySymbols = WooBeWoo_CS_Frame::_()->getModule('currency')->getCurrencySymbols();
		$options = WooBeWoo_CS_Frame::_()->getModule('currency')->getModel()->getOptions();
		if ( $showFlags ) {
			$flagsList = WooBeWoo_CS_Frame::_()->getModule('flags')->getFlagsList();
		}
		$currenciesOpts = array();
		foreach($currencies as $c) {
			$title = isset($c[$labelType]) ? $c[$labelType] : '';
			if ($labelType == 'symbol') {
				$title = isset($currencySymbols[$c['name']]) ? $currencySymbols[$c['name']] : $title;
			}
			switch($template) {
				case 'currencySwitcher':
				case 'currencyConverter':
						$currenciesOpts[$c['name']]['name'] = $title;
					break;
				case 'currencyRates':
						$currenciesOpts[$c['name']]['name'] = '1 ' . $title;
					break;
				default:
					break;
			}
			if ( $showFlags ) {
				$currenciesOpts[$c['name']]['flag'] = (!empty($c['flag']) && !empty($flagsList[$c['flag']])) ? $flagsList[$c['flag']] : '';
			}
		}
		return $currenciesOpts;
	}
}
