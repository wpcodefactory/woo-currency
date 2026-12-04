<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Errors Class
 *
 * @version 2.4.3
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Errors {
    const FATAL = 'fatal';
    const MOD_INSTALL = 'mod_install';
    static private $errors = array();
    static private $haveErrors = false;
    
    static public $current = array();
    static public $displayed = false;
    
    static public function push($error, $type = 'common') {
        if(!isset(self::$errors[$type]))
            self::$errors[$type] = array();
        if(is_array($error))
            self::$errors[$type] = array_merge(self::$errors[$type], $error);
        else
            self::$errors[$type][] = $error;
        self::$haveErrors = true;
        
        if($type == 'session') 
            self::setSession(self::$errors[$type]);
    }
    /**
     * setSession.
     *
     * @version 2.4.3
     */
    static public function setSession($error) {
        $sesErrors = self::getSession();
        if(empty($sesErrors))
            $sesErrors = array();
        if(is_array($error))
            $sesErrors = array_merge($sesErrors, $error);
        else
            $sesErrors[] = $error;
        WooBeWoo_CS_Req::setVar('sesErrors', $sesErrors, 'session');
    }
    /**
     * init.
     *
     * @version 2.4.3
     */
    static public function init() {
        $wcuErrors = WooBeWoo_CS_Req::getVar('wcuErrors');
        if(!empty($wcuErrors)) {
            if(!is_array($wcuErrors)) {
                $wcuErrors = array( $wcuErrors );
            }
            $wcuErrors = array_map('htmlspecialchars', array_map('stripslashes', array_map('trim', $wcuErrors)));
            if(!empty($wcuErrors)) {
                self::$current = $wcuErrors;
				if(is_admin()) {
					add_action('admin_notices', array('WooBeWoo_CS_Errors', 'showAdminErrors'));
				} else {
					add_filter('the_content', array('WooBeWoo_CS_Errors', 'appendErrorsContent'), 99999);
				}
            }
        }
    }

	/**
	 * showAdminErrors.
	 *
	 * @version 2.4.0
	 */
	static public function showAdminErrors() {
		if ( self::$current ) {
			$html = '';
			foreach ( self::$current as $error ) {
				$html .= '<div class="error"><p><strong style="font-size: 15px;">' . $error . '</strong></p></div>';
			}
			echo wp_kses_post( $html );
		}
	}
    static public function appendErrorsContent($content) {
        if(!self::$displayed && !empty(self::$current)) {
            $content = '<div class="toeErrorMsg">'. implode('<br />', self::$current). '</div>'. $content;
            self::$displayed = true;
        }
        return $content;
    }
    /**
     * getSession.
     *
     * @version 2.4.3
     */
    static public function getSession() {
        return WooBeWoo_CS_Req::getVar('sesErrors', 'session');
    }
    /**
     * clearSession.
     *
     * @version 2.4.3
     */
    static public function clearSession() {
        WooBeWoo_CS_Req::clearVar('sesErrors', 'session');
    }
    static public function get($type = '') {
        $res = array();
        if(!empty(self::$errors)) {
            if(empty($type)) {
                foreach(self::$errors as $e) {
                    foreach($e as $error) {
                        $res[] = $error;
                    }
                }
            } else 
                $res = self::$errors[$type];
        }
        return $res;
    }
    static public function haveErrors($type = '') {
        if(empty($type))
            return self::$haveErrors;
        else
            return isset(self::$errors[$type]);
    }
}

