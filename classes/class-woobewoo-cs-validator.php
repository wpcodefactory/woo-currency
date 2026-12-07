<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Validator Class
 *
 * @version 2.5.0
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Validator {
    static public $errors = array();
    /**
     * validate.
     *
     * @version 2.5.0
     */
    static public function validate($field, $label = '', $validate = array()) {
        self::$errors = array();
        if(is_object($field) && get_class($field) != 'WooBeWoo_CS_Field') {
            $value = $field;
            $field = new WooBeWoo_CS_Field( 'noMatter' );
            $field->label = $label;
            $field->setValue($value);
            $field->setValidation($validate);
        }
        if(!empty($field->validate)) {
            foreach($field->validate as $v) {
                 if(method_exists('WooBeWoo_CS_Validator', $v))
                    self::$v($field);
            }
        }
        if(method_exists('WooBeWoo_CS_Validator', $field->type)) {
            $validate = $field->type;
            self::$validate($field);
        }
        if($field->maxlen) {
            self::validLen($field);
        }
        return self::$errors;
    }

	/**
	 * validLen.
	 *
	 * @version 2.4.0
	 */
	static public function validLen( $field, $label = '', $validate = array() ) {
		if ( ! (bool) ( strlen( $field->value ) <= $field->maxlen ) ) {
			self::addError(
				sprintf(
					/* Translators: %1$: Label, %2$s: Max length. */
					__( 'Invalid length for %1$s, max length is %2$s', 'woo-currency' ),
					$field->label,
					$field->maxlen ),
				$field->name
			);

			return false;
		}

		return true;
	}
    static public function _($field) {
        return self::validate($field);
    }
    static public function getErrors() {
        return self::$errors;
    }

	/**
	 * numeric.
	 *
	 * @version 2.4.0
	 */
	static public function numeric( $field ) {
		if ( ! is_numeric( $field->value ) && ! empty( $field->value ) ) {
			self::addError(
				sprintf(
					/* Translators: %s: Label. */
					__( 'Invalid numeric value for %s', 'woo-currency' ),
					$field->label
				),
				$field->name
			);

			return false;
		}

		return true;
	}
    static public function int($field) {
        return self::numeric($field);
    }
    static public function float($field) {
        return self::numeric($field);
    }
    static public function double($field) {
        return self::numeric($field);
    }
    static protected function _notEmpty($value) {
        if(is_array($value)) {
            foreach($value as $v) {
                if(self::_notEmpty($v)) {       //If at least 1 element of array are not empty - all array will be not empty
                    $res = true;
                    break;
                }
            }
        } else
            $res = !empty($value);
        return $res;
    }

	/**
	 * notEmpty.
	 *
	 * @version 2.4.0
	 */
	static public function notEmpty( $field ) {
		if ( ! self::_notEmpty( $field->value ) ) {
			self::addError(
				sprintf(
					/* Translators: %s: Label. */
					__( 'Please enter %s', 'woo-currency' ),
					$field->label
				),
				$field->name
			);

			return false;
		}

		return true;
	}

	/**
	 * selectNotEmpty.
	 *
	 * @version 2.4.0
	 */
	static public function selectNotEmpty( $field ) {
		if ( empty( $field->value ) ) {
			self::addError(
				sprintf(
					/* Translators: %s: Label. */
					__( 'Please select %s', 'woo-currency' ),
					$field->label
				),
				$field->name
			);

			return false;
		}

		return true;
	}

	/**
	 * email.
	 *
	 * @version 2.4.0
	 */
	static public function email( $field ) {
		if ( ! is_email( $field->value ) ) {
			self::addError(
				sprintf(
					/* Translators: %s: Label. */
					__( 'Invalid %s', 'woo-currency' ),
					$field->label
				),
				$field->name
			);

			return false;
		} elseif ( email_exists( $field->value ) ) {
			self::addError(
				sprintf(
					/* Translators: %s: Label. */
					__( '%s is already registered', 'woo-currency' ),
					$field->label
				),
				$field->name
			);

			return false;
		}

		return true;
	}
    static public function addError($error, $key = '') {
        if($key)
            self::$errors[$key] = $error;
        else
            self::$errors[] = $error;
    }

	/**
	 * string.
	 *
	 * @version 2.4.0
	 */
	static public function string( $field ) {
		if ( preg_match( '/([0-9].*)/', $field->value ) ) {
			self::addError(
				sprintf(
				/* Translators: %s: Label. */
					__( 'Invalid %s', 'woo-currency' ),
					$field->label ),
				$field->name
			);

			return false;
		}

		return true;
	}
    /**
     * getProductValidationMethods.
     *
     * @version 2.5.0
     */
	static public function getProductValidationMethods() {
		$res = array();
		$all = get_class_methods( 'WooBeWoo_CS_Validator' );
		foreach ( $all as $m ) {
			if ( in_array( $m, array( 'int', 'none', 'string' ) ) ) {
				$res[ $m ] = $m;
			}
		}

		return $res;
	}

	/**
	 * getUserValidationMethods.
	 *
	 * @version 2.5.0
	 */
	static public function getUserValidationMethods() {
		// here validation for user fields
		$res = array();
		$all = get_class_methods( 'WooBeWoo_CS_Validator' );
		foreach ( $all as $m ) {
			if ( in_array( $m, array( 'int', 'none', 'string', 'email', 'validLen' ) ) ) {
				$res[ $m ] = $m;
			}
		}

		return $res;
	}
    static public function prepareInput($input) {
		global $wpdb;
        if(is_array($input)) {
            return array_map(array(validator, 'prepareInput'), $input);
        } else
            return $wpdb->_real_escape($input);
    }
}

