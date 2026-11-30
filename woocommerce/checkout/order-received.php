<?php
/**
 * Serbian WooCommerce order-received status message.
 *
 * @package WooCommerce\Templates
 * @version 8.8.0
 * @var WC_Order|false $order
 */

defined( 'ABSPATH' ) || exit;

$default_message = $order ? 'Hvala na porudžbini! Vaša porudžbina je primljena.' : 'Podaci o porudžbini nisu dostupni. Proverite link ili kontaktirajte nas za pomoć.';
$message         = apply_filters( 'woocommerce_thankyou_order_received_text', $default_message, $order );
$message         = is_string( $message ) ? $message : $default_message;
?>
<p class="woocommerce-notice woocommerce-notice--success woocommerce-thankyou-order-received border border-[#2F6B3A]/25 bg-[#2F6B3A]/5 px-5 py-4 text-[16px] leading-relaxed text-[#285A32]" role="status">
	<?php echo wp_kses_post( $message ); ?>
</p>
