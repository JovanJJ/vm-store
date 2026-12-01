<?php
/**
 * Template for the O nama page.
 *
 * @package fishing-store
 */

get_header();

$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$club_page = get_page_by_path( 'klupske-majice' );
$club_url  = $club_page ? get_permalink( $club_page ) : home_url( '/klupske-majice/' );
$contact_page = get_page_by_path( 'kontakt' );
$contact_url  = $contact_page ? get_permalink( $contact_page ) : home_url( '/kontakt/' );
?>

<main id="primary" class="site-main">
	<section class="container-site mx-auto max-w-[1120px] pb-14 pt-12 sm:pb-16 sm:pt-16 lg:pb-20 lg:pt-20" aria-labelledby="about-title">
		<header class="max-w-[760px] border-b border-ink/10 pb-10 sm:pb-12">
			<p class="text-[11px] uppercase tracking-[0.16em] text-ink/55">Naša priča</p>
			<h1 id="about-title" class="mt-3 text-[34px] font-medium leading-[1.12] tracking-[-0.025em] sm:text-[46px] lg:text-[52px]">Više od majice. Izraz vaše strasti.</h1>
			<p class="mt-5 max-w-[640px] text-[16px] leading-relaxed text-ink/70 sm:text-[18px]">IMPULSE je inspirisan ribolovom, prirodom i trenucima provedenim kraj vode.</p>
		</header>

		<section class="grid gap-5 py-12 sm:gap-8 sm:py-16 lg:grid-cols-[0.7fr_1.3fr] lg:gap-16 lg:py-20" aria-labelledby="about-who-title">
			<div>
				<p class="text-[11px] uppercase tracking-[0.16em] text-ink/55">IMPULSE</p>
				<h2 id="about-who-title" class="mt-2 text-[25px] font-medium leading-tight sm:text-[31px]">Ko smo mi?</h2>
			</div>
			<div class="max-w-[720px] space-y-4 text-[15px] leading-[1.8] text-ink/75 sm:text-[16px]">
				<p>IMPULSE je brend namenjen ljubiteljima ribolova. Nastao je iz ideje da se strast prema ribolovu prenese i na garderobu koju nosimo svakodnevno.</p>
				<p>Kroz motive inspirisane ribama, prirodom i ribolovačkom kulturom želimo da ponudimo majice koje predstavljaju više od običnog komada odeće.</p>
				<p>Naša ponuda namenjena je pojedincima koji žele da izraze svoju ljubav prema ribolovu, kao i klubovima koji žele prepoznatljiv zajednički izgled.</p>
			</div>
		</section>

		<section class="border-y border-ink/10 py-12 sm:py-16" aria-labelledby="about-values-title">
			<div class="max-w-[680px]">
				<p class="text-[11px] uppercase tracking-[0.16em] text-ink/55">Naš pristup</p>
				<h2 id="about-values-title" class="mt-2 text-[25px] font-medium leading-tight sm:text-[31px]">Šta nas izdvaja?</h2>
			</div>
			<div class="mt-6 grid gap-3 sm:grid-cols-2 sm:gap-4 lg:grid-cols-4">
				<article class="rounded border border-ink/10 bg-[#F8F7F5] p-5 sm:p-6">
					<h3 class="text-[16px] font-medium">Inspiracija iz prirode</h3>
					<p class="mt-2 text-[14px] leading-relaxed text-ink/70">Motivi inspirisani ribama, vodom i trenucima provedenim u prirodi.</p>
				</article>
				<article class="rounded border border-ink/10 bg-[#F8F7F5] p-5 sm:p-6">
					<h3 class="text-[16px] font-medium">Prepoznatljiv dizajn</h3>
					<p class="mt-2 text-[14px] leading-relaxed text-ink/70">Ribolovačke ilustracije i vizuelni identitet namenjeni svakodnevnom nošenju.</p>
				</article>
				<article class="rounded border border-ink/10 bg-[#F8F7F5] p-5 sm:p-6">
					<h3 class="text-[16px] font-medium">Personalizacija za klubove</h3>
					<p class="mt-2 text-[14px] leading-relaxed text-ink/70">Mogućnost izrade majica sa nazivom, grbom i odabranim motivom ribolovačkog kluba.</p>
				</article>
				<article class="rounded border border-ink/10 bg-[#F8F7F5] p-5 sm:p-6">
					<h3 class="text-[16px] font-medium">Zajednička strast</h3>
					<p class="mt-2 text-[14px] leading-relaxed text-ink/70">Garderoba namenjena ljudima koje povezuje ljubav prema ribolovu.</p>
				</article>
			</div>
		</section>

		<section class="py-12 sm:py-16" aria-labelledby="about-collections-title">
			<div class="max-w-[680px]">
				<p class="text-[11px] uppercase tracking-[0.16em] text-ink/55">Ponuda</p>
				<h2 id="about-collections-title" class="mt-2 text-[25px] font-medium leading-tight sm:text-[31px]">Za svakog ljubitelja ribolova</h2>
			</div>
			<div class="mt-6 grid gap-4 sm:grid-cols-2 sm:gap-6">
				<article class="flex flex-col items-start rounded border border-ink/10 p-6 sm:min-h-[235px] sm:p-8">
					<p class="text-[11px] uppercase tracking-[0.14em] text-ink/55">Kolekcija</p>
					<h3 class="mt-2 text-[20px] font-medium">Ribolovačke majice</h3>
					<p class="mt-2 text-[14px] leading-relaxed text-ink/70">Majice sa motivima inspirisanim različitim vrstama riba i ribolovačkom kulturom.</p>
					<a class="mt-auto inline-flex min-h-11 items-center text-[11px] font-medium uppercase tracking-[0.12em] underline decoration-ink/30 underline-offset-4 hover:decoration-ink" href="<?php echo esc_url( $shop_url ); ?>">Pogledajte kolekciju</a>
				</article>
				<article class="flex flex-col items-start rounded border border-ink/10 p-6 sm:min-h-[235px] sm:p-8">
					<p class="text-[11px] uppercase tracking-[0.14em] text-ink/55">Za ribolovačke klubove</p>
					<h3 class="mt-2 text-[20px] font-medium">Klupske majice</h3>
					<p class="mt-2 text-[14px] leading-relaxed text-ink/70">Personalizovane majice sa nazivom, grbom i motivima vašeg ribolovačkog kluba.</p>
					<a class="mt-auto inline-flex min-h-11 items-center text-[11px] font-medium uppercase tracking-[0.12em] underline decoration-ink/30 underline-offset-4 hover:decoration-ink" href="<?php echo esc_url( $club_url ); ?>">Klupske majice</a>
				</article>
			</div>
		</section>

		<section class="rounded bg-cream px-6 py-8 sm:px-9 sm:py-10 lg:px-12" aria-labelledby="about-cta-title">
			<div class="max-w-[760px]">
				<p class="text-[11px] uppercase tracking-[0.16em] text-ink/55">Otkrijte IMPULSE</p>
				<h2 id="about-cta-title" class="mt-2 text-[24px] font-medium leading-tight sm:text-[30px]">Pronađite dizajn koji predstavlja vašu strast.</h2>
				<p class="mt-3 text-[14px] leading-relaxed text-ink/70 sm:text-[15px]">Istražite našu kolekciju ili nas kontaktirajte ako želite da kreiramo personalizovane majice za vaš ribolovački klub.</p>
			</div>
			<div class="mt-6 flex flex-col gap-3 sm:flex-row">
				<a class="inline-flex min-h-12 items-center justify-center rounded bg-ink px-6 text-center text-[11px] font-medium uppercase tracking-[0.12em] text-white transition hover:bg-ink/90" href="<?php echo esc_url( $shop_url ); ?>">Pogledajte kolekciju</a>
				<a class="inline-flex min-h-12 items-center justify-center rounded border border-ink/25 px-6 text-center text-[11px] font-medium uppercase tracking-[0.12em] transition hover:border-ink hover:bg-white/50" href="<?php echo esc_url( $contact_url ); ?>">Kontaktirajte nas</a>
			</div>
		</section>
	</section>
</main>

<?php get_footer(); ?>
