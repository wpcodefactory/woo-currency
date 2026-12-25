<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Templates Class
 *
 * @version 2.5.1
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Templates extends WooBeWoo_CS_Module {

	protected $_styles = array();

	/**
	 * Init.
	 *
	 * @version 2.5.1
	 */
	public function init() {
		if ( is_admin() ) {
			if ( $isAdminPlugOptsPage = WooBeWoo_CS_Frame::_()->isAdminPlugOptsPage() ) {
				$this->loadCoreJs();
				$this->loadAdminCoreJs();
				$this->loadCoreCss();
				add_action( 'admin_enqueue_scripts', array( $this, 'load_selectwoo' ) );
				WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-admin-options', WOOBEWOO_CS_JS_PATH . 'admin.options.js', array(), false, true );
				add_action( 'admin_enqueue_scripts', array( $this, 'loadMediaScripts' ) );
				add_action( 'init', array( $this, 'connectAdditionalAdminAssets' ) );
				// Some common styles - that need to be on all admin pages - be careful with them.
				WooBeWoo_CS_Frame::_()->addStyle( 'woobewoo-for-all-admin-' . WOOBEWOO_CS_CODE, WOOBEWOO_CS_CSS_PATH . 'woobewoo-for-all-admin.css' );
			}
			WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-admin-start', WOOBEWOO_CS_JS_PATH . 'admin.wcu.start.js', array(), false, true );
		}
		parent::init();
	}

	/**
	 * connectAdditionalAdminAssets.
	 *
	 * @version 2.5.1
	 */
	public function connectAdditionalAdminAssets() {
		if ( is_rtl() ) {
			WooBeWoo_CS_Frame::_()->addStyle( 'woobewoo-cs-style-rtl', WOOBEWOO_CS_CSS_PATH . 'style-rtl.css' );
		}
	}

	public function loadMediaScripts() {
		if ( function_exists( 'wp_enqueue_media' ) ) {
			wp_enqueue_media();
		}
	}

	/**
	 * loadAdminCoreJs.
	 *
	 * @version 2.5.1
	 */
	public function loadAdminCoreJs() {
		WooBeWoo_CS_Frame::_()->addScript( 'jquery-ui-dialog' );
		WooBeWoo_CS_Frame::_()->addScript( 'jquery-ui-slider' );
		WooBeWoo_CS_Frame::_()->addScript( 'wp-color-picker' );
		WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-icheck', WOOBEWOO_CS_JS_PATH . 'icheck.min.js' );
		$this->loadTooltipster();
	}

	/**
	 * loadCoreJs.
	 *
	 * @version 2.5.1
	 */
	public function loadCoreJs() {
		static $loaded = false;
		if ( ! $loaded ) {
			WooBeWoo_CS_Frame::_()->addScript( 'jquery' );
			$suf = WOOBEWOO_CS_MINIFY_ASSETS ? '.min' : '';
			WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-common', WOOBEWOO_CS_JS_PATH . 'common' . $suf . '.js' );
			WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-core', WOOBEWOO_CS_JS_PATH . 'core' . $suf . '.js' );

			$ajaxurl = admin_url( 'admin-ajax.php' );
			$jsData  = array(
				'siteUrl'  => WOOBEWOO_CS_SITE_URL,
				'imgPath'  => WOOBEWOO_CS_IMG_PATH,
				'cssPath'  => WOOBEWOO_CS_CSS_PATH,
				'loader'   => WOOBEWOO_CS_LOADER_IMG,
				'close'    => WOOBEWOO_CS_IMG_PATH . 'cross.gif',
				'ajaxurl'  => $ajaxurl,
				'options'  => WooBeWoo_CS_Frame::_()->getModule( 'options' )->getAllowedPublicOptions(),
				'WOOBEWOO_CS_CODE' => WOOBEWOO_CS_CODE,
				'jsPath'   => WOOBEWOO_CS_JS_PATH,
			);
			if ( is_admin() ) {
				$jsData['isPro']     = WooBeWoo_CS_Frame::_()->getModule( 'promo' )->isPro();
				$jsData['mainLink']  = WooBeWoo_CS_Frame::_()->getModule( 'promo' )->getMainLink();
				$jsData['isPreview'] = true;
				$jsData['ajaxNonce'] = wp_create_nonce( 'woobewoo_cs_ajax_nonce' );
			}
			$jsData = WooBeWoo_CS_Dispatcher::applyFilters( 'jsInitVariables', $jsData );
			WooBeWoo_CS_Frame::_()->addJSVar( 'woobewoo-cs-core', 'WOOBEWOO_CS_DATA', $jsData );
			$loaded = true;
		}
	}

	/**
	 * loadTooltipster.
	 *
	 * @version 2.5.1
	 */
	public function loadTooltipster() {
		WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-tooltipster', WooBeWoo_CS_Frame::_()->getModule( 'templates' )->getModPath() . 'lib/tooltipster/jquery.tooltipster.min.js' );
		WooBeWoo_CS_Frame::_()->addStyle( 'woobewoo-cs-tooltipster', WooBeWoo_CS_Frame::_()->getModule( 'templates' )->getModPath() . 'lib/tooltipster/tooltipster.css' );
	}

	/**
	 * loadSlimscroll.
	 *
	 * @version 2.5.1
	 */
	public function loadSlimscroll() {
		WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-jquery-slimscroll', WOOBEWOO_CS_JS_PATH . 'slimscroll.min.js' );
	}

	/**
	 * loadCoreCss.
	 *
	 * @version 2.5.0
	 */
	public function loadCoreCss() {
		$this->_styles = array(
			'styleWcu'         => array(
				'path' => WOOBEWOO_CS_CSS_PATH . 'style.css',
				'for'  => 'admin',
			),
			'woobewoo-uiWcu'   => array(
				'path' => WOOBEWOO_CS_CSS_PATH . 'woobewoo-ui.css',
				'for'  => 'admin',
			),
			'dashicons'        => array( 'for' => 'admin' ),
			'bootstrap-alerts' => array(
				'path' => WOOBEWOO_CS_CSS_PATH . 'bootstrap-alerts.css',
				'for'  => 'admin',
			),
			'icheck'           => array(
				'path' => WOOBEWOO_CS_CSS_PATH . 'jquery.icheck.css',
				'for'  => 'admin',
			),
			'wp-color-picker'  => array( 'for' => 'admin' ),
		);
		foreach ( $this->_styles as $s => $sInfo ) {
			if ( ! empty( $sInfo['path'] ) ) {
				WooBeWoo_CS_Frame::_()->addStyle( $s, $sInfo['path'] );
			} else {
				WooBeWoo_CS_Frame::_()->addStyle( $s );
			}
		}
		$this->loadFontAwesome();
	}

	/**
	 * loadJqueryUi.
	 *
	 * @version 2.5.1
	 */
	public function loadJqueryUi() {
		static $loaded = false;
		if ( ! $loaded ) {
			WooBeWoo_CS_Frame::_()->addStyle( 'woobewoo-cs-jquery-ui', WOOBEWOO_CS_CSS_PATH . 'jquery-ui.min.css' );
			WooBeWoo_CS_Frame::_()->addStyle( 'woobewoo-cs-jquery-ui-structure', WOOBEWOO_CS_CSS_PATH . 'jquery-ui.structure.min.css' );
			WooBeWoo_CS_Frame::_()->addStyle( 'woobewoo-cs-jquery-ui-theme', WOOBEWOO_CS_CSS_PATH . 'jquery-ui.theme.min.css' );
			WooBeWoo_CS_Frame::_()->addStyle( 'woobewoo-cs-jquery-slider', WOOBEWOO_CS_CSS_PATH . 'jquery-slider.css' );
			$loaded = true;
		}
	}

	/**
	 * loadJqGrid.
	 *
	 * @version 2.5.1
	 */
	public function loadJqGrid() {
		static $loaded = false;
		if ( ! $loaded ) {
			$this->loadJqueryUi();
			WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-jq-grid', WooBeWoo_CS_Frame::_()->getModule( 'templates' )->getModPath() . 'lib/jqgrid/jquery.jqGrid.min.js' );
			WooBeWoo_CS_Frame::_()->addStyle( 'woobewoo-cs-jq-grid', WooBeWoo_CS_Frame::_()->getModule( 'templates' )->getModPath() . 'lib/jqgrid/ui.jqgrid.css' );
			$langToLoad       = WooBeWoo_CS_Utils::getLangCode2Letter();
			$availableLocales = array( 'ar', 'bg', 'bg1251', 'cat', 'cn', 'cs', 'da', 'de', 'dk', 'el', 'en', 'es', 'fa', 'fi', 'fr', 'gl', 'he', 'hr', 'hr1250', 'hu', 'id', 'is', 'it', 'ja', 'kr', 'lt', 'mne', 'nl', 'no', 'pl', 'pt', 'pt', 'ro', 'ru', 'sk', 'sr', 'sr', 'sv', 'th', 'tr', 'tw', 'ua', 'vi' );
			if ( ! in_array( $langToLoad, $availableLocales ) ) {
				$langToLoad = 'en';
			}
			WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-jq-grid-lang', WooBeWoo_CS_Frame::_()->getModule( 'templates' )->getModPath() . 'lib/jqgrid/i18n/grid.locale-' . $langToLoad . '.js' );
			$loaded = true;
		}
	}

	/**
	 * loadFontAwesome.
	 *
	 * @version 2.5.1
	 */
	public function loadFontAwesome() {
		WooBeWoo_CS_Frame::_()->addStyle( 'woobewoo-cs-font-awesome', WooBeWoo_CS_Frame::_()->getModule( 'templates' )->getModPath() . 'css/font-awesome.min.css' );
	}

	/**
	 * Load selectWoo.
	 *
	 * @version 2.4.0
	 * @since   2.4.0
	 */
	public function load_selectwoo() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		wp_enqueue_script( 'selectWoo' );
		wp_enqueue_style( 'select2' );
	}

	/**
	 * loadDatePicker.
	 *
	 * @version 2.5.0
	 */
	public function loadDatePicker() {
		WooBeWoo_CS_Frame::_()->addScript( 'jquery-ui-datepicker' );
	}

	/**
	 * loadJqplot.
	 *
	 * @version 2.5.1
	 */
	public function loadJqplot() {
		static $loaded = false;
		if ( ! $loaded ) {
			$jqplotDir = WooBeWoo_CS_Frame::_()->getModule( 'templates' )->getModPath() . 'lib/jqplot/';

			WooBeWoo_CS_Frame::_()->addStyle( 'woobewoo-cs-jquery-jqplot', $jqplotDir . 'jquery.jqplot.min.css' );

			WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-jplot', $jqplotDir . 'jquery.jqplot.min.js' );
			WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-jqplot-canvasAxisLabelRenderer', $jqplotDir . 'jqplot.canvasAxisLabelRenderer.min.js' );
			WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-jqplot-canvasTextRenderer', $jqplotDir . 'jqplot.canvasTextRenderer.min.js' );
			WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-jqplot-dateAxisRenderer', $jqplotDir . 'jqplot.dateAxisRenderer.min.js' );
			WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-jqplot-canvasAxisTickRenderer', $jqplotDir . 'jqplot.canvasAxisTickRenderer.min.js' );
			WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-jqplot-highlighter', $jqplotDir . 'jqplot.highlighter.min.js' );
			WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-jqplot-cursor', $jqplotDir . 'jqplot.cursor.min.js' );
			WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-jqplot-barRenderer', $jqplotDir . 'jqplot.barRenderer.min.js' );
			WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-jqplot-categoryAxisRenderer', $jqplotDir . 'jqplot.categoryAxisRenderer.min.js' );
			WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-jqplot-pointLabels', $jqplotDir . 'jqplot.pointLabels.min.js' );
			WooBeWoo_CS_Frame::_()->addScript( 'woobewoo-cs-jqplot-pieRenderer', $jqplotDir . 'jqplot.pieRenderer.min.js' );
			$loaded = true;
		}
	}

	/**
	 * loadSortable.
	 *
	 * @version 2.5.0
	 */
	public function loadSortable() {
		static $loaded = false;
		if ( ! $loaded ) {
			WooBeWoo_CS_Frame::_()->addScript( 'jquery-ui-core' );
			WooBeWoo_CS_Frame::_()->addScript( 'jquery-ui-widget' );
			WooBeWoo_CS_Frame::_()->addScript( 'jquery-ui-mouse' );

			WooBeWoo_CS_Frame::_()->addScript( 'jquery-ui-draggable' );
			WooBeWoo_CS_Frame::_()->addScript( 'jquery-ui-sortable' );
			$loaded = true;
		}
	}

	/**
	 * loadMagicAnims.
	 *
	 * @version 2.5.1
	 */
	public function loadMagicAnims() {
		static $loaded = false;
		if ( ! $loaded ) {
			WooBeWoo_CS_Frame::_()->addStyle( 'woobewoo-cs-magic-anim', WooBeWoo_CS_Frame::_()->getModule( 'templates' )->getModPath() . 'css/magic.min.css' );
			$loaded = true;
		}
	}

	/**
	 * loadBootstrapSimple.
	 *
	 * @version 2.5.1
	 */
	public function loadBootstrapSimple() {
		static $loaded = false;
		if ( ! $loaded ) {
			WooBeWoo_CS_Frame::_()->addStyle( 'woobewoo-cs-bootstrap-simple', WOOBEWOO_CS_CSS_PATH . 'bootstrap-simple.css' );
			$loaded = true;
		}
	}
}
