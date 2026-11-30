<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package fishing-store
 */

$is_checkout_page = function_exists( 'is_checkout' ) && is_checkout();
$is_cart_page     = function_exists( 'is_cart' ) && is_cart();
$is_store_page    = $is_checkout_page || $is_cart_page;

get_header();
?>

	<main id="primary" class="site-main">

		<?php
		while ( have_posts() ) :
			the_post();

			if ( $is_checkout_page ) {
				// Always use the classic checkout so this theme's WooCommerce
				// template overrides and checkout styles are applied consistently,
				// even if the saved page content contains the Checkout Block.
				if ( shortcode_exists( 'woocommerce_checkout' ) ) {
					echo do_shortcode( '[woocommerce_checkout]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Native WooCommerce shortcode renders checkout markup.
				}
			} elseif ( $is_cart_page ) {
				// Always use the classic cart so the theme's cart template and
				// Serbian labels render even if the saved page contains a Cart Block.
				if ( shortcode_exists( 'woocommerce_cart' ) ) {
					echo do_shortcode( '[woocommerce_cart]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Native WooCommerce shortcode renders cart markup.
				}
			} else {
				get_template_part( 'template-parts/content', 'page' );
			}

			// If comments are open or we have at least one comment, load up the comment template.
			if ( ! $is_store_page && ( comments_open() || get_comments_number() ) ) :
				comments_template();
			endif;

		endwhile; // End of the loop.
		?>

	</main><!-- #main -->

<?php
if ( ! $is_store_page ) {
	get_sidebar();
}

get_footer();
