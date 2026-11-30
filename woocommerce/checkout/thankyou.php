<?php
/**
 * Theme order confirmation, retaining WooCommerce order access and hooks.
 *
 * @package WooCommerce\Templates
 * @version 11.2.0
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="woocommerce-order container-site py-10 lg:py-16">
	<?php if ( $order ) : ?>
		<?php do_action( 'woocommerce_before_thankyou', $order->get_id() ); ?>

		<?php if ( $order->has_status( 'failed' ) ) : ?>
			<?php
			$default_order_failed_text = 'Porudžbina nije mogla da bude obrađena. Pokušajte ponovo ili kontaktirajte nas za pomoć.';
			$order_failed_text         = apply_filters( 'woocommerce_thankyou_order_failed_text', $default_order_failed_text, $order );
			$order_failed_text         = is_string( $order_failed_text ) ? $order_failed_text : $default_order_failed_text;
			?>
			<p class="woocommerce-notice woocommerce-notice--error mb-5 border border-[#A33A2B]/40 bg-white px-4 py-3 text-[14px] text-[#8D3024]">
				<?php echo wp_kses_post( $order_failed_text ); ?>
			</p>
			<p class="woocommerce-notice woocommerce-notice--error flex flex-wrap gap-3">
				<a href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>" class="button inline-flex min-h-11 items-center justify-center rounded bg-ink px-5 text-[11px] uppercase tracking-[0.12em] text-white">Pokušaj ponovo</a>
				<?php if ( is_user_logged_in() ) : ?>
					<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="button inline-flex min-h-11 items-center justify-center border border-ink/25 px-5 text-[11px] uppercase tracking-[0.12em]">Moj nalog</a>
				<?php endif; ?>
			</p>
		<?php else : ?>
			<?php wc_get_template( 'checkout/order-received.php', array( 'order' => $order ) ); ?>

			<section class="woocommerce-order-overview-wrap mt-7 border border-ink/10 bg-[#F8F7F5] p-5 lg:p-7" aria-label="Podaci o porudžbini">
				<h2 class="text-[21px]">Podaci o porudžbini</h2>
				<ul class="woocommerce-order-overview mt-5 grid list-none gap-4 p-0 text-[13px] sm:grid-cols-2 lg:grid-cols-3">
					<li class="woocommerce-order-overview__order order"><span class="block text-ink/60">Broj porudžbine</span><strong class="mt-1 block text-[15px]"><?php echo esc_html( $order->get_order_number() ); ?></strong></li>
					<?php if ( $order->get_date_created() ) : ?>
						<li class="woocommerce-order-overview__date date"><span class="block text-ink/60">Datum</span><strong class="mt-1 block text-[15px]"><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></strong></li>
					<?php endif; ?>
					<?php if ( is_user_logged_in() && $order->get_user_id() === get_current_user_id() && $order->get_billing_email() ) : ?>
						<li class="woocommerce-order-overview__email email"><span class="block text-ink/60">Imejl adresa</span><strong class="mt-1 block text-[15px]"><?php echo esc_html( $order->get_billing_email() ); ?></strong></li>
					<?php endif; ?>
					<li class="woocommerce-order-overview__total total"><span class="block text-ink/60">Ukupan iznos</span><strong class="mt-1 block text-[15px]"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong></li>
					<?php if ( $order->get_payment_method() ) : ?>
						<li class="woocommerce-order-overview__payment-method method"><span class="block text-ink/60">Način plaćanja</span><strong class="mt-1 block text-[15px]"><?php echo 'cod' === $order->get_payment_method() ? 'Plaćanje pouzećem' : wp_kses_post( $order->get_payment_method_title() ); ?></strong></li>
					<?php endif; ?>
					<?php if ( 'cod' === $order->get_payment_method() ) : ?>
						<li class="woocommerce-order-overview__amount-due amount-due"><span class="block text-ink/60">Iznos za plaćanje kuriru</span><strong class="mt-1 block text-[15px]"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong></li>
					<?php endif; ?>
				</ul>
				<?php if ( 'cod' === $order->get_payment_method() ) : ?>
					<p class="mt-4 border-t border-ink/10 pt-4 text-[13px] leading-relaxed text-ink/70">Porudžbinu plaćate kuriru prilikom preuzimanja paketa.</p>
				<?php endif; ?>
			</section>
		<?php endif; ?>

		<?php do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() ); ?>
		<?php do_action( 'woocommerce_thankyou', $order->get_id() ); ?>

		<?php
		$shop_url = wc_get_page_permalink( 'shop' );
		$shop_url = $shop_url ? $shop_url : home_url( '/' );
		$shop_url = apply_filters( 'woocommerce_return_to_shop_redirect', $shop_url );
		?>
		<div class="mt-8">
			<a href="<?php echo esc_url( $shop_url ); ?>" class="inline-flex min-h-12 items-center justify-center rounded bg-ink px-7 text-[11px] uppercase tracking-[0.14em] text-white transition hover:bg-ink/90">Nastavi kupovinu</a>
		</div>
	<?php else : ?>
		<?php wc_get_template( 'checkout/order-received.php', array( 'order' => false ) ); ?>
	<?php endif; ?>
</div>
