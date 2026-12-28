<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Currency_Switcher_View Class
 *
 * @version 2.5.1
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Currency_Switcher_View extends WooBeWoo_CS_View {

    /**
     * Retrieve main module functionality to display.
     *
     * @version 2.5.1
     *
     * @param array $previewOptions
     * @param bool $isShortcode
     *
     * @return string
     */
	public function getCurrencySwitcher( $previewOptions = array(), $isShortcode = false ) {
	    $currencyModule = WooBeWoo_CS_Frame::_()->getModule( 'currency' );
	    $currencyModel  = $currencyModule->getModel();
	    if ( ! $previewOptions || $isShortcode ) {
		    $options = $currencyModel->getOptions();
	    } else {
		    $options = $previewOptions;
	    }
	    $moduleName = 'currency_switcher';

	    $templateType       = strtolower( isset( $options[ $moduleName ]['design_tab']['type'] ) ? $options[ $moduleName ]['design_tab']['type'] : '' );
	    $templateTypeDesign = '';
	    $templateTypeStyle  = '';

        switch ( $templateType ) {
            case 'simple':
	            $templateTypeDesign = isset( $options[ $moduleName ]['design_tab']['design'] ) ? $options[ $moduleName ]['design_tab']['design'] : '';
	            $templateTypeStyle  = strtolower( isset( $options[ $moduleName ]['design_tab']['design'] ) ? '.' . $options[ $moduleName ]['design_tab']['design'] : '' );
	            if ( ! empty( $templateTypeDesign ) ) {
		            $currencies = $this->getCurrenciesOpts( $options[ $moduleName ]['design_tab']['show'], 'name' );
	            }
                break;
            case 'rotating':
                $currencies = $this->getCurrenciesOpts( $options[ $moduleName ][ 'design_tab' ][ 'type' ], 'name' );
                break;
            case 'floating':
				$showFloatingOrder = $options[ $moduleName ][ 'design_tab' ][ 'show_floating_order' ];
				//if ($previewOptions || !$isShortcode) {
                if ($previewOptions || count($showFloatingOrder) == 1) {
					$showFloatingOrder = explode(',', $showFloatingOrder[0]);
				}
                $currencies = $this->getCurrenciesOpts( $options[ $moduleName ][ 'design_tab' ][ 'type' ], $showFloatingOrder );
                $switcherOpeningButton = !empty( $options[ $moduleName ][ 'design_tab' ][ 'switcher_opening_button' ] ) ? $options[ $moduleName ][ 'design_tab' ][ 'switcher_opening_button' ] : 'currency_codes';
                $currenciesButton = $this->getCurrenciesOpts( $switcherOpeningButton );
                $this->assign( 'currenciesButton', $currenciesButton );
                break;
        }
        $defOptions = $currencyModule->getDefaultOptions();
		if (is_product()) $currencyModule->initCurrency();
        $currentCurrency = $currencyModule->getCurrentCurrency();
        $designTab = array_keys( $defOptions[ $moduleName ][ 'design_tab' ] );
        $displayRulesTab = array_keys( $defOptions[ $moduleName ][ 'display_rules_tab' ] );
        $prepareParams = $currencyModule->getView()->_prepareOptionsParams( $options, $defOptions );
        WooBeWoo_CS_Frame::_()->getModule( 'templates' )->loadCoreJs();
	    WooBeWoo_CS_Frame::_()->addStyle( 'woobewoo-cs-frontend-switcher', $this->getModule()->getModPath() . 'css/frontend.switcher.css' );
        if ( ( $templateType === 'simple' ) && ( $templateTypeDesign === 'Dropdown' ) ) {
	        ob_start();
	        WooBeWoo_CS_Dispatcher::doAction( 'currencySwitcherSimpleDropdown', array( $currencies, $currentCurrency, $designTab, $displayRulesTab, $prepareParams, $isShortcode, '' ) );
	        $simpleDropdown = ob_get_clean();
	        if ( '' !== trim( (string) $simpleDropdown ) ) {
		        return $simpleDropdown;
	        }
	        $templateTypeDesign = 'Classic';
	        $templateTypeStyle  = '.classic';
        } elseif ($templateType == 'floating'){
            WooBeWoo_CS_Frame::_()->getModule( 'templates' )->loadSlimscroll();
        }
        WooBeWoo_CS_Frame::_()->addStyle( 'woobewoo-cs-switcher.' . $templateType . $templateTypeStyle, $this->getModule()->getModPath() . 'css/switcher.' . $templateType . $templateTypeStyle . '.css' );
        WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-frontend-switcher', $this->getModule()->getModPath() . 'js/frontend.switcher.js' );
        WooBeWoo_CS_Frame::_()->getModule( 'templates' )->loadFontAwesome();
        $this->assign( 'currencies', $currencies );
        $this->assign( 'currentCurrency', $currentCurrency );
        $this->assign( 'designTab', $designTab );
        $this->assign( 'displayRulesTab', $displayRulesTab );
        $this->assign( 'optionsParams', $prepareParams );
        $this->assign( 'isShortcode', $isShortcode );

        return parent::getContent( 'switcher' . str_replace( ' ', '', ucwords( str_replace( '_', ' ', $templateType . $templateTypeDesign ) ) ) );
    }
    /**
     * getCurrenciesOpts.
     *
     * @version 2.5.2
     */
    public function getCurrenciesOpts( $template, $options = '' )
    {
        $currencies = WooBeWoo_CS_Frame::_()->getModule( 'currency' )->getModel()->getCurrencies();
        $currencySymbols = WooBeWoo_CS_Frame::_()->getModule( 'currency' )->getCurrencySymbols();

        $currenciesOpts = array();
        foreach ( $currencies as $c ) {
            switch ( $template ) {
                default:
                    $name = ( !empty( $c[ 'name' ] ) ) ? $c[ 'name' ] : '';
                    $currenciesOpts[ $name ] = $name;
                    break;
                case 'currency_symbols':
                    $name = ( !empty( $c[ 'symbol' ] ) && !empty( $currencySymbols[ $c[ 'symbol' ] ] ) ) ? $currencySymbols[ $c[ 'symbol' ] ] : '';
                    $currenciesOpts[ $c[ 'name' ] ] = $name;
                    break;
                case 'rotating':
                    $name = ( !empty( $c[ 'name' ] ) ) ? $c[ 'name' ] : '';
                    $title = ( !empty( $c[ 'title' ] ) ) ? $c[ 'title' ] : '';
                    $currenciesOpts[ $name ][ 'title' ] = $title;
                    $currenciesOpts[ $name ][ 'symbol' ] = ( !empty( $c[ 'symbol' ] ) && !empty( $currencySymbols[ $c[ 'symbol' ] ] ) ) ? $currencySymbols[ $c[ 'symbol' ] ] : '';
                    break;
                case 'floating':
                    $name = ( !empty( $c[ 'name' ] ) ) ? $c[ 'name' ] : '';
                    $title = ( !empty( $c[ 'title' ] ) ) ? $c[ 'title' ] : '';
                    $symbol = ( !empty( $c[ 'symbol' ] ) && !empty( $currencySymbols[ $c[ 'symbol' ] ] ) ) ? $currencySymbols[ $c[ 'symbol' ] ] : '';
                    $values = array( 'name' => $name, 'title' => $title, 'symbol' => $symbol );
                    $currenciesOpts[ $name ] = array();
                    foreach ( $options as $option ) {
                        if ( isset( $values[ $option ] ) ) {
                            $currenciesOpts[ $name ][ $option ] = $values[ $option ];
                        }
                    }
                    break;
            }
        }
        return WooBeWoo_CS_Dispatcher::applyFilters( 'woobewoo_cs_switcher_currencies_opts', $currenciesOpts, $template, $options );
    }
}
