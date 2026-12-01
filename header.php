<?php
/**
 * The header for our theme
 *
 * Outputs the document head, the announcement bar, the site header and the
 * mobile navigation drawer.
 *
 * Two header variants are supported:
 * - overlay: transparent header used on the front page, sitting on top of the hero.
 * - solid:   white sticky header used on every other template.
 *
 * Use the `fishing_store_header_variant` filter to override the variant.
 *
 * @package fishing-store
 */

$header_variant = is_front_page() ? 'overlay' : 'solid';
$header_variant = apply_filters( 'fishing_store_header_variant', $header_variant );
$is_overlay     = ( 'overlay' === $header_variant );

$announcement = $is_overlay
	? array(
		'title'    => __( 'Hassle-free returns', 'fishing-store' ),
		'subtitle' => __( '30-day postage paid returns', 'fishing-store' ),
	)
	: array(
		'title'    => __( 'Free shipping', 'fishing-store' ),
		'subtitle' => __( 'On all orders over $100', 'fishing-store' ),
	);

$header_classes = $is_overlay
	? 'header-overlay absolute inset-x-0 top-0 z-40 text-white'
	: 'header-solid sticky top-0 z-40 bg-white text-ink';

$utility_bar_classes = $is_overlay
	? 'utility-bar hidden bg-black/20 backdrop-blur-[2px] lg:block'
	: 'utility-bar hidden lg:block';

$nav_bar_height = $is_overlay ? 'h-16 lg:h-[92px]' : 'h-[60px] lg:h-[59px]';

$home_url = home_url( '/' );
$club_tees_page = get_page_by_path( 'klupske-majice' );
$club_tees_url  = $club_tees_page ? get_permalink( $club_tees_page ) : home_url( '/klupske-majice/' );
$contact_page   = get_page_by_path( 'kontakt' );
$contact_url    = $contact_page ? get_permalink( $contact_page ) : home_url( '/kontakt/' );
$about_page     = get_page_by_path( 'o-nama' );
$about_url      = $about_page ? get_permalink( $about_page ) : home_url( '/o-nama/' );
$is_contact_page = is_page( 'kontakt' );
$is_about_page   = is_page( 'o-nama' );

$header_images   = get_template_directory_uri() . '/themes/images';
$clothing_images = array(
	'majice'  => $header_images . '/majice.jpg',
	'duksevi' => $header_images . '/duksevi.jpg',
);

$clothing_menu_categories = array(
	'majice'  => array(
		'image'    => $clothing_images['majice'],
		'children' => array( 'muske-majice', 'zenske-majice', 'unisex' ),
	),
	'duksevi' => array(
		'image'    => $clothing_images['duksevi'],
		'children' => array( 'muski-duksevi', 'zenski-duksevi', 'unisex-duksevi' ),
	),
);

