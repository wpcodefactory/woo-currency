<?php
/**
 * WBW Currency Switcher for WooCommerce - Currency Rates Widget
 *
 * @version 2.5.1
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
?>
<style>
	<?php
	$show_on_widths         = ! empty( $this->instance['show_on_widths'] );
	$show_on_screen_compare = $this->instance['show_on_screen_compare'] ?? '';
	$show_on_screen_value   = absint( $this->instance['show_on_widths_value'] ?? 0 );
	?>
	<?php if ($show_on_widths && $show_on_screen_compare && $show_on_screen_value) { ?>
		<?php if ($show_on_screen_compare === 'less') {
	        $show_on_screen_compare = 'max-width';
	    } else {
	        $show_on_screen_compare = 'min-width';
	    } ?>
		#wcuCurrencyRatesWidget_<?php echo esc_attr( $this->randId ); ?> {
			display:none !important;
		}
		@media (<?php echo esc_attr( $show_on_screen_compare ); ?>:<?php echo esc_attr( $show_on_screen_value ); ?>px) {
			#wcuCurrencyRatesWidget_<?php echo esc_attr( $this->randId ); ?> {
				display:block !important;
			}
		}
	<?php } ?>
</style>

<?php
$excluded = !empty($this->instance['exclude']) ? $this->instance['exclude'] : '';
$width = woobewoo_cs_sanitize_css_width( $this->instance['width'] ?? '' );
$styles['width'] = 'width: ' . $width . ';';

if (!$this->moduleFlags) {
	$this->instance['show_flag_dropdown'] = false;
	$this->instance['show_flag_currency_list'] = false;
}
?>
<?php $excluded = !empty($excluded) ? implode(',', $excluded) : ''; ?>
<div id="wcuCurrencyRatesWidget_<?php echo esc_attr( $this->randId ); ?>" class="wcuCurrencyRatesWidget" data-exclude="<?php echo esc_attr( $excluded ); ?>" style="margin-bottom: 20px; <?php echo esc_attr( $styles['width'] );?>">

	<?php if(!empty($this->instance['title'])) {?>
		<div style="margin-bottom: 10px;"><?php echo esc_html( $this->instance['title'] ); ?></div>
	<?php }?>

	<?php if ($this->showFlags && !empty($this->instance['show_flag_dropdown']) && $this->instance['show_flag_dropdown'] != 'false') {?>
		<div class="wcuFlagsSelectBoxDropdownWrapper">
			<select name="wcu_currency_item" class="wcuFlagsSelectBoxDropdown">
				<?php foreach ($this->currenciesOpts as $key => $currency) {?>
						<?php $current = $key == $this->currentCurrency ? 'selected' : ''; ?>
						<option <?php echo esc_attr( $current ); ?> value="<?php echo esc_attr( $key ); ?>" title="<?php echo esc_html( $currency['flag'] ); ?>"><?php echo esc_html( $currency['name'] ); ?></option>
				<?php }?>
			</select>
		</div>
	<?php } else {?>
		<select name="wcu_currency_item">
				<?php foreach ($this->currenciesOpts as $key => $currency) {?>
						<?php $current = $key == $this->currentCurrency ? 'selected' : ''; ?>
						<option <?php echo esc_attr( $current ); ?> value="<?php echo esc_attr( $key ); ?>" ><?php echo esc_html( $currency['name'] ); ?></option>
				<?php }?>
		</select>
	<?php }?>

	<table class="wcuCurrencyRatesList">
		<?php foreach($this->currenciesOpts as $key => $item) {?>
			<?php $display = $key == $this->currentCurrency ? 'display: none;' : ''?>
				<tr data-currency="<?php echo esc_attr( $key ); ?>" style="<?php echo esc_attr( $display ); ?>">
					<?php if ($this->showFlags && !empty($this->instance['show_flag_currency_list']) && $this->instance['show_flag_currency_list'] != 'false' ) {?>
						<?php if ( ! empty( $item['flag'] ) ) { ?>
							<td><img src="<?php echo esc_url( $item['flag'] ); ?>"></td>
						<?php } ?>
						<?php $wcuCurrencyRatesFlag = 'wcuCurrencyRatesListRateFlag'; ?>
					<?php }?>
					<td><?php echo esc_html( $key ); ?>:</td>
					<td
						class="<?php if ( $this->showFlags && ! empty( $wcuCurrencyRatesFlag ) ) { echo esc_attr( $wcuCurrencyRatesFlag );} ?> wcuCurrencyRatesListRate"
					>
						<div class="wcuCurrencyRateVal"></div>
					</td>
				</tr>
		<?php }?>
	</table>

</div>
<?php
// phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound