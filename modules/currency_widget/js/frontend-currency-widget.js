/**
 * WBW Currency Switcher for WooCommerce - Frontend Currency Widget JS
 *
 * @version 2.5.2
 * @since   2.4.0
 *
 * @author woobewoo
 */
jQuery(document).ready(function ($) {
	$(".wcuCurrencyRatesWidget").each(function () {
		var shell = $(this);
		var select = shell.find('[name="wcu_currency_item"]');
		var list = shell.find(".wcuCurrencyRatesList tr");

		if (!select.length) {
			return;
		}

		select.on("change", function () {
			var current = $(this).val();

			list.find(".wcuCurrencyRateVal").text("Loading...");
			$.sendFormWcu({
				data: {
					mod: "currency_widget",
					action: "woobewoo_cs_get_currency_rates_list",
					current: current,
					exclude: shell.data("exclude"),
				},
				onSuccess: function (res) {
					if (!res.error) {
						list.each(function () {
							var self = $(this);
							var currency = self.data("currency");

							if (currency == current) {
								self.hide();
							} else {
								self.show();
							}

							self
								.find(".wcuCurrencyRateVal")
								.html(res.data.rates[currency] || "");
						});
					}
				},
			});
		});

		// Load rates on initialization.
		select.trigger("change");
	});
});

jQuery(document).ready(function ($) {
	$(".wcuCurrencyConverterWidget").each(function () {
		var widget = $(this);
		var shell = widget.find(".wcuCurrencyConverterShell");

		// Set default destination currency.
		var currencyTo = widget.find('select[name="currency_to"]');
		if (currencyTo.length && currencyTo.find("option").length > 1) {
			currencyTo.prop("selectedIndex", 1);
		}
	});

	// Exchange currencies / values.
	$(document).on(
		"click",
		".wcuCurrencyConverterWidget .wcuExchangeIcon",
		function () {
			var button = $(this);
			var widget = button.closest(".wcuCurrencyConverterWidget");

			button.toggleClass("wcuRotateAnimation");

			var from = widget.find('[name="currency_from"]');
			var to = widget.find('[name="currency_to"]');

			from.attr("name", "currency_to");
			to.attr("name", "currency_from");
		},
	);

	// Convert currency.
	$(document).on("click", ".wcuCurrencyConvertBtn", function (e) {
		e.preventDefault();

		var button = $(this);
		var shell = button.closest(".wcuCurrencyConverterShell");
		$.sendFormWcu({
			data: {
				mod: "currency_widget",
				action: "getCurrencyRate",
				amount: shell.find('input[name="amount"]').val(),
				currency_from: shell.find('[name="currency_from"]').val(),
				currency_to: shell.find('[name="currency_to"]').val(),
			},
			onSuccess: function (res) {
				if (!res.error) {
					shell.find('[name="result"]').val(res.data.result);
				}
			},
		});
	});
});

jQuery(document).ready(function ($) {
	// Currency selection.
	$(".wcuCurrencySwitcherWidget").each(function () {
		$(this)
			.find('[name="wcu_currency_switcher"]')
			.on("change", function () {
				wcuUpdateUrlParam("currency", $(this).val());
			});
	});
});
