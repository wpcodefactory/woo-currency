<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Adminmenu Class
 *
 * @version 2.4.3
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Adminmenu extends WooBeWoo_CS_Module {
	protected $_mainSlug = 'woo-currency';
	private $_mainCap = 'manage_options';

	/**
	 * init.
	 *
	 * @version 2.4.3
	 */
    public function init() {
        parent::init();
		add_action('admin_menu', array($this, 'initMenu'), 9);
		$plugName = plugin_basename(WOOBEWOO_CS_DIR. WOOBEWOO_CS_MAIN_FILE);
		add_filter('plugin_action_links_'. $plugName, array($this, 'addSettingsLinkForPlug') );
    }

	/**
	 * addSettingsLinkForPlug.
	 *
	 * @version 2.4.3
	 */
	public function addSettingsLinkForPlug($links) {
		$mainLink = 'http://woobewoo.com/';
		$twitterStatus = sprintf(
			/* Translators: %s: Name. */
			__( 'Cool WordPress plugins from woobewoo.com developers. I tried %s - and this was what I need! #woobewoo.com', 'woo-currency' ),
			WOOBEWOO_CS_WP_PLUGIN_NAME
		);
		array_unshift($links, '<a href="'. $this->getMainLink(). '">'. __('Settings', 'woo-currency'). '</a>');
		array_push($links, '<a title="'. __('More plugins for your WordPress site here!', 'woo-currency'). '" href="'. $mainLink. '" target="_blank">woobewoo.com</a>');
		array_push($links, '<a title="'. __('Spread the word!', 'woo-currency'). '" href="https://www.facebook.com/sharer/sharer.php?u='. urlencode($mainLink). '" target="_blank" class="dashicons-before dashicons-facebook-alt"></a>');
		array_push($links, '<a title="'. __('Spread the word!', 'woo-currency'). '" href="https://twitter.com/home?status='. urlencode($twitterStatus). '" target="_blank" class="dashicons-before dashicons-twitter"></a>');
		array_push($links, '<a title="'. __('Spread the word!', 'woo-currency'). '" href="https://plus.google.com/share?url='. urlencode($mainLink). '" target="_blank" class="dashicons-before dashicons-googleplus"></a>');
		return $links;
	}
	/**
	 * initMenu.
	 *
	 * @version 2.4.3
	 */
	public function initMenu() {
		$mainCap = $this->getMainCap();
		$mainSlug = WooBeWoo_CS_Dispatcher::applyFilters('adminMenuMainSlug', $this->_mainSlug);
		$mainMenuPageOptions = array(
			'page_title' => WOOBEWOO_CS_WP_PLUGIN_NAME,
			'menu_title' => WOOBEWOO_CS_WP_PLUGIN_NAME,
			'capability' => $mainCap,
			'menu_slug' => $mainSlug,
			'function' => array(WooBeWoo_CS_Frame::_()->getModule('options'), 'getAdminPage'));
		$mainMenuPageOptions = WooBeWoo_CS_Dispatcher::applyFilters('adminMenuMainOption', $mainMenuPageOptions);
        add_menu_page($mainMenuPageOptions['page_title'], $mainMenuPageOptions['menu_title'], $mainMenuPageOptions['capability'], $mainMenuPageOptions['menu_slug'], $mainMenuPageOptions['function'], 'dashicons-products');
		//remove duplicated WP menu item
		add_submenu_page($mainMenuPageOptions['menu_slug'], '', '', $mainMenuPageOptions['capability'], $mainMenuPageOptions['menu_slug'], $mainMenuPageOptions['function']);
		$tabs = WooBeWoo_CS_Frame::_()->getModule('options')->getTabs();
		$subMenus = array();
		foreach($tabs as $tKey => $tab) {
			if($tKey == 'main_page') continue;	// Top level menu item - is main page, avoid place it 2 times
			if((isset($tab['hidden']) && $tab['hidden'])
				|| (isset($tab['hidden_for_main']) && $tab['hidden_for_main'])	// Hidden for WP main
				|| (isset($tab['is_main']) && $tab['is_main'])) continue;
			$subMenus[] = array(
				'title' => $tab['label'], 'capability' => $mainCap, 'menu_slug' => 'admin.php?page='. $mainSlug. '&tab='. $tKey, 'function' => '',
			);
		}
		$subMenus = WooBeWoo_CS_Dispatcher::applyFilters('adminMenuOptions', $subMenus);
		foreach($subMenus as $opt) {
			add_submenu_page($mainSlug, $opt['title'], $opt['title'], $opt['capability'], $opt['menu_slug'], $opt['function']);
		}
	}
	/**
	 * getMainLink.
	 *
	 * @version 2.4.3
	 */
	public function getMainLink() {
		return WooBeWoo_CS_Uri::_(array('baseUrl' => admin_url('admin.php'), 'page' => $this->getMainSlug()));
	}
	public function getMainSlug() {
		return $this->_mainSlug;
	}
	/**
	 * getMainCap.
	 *
	 * @version 2.4.3
	 */
	public function getMainCap() {
		return WooBeWoo_CS_Dispatcher::applyFilters('adminMenuAccessCap', $this->_mainCap);
	}
}
