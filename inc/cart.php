<?php

/** Keep native WooCommerce cart interface strings in Serbian Latin. */
function fishing_store_cart_translations( $translation, $text, $domain ) {
	$is_cart_request = function_exists( 'is_cart' ) && is_cart();
	$is_cart_ajax     = function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() && ! empty( $_POST['cart_page'] );
	if ( 'woocommerce' !== $domain || ( ! $is_cart_request && ! $is_cart_ajax ) ) {
		return $translation;
	}

	$labels = array(
		'Remove item'          => 'Ukloni proizvod',
		'Remove %s from cart'  => 'Ukloni %s iz korpe',
		'Thumbnail image'      => 'Slika proizvoda',
		'Product'              => 'Proizvod',
		'Price'                => 'Cena',
		'Quantity'             => 'Količina',
		'Subtotal'             => 'Međuzbir',
		'Coupon:'              => 'Kupon:',
		'Coupon code'          => 'Kod kupona',
		'Apply coupon'         => 'Primeni kupon',
		'Update cart'          => 'Ažuriraj korpu',
		'Cart totals'          => 'Pregled korpe',
		'Shipping'             => 'Dostava',
		'Total'                => 'Ukupno',
		'Proceed to checkout'  => 'Završi kupovinu',
		'(estimated for %s)'   => '(procenjeno za %s)',
	);

	return isset( $labels[ $text ] ) ? $labels[ $text ] : $translation;
}
add_filter( 'gettext', 'fishing_store_cart_translations', 20, 3 );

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
	$fragments['#fishing-store-cart-drawer'] = fishing_store_cart_drawer_html();

	return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'fishing_store_cart_count_fragment');

/**
 * Render current WooCommerce cart contents for the global drawer.
 *
 * @return string Drawer contents HTML.
 */
function fishing_store_cart_drawer_contents_html()
{
	if (! function_exists('WC') || ! WC()->cart) {
		return '<p class="px-6 py-10 text-center text-sm text-ink/65">Korpa trenutno nije dostupna.</p>';
	}

	$cart = WC()->cart;
	if ($cart->is_empty()) {
		return '<div class="px-6 py-12 text-center"><p class="text-base">Vaša korpa je prazna.</p><p class="mt-2 text-sm text-ink/60">Dodajte proizvod i pojaviće se ovde.</p></div>';
	}

	ob_start();
	foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
		$product = isset($cart_item['data']) ? $cart_item['data'] : false;
		if (! $product || ! $product->exists() || empty($cart_item['quantity'])) {
			continue;
		}

		$product_id = $cart_item['product_id'];
		$thumbnail  = $product->get_image('woocommerce_thumbnail', array('class' => 'h-full w-full object-cover', 'loading' => 'lazy'));
		$item_data  = wc_get_formatted_cart_item_data($cart_item);
		$quantity   = (int) $cart_item['quantity'];
		$min        = $product->is_sold_individually() ? 1 : max(0, $product->get_min_purchase_quantity());
		$max        = $product->get_max_purchase_quantity();
		?>
		<article class="flex gap-4 border-b border-ink/10 py-5" data-cart-item data-cart-key="<?php echo esc_attr($cart_item_key); ?>">
			<a class="block h-28 w-[84px] shrink-0 overflow-hidden bg-[#f4f3f1]" href="<?php echo esc_url($product->get_permalink($cart_item)); ?>" tabindex="-1" aria-hidden="true"><?php echo wp_kses_post($thumbnail); ?></a>
			<div class="min-w-0 flex-1">
				<div class="flex items-start justify-between gap-3">
					<a class="text-[15px] leading-snug" href="<?php echo esc_url($product->get_permalink($cart_item)); ?>"><?php echo esc_html($product->get_name()); ?></a>
					<button type="button" class="shrink-0 p-1 text-[12px] text-ink/55 underline underline-offset-2 hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink" data-cart-remove aria-label="Ukloni <?php echo esc_attr($product->get_name()); ?> iz korpe">Ukloni</button>
				</div>
				<?php if ($item_data) : ?>
					<div class="mt-1 text-[12px] leading-relaxed text-ink/60"><?php echo wp_kses_post($item_data); ?></div>
				<?php endif; ?>
				<div class="mt-3 flex items-center justify-between gap-3">
					<div class="inline-flex h-9 items-center border border-ink/20" aria-label="Količina proizvoda">
						<button type="button" class="h-full w-9 text-lg leading-none hover:bg-ink/5 focus-visible:outline-2 focus-visible:outline-ink" data-cart-quantity-step="-1" aria-label="Smanji količinu">−</button>
						<input class="h-full w-10 border-0 bg-transparent p-0 text-center text-sm focus:outline-none" type="number" inputmode="numeric" data-cart-quantity value="<?php echo esc_attr($quantity); ?>" min="<?php echo esc_attr($min); ?>" <?php echo $max > 0 ? 'max="' . esc_attr($max) . '"' : ''; ?> aria-label="Količina za <?php echo esc_attr($product->get_name()); ?>">
						<button type="button" class="h-full w-9 text-lg leading-none hover:bg-ink/5 focus-visible:outline-2 focus-visible:outline-ink" data-cart-quantity-step="1" aria-label="Povećaj količinu">+</button>
					</div>
					<span class="text-[14px] font-medium"><?php echo wp_kses_post($cart->get_product_subtotal($product, $quantity)); ?></span>
				</div>
			</div>
		</article>
		<?php
	}

	return ob_get_clean();
}

