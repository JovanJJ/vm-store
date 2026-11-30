/* global fishingStoreQuickView, jQuery */
( function() {
	const modal = document.getElementById( 'quickView' );
	const content = document.getElementById( 'quickViewContent' );

	if ( ! modal || ! content || 'undefined' === typeof fishingStoreQuickView ) {
		return;
	}

	let activeTrigger = null;
	let requestId = 0;

	const open = function( trigger ) {
		activeTrigger = trigger;
		requestId += 1;

		modal.classList.remove( 'hidden' );
		modal.setAttribute( 'aria-hidden', 'false' );
		document.body.classList.add( 'quick-view-open' );

		content.scrollTop = 0;
		content.innerHTML = '<p class="py-16 text-center text-[15px] text-ink/70">Učitavanje&hellip;</p>';

		const closeButton = modal.querySelector( '[data-quick-view-close]' );

		if ( closeButton ) {
			closeButton.focus();
		}
	};

	const close = function() {
		requestId += 1;

		modal.classList.add( 'hidden' );
		modal.setAttribute( 'aria-hidden', 'true' );
		document.body.classList.remove( 'quick-view-open' );
		content.innerHTML = '';

		if ( activeTrigger ) {
			activeTrigger.focus();
			activeTrigger = null;
		}
	};

	const initVariations = function() {
		if ( ! window.jQuery || ! jQuery.fn.wc_variation_form ) {
			return;
		}

		jQuery( content )
			.find( '.variations_form' )
			.each( function() {
				jQuery( this ).wc_variation_form();
			} );
	};

	const load = function( productId ) {
		const currentRequest = requestId;
		const body = new FormData();

		body.append( 'action', 'fishing_store_quick_view' );
		body.append( 'nonce', fishingStoreQuickView.nonce );
		body.append( 'product_id', productId );

		fetch( fishingStoreQuickView.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body,
		} )
			.then( function( response ) {
				return response.json();
			} )
			.then( function( json ) {
				if ( currentRequest !== requestId ) {
					return;
				}

				if ( ! json.success || ! json.data || ! json.data.html ) {
					throw new Error( 'Quick view failed.' );
				}

				content.innerHTML = json.data.html;

				try {
					initVariations();
				} catch ( error ) {
					// Ignore variation setup errors; the product content is visible.
				}

				document.dispatchEvent( new CustomEvent( 'fishing-store:quick-view-loaded', { detail: { container: content } } ) );
			} )
			.catch( function() {
				if ( currentRequest !== requestId ) {
					return;
				}

				content.innerHTML = '<p class="py-16 text-center text-[15px] text-ink/70">Nije moguće učitati proizvod.</p>';
			} );
	};

	document.addEventListener( 'click', function( event ) {
		const trigger = event.target.closest( '.quick-view-trigger' );

		if ( trigger ) {
			event.preventDefault();
			open( trigger );
			load( trigger.dataset.quickView );
			return;
		}

		if ( event.target.closest( '[data-quick-view-close]' ) ) {
			event.preventDefault();
			close();
		}
	} );

	document.addEventListener( 'keydown', function( event ) {
		if ( 'Escape' === event.key && ! modal.classList.contains( 'hidden' ) ) {
			close();
		}
	} );
}() );
