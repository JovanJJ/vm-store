<?php
/**
 * Theme empty cart template, preserving WooCommerce's empty-cart action.
 *
 * @package WooCommerce\Templates
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="container-site py-16 text-center lg:py-24" aria-labelledby="cart-empty-title">
	<?php
	/**
	 * Preserve WooCommerce notices and the native empty-cart message.
	 *
	 * @hooked woocommerce_output_all_notices - 5
	 * @hooked wc_empty_cart_message - 10
	 */
	do_action( 'woocommerce_cart_is_empty' );
	?>
	<h1 id="cart-empty-title" class="mt-5 text-[30px] leading-tight lg:text-[38px]">Vaša korpa je prazna</h1>
	<p class="mx-auto mt-3 max-w-md text-[15px] leading-relaxed text-ink/65">Izaberite neki od proizvoda i ovde ćete moći da pregledate svoju porudžbinu.</p>
	<?php if ( wc_get_page_id( 'shop' ) > 0 ) : ?>
		<p class="return-to-shop mt-7">
			<a class="button wc-backward inline-flex h-12 items-center justify-center rounded bg-ink px-7 text-[11px] uppercase tracking-[0.16em] text-white transition hover:bg-ink/90<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>">Nastavi kupovinu</a>
		</p>
	<?php endif; ?>
</section>
