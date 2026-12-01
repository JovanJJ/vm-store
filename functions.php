<?php

/**
 * fishing-store functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package fishing-store
 */

if (! defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.0.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function fishing_store_setup()
{
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on fishing-store, use a find and replace
		* to change 'fishing-store' to the name of your theme in all the template files.
		*/
	load_theme_textdomain('fishing-store', get_template_directory() . '/languages');

	
	add_theme_support('woocommerce');
	

	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support('title-tag');

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support('post-thumbnails');

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__('Primary', 'fishing-store'),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'fishing_store_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action('after_setup_theme', 'fishing_store_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function fishing_store_content_width()
{
	$GLOBALS['content_width'] = apply_filters('fishing_store_content_width', 640);
}
add_action('after_setup_theme', 'fishing_store_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function fishing_store_widgets_init()
{
	register_sidebar(
		array(
			'name'          => esc_html__('Sidebar', 'fishing-store'),
			'id'            => 'sidebar-1',
			'description'   => esc_html__('Add widgets here.', 'fishing-store'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action('widgets_init', 'fishing_store_widgets_init');

/**
 * Whether the current request should use the product styling.
 *
 * The shop, product taxonomies, single product and Popust page all share the
 * same Tailwind-based layout, so they skip the default underscores stylesheet
 * and WooCommerce's default stylesheets (which would otherwise override the
 * header and utility classes).
 */
function fishing_store_is_product_view()
{
	return function_exists('is_shop') && (is_shop() || is_product_taxonomy() || is_product() || is_page(array('popust', 'popusti')));
}

/**
 * Enqueue scripts and styles.
 */
function fishing_store_scripts()
{
	$is_product_view = fishing_store_is_product_view();
	$is_checkout_view = function_exists('is_checkout') && is_checkout();
	$is_cart_view = function_exists('is_cart') && is_cart();
	$is_club_tees_view = is_page('klupske-majice');
	$is_tailwind_landing_view = is_page(array('klupske-majice', 'kontakt', 'o-nama'));

	if (! is_front_page() && ! $is_product_view && ! $is_checkout_view && ! $is_cart_view && ! $is_tailwind_landing_view) {
		wp_enqueue_style('fishing-store-style', get_stylesheet_uri(), array(), _S_VERSION);
		wp_style_add_data('fishing-store-style', 'rtl', 'replace');
	}

	$tailwind_css = get_template_directory() . '/css/tailwind.css';

	wp_enqueue_style(
		'fishing-store-tailwind',
		get_template_directory_uri() . '/css/tailwind.css',
		array(),
		file_exists($tailwind_css) ? filemtime($tailwind_css) : _S_VERSION
	);

	wp_enqueue_script('fishing-store-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true);

	$cart_drawer_js = get_template_directory() . '/js/cart-drawer.js';
	wp_enqueue_script(
		'fishing-store-cart-drawer',
		get_template_directory_uri() . '/js/cart-drawer.js',
		array(),
		file_exists($cart_drawer_js) ? filemtime($cart_drawer_js) : _S_VERSION,
		true
	);
	wp_localize_script(
		'fishing-store-cart-drawer',
		'fishingStoreCartDrawer',
		array(
			'ajaxUrl' => admin_url('admin-ajax.php'),
			'nonce'   => wp_create_nonce('fishing_store_cart_drawer'),
		)
	);

	if ( $is_club_tees_view ) {
		$club_inquiry_js = get_template_directory() . '/js/club-inquiry.js';
		wp_enqueue_script(
			'fishing-store-club-inquiry',
			get_template_directory_uri() . '/js/club-inquiry.js',
			array(),
			file_exists( $club_inquiry_js ) ? filemtime( $club_inquiry_js ) : _S_VERSION,
			true
		);
	}

	if ( $is_checkout_view ) {
		$checkout_localization_js = get_template_directory() . '/js/checkout-localization.js';
		wp_enqueue_script(
			'fishing-store-checkout-localization',
			get_template_directory_uri() . '/js/checkout-localization.js',
			array(),
			file_exists( $checkout_localization_js ) ? filemtime( $checkout_localization_js ) : _S_VERSION,
			true
		);
	}

	if ($is_product_view) {
		$product_detail_js = get_template_directory() . '/js/product-detail.js';

		wp_enqueue_script(
			'fishing-store-product-detail',
			get_template_directory_uri() . '/js/product-detail.js',
			array(),
			file_exists($product_detail_js) ? filemtime($product_detail_js) : _S_VERSION,
			true
		);

		wp_localize_script(
			'fishing-store-product-detail',
			'fishingStoreCart',
			array(
				'ajaxUrl'  => admin_url('admin-ajax.php'),
				'nonce'    => wp_create_nonce('fishing_store_add_to_cart'),
				'cartUrl'  => wc_get_cart_url(),
				'messages' => array(
					'loading'       => 'Dodavanje u korpu…',
					'success'       => 'Proizvod je dodat u korpu.',
					'error'         => 'Došlo je do greške. Pokušajte ponovo.',
					'selectOptions' => 'Izaberite opcije proizvoda.',
					'unavailable'   => 'Izabrana kombinacija nije dostupna.',
				),
			)
		);
	}

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'fishing_store_scripts');

/**
 * Keep custom product, cart, checkout, and Tailwind landing layouts free of conflicting default styles.
 *
 * These templates use Tailwind for their layout, so WooCommerce's default
 * stylesheets would conflict with the custom utility classes.
 */
function fishing_store_dequeue_product_archive_styles()
{
	$is_checkout_view = function_exists('is_checkout') && is_checkout();
	$is_cart_view = function_exists('is_cart') && is_cart();
	$is_tailwind_landing_view = is_page(array('klupske-majice', 'kontakt', 'o-nama'));
	if (! fishing_store_is_product_view() && ! $is_checkout_view && ! $is_cart_view && ! $is_tailwind_landing_view) {
		return;
	}

	wp_dequeue_style('woocommerce-general');
	wp_dequeue_style('woocommerce-layout');
	wp_dequeue_style('woocommerce-smallscreen');
}
add_action('wp_enqueue_scripts', 'fishing_store_dequeue_product_archive_styles', 99);

/**
 * Set the document title for the custom front page.
 */
function fishing_store_front_page_title($title)
{
	if (is_front_page()) {
		return 'Impulse — Everyday Essentials';
	}

	return $title;
}
add_filter('pre_get_document_title', 'fishing_store_front_page_title');

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Quick view modal for the product archive.
 */
require get_template_directory() . '/inc/quick-view.php';

require get_template_directory() . '/inc/cart.php';

/**
 * WooCommerce classic checkout defaults and presentation.
 */
require get_template_directory() . '/inc/checkout.php';

/** Secure inquiry handling for the dedicated fishing-club T-shirt page. */
require get_template_directory() . '/inc/club-inquiries.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}
