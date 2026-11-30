<?php
/**
 * Serbian guest-order email verification form, preserving WooCommerce fields and nonce.
 *
 * @package WooCommerce\Templates
 * @version 7.9.0
 * @var bool   $failed_submission
 * @var string $verify_url
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="container-site py-12 lg:py-16" aria-labelledby="verify-order-email-title">
	<div class="mx-auto max-w-xl border border-ink/10 bg-white p-5 lg:p-8">
		<h1 id="verify-order-email-title" class="text-[26px] leading-tight">Potvrdite imejl adresu</h1>
		<p class="mt-3 text-[14px] leading-relaxed text-ink/70">Da biste videli podatke o porudžbini, prijavite se na svoj nalog ili potvrdite imejl adresu povezanu sa porudžbinom.</p>
		<?php if ( $failed_submission ) : ?>
			<div class="mt-5" role="alert"><?php wc_print_notice( 'Nismo uspeli da potvrdimo unetu imejl adresu. Pokušajte ponovo.', 'error' ); ?></div>
		<?php endif; ?>
		<form name="checkout" method="post" class="woocommerce-form woocommerce-verify-email mt-5" action="<?php echo esc_url( $verify_url ); ?>">
			<?php wp_nonce_field( 'wc_verify_email', 'check_submission' ); ?>
			<p class="form-row mb-5">
				<label class="mb-1.5 block text-[13px]" for="email">Imejl adresa <span class="required text-[#A33A2B]" aria-hidden="true">*</span></label>
				<input type="email" class="input-text min-h-11 w-full border border-ink/20 px-3 text-[14px]" name="email" id="email" autocomplete="email" required />
			</p>
			<button type="submit" class="woocommerce-button button inline-flex min-h-11 items-center justify-center rounded bg-ink px-5 text-[11px] uppercase tracking-[0.12em] text-white" name="verify" value="1">Potvrdi imejl adresu</button>
		</form>
	</div>
</section>
