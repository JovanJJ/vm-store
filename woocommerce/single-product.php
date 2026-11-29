<?php
/**
 * Single product template.
 *
 * Displays a WooCommerce product using the theme header and the existing
 * product-page design.
 *
 * @package fishing-store
 */

get_header();

if ( have_posts() ) {
	the_post();
}

global $product;

if ( ! is_a( $product, 'WC_Product' ) ) {
	$product = wc_get_product( get_the_ID() );
}

if ( ! $product ) {
	?>
	<main class="container-site py-24 text-center">
		<p class="text-[16px]">Proizvod nije pronađen.</p>
	</main>
	</div><!-- #page -->
	<?php wp_footer(); ?>
	</body>
	</html>
	<?php
	return;
}

$product_id       = $product->get_id();
$theme_images     = get_template_directory_uri() . '/themes/images';
$related_ids      = wc_get_related_products( $product_id, 5 );
$related_products = array();

foreach ( $related_ids as $related_id ) {
	$related_product = wc_get_product( $related_id );
	if ( $related_product ) {
		$related_products[] = $related_product;
	}
}

$render_related_card = static function ( $related_product, $mobile = false ) {
	$card_classes  = $mobile ? 'group w-[44%] shrink-0 snap-start' : 'group';
	$image_classes = $mobile
		? 'h-full w-full object-cover'
		: 'h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]';
	?>
	<article class="<?php echo esc_attr( $card_classes ); ?>">
		<a href="<?php echo esc_url( $related_product->get_permalink() ); ?>" class="relative block aspect-[2/3] overflow-hidden bg-[#f4f3f1]">
			<?php
			echo $related_product->get_image(
				'woocommerce_thumbnail',
				array(
					'class'   => $image_classes,
					'loading' => 'lazy',
				)
			);
			?>
			<?php if ( ! $mobile ) : ?>
				<span class="pointer-events-none absolute inset-x-0 bottom-0 hidden translate-y-1 items-center justify-center bg-[#5B6670]/95 py-2.5 text-[13px] text-white opacity-0 transition group-hover:translate-y-0 group-hover:opacity-100 lg:flex">Brzi pregled</span>
			<?php endif; ?>
		</a>
		<a href="<?php echo esc_url( $related_product->get_permalink() ); ?>" class="mt-3 block text-[14px] leading-snug lg:text-[15px]">
			<?php echo esc_html( $related_product->get_name() ); ?>
		</a>
		<div class="mt-1 text-[13px] text-ink/80 lg:text-[14px]">
			<?php echo wp_kses_post( $related_product->get_price_html() ); ?>
		</div>
	</article>
	<?php
};
?>