/**
 * Render the reusable cart drawer shell and current WooCommerce cart data.
 *
 * @return string Drawer HTML.
 */
function fishing_store_cart_drawer_html()
{
	$cart         = function_exists('WC') && WC()->cart ? WC()->cart : null;
	$subtotal     = $cart ? $cart->get_cart_subtotal() : (function_exists('wc_price') ? wc_price(0) : '');
	$cart_url     = function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/');
	$checkout_url = function_exists('wc_get_checkout_url') ? wc_get_checkout_url() : home_url('/');

	ob_start();
	?>
	<div id="fishing-store-cart-drawer" class="fixed inset-0 z-[100] invisible" data-cart-drawer aria-hidden="true">
		<button type="button" class="absolute inset-0 h-full w-full bg-ink/45 opacity-0 transition-opacity duration-300" data-cart-overlay tabindex="-1" aria-label="Zatvori korpu"></button>
		<aside class="absolute inset-y-0 right-0 flex w-full max-w-[440px] translate-x-full flex-col bg-white shadow-2xl transition-transform duration-300 ease-out" data-cart-panel role="dialog" aria-modal="true" aria-labelledby="cart-drawer-title" tabindex="-1">
			<header class="flex items-center justify-between border-b border-ink/10 px-6 py-5">
				<h2 id="cart-drawer-title" class="text-[20px]">Vaša korpa <span class="ml-1 text-[14px] text-ink/55" data-drawer-count>(<?php echo esc_html(fishing_store_cart_contents_count()); ?>)</span></h2>
				<button type="button" class="p-2 text-2xl leading-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink" data-cart-close aria-label="Zatvori korpu">&times;</button>
			</header>
			<div class="min-h-0 flex-1 overflow-y-auto px-6" data-cart-items aria-live="polite" aria-busy="false">
				<p class="hidden py-3 text-center text-[12px] text-ink/60" data-cart-loading role="status">Korpa se ažurira…</p>
				<?php echo fishing_store_cart_drawer_contents_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Product/cart markup is escaped by WooCommerce and this template. ?>
			</div>
			<footer class="border-t border-ink/10 px-6 pb-6 pt-5">
				<p class="mb-3 hidden text-[13px] text-[#A33A2B]" data-cart-error role="status" aria-live="assertive" tabindex="-1"></p>
				<div class="flex items-center justify-between text-[15px]"><span>Međuzbir</span><span class="font-medium" data-cart-subtotal><?php echo wp_kses_post($subtotal); ?></span></div>
				<p class="mt-2 text-[12px] leading-relaxed text-ink/55">Troškovi isporuke i porezi obračunavaju se prilikom završetka kupovine.</p>
				<a class="mt-5 flex h-12 w-full items-center justify-center rounded bg-ink px-5 text-[11px] uppercase tracking-[0.16em] text-white transition hover:bg-ink/90" href="<?php echo esc_url($checkout_url); ?>">Završi kupovinu</a>
				<a class="mt-3 flex h-11 w-full items-center justify-center border border-ink/25 px-5 text-[11px] uppercase tracking-[0.16em] transition hover:border-ink" href="<?php echo esc_url($cart_url); ?>">Pogledaj korpu</a>
				<button type="button" class="mt-3 w-full py-2 text-[13px] underline underline-offset-4" data-cart-continue>Nastavi kupovinu</button>
			</footer>
		</aside>
	</div>
	<?php
	return ob_get_clean();
}

function fishing_store_render_cart_drawer()
{
	echo fishing_store_cart_drawer_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Drawer renderer escapes its dynamic output.
}
add_action('wp_footer', 'fishing_store_render_cart_drawer', 20);

/** Return refreshed drawer fragments and, when requested, the native cart page. */
function fishing_store_cart_ajax_fragments( $include_cart_page = false ) {
	$fragments = apply_filters( 'woocommerce_add_to_cart_fragments', array() );
	if ( $include_cart_page && shortcode_exists( 'woocommerce_cart' ) ) {
		$fragments['[data-cart-page]'] = do_shortcode( '[woocommerce_cart]' );
	}
	return $fragments;
}

function fishing_store_cart_drawer_ajax()
{
	if (! check_ajax_referer('fishing_store_cart_drawer', 'nonce', false)) {
		wp_send_json_error(array('message' => 'Sesija je istekla. Osvežite stranicu.'), 403);
	}
	if (! function_exists('WC') || ! WC()->cart) {
		wp_send_json_error(array('message' => 'Korpa trenutno nije dostupna.'), 500);
	}

	$operation = isset($_POST['operation']) ? sanitize_key(wp_unslash($_POST['operation'])) : '';
	$key       = isset($_POST['cart_item_key']) ? wc_clean(wp_unslash($_POST['cart_item_key'])) : '';
	$include_cart_page = ! empty( $_POST['cart_page'] );
	$cart      = WC()->cart;

	if ('update' === $operation) {
		$quantity = isset($_POST['quantity']) ? wc_stock_amount(wp_unslash($_POST['quantity'])) : 0;
		$items    = $cart->get_cart();
		if (! isset($items[$key])) {
			wp_send_json_error(array('message' => 'Proizvod više nije u korpi.'), 404);
		}
		$product = $items[$key]['data'];
		$min     = $product->is_sold_individually() ? 1 : max(0, $product->get_min_purchase_quantity());
		$max     = $product->get_max_purchase_quantity();
		if ($quantity < $min || ($max > 0 && $quantity > $max)) {
			wp_send_json_error(array('message' => 'Izabrana količina nije dostupna.'), 400);
		}
		$cart->set_quantity($key, $quantity, true);
	} elseif ('remove' === $operation) {
		if (! isset($cart->get_cart()[$key])) {
			wp_send_json_error(array('message' => 'Proizvod više nije u korpi.'), 404);
		}
		$cart->remove_cart_item($key);
	} else {
		wp_send_json_error(array('message' => 'Zahtev nije ispravan.'), 400);
	}

	wp_send_json_success(array(
		'fragments'  => fishing_store_cart_ajax_fragments( $include_cart_page ),
		'cart_count' => $cart->get_cart_contents_count(),
		'cart_hash'  => $cart->get_cart_hash(),
	));
}
add_action('wp_ajax_fishing_store_cart_drawer', 'fishing_store_cart_drawer_ajax');
add_action('wp_ajax_nopriv_fishing_store_cart_drawer', 'fishing_store_cart_drawer_ajax');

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

		// Confirm the submitted attribute values match the selected variation. The
		// cart still performs the final stock and purchasability validation.
		$expected_attributes = $variation_product->get_variation_attributes();
		foreach ($variation as $attribute_name => $selected_value) {
			if (isset($expected_attributes[$attribute_name]) && '' !== $expected_attributes[$attribute_name] && (string) $selected_value !== (string) $expected_attributes[$attribute_name]) {
				wp_send_json_error(array('message' => 'Izabrana kombinacija nije dostupna.'), 400);
			}
		}
	}

	if ($product->is_type('variable')) {
		$required_attributes = $product->get_variation_attributes();
		foreach ($required_attributes as $attribute_name => $options) {
			$key = 'attribute_' . sanitize_title($attribute_name);
			if (taxonomy_exists($attribute_name)) {
				$key = 'attribute_' . $attribute_name;
			}
			if (! isset($variation[$key]) || '' === (string) $variation[$key]) {
				wp_send_json_error(array('message' => 'Izaberite sve opcije proizvoda.'), 400);
			}
		}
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
