<?php
get_header();

$theme_images = get_template_directory_uri() . '/themes/images';
?>

<section class="relative bg-ink" aria-label="Hero">
        <div class="relative">
          <img src="<?php echo esc_url( $theme_images . '/1.png' ); ?>" alt="Sunlit interior with linen curtains and warm natural light" class="h-[112vw] max-h-[540px] w-full object-cover object-center lg:h-screen lg:min-h-[760px] lg:max-h-none">
          <div class="pointer-events-none absolute inset-0 hidden bg-gradient-to-t from-black/25 via-transparent to-black/10 lg:block"></div>
          <button class="absolute left-[33%] top-[45%] z-10 flex h-7 w-7 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white text-ink shadow-md transition-transform hover:scale-110 lg:left-[24.7%] lg:top-[50%] lg:h-9 lg:w-9" aria-label="Shop the linen top">
            <svg class="h-3.5 w-3.5"><use href="#i-plus"/></svg>
          </button>
          <button class="absolute left-[6%] top-[59%] z-10 flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded-full bg-white text-ink shadow-md transition-transform hover:scale-110 lg:left-[57.9%] lg:top-[46%] lg:h-9 lg:w-9" aria-label="Shop the overshirt">
            <svg class="h-3.5 w-3.5"><use href="#i-plus"/></svg>
          </button>
          <button class="absolute right-[14%] top-[59%] z-10 flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded-full bg-white text-ink shadow-md transition-transform hover:scale-110 lg:left-[76.7%] lg:right-auto lg:top-[62%] lg:h-9 lg:w-9" aria-label="Shop the camisole">
            <svg class="h-3.5 w-3.5"><use href="#i-plus"/></svg>
          </button>
        </div>

        <div class="bg-white px-0 pb-9 pt-7 lg:absolute lg:inset-x-0 lg:bottom-12 lg:bg-transparent lg:py-0">
          <div class="container-site">
            <div class="max-w-[560px]">
              <h1 class="text-[26px] font-normal leading-tight tracking-[-0.01em] lg:text-[34px] lg:text-white">Easy by design</h1>
              <p class="mt-2.5 text-[15px] leading-relaxed text-ink/80 lg:mt-3 lg:text-[16px] lg:text-white/90">Soft texture, effortless movement, warm-weather pieces designed to be worn on repeat.</p>
              <a href="#" class="mt-6 inline-flex items-center justify-center rounded-full bg-[#F1EFE9] px-7 py-3 text-[11px] uppercase leading-none tracking-[0.18em] text-ink transition-colors duration-300 hover:bg-white lg:mt-7">Shop Linen</a>
            </div>
          </div>
        </div>
      </section>

      <section class="pb-16 pt-14 lg:pb-[110px] lg:pt-[72px]" aria-label="2026 collections">
        <div class="container-site">
          <div class="grid grid-cols-2 gap-x-4 gap-y-8 lg:grid-cols-4 lg:gap-x-6">
            <a href="#" class="group block">
              <div class="aspect-[2/3] overflow-hidden bg-[#f4f3f1] lg:aspect-[3/4]">
                <img src="<?php echo esc_url( $theme_images . '/1.png' ); ?>" alt="2026 tops collection" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
              </div>
              <h3 class="mt-3 text-[15px] leading-snug lg:text-[17px]">2026 - Tops</h3>
            </a>
            <a href="#" class="group block">
              <div class="aspect-[2/3] overflow-hidden bg-[#f4f3f1] lg:aspect-[3/4]">
                <img src="<?php echo esc_url( $theme_images . '/3.png' ); ?>" alt="2026 bottoms collection" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
              </div>
              <h3 class="mt-3 text-[15px] leading-snug lg:text-[17px]">2026 - Bottoms</h3>
            </a>
            <a href="#" class="group block">
              <div class="aspect-[2/3] overflow-hidden bg-[#f4f3f1] lg:aspect-[3/4]">
                <img src="<?php echo esc_url( $theme_images . '/2.png' ); ?>" alt="2026 dresses collection" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
              </div>
              <h3 class="mt-3 text-[15px] leading-snug lg:text-[17px]">2026 - Dresses</h3>
            </a>
            <a href="#" class="group block">
              <div class="aspect-[2/3] overflow-hidden bg-[#f4f3f1] lg:aspect-[3/4]">
                <img src="<?php echo esc_url( $theme_images . '/1.jpg' ); ?>" alt="2026 layers collection" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
              </div>
              <h3 class="mt-3 text-[15px] leading-snug lg:text-[17px]">2026 - Layers</h3>
            </a>
          </div>
        </div>
      </section>

      <section class="pb-16 lg:pb-24" aria-label="Everyday Essentials">
        <div class="container-site">
          <div class="flex items-center justify-between gap-6">
            <h2 class="max-w-[220px] text-[27px] font-medium leading-tight tracking-[-0.01em] sm:max-w-none lg:text-[40px]">Everyday Essentials</h2>
            <a href="#" class="flex w-[70px] shrink-0 items-center justify-center rounded-full border border-[#d8d6d1] py-2 text-center text-[10px] uppercase leading-[1.5] tracking-[0.16em] transition-colors hover:bg-ink hover:text-white lg:w-auto lg:px-6 lg:py-2.5 lg:text-[11px] lg:leading-none">
              <span class="lg:hidden">View<br>All</span>
              <span class="hidden lg:inline">View All</span>
            </a>
          </div>

          <div class="product-scroll -mx-4 mt-7 flex snap-x snap-mandatory scroll-pl-4 gap-4 overflow-x-auto px-4 pb-6 md:-mx-6 md:scroll-pl-6 md:px-6 lg:mx-0 lg:mt-12 lg:grid lg:grid-cols-5 lg:gap-6 lg:overflow-visible lg:px-0 lg:pb-0">
            <article class="w-[150px] flex-none snap-start sm:w-[210px] lg:w-auto">
              <a href="#" class="relative block aspect-[2/3] overflow-hidden bg-[#f4f3f1]">
                <img src="<?php echo esc_url( $theme_images . '/Upland-pantalone-2-510x628.jpg' ); ?>" alt="The Lido Short" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 hover:scale-[1.03]">
                <span class="absolute right-0 top-0 bg-peach px-2.5 py-1 text-[13px] leading-none">Sale</span>
              </a>
              <div class="mt-3.5 text-[15px] leading-snug">
                <h3><a href="#">The Lido Short</a></h3>
                <p class="mt-1.5 flex flex-wrap items-baseline gap-x-2 text-[14px]">
                  <s class="text-ink/70">$129</s><span>$96</span><span class="text-tide">Save $24</span>
                </p>
              </div>
            </article>

            <article class="w-[150px] flex-none snap-start sm:w-[210px] lg:w-auto">
              <a href="#" class="block aspect-[2/3] overflow-hidden bg-[#f4f3f1]">
                <img src="<?php echo esc_url( $theme_images . '/1.jpg' ); ?>" alt="The Brisa Overshirt" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 hover:scale-[1.03]">
              </a>
              <div class="mt-3.5 text-[15px] leading-snug">
                <h3><a href="#">The Brisa Overshirt</a></h3>
                <p class="mt-1.5 text-[14px]">$132</p>
              </div>
            </article>

            <article class="w-[150px] flex-none snap-start sm:w-[210px] lg:w-auto">
              <a href="#" class="relative block aspect-[2/3] overflow-hidden bg-[#f4f3f1]">
                <img src="<?php echo esc_url( $theme_images . '/Upland-pantalone-1-510x628.jpg' ); ?>" alt="The Cove Skirt" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 hover:scale-[1.03]">
                <span class="absolute right-0 top-0 bg-ink px-2.5 py-1 text-[13px] leading-none text-white">New</span>
              </a>
              <div class="mt-3.5 text-[15px] leading-snug">
                <h3><a href="#">The Cove Skirt</a></h3>
                <p class="mt-1.5 text-[14px]">$112</p>
              </div>
            </article>

            <article class="w-[150px] flex-none snap-start sm:w-[210px] lg:w-auto">
              <a href="#" class="block aspect-[2/3] overflow-hidden bg-[#f4f3f1]">
                <img src="<?php echo esc_url( $theme_images . '/3.png' ); ?>" alt="The Arden Co-ord" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 hover:scale-[1.03]">
              </a>
              <div class="mt-3.5 text-[15px] leading-snug">
                <h3><a href="#">The Arden Co-ord</a></h3>
                <p class="mt-1.5 text-[14px]">$214</p>
              </div>
            </article>

            <article class="w-[150px] flex-none snap-start sm:w-[210px] lg:w-auto">
              <a href="#" class="relative block aspect-[2/3] overflow-hidden bg-[#f4f3f1]">
                <img src="<?php echo esc_url( $theme_images . '/2.png' ); ?>" alt="The Vela Shirt" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 hover:scale-[1.03]">
                <span class="absolute right-0 top-0 bg-peach px-2.5 py-1 text-[13px] leading-none">Sale</span>
              </a>
              <div class="mt-3.5 text-[15px] leading-snug">
                <h3><a href="#">The Vela Shirt</a></h3>
                <p class="mt-1.5 flex flex-wrap items-baseline gap-x-2 text-[14px]">
                  <s class="text-ink/70">$139</s><span>$118</span><span class="text-tide">Save $12</span>
                </p>
              </div>
            </article>
          </div>
        </div>
      </section>

      <section class="grid lg:grid-cols-2" aria-label="Featured collections">
        <a href="#" class="group relative block h-[480px] overflow-hidden sm:h-[540px] lg:h-[690px]">
          <img src="<?php echo esc_url( $theme_images . '/2.png' ); ?>" alt="Dresses for every day" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.02]">
          <div class="absolute inset-0 bg-[#1f2a33]/25"></div>
          <div class="relative flex h-full flex-col items-center justify-center px-6 text-center text-white">
            <h2 class="text-[28px] font-medium leading-tight tracking-[-0.01em] lg:text-[40px]">Dresses for every day</h2>
            <p class="mt-3 max-w-[420px] text-[15px] leading-relaxed text-white/90 lg:mt-4 lg:text-[17px]">Easy silhouettes for slow mornings, summer dinners, and everything in between.</p>
            <span class="mt-7 inline-flex items-center justify-center rounded-full bg-white px-7 py-3.5 text-[11px] uppercase leading-none tracking-[0.18em] text-ink transition-colors group-hover:bg-[#F1EFE9]">Shop Dresses</span>
          </div>
        </a>
        <a href="#" class="group relative block h-[480px] overflow-hidden sm:h-[540px] lg:h-[690px]">
          <img src="<?php echo esc_url( $theme_images . '/3.png' ); ?>" alt="Thoughtful layers" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.02]">
          <div class="absolute inset-0 bg-[#1f2a33]/25"></div>
          <div class="relative flex h-full flex-col items-center justify-center px-6 text-center text-white">
            <h2 class="text-[28px] font-medium leading-tight tracking-[-0.01em] lg:text-[40px]">Thoughtful layers</h2>
            <p class="mt-3 max-w-[420px] text-[15px] leading-relaxed text-white/90 lg:mt-4 lg:text-[17px]">Soft knits, relaxed tailoring, and lightweight pieces to throw on and go.</p>
            <span class="mt-7 inline-flex items-center justify-center rounded-full bg-white px-7 py-3.5 text-[11px] uppercase leading-none tracking-[0.18em] text-ink transition-colors group-hover:bg-[#F1EFE9]">Shop Layers</span>
          </div>
        </a>
      </section>

      <section class="py-16 lg:py-28" aria-label="All New">
        <div class="container-site">
          <h2 class="text-[27px] font-medium leading-tight tracking-[-0.01em] lg:text-[40px]">All New</h2>

          <div class="product-scroll -mx-4 mt-6 flex snap-x snap-mandatory scroll-pl-4 gap-4 overflow-x-auto px-4 pb-6 md:-mx-6 md:scroll-pl-6 md:px-6 lg:mx-0 lg:mt-12 lg:grid lg:grid-cols-5 lg:gap-6 lg:overflow-visible lg:px-0 lg:pb-0">
            <article class="group w-[150px] flex-none snap-start sm:w-[210px] lg:w-auto">
              <a href="#" class="relative block aspect-[2/3] overflow-hidden bg-[#f4f3f1]">
                <img src="<?php echo esc_url( $theme_images . '/1.jpg' ); ?>" alt="The Wren Coat" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
                <span class="pointer-events-none absolute inset-x-0 bottom-0 hidden translate-y-2 bg-[#5B6670]/90 py-2.5 text-center text-[14px] text-white opacity-0 transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100 lg:block">Quick View</span>
              </a>
              <div class="mt-3.5 text-[15px] leading-snug">
                <h3><a href="#">The Wren Coat</a></h3>
                <p class="mt-1.5 text-[14px]">$286</p>
              </div>
            </article>

            <article class="group w-[150px] flex-none snap-start sm:w-[210px] lg:w-auto">
              <a href="#" class="relative block aspect-[2/3] overflow-hidden bg-[#f4f3f1]">
                <img src="<?php echo esc_url( $theme_images . '/2.png' ); ?>" alt="The Ceru Knit" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
                <span class="pointer-events-none absolute inset-x-0 bottom-0 hidden translate-y-2 bg-[#5B6670]/90 py-2.5 text-center text-[14px] text-white opacity-0 transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100 lg:block">Quick View</span>
              </a>
              <div class="mt-3.5 text-[15px] leading-snug">
                <h3><a href="#">The Ceru Knit</a></h3>
                <p class="mt-1.5 text-[14px]">$148</p>
              </div>
            </article>

            <article class="group w-[150px] flex-none snap-start sm:w-[210px] lg:w-auto">
              <a href="#" class="relative block aspect-[2/3] overflow-hidden bg-[#f4f3f1]">
                <img src="<?php echo esc_url( $theme_images . '/1.png' ); ?>" alt="The Hana Overshirt" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
                <span class="pointer-events-none absolute inset-x-0 bottom-0 hidden translate-y-2 bg-[#5B6670]/90 py-2.5 text-center text-[14px] text-white opacity-0 transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100 lg:block">Quick View</span>
              </a>
              <div class="mt-3.5 text-[15px] leading-snug">
                <h3><a href="#">The Hana Overshirt</a></h3>
                <p class="mt-1.5 text-[14px]">$164</p>
              </div>
            </article>

            <article class="group w-[150px] flex-none snap-start sm:w-[210px] lg:w-auto">
              <a href="#" class="relative block aspect-[2/3] overflow-hidden bg-[#f4f3f1]">
                <img src="<?php echo esc_url( $theme_images . '/Upland-pantalone-2-510x628.jpg' ); ?>" alt="The Lark Jacket" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
                <span class="pointer-events-none absolute inset-x-0 bottom-0 hidden translate-y-2 bg-[#5B6670]/90 py-2.5 text-center text-[14px] text-white opacity-0 transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100 lg:block">Quick View</span>
              </a>
              <div class="mt-3.5 text-[15px] leading-snug">
                <h3><a href="#">The Lark Jacket</a></h3>
                <p class="mt-1.5 text-[14px]">$204</p>
              </div>
            </article>

            <article class="group w-[150px] flex-none snap-start sm:w-[210px] lg:w-auto">
              <a href="#" class="relative block aspect-[2/3] overflow-hidden bg-[#f4f3f1]">
                <img src="<?php echo esc_url( $theme_images . '/3.png' ); ?>" alt="The Eno Cardigan" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
                <span class="pointer-events-none absolute inset-x-0 bottom-0 hidden translate-y-2 bg-[#5B6670]/90 py-2.5 text-center text-[14px] text-white opacity-0 transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100 lg:block">Quick View</span>
              </a>
              <div class="mt-3.5 text-[15px] leading-snug">
                <h3><a href="#">The Eno Cardigan</a></h3>
                <p class="mt-1.5 text-[14px]">$188</p>
              </div>
            </article>
          </div>
        </div>
      </section>

      <section class="relative h-[420px] overflow-hidden lg:h-[620px]" aria-label="Explore the lookbook">
        <img src="<?php echo esc_url( $theme_images . '/1.png' ); ?>" alt="Quiet textures in warm light" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
        <div class="absolute inset-0 bg-[#1f2a33]/30"></div>
        <div class="relative flex h-full flex-col items-center justify-center px-5 text-center text-white">
          <h2 class="max-w-[620px] text-[30px] font-normal leading-tight tracking-[-0.01em] lg:text-[52px]">Made to move with ease</h2>
          <p class="mt-4 max-w-[480px] text-[15px] leading-relaxed text-white/90 lg:mt-5 lg:text-[17px]">Quiet texture, warm light, and pieces designed for slower days.</p>
          <a href="#" class="mt-7 inline-flex items-center justify-center rounded-full bg-[#F7F4EC] px-8 py-3.5 text-[11px] uppercase leading-none tracking-[0.18em] text-ink transition-colors hover:bg-white">Explore the Lookbook</a>
        </div>
      </section>

      <section class="py-16 lg:py-24" aria-label="Inside the journal">
        <div class="container-site grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
          <div class="order-2 lg:order-1">
            <h2 class="text-[29px] font-medium leading-tight tracking-[-0.01em] lg:text-[42px]">Inside the journal</h2>
            <p class="mt-4 max-w-[460px] text-[15px] leading-relaxed text-ink/80 lg:mt-5 lg:text-[16px]">Explore styling ideas, seasonal notes, and content-rich stories that bring our collections to life.</p>
            <a href="#" class="mt-7 inline-flex items-center justify-center rounded-full bg-[#3A4750] px-8 py-3.5 text-[11px] uppercase leading-none tracking-[0.18em] text-white transition-colors hover:bg-ink">Read More</a>
          </div>
          <div class="order-1 lg:order-2">
            <div class="relative mx-auto h-[220px] w-full max-w-[300px] sm:h-[300px] sm:max-w-[420px] lg:h-[440px] lg:max-w-[640px]">
              <img src="<?php echo esc_url( $theme_images . '/1.png' ); ?>" alt="Folded knitwear on a table" loading="lazy" class="absolute bottom-0 left-0 z-10 h-[75%] w-[58%] object-cover">
              <img src="<?php echo esc_url( $theme_images . '/2.png' ); ?>" alt="Soft fabric drape" loading="lazy" class="absolute right-0 top-0 h-full w-[53%] rounded-t-full object-cover">
            </div>
          </div>
        </div>
      </section>

      <section class="relative h-[430px] overflow-hidden lg:h-[640px]" aria-label="Easy to wear, easy to return to">
        <img src="<?php echo esc_url( $theme_images . '/3.png' ); ?>" alt="Warm, softly lit living space" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
        <div class="absolute inset-0 bg-[#3a2a20]/50"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-black/15"></div>
        <div class="relative flex h-full flex-col items-center justify-center px-5 text-center text-white">
          <h2 class="max-w-[700px] text-[22px] font-normal leading-tight tracking-[-0.01em] sm:text-[27px] lg:text-[44px]">Easy to wear, easy to return to</h2>
          <p class="mt-4 max-w-[560px] text-[15px] leading-relaxed text-white/90 lg:mt-5 lg:text-[17px]">Soft shapes and understated details for everyday dressing and smaller occasions.</p>
          <a href="#" class="mt-7 inline-flex items-center justify-center rounded-full border border-white/80 px-8 py-3.5 text-[11px] uppercase leading-none tracking-[0.18em] text-white transition-colors hover:bg-white hover:text-ink">Shop Dresses</a>
        </div>
      </section>

      <section class="py-12 lg:py-20" aria-label="Explore collections">
        <div class="container-site">
          <div class="grid grid-cols-2 gap-4 lg:grid-cols-4 lg:gap-7">
            <a href="#" class="group relative block aspect-square overflow-hidden lg:aspect-[4/3]">
              <img src="<?php echo esc_url( $theme_images . '/1.png' ); ?>" alt="The Linen Edit" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
              <span class="absolute inset-0 grid place-items-center bg-black/20 px-3 text-center text-[13px] leading-snug text-white lg:text-[17px]">The Linen Edit</span>
            </a>
            <a href="#" class="group relative block aspect-square overflow-hidden lg:aspect-[4/3]">
              <img src="<?php echo esc_url( $theme_images . '/2.png' ); ?>" alt="Soft Neutrals" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
              <span class="absolute inset-0 grid place-items-center bg-black/20 px-3 text-center text-[13px] leading-snug text-white lg:text-[17px]">Soft Neutrals</span>
            </a>
            <a href="#" class="group relative block aspect-square overflow-hidden lg:aspect-[4/3]">
              <img src="<?php echo esc_url( $theme_images . '/3.png' ); ?>" alt="Everyday Dresses" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
              <span class="absolute inset-0 grid place-items-center bg-black/20 px-3 text-center text-[13px] leading-snug text-white lg:text-[17px]">Everyday Dresses</span>
            </a>
            <a href="#" class="group relative block aspect-square overflow-hidden lg:aspect-[4/3]">
              <img src="<?php echo esc_url( $theme_images . '/1.jpg' ); ?>" alt="Thoughtful Layers" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
              <span class="absolute inset-0 grid place-items-center bg-black/20 px-3 text-center text-[13px] leading-snug text-white lg:text-[17px]">Thoughtful Layers</span>
            </a>
          </div>
          <div class="mt-4 grid grid-cols-2 gap-4 lg:mt-7 lg:gap-7">
            <a href="#" class="group relative block aspect-[3/2] overflow-hidden lg:aspect-[8/5]">
              <img src="<?php echo esc_url( $theme_images . '/2.png' ); ?>" alt="The Lookbook" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
              <span class="absolute inset-0 grid place-items-center bg-black/20 text-center text-[13px] text-white lg:text-[17px]">The Lookbook</span>
            </a>
            <a href="#" class="group relative block aspect-[3/2] overflow-hidden lg:aspect-[8/5]">
              <img src="<?php echo esc_url( $theme_images . '/1.png' ); ?>" alt="Journal" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
              <span class="absolute inset-0 grid place-items-center bg-black/20 text-center text-[13px] text-white lg:text-[17px]">Journal</span>
            </a>
          </div>
        </div>
      </section>

      <section class="pb-16 pt-10 lg:pb-28 lg:pt-20" aria-label="Our values">
        <div class="container-site grid gap-14 lg:grid-cols-3 lg:gap-16">
          <div>
            <svg class="h-11 w-11 text-blush lg:h-12 lg:w-12" aria-hidden="true"><use href="#i-sparkles"/></svg>
            <h2 class="mt-6 text-[27px] font-medium leading-tight tracking-[-0.01em] lg:mt-8 lg:text-[30px]">Quietly considered</h2>
            <p class="mt-3 max-w-[380px] text-[15px] leading-relaxed text-ink/80 lg:text-[16px]">Understated details that bring polish without asking for attention.</p>
          </div>
          <div>
            <svg class="h-11 w-11 text-blush lg:h-12 lg:w-12" aria-hidden="true"><use href="#i-cotton"/></svg>
            <h2 class="mt-6 text-[27px] font-medium leading-tight tracking-[-0.01em] lg:mt-8 lg:text-[30px]">Texture you can feel</h2>
            <p class="mt-3 max-w-[400px] text-[15px] leading-relaxed text-ink/80 lg:text-[16px]">From airy linen to soft knits, each fabric adds warmth, ease, and depth.</p>
          </div>
          <div>
            <svg class="h-11 w-11 text-blush lg:h-12 lg:w-12" aria-hidden="true"><use href="#i-heart"/></svg>
            <h2 class="mt-6 text-[27px] font-medium leading-tight tracking-[-0.01em] lg:mt-8 lg:text-[30px]">Made for repeat wear</h2>
            <p class="mt-3 max-w-[380px] text-[15px] leading-relaxed text-ink/80 lg:text-[16px]">Simple pieces, thoughtful layers, and a wardrobe that feels natural to come back to.</p>
          </div>
        </div>
      </section>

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

<?php wp_footer(); ?>
</body>
</html>
