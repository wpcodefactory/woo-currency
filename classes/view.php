<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_View Class
 *
 * @author woobewoo
 *
 * @version 2.4.3
 */

defined( 'ABSPATH' ) || exit;

#[AllowDynamicProperties]
abstract class WooBeWoo_CS_View extends WooBeWoo_CS_Base_Object {

	/**
	 * @deprecated
	 */
	protected $_tpl = WOOBEWOO_CS_DEFAULT;

	/**
	 * @var string name of theme to load from templates, if empty - default values will be used
	 */
	protected $_theme = '';

	/**
	 * @var string module code for this view
	 */
	protected $_code = '';

	/**
	 * display.
	 */
	public function display( $tpl = '' ) {
		$tpl = ( empty( $tpl ) ) ? $this->_tpl : $tpl;

		if ( ( $content = $this->getContent( $tpl ) ) !== false ) {
			echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Template files escape dynamic values for their output context.
		}
	}

	/**
	 * getPath.
	 *
	 * @version 2.4.3
	 */
	public function getPath($tpl) {
		$path = '';
		$parentModule = WooBeWoo_CS_Frame::_()->getModule( $this->_code );
		if(file_exists($parentModule->getModDir(). 'views'. WOOBEWOO_CS_DS. 'tpl'. WOOBEWOO_CS_DS. $tpl. '.php')) { //Then try to find it in module directory
			$path = $parentModule->getModDir(). WOOBEWOO_CS_DS. 'views'. WOOBEWOO_CS_DS. 'tpl'. WOOBEWOO_CS_DS. $tpl. '.php';
		}
		return $path;
	}

	/**
	 * getModule.
	 *
	 * @version 2.4.3
	 */
	public function getModule() {
		return WooBeWoo_CS_Frame::_()->getModule( $this->_code );
	}

	/**
	 * getModel.
	 *
	 * @version 2.4.3
	 */
	public function getModel($code = '') {
		return WooBeWoo_CS_Frame::_()->getModule( $this->_code )->getController()->getModel($code);
	}

	/**
	 * getContent.
	 */
	public function getContent($tpl = '') {
		$tpl = (empty($tpl)) ? $this->_tpl : $tpl;
		$path = $this->getPath($tpl);
		if($path) {
			$content = '';
			ob_start();
			require($path);
			$content = ob_get_contents();
			ob_end_clean();
			return $content;
		}
		return false;
	}

	/**
	 * setTheme.
	 */
	public function setTheme($theme) {
		$this->_theme = $theme;
	}

	/**
	 * getTheme.
	 */
	public function getTheme() {
		return $this->_theme;
	}

	/**
	 * setTpl.
	 */
	public function setTpl($tpl) {
		$this->_tpl = $tpl;
	}

	/**
	 * getTpl.
	 */
	public function getTpl() {
		return $this->_tpl;
	}

	/**
	 * init.
	 */
	public function init() {

	}

	/**
	 * assign.
	 */
	public function assign($name, $value) {
		$this->$name = $value;
	}

	/**
	 * setCode.
	 */
	public function setCode($code) {
		$this->_code = $code;
	}

	/**
	 * getCode.
	 */
	public function getCode() {
		return $this->_code;
	}

	/**
	 * displayWidgetForm.
	 *
	 * This will display form for our widgets.
	 *
	 * @version 2.4.3
	 */
	public function displayWidgetForm($data = array(), $widget = array(), $formTpl = 'form') {
		$this->assign('data', $data);
		$this->assign('widget', $widget);
		if(WooBeWoo_CS_Frame::_()->isTplEditor()) {
			if($this->getPath($formTpl. '_ext')) {
				$formTpl .= '_ext';
			}
		}
		self::display($formTpl);
	}

	/**
	 * sizeToPxPt.
	 */
	public function sizeToPxPt($size) {
		if(!strpos($size, 'px') && !strpos($size, '%'))
			$size .= 'px';
		return $size;
	}

	/**
	 * getInlineContent.
	 */
	public function getInlineContent($tpl = '') {
		return preg_replace('/\s+/', ' ', $this->getContent($tpl));
	}

}
