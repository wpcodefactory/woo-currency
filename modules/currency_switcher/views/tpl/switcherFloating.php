<?php
/**
 * WBW Currency Switcher for WooCommerce - Switcher Floating
 *
 * @version 2.5.1
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
foreach ($this->designTab as $p) {
    // create variable like param name with param value
    ${$p} = $this->optionsParams['currency_switcher']['design_tab'][$p]['params']['value'];
}
foreach ($this->displayRulesTab as $p) {
    // create variable like param name with param value
    ${$p} = $this->optionsParams['currency_switcher']['display_rules_tab'][$p]['params']['value'];
}
?>

	<style>
		<?php if ( $show_on_screen && $show_on_screen_compare && $show_on_screen_value ) { ?>
		<?php $show_on_screen_compare = $show_on_screen_compare === 'less' ? 'max-width' : 'min-width'; ?>
		.wcuCurrencySwitcher {
			display: none !important;
		}

		@media ( <?php echo esc_attr( $show_on_screen_compare ) ?>:<?php echo esc_attr( woobewoo_cs_sanitize_css_number( $show_on_screen_value ) . 'px' ); ?> ) {
			.wcuCurrencySwitcher {
				display: inline-block !important;
			}
		<?php } ?>
		<?php if ( ! wp_is_mobile() ) { ?>
		.wcuCurrencySwitcher.left, .wcuCurrencySwitcher.right {
			top: <?php echo esc_attr( woobewoo_cs_sanitize_css_number( $vertical_offset_desktop ) . woobewoo_cs_sanitize_css_unit( $vertical_offset_desktop_dimension ) ); ?> !important;
		}

		.wcuCurrencySwitcher.top {
			top: 0;
			left: <?php echo esc_attr( woobewoo_cs_sanitize_css_number( $horizontal_offset_desktop ) . woobewoo_cs_sanitize_css_unit( $horizontal_offset_desktop_dimension ) ); ?> !important;
		}

		.wcuCurrencySwitcher.bottom {
			bottom: 0;
			left: <?php echo esc_attr( woobewoo_cs_sanitize_css_number( $horizontal_offset_desktop ) . woobewoo_cs_sanitize_css_unit( $horizontal_offset_desktop_dimension ) ); ?> !important;
		}

		<?php } else { ?>
		.wcuCurrencySwitcher.left, .wcuCurrencySwitcher.right {
			top: <?php echo esc_attr( woobewoo_cs_sanitize_css_number( $vertical_offset_mobile ) . woobewoo_cs_sanitize_css_unit( $vertical_offset_mobile_dimension ) ); ?> !important;
		}

		.wcuCurrencySwitcher.top {
			top: 0;
			left: <?php echo esc_attr( woobewoo_cs_sanitize_css_number( $horizontal_offset_mobile ) . woobewoo_cs_sanitize_css_unit( $horizontal_offset_mobile_dimension ) ); ?> !important;
		}

		.wcuCurrencySwitcher.bottom {
			bottom: 0;
			left: <?php echo esc_attr( woobewoo_cs_sanitize_css_number( $horizontal_offset_mobile ) . woobewoo_cs_sanitize_css_unit( $horizontal_offset_mobile_dimension ) ); ?> !important;
		}

		<?php
	} ?>
		.wcuCurrencySwitcher .wcuHeader {
			background-color: <?php echo sanitize_hex_color( $bg_color ); ?>;
			background: <?php echo sanitize_hex_color( $bg_color ); ?>;
			color: <?php echo sanitize_hex_color( $txt_color ); ?>;
		}

		.wcuCurrencySwitcher tr, .wcuCurrencySwitcher tr.wcuHeader:hover {
			background-color: <?php echo sanitize_hex_color( $bg_color ); ?>;
			background: <?php echo sanitize_hex_color( $bg_color ); ?>;
			color: <?php echo sanitize_hex_color( $txt_color ); ?>;
			border: none;
		}

		.wcuCurrencySwitcher table.wcuCurrencySwitcherFloatingTableCurrencies tr:hover td {
			background-color: <?php echo sanitize_hex_color( $bg_color_h ); ?>;
			background: <?php echo sanitize_hex_color( $bg_color_h ); ?>;
			color: <?php echo sanitize_hex_color( $txt_color_h ); ?>;
		}

		.wcuCurrencySwitcher table.wcuCurrencySwitcherFloatingTableCurrencies tr.wcuCurrent td, .wcuCurrencySwitcher table.wcuCurrencySwitcherFloatingTableButton tr td.wcuCurrent {
			border: none;
			background-color: <?php echo sanitize_hex_color( $bg_color_cur ); ?>;
			background: <?php echo sanitize_hex_color( $bg_color_cur ); ?>;
			color: <?php echo sanitize_hex_color( $txt_color_cur ); ?>;
		}

		.wcuCurrencySwitcher.wcuFloatShowBorder_1 {
			border: 1px solid <?php echo sanitize_hex_color( $bor_color ); ?>;
		}

		.wcuCurrencySwitcher.wcuFloatToggleSwitcher_on_click .wcuCurrencySwitcherButtonClose {
			background-color: <?php echo sanitize_hex_color( $bg_color ); ?>;
			background: <?php echo sanitize_hex_color( $bg_color ); ?>;
			color: <?php echo sanitize_hex_color( $txt_color ); ?>;
			border: none;
		}

		.wcuCurrencySwitcher.wcuFloatToggleSwitcher_on_click .wcuCurrencySwitcherButtonClose:hover {
			background-color: <?php echo sanitize_hex_color( $bg_color_h ); ?>;
			background: <?php echo sanitize_hex_color( $bg_color_h ); ?>;
			color: <?php echo sanitize_hex_color( $txt_color_h ); ?>;
		}

		.wcuCurrencySwitcher table, .wcuCurrencySwitcher table.wcuCurrencySwitcherFloatingTableCurrencies tbody tr td, .wcuCurrencySwitcher table.wcuCurrencySwitcherFloatingTableButton tr td {
			background-color: <?php echo sanitize_hex_color( $bg_color ); ?>;
			background: <?php echo sanitize_hex_color( $bg_color ); ?>;
		}

		#wcuCurrencySwitcherFloating {
			background-color: <?php echo sanitize_hex_color( $bg_color ); ?>;
			background: <?php echo sanitize_hex_color( $bg_color ); ?>;
		}

		.wcuCurrencySwitcher table.wcuCurrencySwitcherFloatingTableButton tr td:hover {
			background-color: <?php echo sanitize_hex_color( $bg_color_h ); ?>;
			background: <?php echo sanitize_hex_color( $bg_color_h ); ?>;
			color: <?php echo sanitize_hex_color( $txt_color_h ); ?>;
		}

		.wcuFloatToggleSwitcher_full_size {
			opacity: <?php echo esc_attr( woobewoo_cs_sanitize_css_number( $floating_opacity_panel ) * 0.01 ); ?>;
			transition: .4s;
		}

		.wcuFloatToggleSwitcher_full_size:hover {
			opacity: 1;
		}

		.wcuCurrencySwitcherButton {
			opacity: <?php echo esc_attr( woobewoo_cs_sanitize_css_number( $floating_opacity_button ) * 0.01 ); ?>;
			transition: .4s;
		}

		.wcuCurrencySwitcherButton:hover {
			opacity: 1;
		}

		.wcuFloatToggleSwitcherClick {
			opacity: <?php echo esc_attr( woobewoo_cs_sanitize_css_number( $floating_opacity_panel ) * 0.01 ); ?>;
			transition: .4s;
		}

		.wcuFloatToggleSwitcherClick:hover {
			opacity: 1;
		}

		.wcuCurrencySwitcher .wcuCurrencySwitcherButton,
		.wcuCurrencySwitcherFloatingTableButton tr td {
			font-family: '<?php echo esc_attr( woobewoo_cs_sanitize_css_font( $floating_opening_btn_font ) ); ?>', sans-serif !important;
			font-size: <?php echo absint( $floating_opening_btn_size ); ?>px !important;
			<?php if ( ! empty( $floating_opening_btn_bold ) ) { ?>
			font-weight: bold !important;
			<?php } ?>
			<?php if ( ! empty( $floating_opening_btn_italic ) ) { ?>
			font-style: italic !important;
			<?php } ?>
		}

		.wcuCurrencySwitcher .wcuCurrencySwitcherFloatingTableCurrencies {
			font-family: '<?php echo esc_attr( woobewoo_cs_sanitize_css_font( $floating_panel_txt_font ) ); ?>', sans-serif !important;
			font-size: <?php echo absint( $floating_panel_txt_size ); ?>px !important;
			<?php if ( ! empty( $floating_panel_txt_bold ) ) { ?>
			font-weight: bold !important;
			<?php } ?>
			<?php if ( ! empty( $floating_panel_txt_italic ) ) { ?>
			font-style: italic !important;
			<?php } ?>
		}

		.wcuCurrencySwitcher .wcuHeader {
			font-family: '<?php echo esc_attr( woobewoo_cs_sanitize_css_font( $floating_panel_header_font ) ); ?>', sans-serif !important;
			font-size: <?php echo absint( $floating_panel_header_size ); ?>px !important;
			<?php if ( ! empty( $floating_panel_header_bold ) ) { ?>
			font-weight: bold !important;
			<?php } ?><?php if ( ! empty( $floating_panel_header_italic ) ) { ?>
			font-style: italic !important;
			<?php } ?>
			color: <?php echo sanitize_hex_color( $floating_panel_header_txt_color ) ?> !important;
			background: <?php echo sanitize_hex_color( $floating_panel_header_bg_color ) ?> !important;
		}

		<?php if ( $show_on_screen ) { ?>
		}
		<?php } ?>
	</style>

<?php
$opening_buttons = WooBeWoo_CS_Dispatcher::applyFilters( 'woobewoo_cs_switcher_opening_buttons', array( 'currency_codes', 'currency_symbols', 'text' ) );
if ( ! empty( $switcher_opening_button ) && ! in_array( $switcher_opening_button, $opening_buttons, true ) ) {
	$switcher_opening_button = 'currency_codes';
}
?>

<div
	id="wcuCurrencySwitcherFloating"
	class="wcuCurrencySwitcher <?php echo esc_attr( $side_floating ); ?>  wcuFloatToggleSwitcher_<?php echo esc_attr( $toggle_switcher ); ?> wcuFloatOpeningButtonIconSize_<?php echo esc_attr( $floating_icon_size ); ?> wcuFloatOpeningButton_<?php echo esc_attr( $switcher_opening_button ); ?> wcuFloatShowBorder_<?php echo esc_attr( $show_border ); ?> "
	data-type="<?php echo esc_attr( $type ); ?>"
	style="display:none;"
>
	<?php WooBeWoo_CS_Dispatcher::doAction('beforeCurrencySwitcherList', $this->optionsParams); ?>
	   <?php if ( isset($floating_panel_header_show) && ($floating_panel_header_show) ) {?>
			<div class="wcuHeader">
				<?php if ( isset( $floating_panel_header_text ) ) { ?>
					<?php echo esc_html( $floating_panel_header_text ); ?>
				<?php } ?>
			</div>
		<?php }?>

		<div class="wcuCurrencySwitcherFloatingTableCurrenciesBox">
            <table class="wcuCurrencySwitcherFloatingTableCurrencies" cellspacing="0" cellpadding="0">
                <tbody>
                <?php
                if (
					$cur_currency_top &&
					isset( $this->currencies[$this->currentCurrency] )
                ) {
	                $top = array( $this->currentCurrency => $this->currencies[$this->currentCurrency] );
	                unset( $this->currencies[$this->currentCurrency] );
	                $this->currencies = $top + $this->currencies;
                }

                ?>
                <?php foreach ($this->currencies as $key => $currency) { ?>
                    <?php $current = $key == $this->currentCurrency ? 'wcuCurrent' : ''; ?>
                    <tr class="<?php echo esc_attr( $current )?>" data-currency="<?php echo esc_attr( $key ); ?>">
                        <?php foreach ($currency as $key => $option) { ?>
                            <td>
	                            <div class="wcuCurrencySwitcherFloatingDiv wcuCurrencySwitcherFloating_<?php echo esc_attr( $key ); ?>">
		                            <?php echo wp_kses_post( $option ); ?>
	                            </div>
                            </td>
                        <?php } ?>
                    </tr>
                <?php }?>
                </tbody>
            </table>
        </div>

		<?php if ( !empty($toggle_switcher) && ($toggle_switcher !== 'full_size') ) { ?>

		<div class="wcuCurrencySwitcherButton">
			<table class="wcuCurrencySwitcherFloatingTableButton" cellspacing="0" cellpadding="0">
				<tbody>
					<tr>
						<?php if (!empty($switcher_opening_button) && ($switcher_opening_button !== 'text')) { ?>
							<?php
							if ( $cur_currency_top && isset( $this->currencies[ $this->currentCurrency ] ) ) { ?>
								<td class="wcuCurrent">
									<div class="wcuCurrencySwitcherButtonDiv">
										<?php echo wp_kses_post( $this->currenciesButton[ $this->currentCurrency ] ); ?>
									</div>
								</td>
							<?php } ?>
							<?php foreach ($this->currenciesButton as $key => $currency) { ?>
								<?php $current = $key == $this->currentCurrency ? 'wcuCurrent' : ''; ?>
								<?php if ( ($switcher_button_show_current && empty($current)) || ($cur_currency_top && !empty($current)) ) { ?>
									<?php continue; ?>
								<?php } ?>
								<td class="<?php echo esc_attr( $current ); ?>">
									<div class="wcuCurrencySwitcherButtonDiv wcuCurrencySwitcherFloating_<?php echo esc_attr( $key ); ?>"><?php echo wp_kses_post( $currency ); ?></div>
								</td>
							<?php } ?>
						<?php } else { ?>
							<td nowrap>
								<div class="wcuCurrencySwitcherButtonDiv wcuCurrencySwitcherButtonStaticText"><?php echo esc_html( $switcher_opening_button_text ); ?></div>
							</td>
						<?php } ?>
					</tr>
				</tbody>
			</table>
		</div>

		<?php if (!empty($toggle_switcher) && ($toggle_switcher == 'on_click')) { ?>
			<div class="wcuCurrencySwitcherButtonClose" style="display:none;">
				<i class="fa fa-times" aria-hidden="true"></i>
			</div>
		<?php } ?>

		<?php } ?>

</div>
<?php
// phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
