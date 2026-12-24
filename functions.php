<?php
/**
 * WBW Currency Switcher for WooCommerce - Functions
 *
 * @version 2.5.0
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Set first letter in a string as UPPERCASE.
 *
 * @param string $str string to modify
 * @return string string with first Uppercase letter
 *
 * @version 2.5.0
 */
if ( ! function_exists( 'woobewoo_cs_str_first_up' ) ) {
	function woobewoo_cs_str_first_up( $str ) {
		return strtoupper( substr( $str, 0, 1 ) ) . strtolower( substr( $str, 1, strlen( $str ) ) );
	}
}

/**
 * Deprecated - class must be created.
 *
 * @version 2.5.0
 */
if ( ! function_exists( 'woobewoo_cs_date_to_timestamp' ) ) {
	function woobewoo_cs_date_to_timestamp( $date ) {
		if ( empty( $a ) ) {
			return false;
		}
		$a = explode( WOOBEWOO_CS_DATE_DL, $date );
		return mktime( 0, 0, 0, $a[1], $a[0], $a[2] );
	}
}

/**
 * Generate random string name.
 *
 * @version 2.5.0
 *
 * @param int $lenFrom min len
 * @param int $lenTo max len
 * @return string random string with length from $lenFrom to $lenTo
 */
if ( ! function_exists( 'woobewoo_cs_get_rand_name' ) ) {
	function woobewoo_cs_get_rand_name( $lenFrom = 6, $lenTo = 9 ) {
		$res = '';
		$len = wp_rand( $lenFrom, $lenTo );
		if ( $len ) {
			for ( $i = 0; $i < $len; $i++ ) {
				$res .= chr( wp_rand( 97, 122 ) ); /*rand symbol from a to z*/
			}
		}
		return $res;
	}
}

/**
 * woobewoo_cs_import.
 *
 * @version 2.5.0
 */
if ( ! function_exists( 'woobewoo_cs_import' ) ) {
	function woobewoo_cs_import( $path ) {
		if ( file_exists( $path ) ) {
			require $path;
			return true;
		}
		return false;
	}
}

/**
 * woobewoo_cs_set_default_params.
 *
 * @version 2.5.0
 */
if ( ! function_exists( 'woobewoo_cs_set_default_params' ) ) {
	function woobewoo_cs_set_default_params( $params, $default ) {
		foreach ( $default as $k => $v ) {
			$params[ $k ] = isset( $params[ $k ] ) ? $params[ $k ] : $default[ $k ];
		}
		return $params;
	}
}

/**
 * Get class file name by class name.
 *
 * @version 2.5.0
 * @since   2.5.0
 *
 * @param string $class Class name.
 * @return string
 */
if ( ! function_exists( 'woobewoo_cs_get_class_file_name' ) ) {
	function woobewoo_cs_get_class_file_name( $class ) {
		$classFile = preg_replace( '/^WooBeWoo_CS_/', '', $class );
		$classFile = preg_replace( '/(?<=[a-z0-9])(?=[A-Z])/', '-', $classFile );
		$classFile = str_replace( '_', '-', $classFile );
		$classFile = strtolower( preg_replace( '/-+/', '-', $classFile ) );
		return 'class-woobewoo-cs-' . trim( $classFile, '-' ) . '.php';
	}
}

/**
 * woobewoo_cs_import_class.
 *
 * @version 2.5.0
 */
if ( ! function_exists( 'woobewoo_cs_import_class' ) ) {
	function woobewoo_cs_import_class( $class, $path = '' ) {
		if ( ! class_exists( $class ) ) {
			if ( ! $path ) {
				$classFile = $class;
				if ( 0 === strpos( $classFile, 'WooBeWoo_CS_' ) ) {
					$classFile = woobewoo_cs_get_class_file_name( $classFile );
				} else {
					if ( strpos( strtolower( $classFile ), WOOBEWOO_CS_CODE ) !== false ) {
						$classFile = preg_replace( '/' . WOOBEWOO_CS_CODE . '/i', '', $classFile );
					}
					$classFile .= '.php';
				}
				$path = WOOBEWOO_CS_CLASSES_DIR . $classFile;
			}
			return woobewoo_cs_import( $path );
		}
		return false;
	}
}

/**
 * Check if class name exist with prefix or not.
 *
 * @version 2.5.0
 *
 * @param string $class preferred class name
 * @return string existing class name
 */
