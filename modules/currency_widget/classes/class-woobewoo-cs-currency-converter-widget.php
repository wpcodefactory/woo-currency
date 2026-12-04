<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Currency_Converter_Widget Class
 *
 * @version 2.4.3
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;
class WooBeWoo_CS_Currency_Converter_Widget extends WP_Widget {
	public $widgetName = 'wcuCurrencyConverterWidget';
	public $widgetTemplate = 'currencyConverter';
	public $widgetOps = array();

	/**
	 * __construct.
	 *
	 * @version 2.4.3
	 */
	public function __construct() {
		$this->widgetOps = array(
			'classname' => $this->widgetName,
			'description' => __('Displays Currency Converter for Woocommerce products', 'woo-currency')
		);
		parent::__construct( $this->widgetName, WOOBEWOO_CS_WP_PLUGIN_NAME . ' ' . __('Converter', 'woo-currency'), $this->widgetOps );
	}

	/**
	 * widget.
	 *
	 * @version 2.4.3
	 */
	public function widget($args, $instance) {
		WooBeWoo_CS_Html::echo_escaped_html( WooBeWoo_CS_Frame::_()->getModule('currency_widget')->getView()->displayWidget($instance, $this->widgetTemplate) );
	}
	/**
	 * form.
	 *
	 * @version 2.4.3
	 */
	public function form($instance) {
		WooBeWoo_CS_Frame::_()->getModule('currency_widget')->getView()->displayForm($instance, $this, $this->widgetTemplate);
	}
	public function update($new_instance, $old_instance) {
		return $new_instance;
	}
}
