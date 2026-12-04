<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Frame Class
 *
 * @version 2.4.3
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Frame {

	private $_modules    = array();
	private $_tables     = array();
	private $_allModules = array();

	/**
	 * Used to know if we are on one of the plugin pages.
	 *
	 * @var bool
	 */
	private $_inPlugin = false;

	/**
	 * Array to hold all scripts and add them in one time in addScripts method.
	 */
	private $_scripts            = array();
	private $_scriptsInitialized = false;
	private $_styles             = array();
	private $_stylesInitialized  = false;
	private $_useFootAssets      = false;

	private $_scriptsVars = array();
	private $_mod         = '';
	private $_action      = '';

	/**
	 * Object with result of executing non-ajax module request.
	 */
	private $_res    = null;
	private $_orders = array();

	/**
	 * __construct.
	 *
	 * @version 2.4.3
	 */
	public function __construct() {
		$this->_res = woobewoo_cs_toe_create_obj( 'response', array() );
	}

	/**
	 * getInstance.
	 *
	 * @version 2.4.3
	 */
	public static function getInstance() {
		static $instance;
		if ( ! $instance ) {
			$instance = new WooBeWoo_CS_Frame();
		}
		return $instance;
	}

	public static function _() {
		return self::getInstance();
	}

	/**
	 * parseRoute.
	 *
	 * @version 2.4.3
	 */
	public function parseRoute() {
		// Check plugin.
		$pl = WooBeWoo_CS_Req::getVar( 'pl' );
		if ( $pl == WOOBEWOO_CS_CODE ) {
			$mod = WooBeWoo_CS_Req::getMode();
			if ( $mod ) {
				$this->_mod = $mod;
			}
			$action = WooBeWoo_CS_Req::getVar( 'action' );
			if ( $action ) {
				$this->_action = $action;
			}
		}
	}

	public function setMod( $mod ) {
		$this->_mod = $mod;
	}

	public function getMod() {
		return $this->_mod;
	}

	public function setAction( $action ) {
		$this->_action = $action;
	}

	public function getAction() {
		return $this->_action;
	}

	/**
	 * _extractModules.
	 *
	 * @version 2.4.3
	 */
	protected function _extractModules() {
		$activeModules = $this->getTable( 'modules' )
				->innerJoin( $this->getTable( 'modules_type' ), 'type_id' )
				->orderBy( 'id ASC' )
				->get( $this->getTable( 'modules' )->alias() . '.*, ' . $this->getTable( 'modules_type' )->alias() . '.label as type_name' );
		if ( $activeModules ) {
			foreach ( $activeModules as $m ) {
				$code              = $m['code'];
				$moduleLocationDir = WOOBEWOO_CS_MODULES_DIR;
				if (
					! empty( $m['ex_plug_dir'] ) &&
					apply_filters( 'woobewoo_cs_is_pro', false )
				) {
					$moduleLocationDir = WooBeWoo_CS_Utils::getExtModDir( $m['ex_plug_dir'] );
				}
				if ( is_dir( $moduleLocationDir . $code ) ) {
					$this->_allModules[ $m['code'] ] = 1;
					if ( (bool) $m['active'] ) {
						$moduleClass = woobewoo_cs_toe_get_class_name( $code );
						woobewoo_cs_import_class( $moduleClass, $moduleLocationDir . $code . WOOBEWOO_CS_DS . woobewoo_cs_get_class_file_name( $moduleClass ) );
						if ( class_exists( $moduleClass ) ) {
							$this->_modules[ $code ] = new $moduleClass( $m );
							if ( is_dir( $moduleLocationDir . $code . WOOBEWOO_CS_DS . 'tables' ) ) {
								$this->_extractTables( $moduleLocationDir . $code . WOOBEWOO_CS_DS . 'tables' . WOOBEWOO_CS_DS );
							}
						}
					}
				}
			}
		}
	}

	protected function _initModules() {
		if ( ! empty( $this->_modules ) ) {
			foreach ( $this->_modules as $mod ) {
				$mod->init();
			}
		}
	}

	/**
	 * Init.
	 *
	 * @version 2.4.3
	 */
	public function init() {
		WooBeWoo_CS_Req::init();
		$this->_extractTables();
		$this->_extractModules();

		$this->_initModules();

		WooBeWoo_CS_Dispatcher::doAction( 'afterModulesInit' );

		WooBeWoo_CS_Mod_Installer::checkActivationMessages();

		$this->_execModules();

		$addAssetsAction = $this->usePackAssets() && ! is_admin() ? 'wp_footer' : 'init';

		add_action( $addAssetsAction, array( $this, 'addScripts' ) );
		add_action( $addAssetsAction, array( $this, 'addStyles' ) );
	}

	/**
	 * Check permissions for action in controller by $code and made corresponding action.
	 *
	 * @version 2.4.0
	 *
	 * @param string $code   Code of controller that need to be checked.
	 * @param string $action Action that need to be checked.
	 *
	 * @return bool true if ok, else - should exit from application.
	 */
	public function checkPermissions( $code, $action ) {
		if ( $this->havePermissions( $code, $action ) ) {
			return true;
		} else {
			wp_die( esc_html__( 'You have no permissions to view this page', 'woo-currency' ) );
		}
	}

	/**
	 * Check permissions for action in controller by $code.
	 *
	 * @version 2.4.3
	 *
	 * @param string $code   Code of controller that need to be checked.
	 * @param string $action Action that need to be checked.
	 *
	 * @return bool true if ok, else - false.
	 */
	public function havePermissions( $code, $action ) {
		$res    = false;
		$mod    = $this->getModule( $code );
		$action = strtolower( $action );
		if ( $mod ) {
			$permissions = $mod->getController()->getPermissions();
			if ( ! empty( $permissions ) ) {  // Special permissions.
				if ( isset( $permissions[ WOOBEWOO_CS_METHODS ] )
					&& ! empty( $permissions[ WOOBEWOO_CS_METHODS ] )
				) {
					foreach ( $permissions[ WOOBEWOO_CS_METHODS ] as $method => $permissions ) { // Make case-insensitive.
						$permissions[ WOOBEWOO_CS_METHODS ][ strtolower( $method ) ] = $permissions;
					}
					if ( array_key_exists( $action, $permissions[ WOOBEWOO_CS_METHODS ] ) ) { // Permission for this method exists.
						$currentUserPosition = self::_()->getModule( 'user' )->getCurrentUserPosition();
						if ( ( is_array( $permissions[ WOOBEWOO_CS_METHODS ][ $action ] ) && in_array( $currentUserPosition, $permissions[ WOOBEWOO_CS_METHODS ][ $action ] ) )
							|| ( ! is_array( $permissions[ WOOBEWOO_CS_METHODS ][ $action ] ) && $permissions[ WOOBEWOO_CS_METHODS ][ $action ] === $currentUserPosition )
						) {
							$res = true;
						}
					}
				}
				if ( isset( $permissions[ WOOBEWOO_CS_USERLEVELS ] )
					&& ! empty( $permissions[ WOOBEWOO_CS_USERLEVELS ] )
				) {
					$currentUserPosition = self::_()->getModule( 'user' )->getCurrentUserPosition();
					// For multi-sites network admin role is undefined, let's do this here.
					if ( is_multisite() && is_admin() && is_super_admin() ) {
						$currentUserPosition = WOOBEWOO_CS_ADMIN;
					}
					foreach ( $permissions[ WOOBEWOO_CS_USERLEVELS ] as $userlevel => $methods ) {
						if ( is_array( $methods ) ) {
							$lowerMethods = array_map( 'strtolower', $methods ); // Make case-insensitive.
							if ( in_array( $action, $lowerMethods ) ) { // Permission for this method exists.
								if ( $currentUserPosition === $userlevel ) {
									$res = true;
								}
								break;
							}
						} else {
							$lowerMethod = strtolower( $methods ); // Make case-insensitive.
							if ( $lowerMethod == $action ) { // Permission for this method exists.
								if ( $currentUserPosition === $userlevel ) {
									$res = true;
								}
								break;
							}
						}
					}
				}
			}
			if ( $res ) { // Additional check for nonces.
				$noncedMethods = $mod->getController()->getNoncedMethods();
				if ( ! empty( $noncedMethods ) ) {
					$noncedMethods = array_map( 'strtolower', $noncedMethods );
					if ( in_array( $action, $noncedMethods ) ) {
						$nonce = isset( $_REQUEST['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['_wpnonce'] ) ) : WooBeWoo_CS_Req::getVar( '_wpnonce' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
						if ( ! wp_verify_nonce( $nonce, $action ) ) {
							die();
						}
					}
				}
			}
		}
		return $res;
	}

	public function getRes() {
		return $this->_res;
	}

	public function execAfterWpInit() {
		$this->_doExec();
	}

	/**
	 * Check if method for module require some special permission. We can detect users permissions only after wp init action was done.
	 *
	 * @version 2.4.3
	 */
	protected function _execOnlyAfterWpInit() {
		$res    = false;
		$mod    = $this->getModule( $this->_mod );
		$action = strtolower( $this->_action );
		if ( $mod ) {
			$permissions = $mod->getController()->getPermissions();
			if ( ! empty( $permissions ) ) {  // Special permissions
				if ( isset( $permissions[ WOOBEWOO_CS_METHODS ] )
					&& ! empty( $permissions[ WOOBEWOO_CS_METHODS ] )
				) {
					foreach ( $permissions[ WOOBEWOO_CS_METHODS ] as $method => $permissions ) { // Make case-insensitive.
						$permissions[ WOOBEWOO_CS_METHODS ][ strtolower( $method ) ] = $permissions;
					}
					if ( array_key_exists( $action, $permissions[ WOOBEWOO_CS_METHODS ] ) ) { // Permission for this method exists.
						$res = true;
					}
				}
				if ( isset( $permissions[ WOOBEWOO_CS_USERLEVELS ] )
					&& ! empty( $permissions[ WOOBEWOO_CS_USERLEVELS ] )
				) {
					$res = true;
				}
			}
		}
		return $res;
	}

	protected function _execModules() {
		if ( $this->_mod ) {
			// If module exist and is active.
			$mod = $this->getModule( $this->_mod );
			if ( $mod && ! empty( $this->_action ) ) {
				if ( $this->_execOnlyAfterWpInit() ) {
					add_action( 'init', array( $this, 'execAfterWpInit' ) );
				} else {
					$this->_doExec();
				}
			}
		}
	}

	/**
	 * _doExec.
	 *
	 * @version 2.4.3
	 */
	protected function _doExec() {
		$mod = $this->getModule( $this->_mod );
		if ( $mod && $this->checkPermissions( $this->_mod, $this->_action ) ) {
			switch ( WooBeWoo_CS_Req::getVar( 'reqType' ) ) {
				case 'ajax':
					add_action( 'wp_ajax_' . $this->_action, array( $mod->getController(), $this->_action ) );
					add_action( 'wp_ajax_nopriv_' . $this->_action, array( $mod->getController(), $this->_action ) );
					break;
				default:
					$this->_res = $mod->exec( $this->_action );
					break;
			}
		}
	}

	/**
	 * _extractTables.
	 *
	 * @version 2.4.3
	 */
	protected function _extractTables( $tablesDir = WOOBEWOO_CS_TABLES_DIR ) {
		$mDirHandle = opendir( $tablesDir );
		while ( ( $file = readdir( $mDirHandle ) ) !== false ) {
			if ( is_file( $tablesDir . $file ) && $file != '.' && $file != '..' && strpos( $file, '.php' ) ) {
				$tableName = preg_replace( '/^class-woobewoo-cs-table-/', '', $file );
				$tableName = str_replace( '-', '_', preg_replace( '/\.php$/', '', $tableName ) );
				$this->_extractTable( $tableName, $tablesDir );
			}
		}
	}

	/**
	 * _extractTable.
	 *
	 * @version 2.4.3
	 */
	protected function _extractTable( $tableName, $tablesDir = WOOBEWOO_CS_TABLES_DIR ) {
		$tableFile = 'class-woobewoo-cs-table-' . str_replace( '_', '-', $tableName ) . '.php';
		woobewoo_cs_import_class( 'noClassNameHere', $tablesDir . $tableFile );
		$this->_tables[ $tableName ] = WooBeWoo_CS_Table::_( $tableName );
	}

	/**
	 * Public alias for _extractTables method.
	 *
	 * @see _extractTables
	 */
	public function extractTables( $tablesDir ) {
		if ( ! empty( $tablesDir ) ) {
			$this->_extractTables( $tablesDir );
		}
	}

	public function exec() {
		/**
		 * @deprecated
		 */
	}

	public function getTables() {
		return $this->_tables;
	}

	/**
	 * Return table by name.
	 *
	 * @version 2.4.3
	 *
	 * @param string $tableName table name in database.
	 *
	 * @return object table.
	 *
	 * @example WooBeWoo_CS_Frame::_()->getTable('products')->getAll()
	 */
	public function getTable( $tableName ) {
		if ( empty( $this->_tables[ $tableName ] ) ) {
			$this->_extractTable( $tableName );
		}
		return $this->_tables[ $tableName ];
	}

	public function getModules( $filter = array() ) {
		$res = array();
		if ( empty( $filter ) ) {
			$res = $this->_modules;
		} else {
			foreach ( $this->_modules as $code => $mod ) {
				if ( isset( $filter['type'] ) ) {
					if ( is_numeric( $filter['type'] ) && $filter['type'] == $mod->getTypeID() ) {
						$res[ $code ] = $mod;
					} elseif ( $filter['type'] == $mod->getType() ) {
						$res[ $code ] = $mod;
					}
				}
			}
		}
		return $res;
	}

	public function getModule( $code ) {
		return ( isset( $this->_modules[ $code ] ) ? $this->_modules[ $code ] : null );
	}

	public function inPlugin() {
		return $this->_inPlugin;
	}

	public function usePackAssets() {
		if ( ! $this->_useFootAssets && $this->getModule( 'options' ) && $this->getModule( 'options' )->get( 'foot_assets' ) ) {
			$this->_useFootAssets = true;
		}
		return $this->_useFootAssets;
	}

	/**
	 * Push data to script array to use it all in addScripts method.
	 *
	 * @version 2.4.3
	 *
	 * @see wp_enqueue_script definition
	 */
	public function addScript( $handle, $src = '', $deps = array(), $ver = false, $in_footer = false, $vars = array() ) {
		$src = empty( $src ) ? $src : WooBeWoo_CS_Uri::_( $src );
		if ( ! $ver ) {
			$ver = WOOBEWOO_CS_VERSION;
		}
		if ( $this->_scriptsInitialized ) {
			wp_enqueue_script( $handle, $src, $deps, $ver, $in_footer );
		} else {
			$this->_scripts[] = array(
				'handle'    => $handle,
				'src'       => $src,
				'deps'      => $deps,
				'ver'       => $ver,
				'in_footer' => $in_footer,
				'vars'      => $vars,
			);
		}
	}

	/**
	 * Add all scripts from _scripts array to worwcuess.
	 */
	public function addScripts() {
		if ( ! empty( $this->_scripts ) ) {
			foreach ( $this->_scripts as $s ) {
				wp_enqueue_script( $s['handle'], $s['src'], $s['deps'], $s['ver'], $s['in_footer'] );

				if ( $s['vars'] || isset( $this->_scriptsVars[ $s['handle'] ] ) ) {
					$vars = array();
					if ( $s['vars'] ) {
						$vars = $s['vars'];
					}
					if ( $this->_scriptsVars[ $s['handle'] ] ) {
						$vars = array_merge( $vars, $this->_scriptsVars[ $s['handle'] ] );
					}
					if ( $vars ) {
						foreach ( $vars as $k => $v ) {
							wp_localize_script( $s['handle'], $k, $v );
						}
					}
				}
			}
		}
		$this->_scriptsInitialized = true;
	}

	public function addJSVar( $script, $name, $val ) {
		if ( $this->_scriptsInitialized ) {
			if ( is_array( $val ) ) {
				wp_localize_script( $script, $name, $val );
			} else {
				$code = "var {$name} = '{$val}';";
				wp_add_inline_script( $script, $code, 'before' );
			}
		} else {
			$this->_scriptsVars[ $script ][ $name ] = $val;
		}
	}

	/**
	 * addStyle.
	 *
	 * @version 2.4.3
	 */
	public function addStyle( $handle, $src = false, $deps = array(), $ver = false, $media = 'all' ) {
		$src = empty( $src ) ? $src : WooBeWoo_CS_Uri::_( $src );
		if ( ! $ver ) {
			$ver = WOOBEWOO_CS_VERSION;
		}
		if ( $this->_stylesInitialized ) {
			wp_enqueue_style( $handle, $src, $deps, $ver, $media );
		} else {
			$this->_styles[] = array(
				'handle' => $handle,
				'src'    => $src,
				'deps'   => $deps,
				'ver'    => $ver,
				'media'  => $media,
			);
		}
	}
	public function addStyles() {
		if ( ! empty( $this->_styles ) ) {
			foreach ( $this->_styles as $s ) {
				wp_enqueue_style( $s['handle'], $s['src'], $s['deps'], $s['ver'], $s['media'] );
			}
		}
		$this->_stylesInitialized = true;
	}

	// Very interesting thing going here...
	public function loadPlugins() {
		require_once ABSPATH . 'wp-includes/pluggable.php';
	}

	public function moduleActive( $code ) {
		return isset( $this->_modules[ $code ] );
	}

	public function moduleExists( $code ) {
		if ( $this->moduleActive( $code ) ) {
			return true;
		}
		return isset( $this->_allModules[ $code ] );
	}

	/**
	 * isTplEditor.
	 *
	 * @version 2.4.3
	 */
	public function isTplEditor() {
		$tplEditor = WooBeWoo_CS_Req::getVar( 'tplEditor' );
		return (bool) $tplEditor;
	}

	/**
	 * This is custom method for each plugin and should be modified if you create copy from this instance.
	 *
	 * @version 2.4.3
	 */
	public function isAdminPlugOptsPage() {
		$page = WooBeWoo_CS_Req::getVar( 'page' );
		$tab  = WooBeWoo_CS_Req::getVar( 'tab' );

		if (
			is_admin() &&
			! empty( $page ) &&
			(
				strpos( $page, self::_()->getModule( 'adminmenu' )->getMainSlug() ) !== false ||
				(
					strpos( $page, 'wc-settings' ) !== false &&
					! empty( $tab ) &&
					strpos( $tab, self::_()->getModule( 'currency' )->getCurrencyTabSlug() ) !== false
				)
			)
		) {
			return true;
		}
		return false;
	}

	public function isAdminPlugPage() {
		if ( $this->isAdminPlugOptsPage() ) {
			return true;
		}
		return false;
	}

	public function licenseDeactivated() {
		return ( ! $this->getModule( 'license' ) && $this->moduleExists( 'license' ) );
	}

	/**
	 * savePluginActivationErrors.
	 *
	 * @version 2.4.3
	 */
	public function savePluginActivationErrors() {
		$output = ob_get_contents();
		if ( ! empty( $output ) ) {
			update_option( WOOBEWOO_CS_CODE . '_plugin_activation_errors', $output );
		}
	}

	/**
	 * getActivationErrors.
	 *
	 * @version 2.4.0
	 */
	public function getActivationErrors() {
		return get_option( WOOBEWOO_CS_CODE . '_plugin_activation_errors' );
	}

	public function getOrder( $id ) {
		if ( ! isset( $this->_orders[ $id ] ) ) {
			if ( ! function_exists( 'wc_get_order' ) ) {
				return false;
			}
			$this->_orders[ $id ] = wc_get_order( $id );
		}
		return $this->_orders[ $id ];
	}
}
