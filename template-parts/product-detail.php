<?php
/**
 * Product detail layout shared by the single product page and the quick view.
 *
 * @package fishing-store
 *
 * @var array $args {
 *     @type WC_Product $product Product to render.
 *     @type string     $context Either 'single' or 'quick-view'.
 * }
 */

$product = isset( $args['product'] ) && $args['product'] instanceof WC_Product ? $args['product'] : null;

if ( ! $product ) {
	return;
}

$context           = isset( $args['context'] ) ? $args['context'] : 'single';
$is_quick_view     = 'quick-view' === $context;
$product_id        = $product->get_id();
$product_name      = $product->get_name();
$main_image_id     = $product->get_image_id();
$gallery_image_ids = $product->get_gallery_image_ids();
$image_ids         = array_values( array_filter( array_merge( array( $main_image_id ), $gallery_image_ids ) ) );
$has_gallery       = count( $image_ids ) > 1;
$short_description = $product->get_short_description();
$description       = $product->get_description();
$is_in_stock       = $product->is_in_stock();
$stock_quantity    = $product->get_stock_quantity();
$bullet_points     = array();
$heading_tag       = $is_quick_view ? 'h2' : 'h1';
$has_additional_info  = $product->has_attributes() || $product->has_dimensions() || $product->has_weight();
$variation_attributes = $product->is_type( 'variable' ) ? array_filter( $product->get_variation_attributes() ) : array();
$section_classes   = $is_quick_view
	? 'product-detail js-product-detail pb-2'
	: 'product-detail js-product-detail container-site pb-16 pt-6 lg:pb-24 lg:pt-8';

