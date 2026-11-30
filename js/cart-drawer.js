/* global fishingStoreCartDrawer */
( function() {
	const drawerSelector = '[data-cart-drawer]';
	const focusableSelector = 'a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])';
	let lastFocusedElement = null;
	let busy = false;
	const cartPageTimers = new Map();
	const cartPageQueue = new Map();
	let cartPageRequestRunning = false;

	const getDrawer = function() {
		return document.querySelector( drawerSelector );
	};

	const isOpen = function( drawer ) {
		return drawer && 'false' === drawer.getAttribute( 'aria-hidden' );
	};

	const openDrawer = function() {
		const drawer = getDrawer();

		if ( ! drawer ) {
			return;
		}

		if ( ! isOpen( drawer ) ) {
			lastFocusedElement = document.activeElement;
		}

		drawer.classList.remove( 'invisible' );
		drawer.setAttribute( 'aria-hidden', 'false' );
		document.body.classList.add( 'cart-drawer-open' );

		window.requestAnimationFrame( function() {
			const overlay = drawer.querySelector( '[data-cart-overlay]' );
			const panel = drawer.querySelector( '[data-cart-panel]' );
			if ( overlay ) {
				overlay.classList.remove( 'opacity-0' );
				overlay.classList.add( 'opacity-100' );
			}
			if ( panel ) {
				panel.classList.remove( 'translate-x-full' );
				panel.classList.add( 'translate-x-0' );
				panel.focus();
			}
		} );
	};

	const closeDrawer = function() {
		const drawer = getDrawer();
		if ( ! drawer || ! isOpen( drawer ) ) {
			return;
		}

		const overlay = drawer.querySelector( '[data-cart-overlay]' );
		const panel = drawer.querySelector( '[data-cart-panel]' );
		if ( overlay ) {
			overlay.classList.remove( 'opacity-100' );
			overlay.classList.add( 'opacity-0' );
		}
		if ( panel ) {
			panel.classList.remove( 'translate-x-0' );
			panel.classList.add( 'translate-x-full' );
		}
		drawer.setAttribute( 'aria-hidden', 'true' );
		document.body.classList.remove( 'cart-drawer-open' );
		window.setTimeout( function() {
			if ( ! isOpen( drawer ) ) {
				drawer.classList.add( 'invisible' );
				if ( lastFocusedElement && document.contains( lastFocusedElement ) ) {
					lastFocusedElement.focus();
				}
			}
		}, 300 );
	};

	const updateCount = function( count ) {
		count = parseInt( count, 10 ) || 0;
		const badge = document.querySelector( '[data-cart-count]' );
		const button = document.querySelector( '[data-cart-button]' );
		const drawerCount = document.querySelector( '[data-drawer-count]' );

		if ( badge ) {
			badge.textContent = String( count );
			badge.classList.toggle( 'hidden', 0 === count );
		}
		if ( button ) {
			button.setAttribute( 'aria-label', 0 === count ? 'Korpa je prazna' : 'Korpa, broj artikala: ' + count );
		}
		if ( drawerCount ) {
			drawerCount.textContent = '(' + count + ')';
		}
	};

	const applyFragments = function( fragments, focusTarget ) {
		if ( ! fragments ) {
			return;
		}

		Object.keys( fragments ).forEach( function( selector ) {
			const current = document.querySelector( selector );
			if ( ! current || 'string' !== typeof fragments[ selector ] ) {
				return;
			}

			const template = document.createElement( 'template' );
			template.innerHTML = fragments[ selector ].trim();
			const replacement = template.content.firstElementChild;
			if ( replacement ) {
				const wasOpen = current.matches( drawerSelector ) && isOpen( current );
				current.replaceWith( replacement );
				if ( wasOpen && replacement.matches( drawerSelector ) ) {
					replacement.classList.remove( 'invisible' );
					replacement.setAttribute( 'aria-hidden', 'false' );
					const overlay = replacement.querySelector( '[data-cart-overlay]' );
					const panel = replacement.querySelector( '[data-cart-panel]' );
					if ( overlay ) {
						overlay.classList.remove( 'opacity-0' );
						overlay.classList.add( 'opacity-100' );
					}
					if ( panel ) {
						panel.classList.remove( 'translate-x-full' );
						panel.classList.add( 'translate-x-0' );
					}
				}
			}
		} );

		const drawer = getDrawer();
		if ( drawer && isOpen( drawer ) ) {
			const panel = drawer.querySelector( '[data-cart-panel]' );
			if ( focusTarget && panel ) {
				const restored = panel.querySelector( '[data-cart-key="' + focusTarget.key + '"] [data-cart-' + focusTarget.control + ']' );
				if ( restored ) {
					restored.focus();
				} else if ( panel ) {
					panel.focus();
				}
			}
		}
	};

	const sendCartRequest = function( operation, item, quantity ) {
		if ( busy || 'undefined' === typeof fishingStoreCartDrawer ) {
			return Promise.resolve();
		}

		const drawer = getDrawer();
		const items = drawer ? drawer.querySelector( '[data-cart-items]' ) : null;
		const loadingStatus = drawer ? drawer.querySelector( '[data-cart-loading]' ) : null;
		const errorStatus = drawer ? drawer.querySelector( '[data-cart-error]' ) : null;
		if ( errorStatus ) {
			errorStatus.textContent = '';
			errorStatus.classList.add( 'hidden' );
		}
		const body = new FormData();
		body.set( 'action', 'fishing_store_cart_drawer' );
		body.set( 'nonce', fishingStoreCartDrawer.nonce );
		body.set( 'operation', operation );
		body.set( 'cart_item_key', item.dataset.cartKey || '' );
		if ( 'update' === operation ) {
			body.set( 'quantity', String( quantity ) );
		}

		busy = true;
		if ( items ) {
			items.setAttribute( 'aria-busy', 'true' );
		}
		if ( loadingStatus ) {
			loadingStatus.classList.remove( 'hidden' );
		}
		return fetch( fishingStoreCartDrawer.ajaxUrl, { method: 'POST', credentials: 'same-origin', body } )
			.then( function( response ) {
				return response.json();
			} )
			.then( function( json ) {
				if ( ! json || ! json.success ) {
					throw new Error( json && json.data && json.data.message ? json.data.message : 'Korpa nije ažurirana. Pokušajte ponovo.' );
				}
				applyFragments( json.data.fragments || {}, { key: item.dataset.cartKey || '', control: 'quantity' } );
				updateCount( json.data.cart_count );
			} )
			.catch( function( error ) {
				const currentError = getDrawer() && getDrawer().querySelector( '[data-cart-error]' );
				if ( currentError ) {
					currentError.textContent = error.message || 'Korpa nije ažurirana. Pokušajte ponovo.';
					currentError.classList.remove( 'hidden' );
					currentError.focus();
				}
			} )
			.finally( function() {
				busy = false;
				const refreshedItems = getDrawer() && getDrawer().querySelector( '[data-cart-items]' );
				if ( refreshedItems ) {
					refreshedItems.setAttribute( 'aria-busy', 'false' );
				}
				const refreshedLoading = getDrawer() && getDrawer().querySelector( '[data-cart-loading]' );
				if ( refreshedLoading ) {
					refreshedLoading.classList.add( 'hidden' );
				}
			} );
	};

	const getCartPageFeedback = function() {
		const page = document.querySelector( '[data-cart-page]' );
		return page ? {
			page,
			loading: page.querySelector( '[data-cart-page-loading]' ),
			error: page.querySelector( '[data-cart-page-error]' ),
		} : null;
	};

	const updateCartPagePendingState = function() {
		const feedback = getCartPageFeedback();
		if ( ! feedback ) {
			return;
		}

		const pending = cartPageRequestRunning || cartPageQueue.size > 0 || cartPageTimers.size > 0;
		feedback.page.classList.toggle( 'cart-auto-update-pending', pending );
		feedback.page.querySelectorAll( '.cart-collaterals .wc-proceed-to-checkout a' ).forEach( function( link ) {
			link.setAttribute( 'aria-disabled', pending ? 'true' : 'false' );
		} );
		if ( feedback.loading ) {
			feedback.loading.classList.toggle( 'hidden', ! pending );
		}
	};

	const showCartPageError = function( message ) {
		const feedback = getCartPageFeedback();
		if ( feedback && feedback.error ) {
			feedback.error.textContent = message;
			feedback.error.classList.remove( 'hidden' );
		}
	};

	const runCartPageQueue = function() {
		if ( cartPageRequestRunning || ! cartPageQueue.size || 'undefined' === typeof fishingStoreCartDrawer ) {
			return;
		}

		const next = cartPageQueue.entries().next().value;
		const itemKey = next[ 0 ];
		const request = next[ 1 ];
		cartPageQueue.delete( itemKey );
		cartPageRequestRunning = true;
		updateCartPagePendingState();

		const body = new FormData();
		body.set( 'action', 'fishing_store_cart_drawer' );
		body.set( 'nonce', fishingStoreCartDrawer.nonce );
		body.set( 'operation', request.operation );
		body.set( 'cart_item_key', itemKey );
		body.set( 'cart_page', '1' );
		if ( 'update' === request.operation ) {
			body.set( 'quantity', String( request.quantity ) );
		}

		fetch( fishingStoreCartDrawer.ajaxUrl, { method: 'POST', credentials: 'same-origin', body } )
			.then( function( response ) {
				return response.json();
			} )
			.then( function( json ) {
				if ( ! json || ! json.success ) {
					throw new Error( json && json.data && json.data.message ? json.data.message : 'Korpa nije ažurirana. Pokušajte ponovo.' );
				}
				if ( ! cartPageQueue.size && ! cartPageTimers.size ) {
					applyFragments( json.data.fragments || {} );
					updateCount( json.data.cart_count );
				}
			} )
			.catch( function( error ) {
				if ( ! cartPageQueue.size && ! cartPageTimers.size ) {
					showCartPageError( error.message || 'Korpa nije ažurirana. Pokušajte ponovo.' );
					const currentInput = document.querySelector( '[data-cart-item-key="' + itemKey + '"] input.qty' );
					if ( currentInput ) {
						currentInput.value = currentInput.defaultValue;
					}
				}
			} )
			.finally( function() {
				cartPageRequestRunning = false;
				updateCartPagePendingState();
				runCartPageQueue();
			} );
	};

	const queueCartPageRequest = function( operation, itemKey, quantity ) {
		const feedback = getCartPageFeedback();
		if ( ! feedback ) {
			return;
		}
		if ( feedback.error ) {
			feedback.error.textContent = '';
			feedback.error.classList.add( 'hidden' );
		}
		cartPageQueue.set( itemKey, { operation, quantity } );
		updateCartPagePendingState();
		runCartPageQueue();
	};

	const scheduleCartPageQuantity = function( input ) {
		const row = input.closest( '[data-cart-item-key]' );
		if ( ! row ) {
			return;
		}
		const itemKey = row.dataset.cartItemKey;
		const previousTimer = cartPageTimers.get( itemKey );
		if ( previousTimer ) {
			window.clearTimeout( previousTimer );
		}
		const timer = window.setTimeout( function() {
			cartPageTimers.delete( itemKey );
			queueCartPageRequest( 'update', itemKey, input.value );
			updateCartPagePendingState();
		}, 400 );
		cartPageTimers.set( itemKey, timer );
		updateCartPagePendingState();
	};

	if ( document.querySelector( '[data-cart-page]' ) ) {
		document.body.classList.add( 'cart-auto-update' );
	}

	document.addEventListener( 'click', function( event ) {
		const checkoutLink = event.target.closest( '.cart-collaterals .wc-proceed-to-checkout a' );
		if ( checkoutLink && ( cartPageRequestRunning || cartPageQueue.size || cartPageTimers.size ) ) {
			event.preventDefault();
			return;
		}

		const cartPageRemove = event.target.closest( '.woocommerce-cart-form [data-cart-item-key] .product-remove a.remove' );
		if ( cartPageRemove ) {
			event.preventDefault();
			const row = cartPageRemove.closest( '[data-cart-item-key]' );
			const itemKey = row && row.dataset.cartItemKey;
			if ( itemKey ) {
				const timer = cartPageTimers.get( itemKey );
				if ( timer ) {
					window.clearTimeout( timer );
					cartPageTimers.delete( itemKey );
				}
				queueCartPageRequest( 'remove', itemKey );
			}
			return;
		}

		const cartButton = event.target.closest( '[data-cart-button]' );
		if ( cartButton ) {
			event.preventDefault();
			openDrawer();
			return;
		}

		if ( event.target.closest( '[data-cart-close], [data-cart-overlay], [data-cart-continue]' ) ) {
			closeDrawer();
			return;
		}

		const removeButton = event.target.closest( '[data-cart-remove]' );
		if ( removeButton ) {
			const item = removeButton.closest( '[data-cart-item]' );
			if ( item ) {
				sendCartRequest( 'remove', item );
			}
			return;
		}

		const stepButton = event.target.closest( '[data-cart-quantity-step]' );
		if ( stepButton ) {
			const item = stepButton.closest( '[data-cart-item]' );
			const input = item && item.querySelector( '[data-cart-quantity]' );
			if ( input ) {
				const min = parseInt( input.min, 10 ) || 0;
				const max = parseInt( input.max, 10 ) || Infinity;
				const next = Math.min( max, Math.max( min, ( parseInt( input.value, 10 ) || min ) + parseInt( stepButton.dataset.cartQuantityStep, 10 ) ) );
				input.value = String( next );
				sendCartRequest( 'update', item, next );
			}
		}
	} );

	document.addEventListener( 'change', function( event ) {
		const cartPageQuantity = event.target.closest( '.woocommerce-cart-form [data-cart-item-key] input.qty' );
		if ( cartPageQuantity ) {
			scheduleCartPageQuantity( cartPageQuantity );
			return;
		}

		const input = event.target.closest( '[data-cart-quantity]' );
		if ( ! input ) {
			return;
		}
		const item = input.closest( '[data-cart-item]' );
		const min = parseInt( input.min, 10 ) || 0;
		const max = parseInt( input.max, 10 ) || Infinity;
		const quantity = Math.min( max, Math.max( min, parseInt( input.value, 10 ) || min ) );
		input.value = String( quantity );
		sendCartRequest( 'update', item, quantity );
	} );

	document.addEventListener( 'input', function( event ) {
		const input = event.target.closest( '.woocommerce-cart-form [data-cart-item-key] input.qty' );
		if ( input ) {
			scheduleCartPageQuantity( input );
		}
	} );

	document.addEventListener( 'keydown', function( event ) {
		const drawer = getDrawer();
		if ( ! isOpen( drawer ) ) {
			return;
		}

		if ( 'Escape' === event.key ) {
			event.preventDefault();
			closeDrawer();
			return;
		}

		if ( 'Tab' === event.key ) {
			const panel = drawer.querySelector( '[data-cart-panel]' );
			const focusable = Array.from( panel.querySelectorAll( focusableSelector ) ).filter( function( element ) {
				return ! element.closest( '[hidden]' ) && element.offsetParent !== null;
			} );
			if ( ! focusable.length ) {
				event.preventDefault();
				panel.focus();
				return;
			}
			const first = focusable[ 0 ];
			const last = focusable[ focusable.length - 1 ];
			if ( event.shiftKey && ( document.activeElement === first || document.activeElement === panel ) ) {
				event.preventDefault();
				last.focus();
			} else if ( ! event.shiftKey && document.activeElement === last ) {
				event.preventDefault();
				first.focus();
			}
		}
	} );

	document.body.addEventListener( 'fishing-store:added-to-cart', openDrawer );
	document.body.addEventListener( 'wc_fragments_refreshed', function() {
		const count = document.querySelector( '[data-cart-count]' );
		if ( count ) {
			updateCount( count.textContent );
		}
	} );

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', function() {
			if ( window.jQuery ) {
				window.jQuery( document.body ).on( 'wc_fragments_refreshed', function() {
					const count = document.querySelector( '[data-cart-count]' );
					if ( count ) {
						updateCount( count.textContent );
					}
				} );
			}
		} );
	}
}() );
