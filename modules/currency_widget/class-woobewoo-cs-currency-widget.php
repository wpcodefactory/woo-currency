<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Currency_Widget Class
 *
 * @version 2.5.1
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Currency_Widget extends WooBeWoo_CS_Module {

	/**
	 * init.
	 *
	 * @version 2.5.0
	 */
	public function init() {
        parent::init();

		add_shortcode(WOOBEWOO_CS_SHORTCODE_SWITCHER, array($this, 'drawSwitcherWidget'));
		add_shortcode(WOOBEWOO_CS_SHORTCODE_CONVERTER, array($this, 'drawConverterWidget'));
		add_shortcode(WOOBEWOO_CS_SHORTCODE_RATES, array($this, 'drawRatesWidget'));

		add_action('widgets_init', array($this, 'registerWidget'));
		add_action('admin_enqueue_scripts', array($this, 'enqueue_scripts'));
    }

	/**
	 * enqueue_scripts
	 *
	 * @version 2.5.1
	 */
	function enqueue_scripts($hook){
		if ( ! in_array( $hook, array( 'widgets.php', 'customize.php' ), true ) ) {
			return;
		}
		wp_enqueue_script('wp-color-picker');
		wp_enqueue_style('wp-color-picker');

		WooBeWoo_CS_Frame::_()->addScript(
			'woobewoo-cs-admin-widget',
			$this->getModPath() . 'js/admin.widget.js',
			array( 'jquery', 'wp-color-picker' ),
			WOOBEWOO_CS_VERSION,
			false,
			true
		);
	}
	/**
	 * registerWidget.
	 *
	 * @version 2.5.0
	 */
	public function registerWidget() {
		register_widget('WooBeWoo_CS_Currency_Switcher_Widget');
		register_widget('WooBeWoo_CS_Currency_Converter_Widget');
		register_widget('WooBeWoo_CS_Currency_Rates_Widget');
	}
	/**
	 * drawSwitcherWidget.
	 *
	 * @version 2.5.0
	 */
	public function drawSwitcherWidget($atts) {
		if (
			is_array( $atts ) &&
			array_key_exists( 'exclude', $atts ) &&
			( ! is_array( $atts['exclude'] ) )
		) {
			$atts['exclude'] = explode( ',', $atts['exclude'] ); // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
		}
		$params = shortcode_atts( array(
			'currency_display' => 'name',
			'show_as' => 'dropdown',
			'show_flag_dropdown' => false,
			'width' => '100%',
			'exclude' => array(), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
			'show_on' => 'both',
			'show_on_widths' => 0,
			'show_on_screen_compare' => 'less',
			'show_on_widths_value' => '',
		), $atts );
		return WooBeWoo_CS_Frame::_()->getModule('currency_widget')->getView()->displayWidget($params, 'currencySwitcher');
	}
	/**
	 * drawConverterWidget.
	 *
	 * @version 2.5.0
	 */
	public function drawConverterWidget($atts) {
		if (
			is_array( $atts ) &&
			array_key_exists( 'exclude', $atts ) &&
			( ! is_array( $atts['exclude'] ) )
		) {
			$atts['exclude'] = explode( ',', $atts['exclude'] ); // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
		}
		$params = shortcode_atts( array(
			'currency_display' => 'name',
			'show_flag_dropdown' => false,
			'layout' => 'vertical',
			'btn_txt_color' => 'white',
			'btn_bg_color' => '#333',
			'btn_bg_color_h' => '#e58004',
			'width' => '100%',
			'exclude' => array(), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
			'show_on' => 'both',
			'show_on_widths' => 0,
			'show_on_screen_compare' => 'less',
			'show_on_widths_value' => '',
		), $atts );
		return WooBeWoo_CS_Frame::_()->getModule('currency_widget')->getView()->displayWidget($params, 'currencyConverter');
	}
	/**
	 * drawRatesWidget.
	 *
	 * @version 2.5.0
	 */
	public function drawRatesWidget($atts) {
		if (
			is_array( $atts ) &&
			array_key_exists( 'exclude', $atts ) &&
			( ! is_array( $atts['exclude'] ) )
		) {
			$atts['exclude'] = explode( ',', $atts['exclude'] ); // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
		}
		$params = shortcode_atts( array(
			'currency_display' => 'name',
			'show_flag_dropdown' => false,
			'show_flag_currency_list' => false,
			'width' => '100%',
			'exclude' => array(), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
			'show_on' => 'both',
			'show_on_widths' => 0,
			'show_on_screen_compare' => 'less',
			'show_on_widths_value' => '',
		), $atts );
		return WooBeWoo_CS_Frame::_()->getModule('currency_widget')->getView()->displayWidget($params, 'currencyRates');
	}
}
/**
 * Load widget classes
 */
include_once 'classes/class-woobewoo-cs-currency-switcher-widget.php';
include_once 'classes/class-woobewoo-cs-currency-converter-widget.php';
include_once 'classes/class-woobewoo-cs-currency-rates-widget.php';