for ( $i = 1; $i <= 3; $i++ ) {
	$bullet = function_exists( 'get_field' )
		? get_field( 'bullet_point_' . $i, $product_id )
		: get_post_meta( $product_id, 'bullet_point_' . $i, true );

	if ( $bullet ) {
		$bullet_points[] = $bullet;
	}
}
?>
<section class="<?php echo esc_attr( $section_classes ); ?>" aria-label="<?php echo esc_attr( $product_name ); ?>">
	<div class="grid gap-10 lg:grid-cols-[1.05fr_1fr] lg:items-start lg:gap-16">
		<div class="flex flex-col gap-4 lg:grid lg:grid-cols-[80px_minmax(0,1fr)] lg:items-start lg:gap-4">
			<div class="order-1 min-w-0 lg:order-2 <?php echo $has_gallery ? 'lg:col-start-2' : 'lg:col-span-2'; ?>">
				<div class="aspect-[2/3] overflow-hidden bg-[#f4f3f1]">
					<?php if ( $main_image_id ) : ?>
						<?php echo wp_get_attachment_image( $main_image_id, 'woocommerce_single', false, array( 'class' => 'js-product-image h-full w-full object-cover' ) ); ?>
					<?php else : ?>
						<img class="js-product-image h-full w-full object-cover" src="<?php echo esc_url( wc_placeholder_img_src( 'woocommerce_single' ) ); ?>" alt="<?php echo esc_attr( $product_name ); ?>">
					<?php endif; ?>
				</div>
			</div>

			<?php if ( $has_gallery ) : ?>
				<div class="no-scrollbar order-2 flex gap-3 overflow-x-auto lg:order-1 lg:col-start-1 lg:flex-col lg:gap-5 lg:overflow-visible">
					<?php foreach ( $image_ids as $index => $image_id ) : ?>
						<button type="button"
							class="gallery-thumb aspect-[4/5] w-[72px] shrink-0 overflow-hidden border border-[#dcdcd9] bg-[#f4f3f1] transition data-[active=true]:border-ink lg:w-full"
							data-src="<?php echo esc_url( wp_get_attachment_image_url( $image_id, 'woocommerce_single' ) ); ?>"
							data-image-id="<?php echo esc_attr( $image_id ); ?>"
							data-active="<?php echo 0 === $index ? 'true' : 'false'; ?>"
							aria-label="<?php echo esc_attr( sprintf( 'Prikaži sliku %d', $index + 1 ) ); ?>">
							<?php echo wp_get_attachment_image( $image_id, 'woocommerce_thumbnail', false, array( 'class' => 'h-full w-full object-cover' ) ); ?>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="lg:pt-14">
			<<?php echo esc_attr( $heading_tag ); ?> class="text-center text-[28px] leading-tight tracking-[-0.01em] lg:text-left lg:text-[40px]"><?php echo esc_html( $product_name ); ?></<?php echo esc_attr( $heading_tag ); ?>>

			<div class="single-product-price mt-6 text-[16px] lg:justify-start lg:text-[17px]" data-product-price aria-live="polite">
				<?php echo wp_kses_post( $product->get_price_html() ); ?>
			</div>

			<?php if ( $short_description ) : ?>
				<div class="single-product-excerpt mt-6 text-[15px] leading-[1.65] text-ink/90 lg:text-[16px]">
					<?php woocommerce_template_single_excerpt(); ?>
				</div>
			<?php endif; ?>

			<?php if ( $bullet_points ) : ?>
				<ul class="single-product-bullets list-none mt-5 space-y-2 text-[15px] leading-relaxed text-ink/85 lg:text-[16px]">
					<?php foreach ( $bullet_points as $bullet ) : ?>
						<li class="flex items-start gap-2.5">
							<span class="mt-[9px] h-1.5 w-1.5 shrink-0 rounded-full bg-tide"></span>
							<span><?php echo wp_kses_post( $bullet ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<div class="mt-6 flex items-center justify-center gap-2 text-[15px] lg:justify-start" data-product-stock>
				<span class="h-2.5 w-2.5 rounded-full <?php echo $is_in_stock ? 'bg-[#4CAF50]' : 'bg-[#C0392B]'; ?>" data-stock-dot></span>
				<span data-stock-text aria-live="polite">
					<?php
					if ( $is_in_stock ) {
						echo 'Na stanju';
						if ( null !== $stock_quantity && $stock_quantity > 0 ) {
							echo ' (' . esc_html( $stock_quantity ) . ')';
						}
						echo ', spremno za slanje';
					} else {
						echo 'Nema na stanju';
					}
					?>
				</span>
			</div>

			<?php if ( $variation_attributes ) : ?>
				<div class="product-swatches mt-6 grid gap-5">
					<?php foreach ( $variation_attributes as $attribute_name => $options ) : ?>
						<?php
						if ( empty( $options ) ) {
							continue;
						}

						$attribute_label = wc_attribute_label( $attribute_name );
						$is_color        = fishing_store_is_color_attribute( $attribute_name, $attribute_label );
						$is_size         = fishing_store_is_size_attribute( $attribute_name, $attribute_label );
						$field_name      = 'attribute_' . sanitize_title( $attribute_name );
						$selected_value  = (string) $product->get_variation_default_attribute( $attribute_name );
						$option_names    = array();
						$option_colors   = array();

						if ( taxonomy_exists( $attribute_name ) ) {
							$terms = wc_get_product_terms( $product_id, $attribute_name, array( 'fields' => 'all' ) );

							foreach ( $terms as $term ) {
								$option_names[ $term->slug ] = apply_filters( 'woocommerce_variation_option_name', $term->name, $term, $attribute_name, $product );

								if ( $is_color ) {
									$option_colors[ $term->slug ] = fishing_store_get_swatch_color( $term );
								}
							}
						} else {
							foreach ( $options as $option ) {
								$option_names[ $option ] = apply_filters( 'woocommerce_variation_option_name', $option, null, $attribute_name, $product );

								if ( $is_color ) {
									$option_colors[ $option ] = fishing_store_get_swatch_color( null, $option );
								}
							}
						}

						$selected_name = isset( $option_names[ $selected_value ] ) ? $option_names[ $selected_value ] : '';
						?>
						<div class="product-swatch-group grid justify-items-start gap-3" data-swatch-group data-attribute="<?php echo esc_attr( $field_name ); ?>">
							<p class="product-swatch-label text-sm font-medium leading-snug">
								<?php echo esc_html( $attribute_label ); ?>:
								<span class="product-swatch-value font-semibold" data-swatch-value aria-live="polite"><?php echo $selected_name ? esc_html( $selected_name ) : 'Izaberite'; ?></span>
							</p>
							<div class="product-swatch-options flex flex-wrap items-center gap-2.5" role="group" aria-label="<?php echo esc_attr( $attribute_label ); ?>">
								<?php foreach ( $options as $option ) : ?>
									<?php
									$option_name = isset( $option_names[ $option ] ) ? $option_names[ $option ] : $option;
									$is_selected = (string) $selected_value === (string) $option;
									?>
									<?php if ( $is_color ) : ?>
										<button type="button"
											class="product-swatch product-swatch--color inline-flex size-[38px] cursor-pointer items-center justify-center rounded-full border border-ink/25 bg-white p-[3px] transition-[border-color,background-color,color,box-shadow] duration-200 hover:border-ink/60 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink disabled:cursor-not-allowed disabled:opacity-[0.35] aria-pressed:border-ink aria-pressed:ring-1 aria-pressed:ring-ink"
											data-value="<?php echo esc_attr( $option ); ?>"
											data-name="<?php echo esc_attr( $option_name ); ?>"
											data-swatch-color="<?php echo esc_attr( isset( $option_colors[ $option ] ) ? $option_colors[ $option ] : '' ); ?>"
											aria-label="<?php echo esc_attr( $option_name ); ?>"
											aria-pressed="<?php echo $is_selected ? 'true' : 'false'; ?>"
											title="<?php echo esc_attr( $option_name ); ?>">
											<span class="product-swatch-color block size-full rounded-full bg-[var(--swatch-color,#d8d6d1)] shadow-[inset_0_0_0_1px_rgba(0,0,0,0.08)]" aria-hidden="true"></span>
										</button>
									<?php else : ?>
										<button type="button"
											class="product-swatch product-swatch--pill inline-flex h-[38px] min-w-[46px] cursor-pointer items-center justify-center rounded-full border border-ink/35 bg-transparent px-3.5 text-[13px] leading-none transition-[border-color,background-color,color,box-shadow] duration-200 hover:border-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink disabled:cursor-not-allowed disabled:opacity-[0.35] aria-pressed:border-ink aria-pressed:bg-ink aria-pressed:text-white<?php echo $is_size ? ' product-swatch--size uppercase tracking-[0.04em]' : ''; ?>"
											data-value="<?php echo esc_attr( $option ); ?>"
											data-name="<?php echo esc_attr( $option_name ); ?>"
											aria-pressed="<?php echo $is_selected ? 'true' : 'false'; ?>">
											<?php echo esc_html( $option_name ); ?>
										</button>
									<?php endif; ?>
								<?php endforeach; ?>
							</div>
							<?php if ( $is_size && $has_additional_info ) : ?>
								<button type="button" class="product-size-guide justify-self-start text-xs leading-snug text-ink/80 underline underline-offset-[3px] transition-colors hover:text-ink" data-size-guide>Tabela veličina</button>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="single-product-cart mt-6">
				<?php woocommerce_template_single_add_to_cart(); ?>
				<div class="product-cart-status mt-3 hidden text-[13px] leading-snug" role="status" aria-live="polite" data-cart-status></div>
			</div>

			<div class="mt-8 border-t border-ink/15">
				<details class="group border-b border-ink/15">
					<summary class="flex h-[50px] cursor-pointer list-none items-center justify-between text-[11px] uppercase tracking-[0.14em] [&amp;::-webkit-details-marker]:hidden">
						Opis
						<svg class="h-4 w-4 transition-transform group-open:rotate-180"><use href="#i-chevron"/></svg>
					</summary>
					<div class="single-product-description pb-5 text-[15px] leading-relaxed text-ink/80">
						<?php if ( $description ) : ?>
							<?php echo wp_kses_post( apply_filters( 'the_content', $description ) ); ?>
						<?php else : ?>
							<p>Nema opisa za ovaj proizvod.</p>
						<?php endif; ?>
					</div>
				</details>

				<?php if ( $has_additional_info ) : ?>
					<details class="group border-b border-ink/15">
						<summary class="flex h-[50px] cursor-pointer list-none items-center justify-between text-[11px] uppercase tracking-[0.14em] [&amp;::-webkit-details-marker]:hidden">
							Dodatne informacije
							<svg class="h-4 w-4 transition-transform group-open:rotate-180"><use href="#i-chevron"/></svg>
						</summary>
						<div class="single-product-attributes pb-5 text-[15px] leading-relaxed text-ink/80">
							<?php wc_display_product_attributes( $product ); ?>
						</div>
					</details>
				<?php endif; ?>

				<details class="group border-b border-ink/15">
					<summary class="flex h-[50px] cursor-pointer list-none items-center justify-between text-[11px] uppercase tracking-[0.14em] [&amp;::-webkit-details-marker]:hidden">
						Materijali i održavanje
						<svg class="h-4 w-4 transition-transform group-open:rotate-180"><use href="#i-chevron"/></svg>
					</summary>
					<p class="pb-5 text-[15px] leading-relaxed text-ink/80">100% organski pamuk. Pranje na hladno na nežnom programu. Sušenje na vazduhu. Peglanje na srednjoj temperaturi po potrebi.</p>
				</details>

				<details class="group border-b border-ink/15">
					<summary class="flex h-[50px] cursor-pointer list-none items-center justify-between text-[11px] uppercase tracking-[0.14em] [&amp;::-webkit-details-marker]:hidden">
						Isporuka i povraćaj
						<svg class="h-4 w-4 transition-transform group-open:rotate-180"><use href="#i-chevron"/></svg>
					</summary>
					<p class="pb-5 text-[15px] leading-relaxed text-ink/80">Besplatna isporuka za porudžbine preko $100. Povraćaj je moguć u roku od 30 dana od dostave.</p>
				</details>
			</div>

			<?php
			$share_url  = rawurlencode( $product->get_permalink() );
			$share_text = rawurlencode( $product_name );
			?>
			<div class="mt-8 flex items-center gap-7 text-[14px]">
				<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_attr( $share_url ); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 transition-opacity hover:opacity-70">
					<span class="flex h-5 w-5 items-center justify-center rounded-full bg-ink text-white"><svg class="h-3 w-3"><use href="#i-facebook"/></svg></span>
					Podeli
				</a>
				<a href="https://twitter.com/intent/tweet?url=<?php echo esc_attr( $share_url ); ?>&amp;text=<?php echo esc_attr( $share_text ); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 transition-opacity hover:opacity-70">
					<svg class="h-5 w-5"><use href="#i-x"/></svg>
					Podeli
				</a>
				<a href="https://pinterest.com/pin/create/button/?url=<?php echo esc_attr( $share_url ); ?>&amp;description=<?php echo esc_attr( $share_text ); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 transition-opacity hover:opacity-70">
					<svg class="h-5 w-5"><use href="#i-pinterest"/></svg>
					Pin it
				</a>
			</div>
		</div>
	</div>
</section>
