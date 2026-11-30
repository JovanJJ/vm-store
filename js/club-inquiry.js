document.addEventListener( 'DOMContentLoaded', () => {
	const scrollLink = document.querySelector( '[data-scroll-to-inquiry]' );
	const inquiryForm = document.querySelector( '#upit' );

	if ( ! scrollLink || ! inquiryForm ) {
		return;
	}

	scrollLink.addEventListener( 'click', ( event ) => {
		event.preventDefault();
		inquiryForm.scrollIntoView( {
			behavior: window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ? 'auto' : 'smooth',
			block: 'start',
		} );
		window.history.replaceState( null, '', '#upit' );
	} );
} );