<main>
	<?php get_template_part( 'template-parts/product-detail', null, array( 'product' => $product ) ); ?>

	<?php if ( $related_products ) : ?>
		<section class="pb-24 pt-16 lg:pb-28 lg:pt-24" aria-label="Možda vam se svidi">
			<div class="container-site">
				<h2 class="text-[28px] leading-tight lg:text-[30px]">Možda vam se svidi</h2>
			</div>

			<div class="mt-6 lg:hidden">
				<div id="recTrack" class="no-scrollbar flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-pl-4 px-4">
					<?php foreach ( $related_products as $related_product ) : ?>
						<?php $render_related_card( $related_product, true ); ?>
					<?php endforeach; ?>
				</div>
				<div class="mt-5 flex items-center gap-2 px-1">
					<button id="recPrev" class="p-1 text-ink/40 transition-colors hover:text-ink" aria-label="Prethodni proizvodi">
						<svg class="h-4 w-4 rotate-90"><use href="#i-chevron"/></svg>
					</button>
					<div class="relative h-[5px] flex-1 overflow-hidden rounded-full bg-[#E4E3DF]">
						<div id="recThumb" class="absolute left-0 top-0 h-full rounded-full bg-[#7A7A76]"></div>
					</div>
					<button id="recNext" class="p-1 text-ink/40 transition-colors hover:text-ink" aria-label="Sledeći proizvodi">
						<svg class="h-4 w-4 -rotate-90"><use href="#i-chevron"/></svg>
					</button>
				</div>
			</div>

			<div class="container-site hidden lg:block">
				<div class="mt-8 grid grid-cols-5 gap-6">
					<?php foreach ( $related_products as $related_product ) : ?>
						<?php $render_related_card( $related_product, false ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

    <section class="bg-mist pb-12 pt-16 lg:pb-16 lg:pt-20" aria-label="Reviews">
      <h2 class="text-center text-[34px] leading-tight lg:text-[40px]">Hear it from them</h2>

      <div id="reviewTrack" class="no-scrollbar relative mt-10 flex snap-x snap-mandatory gap-6 overflow-x-auto px-4 lg:mt-14 lg:gap-8 lg:px-8">
        <div class="w-[8%] shrink-0 lg:w-[27%]" aria-hidden="true"></div>
        <article class="w-[84%] shrink-0 snap-center bg-white px-7 py-10 text-center shadow-[0_16px_40px_rgba(42,55,67,0.08)] lg:w-[46%] lg:px-14 lg:py-12">
          <div class="flex justify-center gap-1.5">
            <svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg>
          </div>
          <p class="mt-5 text-[16px] leading-relaxed lg:text-[17px]">Couldn't be happier with the service I received from this company.</p>
          <p class="mt-6 text-[16px] font-medium">Leslie M.</p>
          <p class="mt-1 text-[14px] text-ink/70">Toronto, ON</p>
        </article>
        <article class="w-[84%] shrink-0 snap-center bg-white px-7 py-10 text-center shadow-[0_16px_40px_rgba(42,55,67,0.08)] lg:-translate-y-6 lg:w-[46%] lg:px-14 lg:py-16">
          <div class="flex justify-center gap-1.5">
            <svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg>
          </div>
          <p class="mt-5 text-[16px] leading-relaxed lg:text-[17px]">Really went out of their way to make me feel special as a customer, highly recommend!</p>
          <p class="mt-6 text-[16px] font-medium">Rachel F.</p>
          <p class="mt-1 text-[14px] text-ink/70">Los Angeles, CA</p>
        </article>
        <article class="w-[84%] shrink-0 snap-center bg-white px-7 py-10 text-center shadow-[0_16px_40px_rgba(42,55,67,0.08)] lg:w-[46%] lg:px-14 lg:py-12">
          <div class="flex justify-center gap-1.5">
            <svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg>
          </div>
          <p class="mt-5 text-[16px] leading-relaxed lg:text-[17px]">Fantastic fabrics, great fit and no issues going through the laundry either!</p>
          <p class="mt-6 text-[16px] font-medium">Sam R.</p>
          <p class="mt-1 text-[14px] text-ink/70">Brooklyn, NY</p>
        </article>
        <article class="w-[84%] shrink-0 snap-center bg-white px-7 py-10 text-center shadow-[0_16px_40px_rgba(42,55,67,0.08)] lg:w-[46%] lg:px-14 lg:py-12">
          <div class="flex justify-center gap-1.5">
            <svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg>
          </div>
          <p class="mt-5 text-[16px] leading-relaxed lg:text-[17px]">Beautifully made pieces that feel even better in person. I reach for them constantly.</p>
          <p class="mt-6 text-[16px] font-medium">Priya K.</p>
          <p class="mt-1 text-[14px] text-ink/70">Austin, TX</p>
        </article>
        <article class="w-[84%] shrink-0 snap-center bg-white px-7 py-10 text-center shadow-[0_16px_40px_rgba(42,55,67,0.08)] lg:w-[46%] lg:px-14 lg:py-12">
          <div class="flex justify-center gap-1.5">
            <svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg><svg class="h-3.5 w-3.5"><use href="#i-star"/></svg>
          </div>
          <p class="mt-5 text-[16px] leading-relaxed lg:text-[17px]">The linen is soft, the fit is easy, and the colors go with everything I own.</p>
          <p class="mt-6 text-[16px] font-medium">Dana W.</p>
          <p class="mt-1 text-[14px] text-ink/70">Portland, OR</p>
        </article>
        <div class="w-[8%] shrink-0 lg:w-[27%]" aria-hidden="true"></div>
      </div>

      <div class="mt-8 flex justify-center gap-2.5 lg:mt-10">
        <button data-review-dot="0" data-active="false" class="h-2 w-2 rounded-full bg-ink/25 transition-colors data-[active=true]:bg-ink" aria-label="Go to review 1"></button>
        <button data-review-dot="1" data-active="true" class="h-2 w-2 rounded-full bg-ink/25 transition-colors data-[active=true]:bg-ink" aria-label="Go to review 2"></button>
        <button data-review-dot="2" data-active="false" class="h-2 w-2 rounded-full bg-ink/25 transition-colors data-[active=true]:bg-ink" aria-label="Go to review 3"></button>
        <button data-review-dot="3" data-active="false" class="h-2 w-2 rounded-full bg-ink/25 transition-colors data-[active=true]:bg-ink" aria-label="Go to review 4"></button>
        <button data-review-dot="4" data-active="false" class="h-2 w-2 rounded-full bg-ink/25 transition-colors data-[active=true]:bg-ink" aria-label="Go to review 5"></button>
      </div>
    </section>

    <section class="relative" aria-label="Sustainability">
      <img src="<?php echo esc_url( $theme_images . '/3.png' ); ?>" alt="Soft natural light through linen curtains" class="h-[520px] w-full object-cover object-center lg:h-[580px]">
      <div class="absolute inset-0 bg-ink/40"></div>
      <div class="absolute inset-0 flex flex-col items-center justify-center px-6 text-center text-white">
        <p class="text-[12px] uppercase tracking-[0.26em] lg:text-[13px]">Crafted with care</p>
        <h2 class="mt-4 text-[40px] leading-[1.05] lg:text-[64px]">Focus on Sustainability</h2>
        <p class="mt-5 max-w-[520px] text-[16px] leading-relaxed lg:mt-6 lg:text-[18px]">Quality materials, thoughtful details, and products made to keep up.</p>
        <a href="#" class="mt-8 inline-flex items-center justify-center rounded-full border border-white px-8 py-3.5 text-[11px] uppercase leading-none tracking-[0.18em] transition-colors duration-300 hover:bg-white hover:text-ink">Learn more</a>
      </div>
    </section>
  </main>

  <footer class="bg-ink text-white" aria-label="Footer">
    <div class="container-site hidden gap-x-8 gap-y-12 py-16 lg:grid lg:grid-cols-[1fr_1fr_1fr_3fr] lg:py-20">
      <div>
        <h2 class="text-[13px] font-medium uppercase tracking-[0.16em]">Shop</h2>
        <ul class="mt-6 space-y-3.5 text-[14px] text-white/90">
          <li><a href="#" class="transition-opacity hover:opacity-70">New Arrivals</a></li>
          <li><a href="#" class="transition-opacity hover:opacity-70">Best Sellers</a></li>
          <li><a href="#" class="transition-opacity hover:opacity-70">Dresses</a></li>
          <li><a href="#" class="transition-opacity hover:opacity-70">Tees</a></li>
          <li><a href="#" class="transition-opacity hover:opacity-70">Linen</a></li>
          <li><a href="#" class="transition-opacity hover:opacity-70">Sale</a></li>
        </ul>
      </div>
      <div>
        <h2 class="text-[13px] font-medium uppercase tracking-[0.16em]">The Company</h2>
        <ul class="mt-6 space-y-3.5 text-[14px] text-white/90">
          <li><a href="#" class="transition-opacity hover:opacity-70">Our Story</a></li>
          <li><a href="#" class="transition-opacity hover:opacity-70">Sustainability</a></li>
          <li><a href="#" class="transition-opacity hover:opacity-70">Careers</a></li>
          <li><a href="#" class="transition-opacity hover:opacity-70">Brand Values</a></li>
        </ul>
      </div>
      <div>
        <h2 class="text-[13px] font-medium uppercase tracking-[0.16em]">Get Help</h2>
        <ul class="mt-6 space-y-3.5 text-[14px] text-white/90">
          <li><a href="#" class="transition-opacity hover:opacity-70">FAQ</a></li>
          <li><a href="#" class="transition-opacity hover:opacity-70">Shipping &amp; Returns</a></li>
          <li><a href="#" class="transition-opacity hover:opacity-70">Size Guide</a></li>
          <li><a href="#" class="transition-opacity hover:opacity-70">Contact Support</a></li>
        </ul>
      </div>
      <div>
        <h2 class="text-[13px] font-medium uppercase tracking-[0.16em]">Sign up for Impulse updates</h2>
        <p class="mt-6 max-w-[420px] text-[14px] leading-relaxed text-white/90">Be the first to know about our biggest and best sales. We'll never send more than one email a month.</p>
        <form class="mt-6 flex max-w-[420px] items-center border-b border-white/70 pb-2" action="#" method="post">
          <label for="newsletter-desktop" class="sr-only">Email address</label>
          <input id="newsletter-desktop" type="email" placeholder="Enter your email" class="w-full bg-transparent pr-4 text-[14px] text-white placeholder-white/70 focus:outline-none">
          <button type="submit" aria-label="Subscribe" class="shrink-0 transition-opacity hover:opacity-70">
            <svg class="h-5 w-5"><use href="#i-envelope"/></svg>
          </button>
        </form>
        <div class="mt-6 flex items-center gap-5">
          <a href="#" aria-label="Instagram" class="transition-opacity hover:opacity-70"><svg class="h-5 w-5"><use href="#i-instagram"/></svg></a>
          <a href="#" aria-label="Threads" class="transition-opacity hover:opacity-70"><svg class="h-5 w-5"><use href="#i-threads"/></svg></a>
          <a href="#" aria-label="Facebook" class="transition-opacity hover:opacity-70"><svg class="h-5 w-5"><use href="#i-facebook"/></svg></a>
          <a href="#" aria-label="YouTube" class="transition-opacity hover:opacity-70"><svg class="h-5 w-5"><use href="#i-youtube"/></svg></a>
          <a href="#" aria-label="Pinterest" class="transition-opacity hover:opacity-70"><svg class="h-5 w-5"><use href="#i-pinterest"/></svg></a>
          <a href="#" aria-label="TikTok" class="transition-opacity hover:opacity-70"><svg class="h-5 w-5"><use href="#i-tiktok"/></svg></a>
        </div>
      </div>
    </div>

    <div class="container-site py-8 lg:hidden">
      <details class="group border-b border-white/20 py-5">
        <summary class="flex cursor-pointer list-none items-center justify-between text-[14px] uppercase tracking-[0.14em] [&amp;::-webkit-details-marker]:hidden">
          Shop
          <svg class="h-4 w-4 transition-transform group-open:rotate-180"><use href="#i-chevron"/></svg>
        </summary>
        <ul class="mt-5 space-y-3.5 text-[14px] text-white/90">
          <li><a href="#">New Arrivals</a></li>
          <li><a href="#">Best Sellers</a></li>
          <li><a href="#">Dresses</a></li>
          <li><a href="#">Tees</a></li>
          <li><a href="#">Linen</a></li>
          <li><a href="#">Sale</a></li>
        </ul>
      </details>
      <details class="group border-b border-white/20 py-5">
        <summary class="flex cursor-pointer list-none items-center justify-between text-[14px] uppercase tracking-[0.14em] [&amp;::-webkit-details-marker]:hidden">
          The Company
          <svg class="h-4 w-4 transition-transform group-open:rotate-180"><use href="#i-chevron"/></svg>
        </summary>
        <ul class="mt-5 space-y-3.5 text-[14px] text-white/90">
          <li><a href="#">Our Story</a></li>
          <li><a href="#">Sustainability</a></li>
          <li><a href="#">Careers</a></li>
          <li><a href="#">Brand Values</a></li>
        </ul>
      </details>
      <details class="group border-b border-white/20 py-5">
        <summary class="flex cursor-pointer list-none items-center justify-between text-[14px] uppercase tracking-[0.14em] [&amp;::-webkit-details-marker]:hidden">
          Get Help
          <svg class="h-4 w-4 transition-transform group-open:rotate-180"><use href="#i-chevron"/></svg>
        </summary>
        <ul class="mt-5 space-y-3.5 text-[14px] text-white/90">
          <li><a href="#">FAQ</a></li>
          <li><a href="#">Shipping &amp; Returns</a></li>
          <li><a href="#">Size Guide</a></li>
          <li><a href="#">Contact Support</a></li>
        </ul>
      </details>
      <details class="group border-b border-white/20 py-5">
        <summary class="flex cursor-pointer list-none items-center justify-between text-[14px] uppercase tracking-[0.14em] [&amp;::-webkit-details-marker]:hidden">
          Sign up for Impulse updates
          <svg class="h-4 w-4 transition-transform group-open:rotate-180"><use href="#i-chevron"/></svg>
        </summary>
        <p class="mt-5 text-[14px] leading-relaxed text-white/90">Be the first to know about our biggest and best sales. We'll never send more than one email a month.</p>
        <form class="mt-5 flex items-center border-b border-white/70 pb-2" action="#" method="post">
          <label for="newsletter-mobile" class="sr-only">Email address</label>
          <input id="newsletter-mobile" type="email" placeholder="Enter your email" class="w-full bg-transparent pr-4 text-[14px] text-white placeholder-white/70 focus:outline-none">
          <button type="submit" aria-label="Subscribe" class="shrink-0"><svg class="h-5 w-5"><use href="#i-envelope"/></svg></button>
        </form>
        <div class="mt-6 flex items-center gap-5">
          <a href="#" aria-label="Instagram"><svg class="h-5 w-5"><use href="#i-instagram"/></svg></a>
          <a href="#" aria-label="Threads"><svg class="h-5 w-5"><use href="#i-threads"/></svg></a>
          <a href="#" aria-label="Facebook"><svg class="h-5 w-5"><use href="#i-facebook"/></svg></a>
          <a href="#" aria-label="YouTube"><svg class="h-5 w-5"><use href="#i-youtube"/></svg></a>
          <a href="#" aria-label="Pinterest"><svg class="h-5 w-5"><use href="#i-pinterest"/></svg></a>
          <a href="#" aria-label="TikTok"><svg class="h-5 w-5"><use href="#i-tiktok"/></svg></a>
        </div>
      </details>
    </div>

    <div class="pb-6 text-center text-[13px] text-white/80 lg:pb-8">Powered by Shopify</div>
  </footer>

</div><!-- #page -->

<script>
	(() => {
		const recTrack = document.getElementById('recTrack');
		const recThumb = document.getElementById('recThumb');

		if (recTrack && recThumb) {
			const syncRec = () => {
				const max = recTrack.scrollWidth - recTrack.clientWidth;
				const visible = Math.min(1, recTrack.clientWidth / recTrack.scrollWidth);
				const width = Math.max(visible * 100, 12);
				recThumb.style.width = width + '%';
				const progress = max > 0 ? recTrack.scrollLeft / max : 0;
				recThumb.style.left = progress * (100 - width) + '%';
			};

			recTrack.addEventListener('scroll', syncRec, { passive: true });
			window.addEventListener('resize', syncRec);
			syncRec();

			const recPrev = document.getElementById('recPrev');
			const recNext = document.getElementById('recNext');

			if (recPrev) {
				recPrev.addEventListener('click', () => recTrack.scrollBy({ left: -recTrack.clientWidth * 0.5, behavior: 'smooth' }));
			}

			if (recNext) {
				recNext.addEventListener('click', () => recTrack.scrollBy({ left: recTrack.clientWidth * 0.5, behavior: 'smooth' }));
			}
		}

		const reviewTrack = document.getElementById('reviewTrack');
		const reviewDots = Array.from(document.querySelectorAll('[data-review-dot]'));

		if (reviewTrack && reviewDots.length) {
			const reviewCards = Array.from(reviewTrack.querySelectorAll(':scope > article'));

			const centerReview = (i, behavior = 'smooth') => {
				const card = reviewCards[i];
				if (!card) {
					return;
				}
				const left = card.offsetLeft - (reviewTrack.clientWidth - card.offsetWidth) / 2;
				reviewTrack.scrollTo({ left: Math.max(0, left), behavior });
			};

			const syncReviewDots = () => {
				const center = reviewTrack.scrollLeft + reviewTrack.clientWidth / 2;
				let best = 0;
				let bestDist = Infinity;

				reviewCards.forEach((card, i) => {
					const dist = Math.abs(card.offsetLeft + card.offsetWidth / 2 - center);
					if (dist < bestDist) {
						bestDist = dist;
						best = i;
					}
				});

				reviewDots.forEach((dot, i) => {
					dot.dataset.active = String(i === best);
				});
			};

			reviewTrack.addEventListener('scroll', syncReviewDots, { passive: true });
			reviewDots.forEach((dot, i) => dot.addEventListener('click', () => centerReview(i)));
			window.addEventListener('load', () => setTimeout(() => centerReview(1, 'auto'), 200));
			syncReviewDots();
		}
	})();
</script>

<?php wp_footer(); ?>

</body>
</html>
