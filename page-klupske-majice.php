<?php
/**
 * Dedicated club T-shirt presentation and inquiry page.
 *
 * Page slug: klupske-majice
 *
 * @package fishing-store
 */

defined( 'ABSPATH' ) || exit;

$inquiry_result = null;
$inquiry_values = array();
$inquiry_errors = array();
$inquiry_ref    = isset( $_GET['upit'] ) && is_scalar( $_GET['upit'] ) ? sanitize_key( wp_unslash( $_GET['upit'] ) ) : '';

if ( $inquiry_ref ) {
	$stored_result = get_transient( 'fishing_store_club_inquiry_' . $inquiry_ref );
	if ( is_array( $stored_result ) ) {
		$inquiry_result = isset( $stored_result['status'] ) ? $stored_result['status'] : null;
		$inquiry_values = isset( $stored_result['values'] ) && is_array( $stored_result['values'] ) ? $stored_result['values'] : array();
		$inquiry_errors = isset( $stored_result['errors'] ) && is_array( $stored_result['errors'] ) ? $stored_result['errors'] : array();
		delete_transient( 'fishing_store_club_inquiry_' . $inquiry_ref );
	}
}

$value = static function ( $key ) use ( $inquiry_values ) {
	return isset( $inquiry_values[ $key ] ) ? $inquiry_values[ $key ] : '';
};
$field_error = static function ( $key ) use ( $inquiry_errors ) {
	return isset( $inquiry_errors[ $key ] ) ? $inquiry_errors[ $key ] : '';
};

$temporary_images = get_template_directory_uri() . '/themes/images';
$printing_cards   = array(
	array(
		'image'       => 'majice.jpg',
		'alt'         => 'Privremena ilustracija majice za prikaz logotipa na grudima',
		'title'       => 'Logo na grudima',
		'description' => 'Diskretan logo i naziv kluba na prednjoj strani majice. Jednostavan i prepoznatljiv izgled za svakodnevno nošenje.',
	),
	array(
		'image'       => '1.jpg',
		'alt'         => 'Privremena fotografija klupske odeće',
		'title'       => 'Logo napred i pozadi',
		'description' => 'Manji logo na grudima i veći logo ili naziv kluba na leđima. Odličan izbor za takmičenja i klupska okupljanja.',
	),
	array(
		'image'       => 'duksevi.jpg',
		'alt'         => 'Privremena ilustracija odeće sa personalizovanim motivom',
		'title'       => 'Ribolovački motiv i naziv kluba',
		'description' => 'Kombinacija ilustracije ribe, naziva i logotipa vašeg kluba. Izaberite ribolovački motiv koji najbolje predstavlja vaše članove.',
	),
	array(
		'image'       => 'majice.jpg',
		'alt'         => 'Privremena ilustracija majice za personalizovan dizajn',
		'title'       => 'Potpuno personalizovan dizajn',
		'description' => 'Dizajn prilagođen vašim željama, sa mogućnošću kombinovanja logotipa, ilustracija, naziva kluba i natpisa na prednjoj i zadnjoj strani majice.',
	),
);

get_header();
?>