if ( ! function_exists( 'woobewoo_cs_toe_get_class_name' ) ) {
	function woobewoo_cs_toe_get_class_name( $class ) {
		if ( class_exists( $class ) || 0 === strpos( $class, 'WooBeWoo_CS_' ) ) {
			return $class;
		}
		// Support legacy base names passed without the new prefix.
		if ( substr( $class, -3 ) === 'Wcu' ) {
			$class = substr( $class, 0, -3 );
		} elseif ( 0 === strpos( $class, 'wcu' ) ) {
			$class = substr( $class, 3 );
		}
		$parts = preg_split( '/(?<=[a-z0-9])(?=[A-Z])|(?<=[A-Z])(?=[A-Z][a-z])|_/', $class );
		$name  = array();
		foreach ( $parts as $part ) {
			if ( '' === $part ) {
				continue;
			}
			$name[] = ucfirst( strtolower( $part ) );
		}
		return 'WooBeWoo_CS_' . implode( '_', $name );
	}
}

/**
 * Create object of specified class.
 *
 * @version 2.5.0
 *
 * @param string $class class that you want to create
 * @param array $params array of arguments for class __construct function
 * @return object new object of specified class
 */
if ( ! function_exists( 'woobewoo_cs_toe_create_obj' ) ) {
	function woobewoo_cs_toe_create_obj( $class, $params ) {
		$className = woobewoo_cs_toe_get_class_name( $class );
		$obj       = null;
		if ( class_exists( 'ReflectionClass' ) ) {
			$reflection = new ReflectionClass( $className );
			try {
				$obj = $reflection->newInstanceArgs( $params );
			} catch ( ReflectionException $e ) { // If class have no constructor
				$obj = $reflection->newInstanceArgs();
			}
		} else {
			$obj = new $className();
			call_user_func_array( array( $obj, '__construct' ), $params );
		}
		return $obj;
	}
}

/**
 * Redirect user to specified location. Be advised that it should redirect even if headers already sent.
 *
 * @version 2.5.0
 *
 * @param string $url where page must be redirected
 */
if ( ! function_exists( 'woobewoo_cs_redirect' ) ) {
	function woobewoo_cs_redirect( $url ) {
		if ( headers_sent() ) {
			echo '<script type="text/javascript"> document.location.href = "' . esc_url_raw( $url ) . '"; </script>';
		} else {
			header( 'Location: ' . $url );
		}
		exit();
	}
}

/**
 * woobewoo_cs_in_array_array.
 *
 * @version 2.5.0
 */
if ( ! function_exists( 'woobewoo_cs_in_array_array' ) ) {
	function woobewoo_cs_in_array_array( $needle, $haystack ) {
		if ( is_array( $needle ) ) {
			foreach ( $needle as $n ) {
				if ( in_array( $n, $haystack ) ) {
					return true;
				}
			}
			return false;
		} else {
			return woobewoo_cs_in_array_array( $needle, $haystack );
		}
	}
}

/**
 * woobewoo_cs_json_encode_utf_normal.
 *
 * @version 2.5.0
 */
if ( ! function_exists( 'woobewoo_cs_json_encode_utf_normal' ) ) {
	function woobewoo_cs_json_encode_utf_normal( $value ) {
		if ( is_int( $value ) ) {
			return (string) $value;
		} elseif ( is_string( $value ) ) {
			$value   = str_replace(
				array( '\\', '/', '"', "\r", "\n", "\b", "\f", "\t" ),
				array( '\\\\', '\/', '\"', '\r', '\n', '\b', '\f', '\t' ),
				$value
			);
			$convmap = array( 0x80, 0xFFFF, 0, 0xFFFF );
			$result  = '';
			for ( $i = strlen( $value ) - 1; $i >= 0; $i-- ) {
				$mb_char = substr( $value, $i, 1 );
				$result  = $mb_char . $result;
			}
			return '"' . $result . '"';
		} elseif ( is_float( $value ) ) {
			return str_replace( ',', '.', $value );
		} elseif ( is_null( $value ) ) {
			return 'null';
		} elseif ( is_bool( $value ) ) {
			return $value ? 'true' : 'false';
		} elseif ( is_array( $value ) ) {
			$with_keys = false;
			$n         = count( $value );
			for ( $i = 0, reset( $value ); $i < $n; $i++, next( $value ) ) {
				if ( key( $value ) !== $i ) {
					$with_keys = true;
					break;
				}
			}
		} elseif ( is_object( $value ) ) {
			$with_keys = true;
		} else {
			return '';
		}
		$result = array();
		if ( $with_keys ) {
			foreach ( $value as $key => $v ) {
				$result[] = woobewoo_cs_json_encode_utf_normal( (string) $key ) . ':' . woobewoo_cs_json_encode_utf_normal( $v );
			}
			return '{' . implode( ',', $result ) . '}';
		} else {
			foreach ( $value as $key => $v ) {
				$result[] = woobewoo_cs_json_encode_utf_normal( $v );
			}
			return '[' . implode( ',', $result ) . ']';
		}
	}
}

