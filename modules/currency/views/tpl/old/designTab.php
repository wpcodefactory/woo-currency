<?php
/**
 * WBW Currency Switcher for WooCommerce - Design Tab
 *
 * @version 2.5.0
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
?>
<p><?php esc_html_e('Settings for Currency Switcher for change currency on frontend.', 'woo-currency' );?></p>
<table class="form-table">
	<tbody>
	<?php foreach($this->optionsParams as $index => $optBlock) {?>
		<?php if($index != 'switcher') continue;?>
		<?php foreach($optBlock as $key => $opt) {?>
			<?php
			$display = !empty($opt['row_parent']) ? $this->isDislayElem($optBlock[$opt['row_parent']]['params']['value'], $opt) : '';
			?>
			<tr valign="top" class="single_select_page <?php echo esc_attr( $opt['row_classes']);?>" data-target-show="<?php echo esc_attr( $opt['row_show'] ); ?>" data-target-hide="<?php echo esc_attr( $opt['row_hide'] ); ?>" data-hide-with-all="<?php echo !empty($opt['row_hide_with_all']) ? 'true' : 'false'; ?>" style="<?php echo esc_attr( $display ); ?>">
				<th scope="row" class="titledesc">
					<label for=""><?php echo esc_html( $opt['label'] ); ?></label>
				</th>
				<td class="forminp">
					<?php $htmlField = $opt['html'];?>
					<?php WooBeWoo_CS_Html::echo_escaped_html( WooBeWoo_CS_Html::$htmlField( "{$this->getModule()->optionsDbOpt}[{$index}][{$key}]", $opt['params'] ) ); ?>
				</td>
			</tr>
		<?php }?>
	<?php }?>
	</tbody>
</table>
<?php
// phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound