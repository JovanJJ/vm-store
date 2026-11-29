<?php
/**
 * Quick view support for the product archive.
 *
 * @package fishing-store
 */

/**
 * Load the quick view script on the shop and product taxonomy archives.
 *
 * WooCommerce only loads the variation script on single product pages, but the
 * quick view renders the same add-to-cart form, so it has to be available here.
 */
function fishing_store_quick_view_assets()
{
	if (! function_exists('is_shop') || (! is_shop() && ! is_product_taxonomy())) {
		return;
	}

	$script_path = get_template_directory() . '/js/quick-view.js';

	wp_enqueue_script(
		'fishing-store-quick-view',
		get_template_directory_uri() . '/js/quick-view.js',
		array(),
		file_exists($script_path) ? filemtime($script_path) : _S_VERSION,
		true
	);

	wp_localize_script(
		'fishing-store-quick-view',
		'fishingStoreQuickView',
		array(
			'ajaxUrl' => admin_url('admin-ajax.php'),
			'nonce'   => wp_create_nonce('fishing_store_quick_view'),
		)
	);

	wp_enqueue_script('wc-add-to-cart-variation');
}
add_action('wp_enqueue_scripts', 'fishing_store_quick_view_assets', 20);

/**
 * Render a product detail layout for the quick view modal.
 */
function fishing_store_quick_view_ajax()
{
	check_ajax_referer('fishing_store_quick_view', 'nonce');

	if (! function_exists('wc_get_product')) {
		wp_send_json_error(array('message' => 'WooCommerce is not active.'), 500);
	}

	$product_id         = isset($_POST['product_id']) ? absint(wp_unslash($_POST['product_id'])) : 0;
	$quick_view_product = wc_get_product($product_id);

	if (! $quick_view_product || 'publish' !== get_post_status($product_id) || ! $quick_view_product->is_visible()) {
		wp_send_json_error(array('message' => 'Product not found.'), 404);
	}

	global $post, $product;

	$post    = get_post($product_id);
	$product = $quick_view_product;

	setup_postdata($post);

	ob_start();
	get_template_part(
		'template-parts/product-detail',
		null,
		array(
			'product' => $product,
			'context' => 'quick-view',
		)
	);
	$html = ob_get_clean();

	wp_reset_postdata();

	wp_send_json_success(array('html' => $html));
}
add_action('wp_ajax_fishing_store_quick_view', 'fishing_store_quick_view_ajax');
add_action('wp_ajax_nopriv_fishing_store_quick_view', 'fishing_store_quick_view_ajax');