/**
 * Prepares the params values to store into db.
 *
 * @version 2.5.0
 *
 * @param array $d $_POST array
 * @return array
 */
if ( ! function_exists( 'woobewoo_cs_prepare_params' ) ) {
	function woobewoo_cs_prepare_params( &$d = array(), &$options = array() ) {
		if ( ! empty( $d['params'] ) ) {
			if ( isset( $d['params']['options'] ) ) {
				$options = $d['params']['options'];
			}
			if ( is_array( $d['params'] ) ) {
				$params      = WooBeWoo_CS_Utils::jsonEncode( $d['params'] );
				$params      = str_replace( array( '\n\r', "\n\r", '\n', "\r", '\r', "\r" ), '<br />', $params );
				$params      = str_replace( array( '<br /><br />', '<br /><br /><br />' ), '<br />', $params );
				$d['params'] = $params;
			}
		} elseif ( isset( $d['params'] ) ) {
			$d['params']['attr']['class'] = '';
			$d['params']['attr']['id']    = '';
			$params                       = WooBeWoo_CS_Utils::jsonEncode( $d['params'] );
			$d['params']                  = $params;
		}
		if ( empty( $options ) ) {
			$options = array(
				'value' => array( 'EMPTY' ),
				'data'  => array(),
			);
		}
		if ( isset( $d['code'] ) ) {
			if ( $d['code'] == '' ) {
				$d['code'] = woobewoo_cs_prepare_field_code( $d['label'] ) . '_' . wp_rand( 0, 9999999 );
			}
		}
		return $d;
	}
}

/**
 * woobewoo_cs_prepare_field_code.
 *
 * @version 2.5.0
 */
if ( ! function_exists( 'woobewoo_cs_prepare_field_code' ) ) {
	function woobewoo_cs_prepare_field_code( $string ) {
		$string = preg_replace( '/[^a-zA-Z0-9\s]/', ' ', $string );
		$string = preg_replace( '/\s+/', ' ', $string );
		$string = preg_replace( '/ /', '', $string );

		$code = substr( $string, 0, 8 );
		$code = strtolower( $code );
		if ( $code == '' ) {
			$code = 'field_' . wp_date( 'dhis' );
		}
		return $code;
	}
}

/**
 * Recursive implode of array.
 *
 * @version 2.5.0
 *
 * @param string $glue imploder
 * @param array $array array to implode
 * @return string imploded array in string
 */
if ( ! function_exists( 'woobewoo_cs_rec_implode' ) ) {
	function woobewoo_cs_rec_implode( $glue, $array ) {
		$res   = '';
		$i     = 0;
		$count = count( $array );
		foreach ( $array as $el ) {
			$str = '';
			if ( is_array( $el ) ) {
				$str = woobewoo_cs_rec_implode( '', $el );
			} else {
				$str = $el;
			}
			$res .= $str;
			if ( $i < ( $count - 1 ) ) {
				$res .= $glue;
			}
			++$i;
		}
		return $res;
	}
}

/**
 * woobewoo_cs_toe_object_to_array.
 *
 * @version 2.5.0
 */
if ( ! function_exists( 'woobewoo_cs_toe_object_to_array' ) ) {
	function woobewoo_cs_toe_object_to_array( $data ) {
		if ( ( ! is_array( $data ) ) and ( ! is_object( $data ) ) ) {
			return $data;
		}
		$result = array();
		$data   = (array) $data;
		foreach ( $data as $key => $value ) {
			if ( is_object( $value ) ) {
				$value = (array) $value;
			}
			if ( is_array( $value ) ) {
				$result[ $key ] = woobewoo_cs_toe_object_to_array( $value );
			} else {
				$result[ $key ] = $value;
			}
		}
		return $result;
	}
}

