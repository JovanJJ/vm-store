<?php

function fishing_store_cart_contents_count()
{
	if (function_exists('WC') && WC()->cart) {
		return WC()->cart->get_cart_contents_count();
	}

	return 0;
}

function fishing_store_cart_aria_label($count = null)
{
	if (null === $count) {
		$count = fishing_store_cart_contents_count();
	}

	$count = max(0, (int) $count);

	return $count ? sprintf('Korpa, broj artikala: %d', $count) : 'Korpa je prazna';
}

function fishing_store_cart_count_html($count = null)
{
	if (null === $count) {
		$count = fishing_store_cart_contents_count();
	}

	$count = max(0, (int) $count);

	return sprintf(
		'<span id="fishing-store-cart-count" class="absolute -right-1.5 -top-1.5 flex h-[18px] min-w-[18px] items-center justify-center rounded-full bg-ink px-1 text-[10px] font-semibold leading-none text-white%s" data-cart-count aria-hidden="true">%s</span>',
		$count ? '' : ' hidden',
		esc_html($count)
	);
}

function fishing_store_cart_count_fragment($fragments)
{
	$fragments['#fishing-store-cart-count'] = fishing_store_cart_count_html();

	return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'fishing_store_cart_count_fragment');

function fishing_store_add_to_cart_error_message($message)
{
	$message = wp_strip_all_tags((string) $message);
	$message = html_entity_decode($message, ENT_QUOTES, get_bloginfo('charset'));

	if (preg_match('/out of stock|not enough stock|stock/i', $message)) {
		return 'Proizvod trenutno nije dostupan u traženoj količini.';
	}

	if (preg_match('/choose|select|required|invalid value/i', $message)) {
		return 'Izaberite ispravne opcije proizvoda.';
	}

	if (preg_match('/cannot be purchased|not purchasable/i', $message)) {
		return 'Proizvod se trenutno ne može kupiti.';
	}

	return 'Došlo je do greške pri dodavanju u korpu. Pokušajte ponovo.';
}

function fishing_store_add_to_cart_ajax()
{
	if (! check_ajax_referer('fishing_store_add_to_cart', 'nonce', false)) {
		wp_send_json_error(array('message' => 'Sesija je istekla. Osvežite stranicu i pokušajte ponovo.'), 403);
	}

	if (! function_exists('WC') || ! WC()->cart) {
		wp_send_json_error(array('message' => 'Korpa trenutno nije dostupna.'), 500);
	}

	$product_id   = isset($_POST['product_id']) ? absint(wp_unslash($_POST['product_id'])) : 0;
	$variation_id = isset($_POST['variation_id']) ? absint(wp_unslash($_POST['variation_id'])) : 0;
	$quantity     = isset($_POST['quantity']) ? wc_stock_amount(wp_unslash($_POST['quantity'])) : 1;
	$variation    = array();

	foreach ($_POST as $key => $value) {
		if (0 === strpos($key, 'attribute_')) {
			$variation[$key] = wp_unslash($value);
		}
	}

	$product = wc_get_product($product_id);

	if (! $product || 'publish' !== $product->get_status() || ! $product->is_visible()) {
		wp_send_json_error(array('message' => 'Proizvod nije dostupan.'), 404);
	}

	if ($product->is_type('variable') && ! $variation_id) {
		wp_send_json_error(array('message' => 'Izaberite opcije proizvoda.'), 400);
	}

	$purchasable_product = $product;

	if ($variation_id) {
		$variation_product = wc_get_product($variation_id);

		if (! $variation_product || ! $variation_product->is_type('variation') || $variation_product->get_parent_id() !== $product_id) {
			wp_send_json_error(array('message' => 'Izabrana kombinacija nije dostupna.'), 400);
		}

		$purchasable_product = $variation_product;
	}

	$min_quantity = $purchasable_product->get_min_purchase_quantity();
	$max_quantity = $purchasable_product->get_max_purchase_quantity();

	if ($quantity < $min_quantity || ($max_quantity > 0 && $quantity > $max_quantity)) {
		wp_send_json_error(array('message' => 'Izabrana količina nije dostupna.'), 400);
	}

	try {
		$cart_item_key = WC()->cart->add_to_cart($product_id, $quantity, $variation_id, $variation);
	} catch (Exception $exception) {
		wp_send_json_error(array('message' => fishing_store_add_to_cart_error_message($exception->getMessage())), 400);
	}

	if (! $cart_item_key) {
		$notices = wc_get_notices('error');
		wc_clear_notices();

		$message = ! empty($notices) && isset($notices[0]['notice']) ? $notices[0]['notice'] : '';

		wp_send_json_error(
			array(
				'message' => $message ? fishing_store_add_to_cart_error_message($message) : 'Proizvod nije moguće dodati u korpu. Pokušajte ponovo.',
			),
			400
		);
	}

	wp_send_json_success(
		array(
			'message'    => 'Proizvod je dodat u korpu.',
			'fragments'  => apply_filters('woocommerce_add_to_cart_fragments', array()),
			'cart_hash'  => WC()->cart->get_cart_hash(),
			'cart_count' => WC()->cart->get_cart_contents_count(),
			'cart_url'   => wc_get_cart_url(),
		)
	);
}
add_action('wp_ajax_fishing_store_add_to_cart', 'fishing_store_add_to_cart_ajax');
add_action('wp_ajax_nopriv_fishing_store_add_to_cart', 'fishing_store_add_to_cart_ajax');

function fishing_store_variation_script_data($data, $handle)
{
	if ('wc-add-to-cart-variation' !== $handle) {
		return $data;
	}

	$data['i18n_no_matching_variations_text'] = 'Nema proizvoda koji odgovaraju izabranim opcijama. Izaberite drugu kombinaciju.';
	$data['i18n_make_a_selection_text']       = 'Izaberite opcije proizvoda pre dodavanja u korpu.';
	$data['i18n_unavailable_text']            = 'Izabrana kombinacija nije dostupna. Izaberite drugu opciju.';
	$data['i18n_reset_alert_text']            = 'Izbor je poništen. Izaberite opcije proizvoda.';

	return $data;
}
add_filter('woocommerce_get_script_data', 'fishing_store_variation_script_data', 10, 2);

function fishing_store_single_add_to_cart_text()
{
	return 'Dodaj u korpu';
}
add_filter('woocommerce_product_single_add_to_cart_text', 'fishing_store_single_add_to_cart_text');

function fishing_store_attribute_label($label, $name)
{
	$labels = array(
		'color'       => 'Boja',
		'pa_color'    => 'Boja',
		'size'        => 'Veličina',
		'pa_size'     => 'Veličina',
		'velicina'    => 'Veličina',
		'pa_velicina' => 'Veličina',
	);

	$key = strtolower(remove_accents($label));

	if (isset($labels[$key])) {
		return $labels[$key];
	}

	$key = strtolower(remove_accents($name));

	return isset($labels[$key]) ? $labels[$key] : $label;
}
add_filter('woocommerce_attribute_label', 'fishing_store_attribute_label', 10, 2);

function fishing_store_quantity_input_args($args, $product)
{
	$args['input_label']      = 'Količina';
	$args['input_aria_label'] = 'Količina proizvoda';

	return $args;
}
add_filter('woocommerce_quantity_input_args', 'fishing_store_quantity_input_args', 10, 2);