$clothing_shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
	<style>
		.container-site { margin-inline: auto; width: 100%; max-width: 1520px; padding-inline: 1rem; }
		@media (min-width: 768px) { .container-site { padding-inline: 1.5rem; } }
		@media (min-width: 1024px) { .container-site { padding-inline: 2.5rem; } }

		.product-scroll { scrollbar-width: thin; scrollbar-color: #9a9a97 #e8e7e3; }
		.product-scroll::-webkit-scrollbar { height: 6px; }
		.product-scroll::-webkit-scrollbar-track { background: #e8e7e3; border-radius: 999px; }
		.product-scroll::-webkit-scrollbar-thumb { background: #9a9a97; border-radius: 999px; }

		.no-scrollbar { scrollbar-width: none; -ms-overflow-style: none; }
		.no-scrollbar::-webkit-scrollbar { display: none; }

		details > summary { list-style: none; }
		details > summary::-webkit-details-marker { display: none; }

		#siteHeader a { color: inherit; }
		#siteHeader a:hover { color: inherit; }

		#siteHeader { transition: color .25s ease, background-color .25s ease, box-shadow .25s ease; }
		#siteHeader .nav-bar > .container-site { transition: height .25s ease; }
		#siteHeader.is-stuck { box-shadow: 0 6px 20px rgba(42, 55, 67, .06); }
		#siteHeader.is-stuck .utility-bar { display: none; }
		@media (min-width: 1024px) { #siteHeader.is-stuck .nav-bar > .container-site { height: 70px; } }

		#siteHeader.header-overlay.is-stuck {
			position: fixed;
			top: 0;
			left: 0;
			right: 0;
			color: #2A3743;
			background-color: #fff;
			box-shadow: 0 1px 0 rgba(42, 55, 67, .1);
		}
		#siteHeader.header-overlay.is-stuck .nav-bar { background-color: #fff; }

		/* Clothing mega menu */
		.nav-bar { position: relative; }

		.clothing-panel {
			position: absolute;
			top: 100%;
			left: 0;
			right: 0;
			z-index: 20;
			height: 38vh;
			min-height: 290px;
			background-color: #fff;
			color: #2A3743;
			border-top: 1px solid rgba(42, 55, 67, .08);
			box-shadow: 0 24px 48px rgba(42, 55, 67, .08);
			opacity: 0;
			visibility: hidden;
			pointer-events: none;
		}
		.clothing-panel::before {
			content: "";
			position: absolute;
			left: 0;
			right: 0;
			bottom: 100%;
			height: var(--clothing-bridge, 0px);
		}
		.clothing-panel.is-open {
			opacity: 1;
			visibility: visible;
			pointer-events: auto;
		}
		@media (max-width: 1023.98px) {
			.clothing-panel { display: none; }
		}

		/* Odeca underline: left to right, slightly faster */
		.nav-link-underline { position: relative; }
		.nav-link-underline::after {
			content: "";
			position: absolute;
			left: 0;
			bottom: -7px;
			width: 100%;
			height: 2px;
			background-color: currentColor;
			transform: scaleX(0);
			transform-origin: left center;
			transition: transform .7s ease;
			pointer-events: none;
		}
		.nav-link-underline:hover::after,
		.nav-link-underline:focus-visible::after,
		.nav-link-underline[aria-expanded="true"]::after,
		.nav-link-underline[aria-current="page"]::after {
			transform: scaleX(1);
		}
	</style>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-white font-sans text-ink antialiased' ); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<svg xmlns="http://www.w3.org/2000/svg" class="hidden" aria-hidden="true">
		<defs>
			<symbol id="i-search" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
				<circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.6-3.6"></path>
			</symbol>
			<symbol id="i-user" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
				<circle cx="12" cy="8" r="4"></circle><path d="M4.5 21a7.5 7.5 0 0 1 15 0"></path>
			</symbol>
			<symbol id="i-bag" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
				<path d="M6 8h12l-1.2 12.5H7.2L6 8Z"></path><path d="M9 10V6.5a3 3 0 0 1 6 0V10"></path>
			</symbol>
			<symbol id="i-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
				<path d="M3.5 7h17"></path><path d="M3.5 12h17"></path><path d="M3.5 17h11"></path>
			</symbol>
			<symbol id="i-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
				<path d="M6 6l12 12"></path><path d="M18 6 6 18"></path>
			</symbol>
			<symbol id="i-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
				<path d="m6 9 6 6 6-6"></path>
			</symbol>
			<symbol id="i-plus" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
				<path d="M12 5v14"></path><path d="M5 12h14"></path>
			</symbol>
			<symbol id="i-filter" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
				<path d="M4 8h16"></path><path d="M4 16h16"></path>
				<circle cx="9" cy="8" r="1.9" fill="currentColor" stroke="none"></circle>
				<circle cx="15" cy="16" r="1.9" fill="currentColor" stroke="none"></circle>
			</symbol>
			<symbol id="i-envelope" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
				<rect x="2.5" y="5" width="19" height="14" rx="1"></rect><path d="m3 6 9 7 9-7"></path>
			</symbol>
			<symbol id="i-instagram" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
				<rect x="2.5" y="2.5" width="19" height="19" rx="5"></rect>
				<circle cx="12" cy="12" r="4.2"></circle>
				<circle cx="17.6" cy="6.4" r=".9" fill="currentColor" stroke="none"></circle>
			</symbol>
			<symbol id="i-threads" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
				<path d="M12 21c-4.4 0-8-3.6-8-9s3.6-9 8-9 8 3.6 8 9c0 4.3-2.3 6.9-5.4 6.9-2.1 0-3.5-1.4-3.5-3.3 0-2.1 1.7-3.7 3.9-3.7 2.5 0 4.1 1.7 4.1 4.3"></path>
			</symbol>
			<symbol id="i-facebook" viewBox="0 0 24 24" fill="currentColor">
				<path d="M13.5 21v-8h2.7l.4-3h-3.1V8.1c0-.9.3-1.5 1.6-1.5h1.6V4a22 22 0 0 0-2.4-.1c-2.4 0-4 1.5-4 4.2V10H7.6v3h2.7v8h3.2Z"></path>
			</symbol>
			<symbol id="i-youtube" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
				<path d="M21.5 8.1a2.8 2.8 0 0 0-2-2C17.8 5.6 12 5.6 12 5.6s-5.8 0-7.5.5a2.8 2.8 0 0 0-2 2A29 29 0 0 0 2 12a29 29 0 0 0 .5 3.9 2.8 2.8 0 0 0 2 2c1.7.5 7.5.5 7.5.5s5.8 0 7.5-.5a2.8 2.8 0 0 0 2-2A29 29 0 0 0 22 12a29 29 0 0 0-.5-3.9Z"></path>
				<path d="m10 15 5-3-5-3v6Z" fill="currentColor" stroke="none"></path>
			</symbol>
			<symbol id="i-pinterest" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
				<circle cx="12" cy="12" r="9"></circle>
				<path d="M9.5 21c.9-2.5 1.7-5.9 1.7-8.3 0-1.5.8-2.6 2.1-2.6 1.2 0 2 1 2 2.3 0 1.6-1 2.9-2.4 2.9-.8 0-1.4-.6-1.2-1.4"></path>
			</symbol>
			<symbol id="i-tiktok" viewBox="0 0 24 24" fill="currentColor">
				<path d="M16.2 3c.4 2.3 1.9 3.9 4.3 4.1v3a7.3 7.3 0 0 1-4.3-1.4v6.2a5.7 5.7 0 1 1-5-5.7v3.1a2.6 2.6 0 1 0 1.9 2.6V3h3.1Z"></path>
			</symbol>
			<symbol id="i-sparkles" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round">
				<path d="M7 3.5 8.3 7 11.8 8.3 8.3 9.6 7 13.1 5.7 9.6 2.2 8.3 5.7 7 7 3.5Z"></path>
				<path d="m17 3 .8 2.2L20 6l-2.2.8L17 9l-.8-2.2L14 6l2.2-.8L17 3Z"></path>
				<path d="m8 15.5.7 1.8 1.8.7-1.8.7L8 20.5l-.7-1.8-1.8-.7 1.8-.7.7-1.8Z"></path>
			</symbol>
			<symbol id="i-cotton" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
				<path d="M12 13c-2.7 0-5-2-5-4.6S9.3 3.8 12 3.8s5 2 5 4.6S14.7 13 12 13Z"></path>
				<path d="M7.6 9.3c-1.9-1.2-4.2-.1-4.2 2 0 1.7 1.4 3 3.2 3"></path>
				<path d="M16.4 9.3c1.9-1.2 4.2-.1 4.2 2 0 1.7-1.4 3-3.2 3"></path>
				<path d="M12 13v7.5"></path>
				<path d="M12 17.4c-1.2-1.5-2.6-2.2-4.2-2.3"></path>
				<path d="M12 19.2c1.1-1.3 2.4-1.9 3.9-2"></path>
			</symbol>
			<symbol id="i-heart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
				<path d="M12 20.5S3.5 15.4 3.5 9.4a4.9 4.9 0 0 1 8.5-3.3A4.9 4.9 0 0 1 20.5 9.4c0 6-8.5 11.1-8.5 11.1Z"></path>
			</symbol>
		</defs>
	</svg>

	<div class="announcement-bar bg-cream text-ink">
		<div class="container-site py-2.5 lg:py-2">
			<p class="text-center text-[11px] leading-5 tracking-[0.16em] lg:hidden">
				<span class="block font-medium uppercase"><?php echo esc_html( $announcement['title'] ); ?></span>
				<span class="block text-[12px] tracking-normal"><?php echo esc_html( $announcement['subtitle'] ); ?></span>
			</p>
			<p class="hidden text-center text-[11px] tracking-[0.12em] lg:block">
				<span class="font-medium uppercase tracking-[0.16em]"><?php echo esc_html( $announcement['title'] ); ?></span>
				<span class="ml-2"><?php echo esc_html( $announcement['subtitle'] ); ?></span>
			</p>
		</div>
	</div>

	<?php if ( $is_overlay ) : ?>
	<div class="relative">
	<?php endif; ?>

	<header id="siteHeader" class="<?php echo esc_attr( $header_classes ); ?>">
		<div class="<?php echo esc_attr( $utility_bar_classes ); ?>">
			<div class="container-site flex h-[34px] items-center justify-between text-[12px]">
				<nav class="flex items-center gap-6" aria-label="Utility">
					<a href="#">Sustainability</a>
					<a href="#">Garment Care</a>
					<a href="#">Find a Store</a>
					<a href="#">Customer Care</a>
				</nav>
				<div class="flex items-center gap-5">
					<div class="flex items-center gap-3.5">
						<a href="#" aria-label="Instagram"><svg class="h-3.5 w-3.5"><use href="#i-instagram"/></svg></a>
						<a href="#" aria-label="Threads"><svg class="h-3.5 w-3.5"><use href="#i-threads"/></svg></a>
						<a href="#" aria-label="Facebook"><svg class="h-3.5 w-3.5"><use href="#i-facebook"/></svg></a>
						<a href="#" aria-label="YouTube"><svg class="h-3.5 w-3.5"><use href="#i-youtube"/></svg></a>
						<a href="#" aria-label="Pinterest"><svg class="h-3.5 w-3.5"><use href="#i-pinterest"/></svg></a>
						<a href="#" aria-label="TikTok"><svg class="h-3.5 w-3.5"><use href="#i-tiktok"/></svg></a>
					</div>
					<button class="flex items-center gap-1.5" aria-label="Country and currency">
						<span>Srbija (RSD $)</span>
						<svg class="h-3 w-3"><use href="#i-chevron"/></svg>
					</button>
				</div>
			</div>
		</div>

		<div class="nav-bar">
			<div class="container-site relative flex <?php echo esc_attr( $nav_bar_height ); ?> items-center justify-between">
				<div class="flex w-16 items-center lg:w-14">
					<button id="menuOpen" class="p-1 lg:hidden" aria-label="Open menu">
						<svg class="h-5 w-5"><use href="#i-menu"/></svg>
					</button>
					<button class="hidden p-1 lg:block" aria-label="Search">
						<svg class="h-[22px] w-[22px]"><use href="#i-search"/></svg>
					</button>
				</div>

				<nav class="hidden flex-1 grid-cols-[1fr_auto_1fr] items-center text-[14px] lg:grid" aria-label="Main">
					<div class="flex items-center justify-end gap-5 pr-6">
						<a href="<?php echo esc_url( $club_tees_url ); ?>" class="nav-link-underline">Klupske majice</a>
						<a href="#" id="clothingMenuTrigger" class="nav-link-underline flex items-center gap-1.5" aria-expanded="false" aria-controls="clothingMenuPanel">Prodavnica <svg class="h-3 w-3"><use href="#i-chevron"/></svg></a>
					</div>
					<a href="<?php echo esc_url( $home_url ); ?>" class="logo justify-self-center font-logo text-[31px] font-bold leading-none tracking-[0.02em]">IMPULSE</a>
					<div class="flex items-center gap-7 pl-10">
						<a href="<?php echo esc_url( $contact_url ); ?>" class="nav-link-underline" <?php echo $is_contact_page ? 'aria-current="page"' : ''; ?>>Kontakt</a>
						<a href="<?php echo esc_url( $about_url ); ?>" class="nav-link-underline" <?php echo $is_about_page ? 'aria-current="page"' : ''; ?>>O nama</a>
					</div>
				</nav>

				<a href="<?php echo esc_url( $home_url ); ?>" class="logo absolute left-1/2 -translate-x-1/2 font-logo text-[23px] font-bold leading-none tracking-[0.04em] lg:hidden">IMPULSE</a>

				<div class="flex w-16 items-center justify-end gap-4 lg:w-14 lg:gap-6">
					<button class="p-1 lg:hidden" aria-label="Search">
						<svg class="h-5 w-5"><use href="#i-search"/></svg>
					</button>
					<button class="hidden p-1 lg:block" aria-label="Account">
						<svg class="h-[22px] w-[22px]"><use href="#i-user"/></svg>
					</button>
					<?php $cart_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' ); ?>
					<a href="<?php echo esc_url( $cart_url ); ?>" class="relative p-1" aria-label="<?php echo esc_attr( fishing_store_cart_aria_label() ); ?>" data-cart-button aria-haspopup="dialog" aria-controls="fishing-store-cart-drawer">
						<svg class="h-[22px] w-[22px]"><use href="#i-bag"/></svg>
						<?php echo fishing_store_cart_count_html(); ?>
					</a>
				</div>
			</div>

			<div id="clothingMenuPanel" class="clothing-panel" role="region" aria-label="Odeca" aria-hidden="true">
				<div class="container-site h-full pt-4 pb-4 lg:pt-5 lg:pb-5">
					<div class="grid w-full max-w-[640px] grid-cols-2 gap-5 lg:gap-6">
						<?php foreach ( $clothing_menu_categories as $parent_slug => $category ) :
							$parent_term = get_term_by( 'slug', $parent_slug, 'product_cat' );
							if ( ! $parent_term || is_wp_error( $parent_term ) ) {
								continue;
							}
							$parent_link = add_query_arg( 'product_cat', $parent_term->slug, $clothing_shop_url );
						?>
							<div class="group/card">
								<a href="<?php echo esc_url( $parent_link ); ?>" class="block">
									<span class="relative block overflow-hidden rounded-sm border border-black/5 bg-fog">
										<img src="<?php echo esc_url( $category['image'] ); ?>" alt="<?php echo esc_attr( $parent_term->name ); ?>" width="800" height="450" class="aspect-video w-full object-cover transition-transform duration-700 group-hover/card:scale-[1.03]">
									</span>
									<span class="mt-2.5 block">
										<span class="block text-[9px] uppercase tracking-[0.18em] text-ink/50">Kolekcija</span>
										<span class="mt-1 block truncate font-logo text-[18px] font-bold leading-none text-ink lg:text-[22px]"><?php echo esc_html( $parent_term->name ); ?></span>
									</span>
								</a>
								<ul class="mt-2 flex flex-wrap gap-x-3 gap-y-1 text-[12px] leading-none text-ink/60">
									<?php foreach ( $category['children'] as $child_slug ) :
										$child_term = get_term_by( 'slug', $child_slug, 'product_cat' );
										if ( ! $child_term || is_wp_error( $child_term ) ) {
											continue;
										}
										$child_link = add_query_arg( 'product_cat', $child_term->slug, $clothing_shop_url );
									?>
										<li>
											<a href="<?php echo esc_url( $child_link ); ?>" class="transition-colors duration-200 hover:text-ink"><?php echo esc_html( $child_term->name ); ?></a>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</header>

	<?php if ( $is_overlay ) : ?>
	</div>
	<?php endif; ?>

	<div id="mobileMenu" class="fixed inset-0 z-50 hidden lg:hidden">
		<div class="absolute inset-0 bg-black/40" data-close-menu></div>
		<div id="mobileMenuPanel" class="absolute left-0 top-0 flex h-full w-[86%] max-w-sm -translate-x-full flex-col bg-white p-6 text-ink transition-transform duration-300">
			<div class="flex items-center justify-between">
				<span class="font-logo text-[23px] font-bold tracking-[0.04em]">IMPULSE</span>
				<button class="p-1" data-close-menu aria-label="Close menu"><svg class="h-5 w-5"><use href="#i-close"/></svg></button>
			</div>
			<nav class="mt-8 flex flex-col gap-5 text-[17px]" aria-label="Mobile">
				<a href="<?php echo esc_url( $club_tees_url ); ?>" class="border-b border-black/10 pb-4">Klupske majice</a>
				<a href="<?php echo esc_url( $contact_url ); ?>" class="border-b border-black/10 pb-4<?php echo $is_contact_page ? ' font-medium' : ''; ?>" <?php echo $is_contact_page ? 'aria-current="page"' : ''; ?>>Kontakt</a>
				<a href="<?php echo esc_url( $about_url ); ?>" class="border-b border-black/10 pb-4<?php echo $is_about_page ? ' font-medium' : ''; ?>" <?php echo $is_about_page ? 'aria-current="page"' : ''; ?>>O nama</a>
				<a href="#" class="flex items-center justify-between border-b border-black/10 pb-4">New <svg class="h-4 w-4"><use href="#i-chevron"/></svg></a>
				<a href="#" class="flex items-center justify-between border-b border-black/10 pb-4">Clothing <svg class="h-4 w-4"><use href="#i-chevron"/></svg></a>
				<a href="#" class="border-b border-black/10 pb-4">Sale</a>
			</nav>
			<div class="mt-auto space-y-3 pt-8 text-[14px] text-ink/80">
				<a href="#" class="block">Sustainability</a>
				<a href="#" class="block">Garment Care</a>
				<a href="#" class="block">Find a Store</a>
				<a href="#" class="block">Customer Care</a>
				<p class="pt-3 text-[13px] text-ink/60">Serbia (USD $)</p>
			</div>
		</div>
	</div>

	<script>
		(function () {
			const siteHeader = document.getElementById('siteHeader');
			if (siteHeader) {
				const threshold = <?php echo $is_overlay ? 60 : 20; ?>;
				const syncHeader = () => siteHeader.classList.toggle('is-stuck', window.scrollY > threshold);
				syncHeader();
				window.addEventListener('scroll', syncHeader, { passive: true });
			}

			const mobileMenu = document.getElementById('mobileMenu');
			const mobileMenuPanel = document.getElementById('mobileMenuPanel');
			const menuOpen = document.getElementById('menuOpen');

			if (mobileMenu && mobileMenuPanel && menuOpen) {
				const openMenu = () => {
					mobileMenu.classList.remove('hidden');
					requestAnimationFrame(() => mobileMenuPanel.classList.remove('-translate-x-full'));
					document.body.classList.add('overflow-hidden');
				};
				const closeMenu = () => {
					mobileMenuPanel.classList.add('-translate-x-full');
					document.body.classList.remove('overflow-hidden');
					setTimeout(() => mobileMenu.classList.add('hidden'), 280);
				};
				menuOpen.addEventListener('click', openMenu);
				document.querySelectorAll('[data-close-menu]').forEach((el) => el.addEventListener('click', closeMenu));
			}

			const clothingTrigger = document.getElementById('clothingMenuTrigger');
			const clothingPanel = document.getElementById('clothingMenuPanel');

			if (clothingTrigger && clothingPanel) {
				let suppressClothingFocusOpen = false;

				const updateClothingBridge = () => {
					const navBar = clothingPanel.parentElement;
					if (!navBar) return;
					const triggerRect = clothingTrigger.getBoundingClientRect();
					const navRect = navBar.getBoundingClientRect();
					const gap = Math.max(0, Math.ceil(navRect.bottom - triggerRect.bottom) + 2);
					clothingPanel.style.setProperty('--clothing-bridge', `${gap}px`);
				};

				const openClothingMenu = () => {
					if (suppressClothingFocusOpen) {
						suppressClothingFocusOpen = false;
						return;
					}
					updateClothingBridge();
					clothingPanel.classList.add('is-open');
					clothingPanel.setAttribute('aria-hidden', 'false');
					clothingTrigger.setAttribute('aria-expanded', 'true');
				};

				const closeClothingMenu = () => {
					if (clothingPanel.contains(document.activeElement)) {
						suppressClothingFocusOpen = true;
						clothingTrigger.focus();
					}
					clothingPanel.classList.remove('is-open');
					clothingPanel.setAttribute('aria-hidden', 'true');
					clothingTrigger.setAttribute('aria-expanded', 'false');
				};

				clothingTrigger.addEventListener('mouseenter', openClothingMenu);
				clothingTrigger.addEventListener('mouseleave', (event) => {
					if (clothingPanel.contains(event.relatedTarget)) return;
					closeClothingMenu();
				});
				clothingTrigger.addEventListener('focus', openClothingMenu);
				clothingTrigger.addEventListener('blur', (event) => {
					if (clothingPanel.contains(event.relatedTarget)) return;
					closeClothingMenu();
				});
				clothingTrigger.addEventListener('click', (event) => {
					if (clothingTrigger.getAttribute('href') === '#') {
						event.preventDefault();
					}
				});

				clothingPanel.querySelectorAll('a[href="#"]').forEach((link) => {
					link.addEventListener('click', (event) => event.preventDefault());
				});

				clothingPanel.addEventListener('mouseenter', openClothingMenu);
				clothingPanel.addEventListener('mouseleave', (event) => {
					if (clothingTrigger.contains(event.relatedTarget)) return;
					closeClothingMenu();
				});
				clothingPanel.addEventListener('focusin', openClothingMenu);
				clothingPanel.addEventListener('focusout', (event) => {
					if (!clothingPanel.contains(event.relatedTarget) && !clothingTrigger.contains(event.relatedTarget)) {
						closeClothingMenu();
					}
				});

				window.addEventListener('resize', () => {
					if (clothingPanel.classList.contains('is-open')) updateClothingBridge();
				});

				document.addEventListener('keydown', (event) => {
					if (event.key === 'Escape' && clothingPanel.classList.contains('is-open')) {
						closeClothingMenu();
					}
				});
			}
		})();
	</script>
