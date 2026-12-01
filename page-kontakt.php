<?php
/**
 * Template for the Kontakt page.
 *
 * @package fishing-store
 */

get_header();

$club_page = get_page_by_path( 'klupske-majice' );
$club_url  = $club_page ? get_permalink( $club_page ) : home_url( '/klupske-majice/' );
?>

<main id="primary" class="site-main">
	<section class="container-site mx-auto max-w-[1120px] pb-14 pt-12 sm:pb-16 sm:pt-16 lg:pb-20 lg:pt-20" aria-labelledby="contact-title">
		<header class="max-w-[700px]">
			<p class="text-[11px] uppercase tracking-[0.16em] text-ink/55">Kontakt</p>
			<h1 id="contact-title" class="mt-2 text-[30px] font-medium leading-tight tracking-[-0.02em] sm:text-[38px]">Tu smo za vas.</h1>
			<p class="mt-4 max-w-[620px] text-[15px] leading-relaxed text-ink/70 sm:text-[16px]">Imate pitanje o našim proizvodima, porudžbini ili personalizovanim majicama? Slobodno nas kontaktirajte.</p>
		</header>

		<section class="mt-9 grid gap-4 sm:mt-11 sm:grid-cols-2 sm:gap-6" aria-label="Kontakt informacije">
			<article class="flex min-h-[230px] flex-col items-start rounded border border-ink/10 bg-[#F8F7F5] p-6 sm:p-8">
				<p class="text-[11px] uppercase tracking-[0.14em] text-ink/55">Email</p>
				<h2 class="mt-2 text-[21px] font-medium">Pišite nam</h2>
				<p class="mt-2 text-[14px] leading-relaxed text-ink/70">Za pitanja, predloge i informacije o porudžbinama.</p>
				<a class="mt-5 break-all text-[15px] underline decoration-ink/30 underline-offset-4 transition hover:decoration-ink" href="mailto:jovanovicjovan796@gmail.com">jovanovicjovan796@gmail.com</a>
				<a class="mt-auto inline-flex min-h-11 items-center justify-center rounded bg-ink px-5 text-[11px] font-medium uppercase tracking-[0.12em] text-white transition hover:bg-ink/90" href="mailto:jovanovicjovan796@gmail.com">Pošaljite email</a>
			</article>

			<article class="flex min-h-[230px] flex-col items-start rounded border border-ink/10 bg-[#F8F7F5] p-6 sm:p-8">
				<p class="text-[11px] uppercase tracking-[0.14em] text-ink/55">Telefon</p>
				<h2 class="mt-2 text-[21px] font-medium">Pozovite nas</h2>
				<p class="mt-2 text-[14px] leading-relaxed text-ink/70">Za direktan razgovor i dodatne informacije.</p>
				<a class="mt-5 text-[15px] underline decoration-ink/30 underline-offset-4 transition hover:decoration-ink" href="tel:06112345678">06112345678</a>
				<a class="mt-auto inline-flex min-h-11 items-center justify-center rounded bg-ink px-5 text-[11px] font-medium uppercase tracking-[0.12em] text-white transition hover:bg-ink/90" href="tel:06112345678">Pozovite nas</a>
			</article>
		</section>

		<section class="mt-16 sm:mt-20" aria-labelledby="contact-help-title">
			<div class="max-w-[700px]">
				<p class="text-[11px] uppercase tracking-[0.16em] text-ink/55">Podrška</p>
				<h2 id="contact-help-title" class="mt-2 text-[25px] font-medium leading-tight tracking-[-0.01em] sm:text-[31px]">Kako vam možemo pomoći?</h2>
			</div>
			<div class="mt-6 grid gap-3 sm:grid-cols-2 sm:gap-4">
				<article class="rounded border border-ink/10 p-5 sm:p-6">
					<h3 class="text-[16px] font-medium">Informacije o porudžbini</h3>
					<p class="mt-2 text-[14px] leading-relaxed text-ink/70">Ako imate pitanja o statusu porudžbine ili dostavi, kontaktirajte nas uz broj porudžbine.</p>
				</article>
				<article class="rounded border border-ink/10 p-5 sm:p-6">
					<h3 class="text-[16px] font-medium">Proizvodi i veličine</h3>
					<p class="mt-2 text-[14px] leading-relaxed text-ink/70">Potrebna vam je pomoć pri izboru majice ili odgovarajuće veličine? Slobodno nam se obratite.</p>
				</article>
				<article class="rounded border border-ink/10 p-5 sm:p-6">
					<h3 class="text-[16px] font-medium">Reklamacije i povrat robe</h3>
					<p class="mt-2 text-[14px] leading-relaxed text-ink/70">Za informacije o postupku reklamacije, zamene ili povrata robe kontaktirajte nas putem emaila ili telefona.</p>
				</article>
				<article class="rounded border border-ink/10 p-5 sm:p-6">
					<h3 class="text-[16px] font-medium">Personalizovane klupske majice</h3>
					<p class="mt-2 text-[14px] leading-relaxed text-ink/70">Za informacije o personalizovanim majicama sa nazivom i grbom ribolovačkog kluba pogledajte našu stranicu za klubove.</p>
					<a class="mt-4 inline-flex text-[13px] font-medium underline decoration-ink/30 underline-offset-4 hover:decoration-ink" href="<?php echo esc_url( $club_url ); ?>">Klupske majice</a>
				</article>
			</div>
		</section>

		<section class="mt-12 flex flex-col gap-5 rounded bg-cream p-6 sm:mt-16 sm:flex-row sm:items-center sm:justify-between sm:p-8 lg:p-10" aria-labelledby="contact-club-title">
			<div class="max-w-[660px]">
				<p class="text-[11px] uppercase tracking-[0.16em] text-ink/55">Za ribolovačke klubove</p>
				<h2 id="contact-club-title" class="mt-2 text-[22px] font-medium leading-tight sm:text-[27px]">Predstavljate ribolovački klub?</h2>
				<p class="mt-3 text-[14px] leading-relaxed text-ink/70">Kreirajte prepoznatljiv izgled svog kluba uz personalizovane majice sa nazivom, grbom i ribolovačkim motivima.</p>
			</div>
			<a class="inline-flex min-h-12 shrink-0 items-center justify-center rounded bg-ink px-6 text-center text-[11px] font-medium uppercase tracking-[0.12em] text-white transition hover:bg-ink/90" href="<?php echo esc_url( $club_url ); ?>">Pogledajte klupske majice</a>
		</section>
	</section>
</main>

<?php get_footer(); ?>