<main class="club-tees-page">
	<section class="relative flex min-h-[360px] h-[50vh] max-h-[620px] items-center overflow-hidden bg-ink" aria-labelledby="club-tees-title">
		<img src="<?php echo esc_url( $temporary_images . '/majice.jpg' ); ?>" alt="Privremena ilustracija majice dok ne budu dostupne fotografije klupskih majica" class="absolute inset-0 h-full w-full object-cover object-center" fetchpriority="high">
		<div class="absolute inset-0 bg-gradient-to-r from-[#15202a]/80 via-[#15202a]/55 to-[#15202a]/15"></div>
		<div class="container-site relative z-10 w-full py-14 text-white">
			<div class="max-w-[610px]">
				<p class="text-[11px] uppercase tracking-[0.2em] text-white/75">Za ribolovačke klubove</p>
				<h1 id="club-tees-title" class="mt-3 text-[38px] font-medium leading-tight tracking-[-0.02em] sm:text-[48px] lg:text-[58px]">Klupske majice</h1>
				<p class="mt-4 text-[17px] leading-relaxed text-white/90 sm:text-[19px]">Jedinstven dizajn. Zajednički identitet.</p>
				<a href="#upit" data-scroll-to-inquiry class="mt-8 inline-flex min-h-12 items-center justify-center rounded bg-white px-7 text-[11px] font-medium uppercase tracking-[0.14em] text-ink transition hover:bg-[#F1EFE9]">Zatražite ponudu</a>
			</div>
		</div>
	</section>

	<section class="container-site mx-auto w-full max-w-[1280px] py-14 text-center sm:py-16 lg:py-20" aria-labelledby="club-tees-intro-title">
		<div class="mx-auto max-w-[760px]">
			<h2 id="club-tees-intro-title" class="text-[27px] font-medium leading-tight tracking-[-0.01em] sm:text-[32px]">Majice koje predstavljaju vaš klub</h2>
			<p class="mt-5 text-[15px] leading-[1.8] text-ink/75 sm:text-[16px]">Bilo da učestvujete na ribolovačkim takmičenjima, organizujete druženja ili jednostavno želite da vaš klub bude prepoznatljiv, kreiramo personalizovane majice koje predstavljaju vaš zajednički identitet.</p>
			<p class="mt-3 text-[15px] leading-[1.8] text-ink/75 sm:text-[16px]">Izaberite način štampe, boju majice i dizajn koji najbolje odgovara vašem klubu.</p>
		</div>
	</section>

	<section class="bg-[#F8F7F5] py-14 sm:py-16 lg:py-20" aria-labelledby="club-printing-title">
		<div class="container-site mx-auto w-full max-w-[1280px]">
			<div class="mb-7 max-w-[640px] sm:mb-9">
				<p class="text-[11px] uppercase tracking-[0.16em] text-ink/55">Personalizacija</p>
				<h2 id="club-printing-title" class="mt-2 text-[27px] font-medium leading-tight tracking-[-0.01em] sm:text-[32px]">Izaberite izgled svojih majica</h2>
			</div>
			<div class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4 lg:gap-6">
				<?php foreach ( $printing_cards as $card ) : ?>
					<article class="group overflow-hidden rounded border border-ink/10 bg-white shadow-[0_4px_18px_rgba(42,55,67,0.04)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_10px_28px_rgba(42,55,67,0.10)]">
						<div class="aspect-[3/4] overflow-hidden bg-[#BAA89A]">
							<img src="<?php echo esc_url( $temporary_images . '/' . $card['image'] ); ?>" alt="<?php echo esc_attr( $card['alt'] ); ?>" loading="lazy" class="h-full w-full object-contain transition-transform duration-500 group-hover:scale-[1.03]">
						</div>
						<div class="p-3 sm:p-5">
							<h3 class="text-[14px] font-medium leading-snug sm:text-[17px]"><?php echo esc_html( $card['title'] ); ?></h3>
							<p class="mt-2 text-[12px] leading-relaxed text-ink/70 sm:mt-3 sm:text-[14px]"><?php echo esc_html( $card['description'] ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section id="upit" class="club-inquiry-section scroll-mt-24 py-14 sm:py-16 lg:py-20" aria-labelledby="club-inquiry-title">
		<div class="container-site mx-auto w-full max-w-[920px]">
			<div class="mx-auto mb-8 max-w-[690px] text-center sm:mb-10">
				<p class="text-[11px] uppercase tracking-[0.16em] text-ink/55">Sledeći korak</p>
				<h2 id="club-inquiry-title" class="mt-2 text-[27px] font-medium leading-tight tracking-[-0.01em] sm:text-[34px]">Zatražite ponudu za vaš klub</h2>
				<p class="mt-4 text-[14px] leading-relaxed text-ink/70 sm:text-[15px]">Recite nam nešto više o vašem klubu, željenom dizajnu i količini majica, a mi ćemo vam pripremiti predlog prilagođen vašim potrebama.</p>
			</div>

			<?php if ( 'success' === $inquiry_result ) : ?>
				<div class="rounded border border-[#2F6B3A]/20 bg-[#F4F8F3] p-6 text-center shadow-[0_4px_18px_rgba(42,55,67,0.04)] sm:p-9" role="status" aria-live="polite">
					<p class="text-[18px] font-medium text-[#2F6B3A]">Hvala na upitu! Kontaktiraćemo vas u najkraćem mogućem roku radi dogovora o detaljima.</p>
				</div>
			<?php else : ?>
				<form class="space-y-6 rounded border border-ink/10 bg-[#F8F7F5] p-4 shadow-[0_4px_18px_rgba(42,55,67,0.04)] sm:space-y-7 sm:p-7 lg:p-9" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" enctype="multipart/form-data">
					<input type="hidden" name="action" value="fishing_store_club_inquiry">
					<?php wp_nonce_field( 'fishing_store_club_inquiry', 'fishing_store_club_inquiry_nonce' ); ?>
					<div hidden aria-hidden="true">
						<label for="club-inquiry-website">Veb-sajt</label>
						<input id="club-inquiry-website" name="website" type="text" tabindex="-1" autocomplete="off">
					</div>

					<?php if ( $inquiry_errors ) : ?>
						<div class="rounded border border-[#A33A2B]/20 bg-[#FBF3F1] p-4 text-[14px] text-[#8C3025]" role="alert" aria-live="assertive">
							<p class="font-medium">Proverite podatke u formularu:</p>
							<ul class="mt-2 list-disc space-y-1 pl-5">
								<?php foreach ( $inquiry_errors as $error ) : ?>
									<li><?php echo esc_html( $error ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<div class="grid gap-5 sm:grid-cols-2 sm:gap-6">
						<div>
							<label for="club-inquiry-full-name" class="mb-2 block text-[13px] font-medium">Ime i prezime <span class="text-[#A33A2B]" aria-hidden="true">*</span></label>
							<input id="club-inquiry-full-name" name="full_name" type="text" autocomplete="name" required value="<?php echo esc_attr( $value( 'full_name' ) ); ?>" class="min-h-11 w-full rounded border border-ink/15 bg-white px-3 text-[14px] text-ink outline-none transition placeholder:text-ink/35 focus:border-ink/55 focus:ring-2 focus:ring-ink/10" <?php echo $field_error( 'full_name' ) ? 'aria-invalid="true"' : ''; ?>>
							<?php if ( $field_error( 'full_name' ) ) : ?><p class="mt-1.5 text-[12px] text-[#A33A2B]"><?php echo esc_html( $field_error( 'full_name' ) ); ?></p><?php endif; ?>
						</div>
						<div>
							<label for="club-inquiry-club-name" class="mb-2 block text-[13px] font-medium">Naziv kluba <span class="text-[#A33A2B]" aria-hidden="true">*</span></label>
							<input id="club-inquiry-club-name" name="club_name" type="text" required value="<?php echo esc_attr( $value( 'club_name' ) ); ?>" class="min-h-11 w-full rounded border border-ink/15 bg-white px-3 text-[14px] text-ink outline-none transition placeholder:text-ink/35 focus:border-ink/55 focus:ring-2 focus:ring-ink/10" <?php echo $field_error( 'club_name' ) ? 'aria-invalid="true"' : ''; ?>>
							<?php if ( $field_error( 'club_name' ) ) : ?><p class="mt-1.5 text-[12px] text-[#A33A2B]"><?php echo esc_html( $field_error( 'club_name' ) ); ?></p><?php endif; ?>
						</div>
						<div>
							<label for="club-inquiry-email" class="mb-2 block text-[13px] font-medium">Email adresa <span class="text-[#A33A2B]" aria-hidden="true">*</span></label>
							<input id="club-inquiry-email" name="email" type="email" autocomplete="email" required value="<?php echo esc_attr( $value( 'email' ) ); ?>" class="min-h-11 w-full rounded border border-ink/15 bg-white px-3 text-[14px] text-ink outline-none transition placeholder:text-ink/35 focus:border-ink/55 focus:ring-2 focus:ring-ink/10" <?php echo $field_error( 'email' ) ? 'aria-invalid="true"' : ''; ?>>
							<?php if ( $field_error( 'email' ) ) : ?><p class="mt-1.5 text-[12px] text-[#A33A2B]"><?php echo esc_html( $field_error( 'email' ) ); ?></p><?php endif; ?>
						</div>
						<div>
							<label for="club-inquiry-phone" class="mb-2 block text-[13px] font-medium">Broj telefona <span class="text-[#A33A2B]" aria-hidden="true">*</span></label>
							<input id="club-inquiry-phone" name="phone" type="tel" autocomplete="tel" required value="<?php echo esc_attr( $value( 'phone' ) ); ?>" class="min-h-11 w-full rounded border border-ink/15 bg-white px-3 text-[14px] text-ink outline-none transition placeholder:text-ink/35 focus:border-ink/55 focus:ring-2 focus:ring-ink/10" <?php echo $field_error( 'phone' ) ? 'aria-invalid="true"' : ''; ?>>
							<?php if ( $field_error( 'phone' ) ) : ?><p class="mt-1.5 text-[12px] text-[#A33A2B]"><?php echo esc_html( $field_error( 'phone' ) ); ?></p><?php endif; ?>
						</div>
						<div>
							<label for="club-inquiry-quantity" class="mb-2 block text-[13px] font-medium">Okvirna količina majica <span class="text-[#A33A2B]" aria-hidden="true">*</span></label>
							<input id="club-inquiry-quantity" name="quantity" type="number" min="1" step="1" inputmode="numeric" required value="<?php echo esc_attr( $value( 'quantity' ) ); ?>" class="min-h-11 w-full rounded border border-ink/15 bg-white px-3 text-[14px] text-ink outline-none transition placeholder:text-ink/35 focus:border-ink/55 focus:ring-2 focus:ring-ink/10" <?php echo $field_error( 'quantity' ) ? 'aria-invalid="true"' : ''; ?>>
							<?php if ( $field_error( 'quantity' ) ) : ?><p class="mt-1.5 text-[12px] text-[#A33A2B]"><?php echo esc_html( $field_error( 'quantity' ) ); ?></p><?php endif; ?>
						</div>
						<div>
							<label for="club-inquiry-printing" class="mb-2 block text-[13px] font-medium">Željena varijanta štampe <span class="text-[#A33A2B]" aria-hidden="true">*</span></label>
							<select id="club-inquiry-printing" name="printing_option" required class="min-h-11 w-full rounded border border-ink/15 bg-white px-3 text-[14px] text-ink outline-none transition focus:border-ink/55 focus:ring-2 focus:ring-ink/10" <?php echo $field_error( 'printing_option' ) ? 'aria-invalid="true"' : ''; ?>>
								<option value="">Izaberite opciju</option>
								<option value="chest_logo" <?php selected( $value( 'printing_option' ), 'chest_logo' ); ?>>Logo na grudima</option>
								<option value="front_back" <?php selected( $value( 'printing_option' ), 'front_back' ); ?>>Logo napred i pozadi</option>
								<option value="motif_name" <?php selected( $value( 'printing_option' ), 'motif_name' ); ?>>Ribolovački motiv i naziv kluba</option>
								<option value="custom" <?php selected( $value( 'printing_option' ), 'custom' ); ?>>Potpuno personalizovan dizajn</option>
								<option value="undecided" <?php selected( $value( 'printing_option' ), 'undecided' ); ?>>Još nismo odlučili</option>
							</select>
							<?php if ( $field_error( 'printing_option' ) ) : ?><p class="mt-1.5 text-[12px] text-[#A33A2B]"><?php echo esc_html( $field_error( 'printing_option' ) ); ?></p><?php endif; ?>
						</div>
						<div>
							<label for="club-inquiry-colors" class="mb-2 block text-[13px] font-medium">Željene boje majica <span class="text-[12px] font-normal text-ink/55">(opciono)</span></label>
							<input id="club-inquiry-colors" name="shirt_colors" type="text" value="<?php echo esc_attr( $value( 'shirt_colors' ) ); ?>" class="min-h-11 w-full rounded border border-ink/15 bg-white px-3 text-[14px] text-ink outline-none transition placeholder:text-ink/35 focus:border-ink/55 focus:ring-2 focus:ring-ink/10">
						</div>
						<div>
							<label for="club-inquiry-logo" class="mb-2 block text-[13px] font-medium">Logo kluba <span class="text-[12px] font-normal text-ink/55">(opciono)</span></label>
							<input id="club-inquiry-logo" name="club_logo" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="block min-h-11 w-full rounded border border-ink/15 bg-white px-2 py-2 text-[13px] text-ink file:mr-3 file:rounded file:border-0 file:bg-cream file:px-3 file:py-1.5 file:text-[12px] file:text-ink">
							<p class="mt-1.5 text-[12px] text-ink/55">JPG ili PNG, do 5 MB.</p>
							<?php if ( $field_error( 'club_logo' ) ) : ?><p class="mt-1.5 text-[12px] text-[#A33A2B]"><?php echo esc_html( $field_error( 'club_logo' ) ); ?></p><?php endif; ?>
						</div>
						<div class="sm:col-span-2">
							<label for="club-inquiry-notes" class="mb-2 block text-[13px] font-medium">Dodatne napomene <span class="text-[12px] font-normal text-ink/55">(opciono)</span></label>
							<textarea id="club-inquiry-notes" name="notes" rows="5" class="w-full rounded border border-ink/15 bg-white px-3 py-3 text-[14px] leading-relaxed text-ink outline-none transition placeholder:text-ink/35 focus:border-ink/55 focus:ring-2 focus:ring-ink/10"><?php echo esc_textarea( $value( 'notes' ) ); ?></textarea>
						</div>
					</div>

					<div>
						<button type="submit" class="inline-flex min-h-12 w-full items-center justify-center rounded bg-ink px-6 text-[11px] font-medium uppercase tracking-[0.14em] text-white transition hover:bg-ink/90 sm:w-auto sm:min-w-[220px]">Pošaljite upit</button>
						<p class="mt-4 max-w-[680px] text-[12px] leading-relaxed text-ink/60">Nakon prijema vašeg upita, kontaktiraćemo vas u najkraćem mogućem roku radi dogovora o dizajnu, količini i ceni.</p>
					</div>
				</form>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php get_footer(); ?>
