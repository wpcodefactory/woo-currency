/**
 * WBW Currency Switcher for WooCommerce - Admin Widget JS
 *
 * @version 2.5.1
 *
 * @author woobewoo
 */

jQuery( function ( $ ) {
  function initColorPicker( context ) {
    $( context )
      .find( ".woobewoo-cs-color-picker" )
      .each( function () {
        var $input = $( this );
        if ( $input.hasClass( "wp-color-picker" ) ) {
          return;
        }
        $input.wpColorPicker( {
          change: function () {
            $input.trigger( "change" );
          },
        } );
      } );
  }

  initColorPicker( document );
  $( document ).on( "widget-added widget-updated", function ( event, widget ) {
    initColorPicker( widget );
  } );
} );
