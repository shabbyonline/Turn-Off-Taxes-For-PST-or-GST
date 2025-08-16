//Turn off taxes for GST and PST
add_filter('woocommerce_cart_get_taxes', function ($taxes, $cart) {
	$grouped = [];

	// Map: label -> [rate_id, total_amount]
	foreach ($taxes as $tax_rate_id => $amount) {
		$label = WC_Tax::get_rate_label($tax_rate_id);

		if (stripos($label, 'GST') !== false) {
			$label = 'GST';
		} elseif (stripos($label, 'PST') !== false) {
			$label = 'PST';
		}

		if (! isset($grouped[$label])) {
			$grouped[$label] = [
				'rate_id' => $tax_rate_id,
				'amount'  => 0,
			];
		}

		$grouped[$label]['amount'] += $amount;
	}

	// Build new taxes array using *real* rate IDs but aggregated amounts
	$new_taxes = [];
	foreach ($grouped as $label => $data) {
		$new_taxes[$data['rate_id']] = $data['amount'];

		// Force WooCommerce to use our simple label
		add_filter('woocommerce_rate_label', function ($original, $rate_id) use ($label, $data) {
			return ($rate_id == $data['rate_id']) ? $label : $original;
		}, 10, 2);
	}

	return $new_taxes;
}, 10, 2);
