<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_User Class
 *
 * @version 2.5.0
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_User extends WooBeWoo_CS_Module {
	protected $_data = array();
    protected $_curentID = 0;
	protected $_dataLoaded = false;

    public function loadUserData() {
        return $this->getCurrent();
    }
    /**
     * isAdmin.
     *
     * @version 2.5.0
     */
    public function isAdmin() {
		if(!function_exists('wp_get_current_user')) {
			WooBeWoo_CS_Frame::_()->loadPlugins();
		}
        return current_user_can( WooBeWoo_CS_Frame::_()->getModule('adminmenu')->getMainCap() );
    }

	/**
	 * getCurrentUserPosition.
	 *
	 * @version 2.5.0
	 */
	public function getCurrentUserPosition() {
		if($this->isAdmin())
			return WOOBEWOO_CS_ADMIN;
		else if($this->getCurrentID())
			return WOOBEWOO_CS_LOGGED;
		else
			return WOOBEWOO_CS_GUEST;
	}
    public function getCurrent() {
		return wp_get_current_user();
    }

    public function getCurrentID() {
		$this->_loadUserData();
		return $this->_curentID;
    }
	/**
	 * _loadUserData.
	 *
	 * @version 2.5.0
	 */
	protected function _loadUserData() {
		if(!$this->_dataLoaded) {
			if(!function_exists('wp_get_current_user')) WooBeWoo_CS_Frame::_()->loadPlugins();
				$user = wp_get_current_user();
			$this->_data = $user->data;
			$this->_curentID = $user->ID;
			$this->_dataLoaded = true;
		}
	}
	/**
	 * getAdminsList.
	 *
	 * @version 2.5.0
	 */
	public function getAdminsList() {
		global $wpdb;
		$admins = WooBeWoo_CS_Db::get('SELECT * FROM #__users
			INNER JOIN #__usermeta ON #__users.ID = #__usermeta.user_id
			WHERE #__usermeta.meta_key = "#__capabilities" AND #__usermeta.meta_value LIKE "%administrator%"');
		return $admins;
	}
	public function isLoggedIn() {
		return is_user_logged_in();
	}
}

