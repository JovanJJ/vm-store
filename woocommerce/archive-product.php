<?php get_header(); ?>

  <main>
    <div class="container-site pt-10 lg:pt-28">
      <section class="bg-fog px-4 py-2.5 text-center lg:px-8 lg:py-2" aria-label="Save on select styles">
        <h1 class="mx-auto max-w-[210px] text-[28px] font-normal leading-[1.05] tracking-[-0.01em] lg:max-w-none lg:text-[30px] lg:leading-[1.2]">Save on Select Styles</h1>
        <div class="mt-2 flex flex-col items-center gap-2 lg:mt-4 lg:flex-row lg:justify-center lg:gap-6">
          <p class="text-[15px] leading-snug lg:max-w-none lg:text-[16px]"><span class="block lg:inline">Take an extra 10% off sale items</span> <span class="block lg:inline">— limited time</span></p>
          <a href="products.html" class="inline-flex h-[38px] shrink-0 items-center justify-center rounded-full border border-[#8d969d] px-4 text-[11px] uppercase leading-none tracking-[0.14em] transition-colors hover:bg-ink hover:text-white">Shop Now</a>
        </div>
      </section>
    </div>

    <div class="sticky top-[60px] z-30 mt-4 bg-white py-2 lg:static lg:mt-12 lg:bg-transparent lg:py-0">
      <div class="container-site">
        <div class="grid grid-cols-2 items-center gap-3.5 lg:grid-cols-[1fr_auto_1fr] lg:gap-0">
          <button class="inline-flex h-[44px] items-center justify-center gap-2.5 rounded-full border border-[#dcdcd9] bg-white px-4 text-[16px] transition-colors hover:border-ink/40 lg:h-[42px] lg:justify-self-start lg:px-[25px] lg:text-[15px]" aria-label="Filter products">
            <svg class="h-[18px] w-[18px]"><use href="#i-filter"/></svg>
            <span>Filter</span>
          </button>

          <?php $product_count = (int) $GLOBALS['wp_query']->found_posts; ?>
          <p class="hidden justify-self-center text-[16px] lg:block"><?php echo esc_html( $product_count ); ?> <?php echo esc_html( 1 === $product_count ? 'product' : 'products' ); ?></p>

          <div class="relative min-w-0 lg:w-[254px] lg:justify-self-end">
            <label for="sortBy" class="sr-only">Sort by</label>
            <select id="sortBy" class="h-[44px] w-full appearance-none border border-[#dcdcd9] bg-white pl-4 pr-10 text-[16px] text-ink focus:border-ink focus:outline-none lg:h-[42px] lg:text-[15px]">
              <option>Featured</option>
              <option>Best selling</option>
              <option>Alphabetically, A-Z</option>
              <option>Alphabetically, Z-A</option>
              <option>Price, low to high</option>
              <option>Price, high to low</option>
              <option>Date, new to old</option>
              <option>Date, old to new</option>
            </select>
            <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2"><use href="#i-chevron"/></svg>
          </div>
        </div>
      </div>
    </div>

    <section class="mt-2 w-full pb-4 sm:px-6 lg:mx-auto lg:mt-4 lg:max-w-[1520px] lg:px-10 lg:pb-14" aria-label="Products">
      <h2 class="sr-only">Shop all products</h2>

      <div class="grid grid-cols-2 gap-x-1 gap-y-5 sm:gap-x-4 lg:grid-cols-4 lg:gap-x-6 lg:gap-y-10">
        	<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>

				<?php global $product;?>
                

				<article <?php wc_product_class( 'group', $product ); ?>>

					<div class="relative">
						<a href="<?php echo esc_url( $product->get_permalink() ); ?>"
						   class="relative block aspect-[2/3] overflow-hidden bg-[#f4f3f1]">

							<?php
							echo $product->get_image(
								'woocommerce_thumbnail',
								array(
									'class'   => 'h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]',
									'alt'     => $product->get_name(),
									'loading' => 'lazy',
								)
							);
							?>
						</a>

						<button type="button"
							class="quick-view-trigger pointer-events-none absolute inset-x-0 bottom-0 hidden translate-y-2 cursor-pointer bg-[#5B6670]/95 py-2 text-center text-[15px] text-white opacity-0 transition-all duration-300 group-hover:pointer-events-auto group-hover:translate-y-0 group-hover:opacity-100 focus-visible:pointer-events-auto focus-visible:translate-y-0 focus-visible:opacity-100 lg:block"
							data-quick-view="<?php echo esc_attr( $product->get_id() ); ?>"
							aria-label="<?php echo esc_attr( sprintf( 'Brzi pregled: %s', $product->get_name() ) ); ?>"
							aria-haspopup="dialog"
							aria-controls="quickView">
							Brzi pregled
						</button>
					</div>

					<div class="mt-2.5 px-2 text-[15px] leading-snug lg:mt-3.5 lg:px-0 lg:text-[16px]">
						<h3>
							<a href="<?php echo esc_url( $product->get_permalink() ); ?>">
								<?php echo esc_html( $product->get_name() ); ?>
							</a>
						</h3>

						<div class="mt-1 text-[14px] lg:mt-1.5 lg:text-[15px]">
							<?php echo wp_kses_post( $product->get_price_html() ); ?>
						</div>
					</div>

				</article>

			<?php endwhile; ?>
			<?php else : ?>
				<p class="col-span-full py-10 text-center text-[15px]">Nema proizvoda u ovoj kategoriji.</p>
			<?php endif; ?>  
      </div>
      <?php woocommerce_pagination(); ?>
    </section>
  </main>

  <div id="quickView" class="fixed inset-0 z-[100] hidden" aria-hidden="true">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-[2px]" data-quick-view-close></div>

    <div role="dialog" aria-modal="true" aria-label="Brzi pregled" class="absolute left-1/2 top-1/2 flex h-[90%] w-[92%] -translate-x-1/2 -translate-y-1/2 flex-col bg-white shadow-2xl lg:h-[80%] lg:w-[60%]">
      <button type="button" data-quick-view-close aria-label="Zatvori brzi pregled" class="absolute right-3 top-3 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-[22px] leading-none text-ink shadow-sm transition-colors hover:bg-cream lg:right-5 lg:top-5">
        &times;
      </button>

      <div id="quickViewContent" class="h-full overflow-y-auto overscroll-contain p-4 sm:p-6 lg:p-8"></div>
    </div>
  </div>

  <footer class="bg-ink text-white" aria-label="Footer">
    <div class="container-site hidden gap-x-3 gap-y-12 pb-5 pt-[50px] lg:grid lg:grid-cols-[1fr_1fr_1fr_2fr]">
      <div>
        <h2 class="text-[13px] font-medium uppercase tracking-[0.16em]">Shop</h2>
        <ul class="mt-6 space-y-2.5 text-[14px] text-white/90">
          <li><a href="products.html" class="transition-opacity hover:opacity-70">New Arrivals</a></li>
          <li><a href="products.html" class="transition-opacity hover:opacity-70">Best Sellers</a></li>
          <li><a href="products.html" class="transition-opacity hover:opacity-70">Dresses</a></li>
          <li><a href="products.html" class="transition-opacity hover:opacity-70">Tees</a></li>
          <li><a href="products.html" class="transition-opacity hover:opacity-70">Linen</a></li>
          <li><a href="products.html" class="transition-opacity hover:opacity-70">Sale</a></li>
        </ul>
      </div>
      <div>
        <h2 class="text-[13px] font-medium uppercase tracking-[0.16em]">The Company</h2>
        <ul class="mt-6 space-y-2.5 text-[14px] text-white/90">
          <li><a href="#" class="transition-opacity hover:opacity-70">Our Story</a></li>
          <li><a href="#" class="transition-opacity hover:opacity-70">Sustainability</a></li>
          <li><a href="#" class="transition-opacity hover:opacity-70">Careers</a></li>
          <li><a href="#" class="transition-opacity hover:opacity-70">Brand Values</a></li>
        </ul>
      </div>
      <div>
        <h2 class="text-[13px] font-medium uppercase tracking-[0.16em]">Get Help</h2>
        <ul class="mt-6 space-y-2.5 text-[14px] text-white/90">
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

    <div class="container-site pb-2 pt-2 lg:hidden">
      <details class="group border-b border-white/20 py-4">
        <summary class="flex cursor-pointer list-none items-center justify-between text-[14px] uppercase tracking-[0.14em]">
          Shop
          <svg class="h-4 w-4 transition-transform group-open:rotate-180"><use href="#i-chevron"/></svg>
        </summary>
        <ul class="mt-5 space-y-3.5 pb-2 text-[14px] text-white/90">
          <li><a href="products.html">New Arrivals</a></li>
          <li><a href="products.html">Best Sellers</a></li>
          <li><a href="products.html">Dresses</a></li>
          <li><a href="products.html">Tees</a></li>
          <li><a href="products.html">Linen</a></li>
          <li><a href="products.html">Sale</a></li>
        </ul>
      </details>
      <details class="group border-b border-white/20 py-4">
        <summary class="flex cursor-pointer list-none items-center justify-between text-[14px] uppercase tracking-[0.14em]">
          The Company
          <svg class="h-4 w-4 transition-transform group-open:rotate-180"><use href="#i-chevron"/></svg>
        </summary>
        <ul class="mt-5 space-y-3.5 pb-2 text-[14px] text-white/90">
          <li><a href="#">Our Story</a></li>
          <li><a href="#">Sustainability</a></li>
          <li><a href="#">Careers</a></li>
          <li><a href="#">Brand Values</a></li>
        </ul>
      </details>
      <details class="group border-b border-white/20 py-4">
        <summary class="flex cursor-pointer list-none items-center justify-between text-[14px] uppercase tracking-[0.14em]">
          Get Help
          <svg class="h-4 w-4 transition-transform group-open:rotate-180"><use href="#i-chevron"/></svg>
        </summary>
        <ul class="mt-5 space-y-3.5 pb-2 text-[14px] text-white/90">
          <li><a href="#">FAQ</a></li>
          <li><a href="#">Shipping &amp; Returns</a></li>
          <li><a href="#">Size Guide</a></li>
          <li><a href="#">Contact Support</a></li>
        </ul>
      </details>
      <details class="group border-b border-white/20 py-4">
        <summary class="flex cursor-pointer list-none items-center justify-between text-[14px] uppercase tracking-[0.14em]">
          Sign up for Impulse updates
          <svg class="h-4 w-4 transition-transform group-open:rotate-180"><use href="#i-chevron"/></svg>
        </summary>
        <p class="mt-5 text-[14px] leading-relaxed text-white/90">Be the first to know about our biggest and best sales. We'll never send more than one email a month.</p>
        <form class="mt-5 flex items-center border-b border-white/70 pb-2" action="#" method="post">
          <label for="newsletter-mobile" class="sr-only">Email address</label>
          <input id="newsletter-mobile" type="email" placeholder="Enter your email" class="w-full bg-transparent pr-4 text-[14px] text-white placeholder-white/70 focus:outline-none">
          <button type="submit" aria-label="Subscribe" class="shrink-0"><svg class="h-5 w-5"><use href="#i-envelope"/></svg></button>
        </form>
        <div class="mt-6 flex items-center gap-5 pb-2">
          <a href="#" aria-label="Instagram"><svg class="h-5 w-5"><use href="#i-instagram"/></svg></a>
          <a href="#" aria-label="Threads"><svg class="h-5 w-5"><use href="#i-threads"/></svg></a>
          <a href="#" aria-label="Facebook"><svg class="h-5 w-5"><use href="#i-facebook"/></svg></a>
          <a href="#" aria-label="YouTube"><svg class="h-5 w-5"><use href="#i-youtube"/></svg></a>
          <a href="#" aria-label="Pinterest"><svg class="h-5 w-5"><use href="#i-pinterest"/></svg></a>
          <a href="#" aria-label="TikTok"><svg class="h-5 w-5"><use href="#i-tiktok"/></svg></a>
        </div>
      </details>
    </div>

    <div class="pb-6 pt-4 text-center text-[13px] text-white/80 lg:pb-6 lg:pt-0">Powered by Shopify</div>
  </footer>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
