<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Options Class
 *
 * @version 2.5.0
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Options extends WooBeWoo_CS_Module {
	private $_tabs = array();
	private $_options = array();
	private $_optionsToCategoires = array(); // For faster search

	/**
	 * init.
	 *
	 * @version 2.5.0
	 */
	public function init() {
		add_action('init', array($this, 'initAllOptValues'), 99); // It should be init after all languages was inited (frame::connectLang)
		WooBeWoo_CS_Dispatcher::addFilter('mainAdminTabs', array($this, 'addAdminTab'));
	}
	public function initAllOptValues() {
		// Just to make sure - that we loaded all default options values
		$this->getAll();
	}
    /**
     * This method provides fast access to options model method get
     * @see optionsModel::get($d)
     */
    public function get($code) {
        return $this->getModel()->get($code);
    }
	/**
     * This method provides fast access to options model method get
     * @see optionsModel::get($d)
     */
	public function isEmpty($code) {
		return $this->getModel()->isEmpty($code);
	}
	public function getAllowedPublicOptions() {
		$allowKeys = array('add_love_link', 'disable_autosave');
		$res = array();
		foreach($allowKeys as $k) {
			$res[ $k ] = $this->get($k);
		}
		return $res;
	}

	/**
	 * getAdminPage.
	 *
	 * @version 2.5.0
	 */
	public function getAdminPage() {
		if(!WooBeWoo_CS_Installer::isUsed()) {
			WooBeWoo_CS_Installer::setUsed(); // Mark plugin as used - only one time
		}
		return $this->getView()->getAdminPage();
	}
	/**
	 * addAdminTab.
	 *
	 * @version 2.4.0
	 */
	public function addAdminTab($tabs) {
		$tabs['settings'] = array(
			'label' => __('Settings', 'woo-currency'), 'callback' => array($this, 'getSettingsTabContent'), 'fa_icon' => 'fa-gear', 'sort_order' => 30,
		);
		return $tabs;
	}
	public function getSettingsTabContent() {
		return $this->getView()->getSettingsTabContent();
	}
	/**
	 * getTabs.
	 *
	 * @version 2.5.0
	 */
	public function getTabs() {
		if(empty($this->_tabs)) {
			$this->_tabs = WooBeWoo_CS_Dispatcher::applyFilters('mainAdminTabs', array());
			foreach($this->_tabs as $tabKey => $tab) {
				if(!isset($this->_tabs[ $tabKey ]['url'])) {
					$this->_tabs[ $tabKey ]['url'] = $this->getTabUrl( $tabKey );
				}
			}
			uasort($this->_tabs, array($this, 'sortTabsClb'));
		}
		return $this->_tabs;
	}
	public function sortTabsClb($a, $b) {
		if(isset($a['sort_order']) && isset($b['sort_order'])) {
			if($a['sort_order'] > $b['sort_order'])
				return 1;
			if($a['sort_order'] < $b['sort_order'])
				return -1;
		}
		return 0;
	}
	public function getTab($tabKey) {
		$this->getTabs();
		return isset($this->_tabs[ $tabKey ]) ? $this->_tabs[ $tabKey ] : false;
	}
	public function getTabContent() {
		return $this->getView()->getTabContent();
	}
	/**
	 * getActiveTab.
	 *
	 * @version 2.5.0
	 */
	public function getActiveTab() {
		$reqTab = sanitize_text_field(WooBeWoo_CS_Req::getVar('tab'));
		return empty($reqTab) ? 'settings' : $reqTab;
	}
	/**
	 * getTabUrl.
	 *
	 * @version 2.5.0
	 */
	public function getTabUrl($tab = '') {
		static $mainUrl;
		if(empty($mainUrl)) {
			$mainUrl = WooBeWoo_CS_Frame::_()->getModule('adminmenu')->getMainLink();
		}
		return empty($tab) ? $mainUrl : $mainUrl. '&tab='. $tab;
	}
	public function getRolesList() {
		if(!function_exists('get_editable_roles')) {
			require_once( ABSPATH . '/wp-admin/includes/user.php' );
		}
		return get_editable_roles();
	}
	public function getAvailableUserRolesSelect() {
		$rolesList = $this->getRolesList();
		$rolesListForSelect = array();
		foreach($rolesList as $rKey => $rData) {
			$rolesListForSelect[ $rKey ] = $rData['name'];
		}
		return $rolesListForSelect;
	}
	/**
	 * getAll.
	 *
	 * @version 2.5.0
	 */
	public function getAll() {
		if(empty($this->_options)) {
			$defSendmailPath = @ini_get('sendmail_path');
			 if (empty($defSendmailPath) && !stristr($defSendmailPath, 'sendmail')) {
				$defSendmailPath = '/usr/sbin/sendmail';
			}
			$this->_options = WooBeWoo_CS_Dispatcher::applyFilters('optionsDefine', array(
				'general' => array(
					'label' => __('General', 'woo-currency'),
					'opts' => array(
						'access_roles' => array('label' => __('User role can use plugin', 'woo-currency'), 'desc' => __('User with next roles will have access to whole plugin from admin area.', 'woo-currency'), 'def' => 'administrator', 'html' => 'selectlist', 'options' => array($this, 'getAvailableUserRolesSelect'), 'pro' => '', 'attrs' => 'style="display: none;"'),
					),
				),
			));
			$isPro = WooBeWoo_CS_Frame::_()->getModule('promo')->isPro();
			foreach($this->_options as $catKey => $cData) {
				foreach($cData['opts'] as $optKey => $opt) {
					$this->_optionsToCategoires[ $optKey ] = $catKey;
					if(isset($opt['pro']) && !$isPro) {
						$this->_options[ $catKey ]['opts'][ $optKey ]['pro'] = WooBeWoo_CS_Frame::_()->getModule('promo')->generateMainLink('utm_source=plugin&utm_medium='. $optKey. '&utm_campaign=woo-currency');
					}
				}
			}
			$this->getModel()->fillInValues( $this->_options );
		}
		return $this->_options;
	}
	public function getFullCat($cat) {
		$this->getAll();
		return isset($this->_options[ $cat ]) ? $this->_options[ $cat ] : false;
	}
	public function getCatOpts($cat) {
		$opts = $this->getFullCat($cat);
		return $opts ? $opts['opts'] : false;
	}
}

