<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Mod_Installer Class
 *
 * @version 2.5.0
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Mod_Installer {
    static private $_current = array();
    /**
     * Install new WooBeWoo_CS_Module into plugin.
     *
     * @version 2.5.0
     *
     * @param string $module new WooBeWoo_CS_Module data (@see classes/tables/class-woobewoo-cs-table-modules.php)
     * @param string $path path to the main plugin file from what module is installed
     * @return bool true - if install success, else - false
     */
    static public function install($module, $path) {
        $exPlugDest = explode('plugins', $path);
        if(!empty($exPlugDest[1])) {
            $module['ex_plug_dir'] = str_replace(WOOBEWOO_CS_DS, '', $exPlugDest[1]);
        }
        $path = $path. WOOBEWOO_CS_DS. $module['code'];
        if(!empty($module) && !empty($path) && is_dir($path)) {
            if(self::isModule($path)) {
                $filesMoved = false;
                if(empty($module['ex_plug_dir']))
                    $filesMoved = self::moveFiles($module['code'], $path);
                else
                    $filesMoved = true;     //Those modules doesn't need to move their files
                if($filesMoved) {
                    if(WooBeWoo_CS_Frame::_()->getTable('modules')->exists($module['code'], 'code')) {
                        WooBeWoo_CS_Frame::_()->getTable('modules')->delete(array('code' => $module['code']));
                    }
					if($module['code'] != 'license')
						$module['active'] = 0;
                    WooBeWoo_CS_Frame::_()->getTable('modules')->insert($module);
                    self::_runModuleInstall($module);
                    self::_installTables($module);
                    return true;
                } else {
	                WooBeWoo_CS_Errors::push(
						sprintf(
							/* Translators: %s: Code. */
							__( 'Move files for %s failed', 'woo-currency' ),
							$module['code']
						),
						WooBeWoo_CS_Errors::MOD_INSTALL
	                );
                }
            } else
	            WooBeWoo_CS_Errors::push(
					sprintf(
						/* Translators: %s: Code. */
						__( '%s is not plugin module', 'woo-currency' ),
						$module['code']
					),
					WooBeWoo_CS_Errors::MOD_INSTALL
	            );
        }
        return false;
    }
    /**
     * _runModuleInstall.
     *
     * @version 2.5.0
     */
    static protected function _runModuleInstall($module, $action = 'install') {
        $moduleLocationDir = WOOBEWOO_CS_MODULES_DIR;
        if(!empty($module['ex_plug_dir']))
            $moduleLocationDir = WooBeWoo_CS_Utils::getPluginDir( $module['ex_plug_dir'] );
        if(is_dir($moduleLocationDir. $module['code'])) {
            $moduleClass = woobewoo_cs_toe_get_class_name($module['code']);
			if(!class_exists($moduleClass)) {
				woobewoo_cs_import_class($moduleClass, $moduleLocationDir. $module['code']. WOOBEWOO_CS_DS. woobewoo_cs_get_class_file_name($moduleClass));
			}
            $moduleObj = new $moduleClass($module);
            if($moduleObj) {
                $moduleObj->$action();
            }
        }
    }
    /**
     * Check whether is or no module in given path
     * @param string $path path to the module
     * @return bool true if it is module, else - false
     */
    static public function isModule($path) {
        return true;
    }
    /**
     * Move files to plugin modules directory.
     *
     * @version 2.5.0
     *
     * @param string $code code for module
     * @param string $path path from what module will be moved
     * @return bool is success - true, else - false
     */
	static public function moveFiles( $code, $path ) {
		if ( ! is_dir( WOOBEWOO_CS_MODULES_DIR . $code ) ) {
			if ( wp_mkdir_p( WOOBEWOO_CS_MODULES_DIR . $code ) ) {
				WooBeWoo_CS_Utils::copyDirectories( $path, WOOBEWOO_CS_MODULES_DIR . $code );

				return true;
			} else {
				WooBeWoo_CS_Errors::push(
					sprintf(
						/* Translators: %s: Directory path. */
						__( 'Cannot create module directory. Try to set permission to %s directory 755 or 777', 'woo-currency' ),
						WOOBEWOO_CS_MODULES_DIR
					)
				);
			}
		} else {
			return true;
		}

		return false;
	}
    /**
     * _getPluginLocations.
     *
     * @version 2.5.0
     */
    static private function _getPluginLocations() {
        $locations = array();
        $plug = WooBeWoo_CS_Req::getVar('plugin');
        if(empty($plug)) {
            $plug = WooBeWoo_CS_Req::getVar('checked');
            $plug = $plug[0];
        }
        $locations['plugPath'] = plugin_basename( trim( $plug ) );
        $locations['plugDir'] = dirname(WP_PLUGIN_DIR. WOOBEWOO_CS_DS. $locations['plugPath']);
		$locations['plugMainFile'] = WP_PLUGIN_DIR. WOOBEWOO_CS_DS. $locations['plugPath'];
        $locations['xmlPath'] = $locations['plugDir']. WOOBEWOO_CS_DS. 'install.xml';
        return $locations;
    }

	/**
	 * _getModulesFromXml.
	 *
	 * @version 2.5.0
	 */
    static private function _getModulesFromXml($xmlPath) {
        if($xml = WooBeWoo_CS_Utils::getXml($xmlPath)) {
            if(isset($xml->modules) && isset($xml->modules->mod)) {
                $modules = array();
                $xmlMods = $xml->modules->children();
                foreach($xmlMods->mod as $mod) {
                    $modules[] = $mod;
                }
                if(empty($modules))
                    WooBeWoo_CS_Errors::push(__('No modules were found in XML file', 'woo-currency'), WooBeWoo_CS_Errors::MOD_INSTALL);
                else
                    return $modules;
            } else
                WooBeWoo_CS_Errors::push(__('Invalid XML file', 'woo-currency'), WooBeWoo_CS_Errors::MOD_INSTALL);
        } else
            WooBeWoo_CS_Errors::push(__('No XML file were found', 'woo-currency'), WooBeWoo_CS_Errors::MOD_INSTALL);
        return false;
    }

	/**
	 * Check whether modules is installed or not, if not and must be activated - install it.
	 *
	 * @param array $codes array with modules data to store in database
	 * @param string $path path to plugin file where modules is stored (__FILE__ for example)
	 *
	 * @return bool true if check ok, else - false
	 * @version 2.5.0
	 */
	static public function check( $extPlugName = '' ) {
		if ( WOOBEWOO_CS_TEST_MODE ) {
			add_action( 'activated_plugin', array( WooBeWoo_CS_Frame::_(), 'savePluginActivationErrors' ) );
		}
		$locations = self::_getPluginLocations();
		if ( $modules = self::_getModulesFromXml( $locations['xmlPath'] ) ) {
			foreach ( $modules as $m ) {
				$modDataArr = WooBeWoo_CS_Utils::xmlNodeAttrsToArr( $m );
				if ( ! empty( $modDataArr ) ) {
					//If module Exists - just activate it, we can't check this using WooBeWoo_CS_Frame::moduleExists because this will not work for multy-site WP
					if ( WooBeWoo_CS_Frame::_()->getTable( 'modules' )->exists( $modDataArr['code'], 'code' ) /*WooBeWoo_CS_Frame::_()->moduleExists($modDataArr['code'])*/ ) {
						self::activate( $modDataArr );
					} else {                                           //  if not - install it
						if ( ! self::install( $modDataArr, $locations['plugDir'] ) ) {
							WooBeWoo_CS_Errors::push(
								sprintf(
									/* Translators: %s: Code. */
									__( 'Install %s failed', 'woo-currency' ),
									$modDataArr['code']
								),
								WooBeWoo_CS_Errors::MOD_INSTALL
							);
						}
					}
				}
			}
		} else {
			WooBeWoo_CS_Errors::push( __( 'Error Activate module', 'woo-currency' ), WooBeWoo_CS_Errors::MOD_INSTALL );
		}
		if ( WooBeWoo_CS_Errors::haveErrors( WooBeWoo_CS_Errors::MOD_INSTALL ) ) {
			self::displayErrors();

			return false;
		}
		update_option( WOOBEWOO_CS_CODE . '_full_installed', 1 );

		return true;
	}
    /**
	 * Public alias for _getCheckRegPlugs()
	 */
	/**
	 * We will run this each time plugin start to check modules activation messages
	 */
	static public function checkActivationMessages() {

	}
    /**
     * Deactivate module after deactivating external plugin.
     *
     * @version 2.5.0
     */
    static public function deactivate() {
        $locations = self::_getPluginLocations();
        if($modules = self::_getModulesFromXml($locations['xmlPath'])) {
            foreach($modules as $m) {
                $modDataArr = WooBeWoo_CS_Utils::xmlNodeAttrsToArr($m);
                if(WooBeWoo_CS_Frame::_()->moduleActive($modDataArr['code'])) { //If module is active - then deacivate it
                    if(WooBeWoo_CS_Frame::_()->getModule('options')->getModel('modules')->put(array(
                        'id' => WooBeWoo_CS_Frame::_()->getModule($modDataArr['code'])->getID(),
                        'active' => 0,
                    ))->error) {
                        WooBeWoo_CS_Errors::push(__('Error Deactivation module', 'woo-currency'), WooBeWoo_CS_Errors::MOD_INSTALL);
                    }
                }
            }
        }
        if(WooBeWoo_CS_Errors::haveErrors(WooBeWoo_CS_Errors::MOD_INSTALL)) {
            self::displayErrors(false);
            return false;
        }
        return true;
    }
	/**
	 * activate.
	 *
	 * @version 2.5.0
	 */
    static public function activate($modDataArr) {
        $locations = self::_getPluginLocations();
        if($modules = self::_getModulesFromXml($locations['xmlPath'])) {
            foreach($modules as $m) {
                $modDataArr = WooBeWoo_CS_Utils::xmlNodeAttrsToArr($m);
                if(!WooBeWoo_CS_Frame::_()->moduleActive($modDataArr['code'])) { //If module is not active - then acivate it
                    if(WooBeWoo_CS_Frame::_()->getModule('options')->getModel('modules')->put(array(
                        'code' => $modDataArr['code'],
                        'active' => 1,
                    ))->error) {
                        WooBeWoo_CS_Errors::push(__('Error Activating module', 'woo-currency'), WooBeWoo_CS_Errors::MOD_INSTALL);
                    } else {
						$dbModData = WooBeWoo_CS_Frame::_()->getModule('options')->getModel('modules')->get(array('code' => $modDataArr['code']));
						if(!empty($dbModData) && !empty($dbModData[0])) {
							$modDataArr['ex_plug_dir'] = $dbModData[0]['ex_plug_dir'];
						}
						self::_runModuleInstall($modDataArr, 'activate');
					}
                }
            }
        }
    } 
    /**
     * Display all errors for module installer, must be used ONLY if You realy need it.
     *
     * @version 2.5.0
     */
	static public function displayErrors( $exit = true ) {
		$errors = WooBeWoo_CS_Errors::get( WooBeWoo_CS_Errors::MOD_INSTALL );
		foreach ( $errors as $e ) {
			echo '<b style="color: red;">' . esc_html( $e ) . '</b><br />';
		}
		if ( $exit ) {
			exit();
		}
	}
    /**
     * uninstall.
     *
     * @version 2.5.0
     */
    static public function uninstall() {
        $locations = self::_getPluginLocations();
        if($modules = self::_getModulesFromXml($locations['xmlPath'])) {
            foreach($modules as $m) {
                $modDataArr = WooBeWoo_CS_Utils::xmlNodeAttrsToArr($m);
                self::_uninstallTables($modDataArr);
                WooBeWoo_CS_Frame::_()->getModule('options')->getModel('modules')->delete(array('code' => $modDataArr['code']));
                WooBeWoo_CS_Utils::deleteDir(WOOBEWOO_CS_MODULES_DIR. $modDataArr['code']);
            }
        }
    }
    /**
     * _uninstallTables.
     *
     * @version 2.5.0
     */
    static protected  function _uninstallTables($module) {
        if(is_dir(WOOBEWOO_CS_MODULES_DIR. $module['code']. WOOBEWOO_CS_DS. 'tables')) {
            $tableFiles = WooBeWoo_CS_Utils::getFilesList(WOOBEWOO_CS_MODULES_DIR. $module['code']. WOOBEWOO_CS_DS. 'tables');
            if(!empty($tableNames)) {
                foreach($tableFiles as $file) {
                    $tableName = str_replace('.php', '', $file);
                    if(WooBeWoo_CS_Frame::_()->getTable($tableName))
                        WooBeWoo_CS_Frame::_()->getTable($tableName)->uninstall();
                }
            }
        }
    }
    /**
     * _installTables.
     *
     * @version 2.5.0
     */
    static public function _installTables($module, $action = 'install') {
		$modDir = empty($module['ex_plug_dir']) ? 
            WOOBEWOO_CS_MODULES_DIR. $module['code']. WOOBEWOO_CS_DS :
            WooBeWoo_CS_Utils::getPluginDir($module['ex_plug_dir']). $module['code']. WOOBEWOO_CS_DS;
        if(is_dir($modDir. 'tables')) {
            $tableFiles = WooBeWoo_CS_Utils::getFilesList($modDir. 'tables');
            if(!empty($tableFiles)) {
                WooBeWoo_CS_Frame::_()->extractTables($modDir. 'tables'. WOOBEWOO_CS_DS);
                foreach($tableFiles as $file) {
                    $tableName = str_replace('.php', '', $file);
                    if(WooBeWoo_CS_Frame::_()->getTable($tableName))
                        WooBeWoo_CS_Frame::_()->getTable($tableName)->$action();
                }
            }
        }
    }
}