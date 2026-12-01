document.addEventListener( 'DOMContentLoaded', () => {
	const scrollLink = document.querySelector( '[data-scroll-to-inquiry]' );
	const inquiryForm = document.querySelector( '#upit' );

	if ( scrollLink && inquiryForm ) {
		scrollLink.addEventListener( 'click', ( event ) => {
			event.preventDefault();
			inquiryForm.scrollIntoView( {
				behavior: window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ? 'auto' : 'smooth',
				block: 'start',
			} );
			window.history.replaceState( null, '', '#upit' );
		} );
	}

	const form = document.querySelector( '#upit form' );
	if ( ! form ) {
		return;
	}

	form.addEventListener( 'submit', ( event ) => {
		if ( form.dataset.submitting === 'true' ) {
			event.preventDefault();
			return;
		}

		form.dataset.submitting = 'true';
		const submitButton = form.querySelector( 'button[type="submit"]' );
		if ( submitButton ) {
			submitButton.disabled = true;
			submitButton.setAttribute( 'aria-busy', 'true' );
		}
	} );

	window.addEventListener( 'pageshow', () => {
		delete form.dataset.submitting;
		const submitButton = form.querySelector( 'button[type="submit"]' );
		if ( submitButton ) {
			submitButton.disabled = false;
			submitButton.removeAttribute( 'aria-busy' );
		}
	} );
} );
