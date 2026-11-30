<?php
/**
 * Secure inquiry form handling for the club T-shirt landing page.
 *
 * @package fishing-store
 */

defined( 'ABSPATH' ) || exit;

/** Return a short-lived inquiry result to the page using a one-time reference. */
function fishing_store_store_club_inquiry_result( $result ) {
	$reference = strtolower( wp_generate_password( 24, false, false ) );
	set_transient( 'fishing_store_club_inquiry_' . $reference, $result, 15 * MINUTE_IN_SECONDS );

	$page = get_page_by_path( 'klupske-majice' );
	$url  = $page ? get_permalink( $page ) : home_url( '/klupske-majice/' );

	wp_safe_redirect( add_query_arg( 'upit', $reference, $url ) );
	exit;
}

/** Sanitize a scalar text field from the public inquiry request. */
function fishing_store_club_inquiry_post_field( $key, $sanitizer = 'sanitize_text_field' ) {
	if ( ! isset( $_POST[ $key ] ) || ! is_scalar( $_POST[ $key ] ) ) {
		return '';
	}

	return call_user_func( $sanitizer, wp_unslash( (string) $_POST[ $key ] ) );
}

/** Process the public club inquiry form and email the validated inquiry. */
function fishing_store_handle_club_inquiry() {
	$nonce = fishing_store_club_inquiry_post_field( 'fishing_store_club_inquiry_nonce' );

	if ( ! $nonce || ! wp_verify_nonce( $nonce, 'fishing_store_club_inquiry' ) ) {
		fishing_store_store_club_inquiry_result(
			array(
				'status' => 'error',
				'errors' => array( 'Sesija je istekla. Osvežite stranicu i pokušajte ponovo.' ),
			)
		);
	}

	$fields = array(
		'full_name'       => fishing_store_club_inquiry_post_field( 'full_name' ),
		'club_name'       => fishing_store_club_inquiry_post_field( 'club_name' ),
		'email'           => fishing_store_club_inquiry_post_field( 'email', 'sanitize_email' ),
		'phone'           => fishing_store_club_inquiry_post_field( 'phone' ),
		'quantity'        => fishing_store_club_inquiry_post_field( 'quantity' ),
		'printing_option' => fishing_store_club_inquiry_post_field( 'printing_option', 'sanitize_key' ),
		'shirt_colors'    => fishing_store_club_inquiry_post_field( 'shirt_colors' ),
		'notes'           => fishing_store_club_inquiry_post_field( 'notes', 'sanitize_textarea_field' ),
	);

	$old_values = $fields;
	$errors     = array();
	$options    = array(
		'chest_logo' => 'Logo na grudima',
		'front_back' => 'Logo napred i pozadi',
		'motif_name' => 'Ribolovački motiv i naziv kluba',
		'custom'     => 'Potpuno personalizovan dizajn',
		'undecided'  => 'Još nismo odlučili',
	);

	if ( '' === $fields['full_name'] ) {
		$errors['full_name'] = 'Unesite ime i prezime.';
	}
	if ( '' === $fields['club_name'] ) {
		$errors['club_name'] = 'Unesite naziv kluba.';
	}
	if ( ! is_email( $fields['email'] ) ) {
		$errors['email'] = 'Unesite ispravnu email adresu.';
	}
	if ( '' === $fields['phone'] ) {
		$errors['phone'] = 'Unesite broj telefona.';
	}
	if ( ! ctype_digit( $fields['quantity'] ) || (int) $fields['quantity'] < 1 ) {
		$errors['quantity'] = 'Unesite okvirnu količinu kao pozitivan ceo broj.';
	}
	if ( ! isset( $options[ $fields['printing_option'] ] ) ) {
		$errors['printing_option'] = 'Izaberite željenu varijantu štampe.';
	}

	$logo_file = null;
	if ( isset( $_FILES['club_logo'] ) ) {
		$file = $_FILES['club_logo'];
		$allowed_mimes = array(
			'jpg|jpeg|jpe' => 'image/jpeg',
			'png'          => 'image/png',
			'webp'         => 'image/webp',
		);

		if ( ! is_array( $file ) || ! isset( $file['error'] ) || ! is_scalar( $file['error'] ) ) {
			$errors['club_logo'] = 'Otpremite ispravnu datoteku logotipa.';
		} elseif ( UPLOAD_ERR_NO_FILE === (int) $file['error'] ) {
			// The logo is optional.
		} elseif ( ! isset( $file['tmp_name'], $file['name'], $file['size'] ) || ! is_scalar( $file['tmp_name'] ) || ! is_scalar( $file['name'] ) || ! is_scalar( $file['size'] ) || UPLOAD_ERR_OK !== (int) $file['error'] ) {
			$errors['club_logo'] = 'Logo nije uspešno otpremljen. Pokušajte ponovo.';
		} elseif ( (int) $file['size'] > 5 * MB_IN_BYTES ) {
			$errors['club_logo'] = 'Datoteka logotipa može biti velika najviše 5 MB.';
		} elseif ( ! is_uploaded_file( $file['tmp_name'] ) ) {
			$errors['club_logo'] = 'Otpremite ispravnu datoteku logotipa.';
		} else {
			$file_info = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'], $allowed_mimes );
			$image_info = @getimagesize( $file['tmp_name'] );

			if ( empty( $file_info['type'] ) || empty( $image_info['mime'] ) || $file_info['type'] !== $image_info['mime'] ) {
				$errors['club_logo'] = 'Dozvoljene su samo JPG, PNG ili WebP slike.';
			} else {
				$logo_file = $file;
			}
		}
	}

	if ( $errors ) {
		fishing_store_store_club_inquiry_result(
			array(
				'status' => 'error',
				'errors' => $errors,
				'values' => $old_values,
			)
		);
	}

	$attachments = array();
	if ( $logo_file ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		$temp_name       = wp_generate_password( 24, false, false ) . '.' . sanitize_file_name( $file_info['ext'] );
		$temp_attachment = wp_tempnam( $temp_name );
		if ( ! $temp_attachment || ! move_uploaded_file( $logo_file['tmp_name'], $temp_attachment ) ) {
			if ( $temp_attachment && is_file( $temp_attachment ) ) {
				wp_delete_file( $temp_attachment );
			}
			fishing_store_store_club_inquiry_result(
				array(
					'status' => 'error',
					'errors' => array( 'Logo nije moguće obraditi. Pokušajte ponovo sa JPG, PNG ili WebP slikom.' ),
					'values' => $old_values,
				)
			);
		}

		$attachments[] = $temp_attachment;
	}

	$printing_label = $options[ $fields['printing_option'] ];
	$subject        = sprintf( 'Novi upit za klupske majice: %s', $fields['club_name'] );
	$message        = implode(
		"\n",
		array(
			'Novi upit za klupske majice',
			'',
			'Ime i prezime: ' . $fields['full_name'],
			'Naziv kluba: ' . $fields['club_name'],
			'Email adresa: ' . $fields['email'],
			'Broj telefona: ' . $fields['phone'],
			'Okvirna količina majica: ' . $fields['quantity'],
			'Željena varijanta štampe: ' . $printing_label,
			'Željene boje majica: ' . ( $fields['shirt_colors'] ? $fields['shirt_colors'] : 'Nisu navedene' ),
			'',
			'Dodatne napomene:',
			$fields['notes'] ? $fields['notes'] : 'Nema dodatnih napomena.',
		)
	);
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		sprintf( 'Reply-To: %s <%s>', sanitize_text_field( $fields['full_name'] ), $fields['email'] ),
	);
	$sent = wp_mail( get_option( 'admin_email' ), $subject, $message, $headers, $attachments );

	// Keep the uploaded logo outside the public uploads directory and remove it after mail delivery.
	foreach ( $attachments as $attachment ) {
		if ( is_file( $attachment ) ) {
			wp_delete_file( $attachment );
		}
	}

	if ( ! $sent ) {
		fishing_store_store_club_inquiry_result(
			array(
				'status' => 'error',
				'errors' => array( 'Upit trenutno nije moguće poslati. Pokušajte ponovo.' ),
				'values' => $old_values,
			)
		);
	}

	fishing_store_store_club_inquiry_result( array( 'status' => 'success' ) );
}
add_action( 'admin_post_nopriv_fishing_store_club_inquiry', 'fishing_store_handle_club_inquiry' );
add_action( 'admin_post_fishing_store_club_inquiry', 'fishing_store_handle_club_inquiry' );
