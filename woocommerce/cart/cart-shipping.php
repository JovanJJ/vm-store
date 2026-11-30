<?php
/**
 * Shipping methods in cart totals without destination details or address editing.
 *
 * @package WooCommerce\Templates
 * @version 11.2.0
 */

defined( 'ABSPATH' ) || exit;

?>
<tr class="woocommerce-shipping-totals shipping">
	<th><?php echo esc_html( $package_name ); ?></th>
	<td data-title="<?php echo esc_attr( $package_name ); ?>">
		<?php if ( ! empty( $available_methods ) && is_array( $available_methods ) ) : ?>
			<ul id="shipping_method" class="woocommerce-shipping-methods">
				<?php foreach ( $available_methods as $method ) : ?>
					<li>
						<?php if ( 1 < count( $available_methods ) ) : ?>
							<input type="radio" name="shipping_method[<?php echo esc_attr( $index ); ?>]" data-index="<?php echo esc_attr( $index ); ?>" id="shipping_method_<?php echo esc_attr( $index . '_' . sanitize_title( $method->id ) ); ?>" value="<?php echo esc_attr( $method->id ); ?>" class="shipping_method" <?php checked( $method->id, $chosen_method ); ?> />
						<?php else : ?>
							<input type="hidden" name="shipping_method[<?php echo esc_attr( $index ); ?>]" data-index="<?php echo esc_attr( $index ); ?>" id="shipping_method_<?php echo esc_attr( $index . '_' . sanitize_title( $method->id ) ); ?>" value="<?php echo esc_attr( $method->id ); ?>" class="shipping_method" />
						<?php endif; ?>
						<label for="shipping_method_<?php echo esc_attr( $index . '_' . sanitize_title( $method->id ) ); ?>"><?php echo wp_kses_post( wc_cart_totals_shipping_method_label( $method ) ); ?></label>
						<?php do_action( 'woocommerce_after_shipping_rate', $method, $index ); ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<span class="text-[12px] text-ink/60">Troškovi dostave obračunavaju se prilikom završetka kupovine.</span>
		<?php endif; ?>
	</td>
</tr>