/**
 * Correct apply array_map even if array contains sub-arrays.
 *
 * @version 2.5.0
 *
 * @param array $array - input array
 * @return array - result array with array_map applied
 */
if ( ! function_exists( 'woobewoo_cs_toe_mult_array_map' ) ) {
	function woobewoo_cs_toe_mult_array_map( $callback, $array ) {
		if ( is_array( $array ) ) {
			foreach ( $array as $k => $v ) {
				if ( is_array( $v ) ) {
					$array[ $k ] = woobewoo_cs_toe_mult_array_map( $callback, $v );
				} else {
					$array[ $k ] = call_user_func( $callback, $v );
				}
			}
		} else {
			$array = call_user_func( $callback, $array );
		}
		return $array;
	}
}

/**
 * Twig require this function, but it is present not on all servers.
 *
 * @version 2.5.0
 */
if ( ! function_exists( 'woobewoo_cs_hash' ) ) {
	function woobewoo_cs_hash( $method, $data ) {
		return md5( $data );
	}
}

/**
 * woobewoo_cs_ctype_alpha.
 *
 * @version 2.5.0
 */
if ( ! function_exists( 'woobewoo_cs_ctype_alpha' ) ) {
	function woobewoo_cs_ctype_alpha( $text ) {
		return (bool) preg_match( '/[^\pL]+/', $text );
	}
}

/**
 * woobewoo_cs_esc_html_recursively.
 *
 * @version 2.5.0
 */
if ( ! function_exists( 'woobewoo_cs_esc_html_recursively' ) ) {
	function woobewoo_cs_esc_html_recursively( $options ) {
		foreach ( $options as $key => $value ) {
			if ( is_array( $value ) ) {
				$options[ $key ] = woobewoo_cs_esc_html_recursively( $value );
			} elseif ( is_string( $value ) ) {
				$options[ $key ] = esc_html( $value );
			}
		}
		return $options;
	}
}

if ( ! function_exists( 'woobewoo_cs_sanitize_css_number' ) ) {
	/**
	 * Sanitize a numeric CSS value.
	 *
	 * @version 2.5.1
	 * @since   2.5.1
	 */
	function woobewoo_cs_sanitize_css_number( $value, $default = 0 ) {
		if ( ! is_numeric( $value ) ) {
			return $default;
		}

		return (float) $value;
	}
}

if ( ! function_exists( 'woobewoo_cs_sanitize_css_unit' ) ) {
	/**
	 * Sanitize a CSS unit.
	 *
	 * @version 2.5.1
	 * @since   2.5.1
	 */
	function woobewoo_cs_sanitize_css_unit( $value, $allowed = array( 'px', '%' ), $default = 'px' ) {
		return in_array( $value, $allowed, true ) ? $value : $default;
	}
}

if ( ! function_exists( 'woobewoo_cs_sanitize_css_font' ) ) {
	/**
	 * Sanitize a CSS font family.
	 *
	 * @version 2.5.1
	 * @since   2.5.1
	 */
	function woobewoo_cs_sanitize_css_font( $value, $default = 'inherit' ) {
		$value = trim( (string) $value );
		if ( '' === $value || ! preg_match( '/^[a-zA-Z0-9\s,\-]+$/', $value ) ) {
			return $default;
		}
		return $value;
	}
}

if ( ! function_exists( 'woobewoo_cs_sanitize_css_width' ) ) {
	/**
	 * Sanitize a CSS width value.
	 *
	 * Only `auto` or a number followed by `px`, `%`, `em` or `rem` is
	 * allowed. Anything else falls back to $default.
	 *
	 * @version 2.5.1
	 * @since   2.5.1
	 */
	function woobewoo_cs_sanitize_css_width( $value, $default = '100%' ) {
		if ( ! is_string( $value ) ) {
			return $default;
		}
		$value = trim( $value );
		if ( '' === $value || ! preg_match( '/^(?:auto|(?:\d+|\d*\.\d+)(?:px|%|em|rem))$/i', $value ) ) {
			return $default;
		}
		return $value;
	}
}
