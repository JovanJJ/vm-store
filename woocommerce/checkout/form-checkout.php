<?php
/**
 * Checkout Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_checkout_form', $checkout );

// If checkout registration is disabled and not logged in, the user cannot checkout.
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
		echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', 'Za završetak kupovine prijavite se na svoj nalog.' ) );
	return;
}

?>

<form name="checkout" method="post" class="checkout woocommerce-checkout container-site mx-auto w-full max-w-[1280px] py-8 lg:py-12" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" aria-label="Završetak kupovine">
	<header class="mx-auto mb-7 w-full max-w-[1280px] pb-1 lg:mb-9">
		<h1 class="text-[28px] leading-tight lg:text-[34px]">Završetak kupovine</h1>
		<p class="mt-2 text-[14px] text-ink/65">Unesite podatke za dostavu i pregledajte porudžbinu.</p>
	</header>

	<?php if ( $checkout->get_checkout_fields() ) : ?>
		<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>
	<?php endif; ?>

	<div class="checkout-layout grid items-start gap-6 md:gap-8 lg:grid-cols-[minmax(0,1.2fr)_minmax(320px,0.8fr)] lg:gap-10">
		<?php if ( $checkout->get_checkout_fields() ) : ?>
			<section class="checkout-customer-details min-w-0 rounded border border-ink/10 bg-[#F8F7F5] p-5 shadow-[0_4px_18px_rgba(42,55,67,0.04)] sm:p-6 lg:p-7" id="customer_details" aria-labelledby="customer-details-heading">
				<h2 id="customer-details-heading" class="sr-only">Informacije za dostavu</h2>
				<div class="col-1"><?php do_action( 'woocommerce_checkout_billing' ); ?></div>
				<div class="col-2"><?php do_action( 'woocommerce_checkout_shipping' ); ?></div>
				<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>
			</section>
		<?php endif; ?>

		<section class="checkout-order-summary min-w-0 border border-ink/10 bg-[#F8F7F5] p-5 lg:sticky lg:top-24 lg:p-7" aria-labelledby="order_review_heading">
			<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
			<h2 id="order_review_heading" class="mb-5 text-[21px]">Pregled porudžbine</h2>
			<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>
			<div id="order_review" class="woocommerce-checkout-review-order">
				<?php do_action( 'woocommerce_checkout_order_review' ); ?>
			</div>
			<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
		</section>
	</div>

</form>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
