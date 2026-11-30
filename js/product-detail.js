/* global fishingStoreCart */
( function() {
	const findOption = function( select, value ) {
		return Array.from( select.options ).find( function( option ) {
			return option.value === value;
		} );
	};

	const getForm = function( detail ) {
		return detail ? detail.querySelector( 'form.cart' ) : null;
	};

	const getSelect = function( form, attribute ) {
		return form ? form.querySelector( 'select[name="' + attribute + '"]' ) : null;
	};

	const getStatus = function( detail ) {
		return detail ? detail.querySelector( '[data-cart-status]' ) : null;
	};

	const getCartButton = function( form ) {
		return form ? form.querySelector( '.single_add_to_cart_button' ) : null;
	};

	const getProductId = function( form ) {
		if ( ! form ) {
			return 0;
		}

		const input = form.querySelector( 'input[name="product_id"]' );

		if ( input ) {
			return parseInt( input.value, 10 ) || 0;
		}

		return parseInt( form.dataset.productId, 10 ) || 0;
	};

	const getVariationId = function( form ) {
		const input = form ? form.querySelector( 'input[name="variation_id"], input.variation_id' ) : null;

		return input ? parseInt( input.value, 10 ) || 0 : 0;
	};

	const getSelectedAttributes = function( form ) {
		const attributes = {};

		if ( ! form ) {
			return attributes;
		}

		form.querySelectorAll( 'select[name^="attribute_"]' ).forEach( function( select ) {
			attributes[ select.name ] = select.value;
		} );

		return attributes;
	};

	const getQuantity = function( form ) {
		const input = form ? form.querySelector( '[name="quantity"]' ) : null;

		return input ? parseInt( input.value, 10 ) || 1 : 1;
	};

	const setStatus = function( detail, message, state ) {
		const status = getStatus( detail );

		if ( ! status ) {
			return;
		}

		status.textContent = message || '';
		status.dataset.state = state || '';
		status.setAttribute( 'aria-live', 'error' === state ? 'assertive' : 'polite' );
		status.classList.toggle( 'hidden', ! message );
	};

	const setLoading = function( button, loading ) {
		if ( ! button ) {
			return;
		}

		if ( loading ) {
			button.dataset.originalText = button.textContent;
			button.textContent = 'Dodavanje…';
			button.disabled = true;
			button.setAttribute( 'aria-busy', 'true' );
			button.classList.add( 'is-loading' );
			return;
		}

		button.classList.remove( 'is-loading' );
		button.disabled = false;
		button.removeAttribute( 'aria-busy' );

		if ( button.dataset.originalText ) {
			button.textContent = button.dataset.originalText;
			delete button.dataset.originalText;
		}
	};

	const updateCartCount = function( count ) {
		count = parseInt( count, 10 ) || 0;

		const countEl = document.querySelector( '[data-cart-count]' );

		if ( countEl ) {
			countEl.textContent = String( count );
			countEl.classList.toggle( 'hidden', 0 === count );
		}

		const button = document.querySelector( '[data-cart-button]' );

		if ( button ) {
			button.setAttribute( 'aria-label', 0 === count ? 'Korpa je prazna' : 'Korpa, broj artikala: ' + count );
		}
	};

	const applyCartFragments = function( fragments ) {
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
				current.replaceWith( replacement );
			}
		} );
	};

	const initVariationState = function( detail ) {
		if ( detail._variationStateReady ) {
			return;
		}

		detail._variationStateReady = true;

		const price = detail.querySelector( '[data-product-price]' );
		const stock = detail.querySelector( '[data-product-stock]' );
		const stockText = stock ? stock.querySelector( '[data-stock-text]' ) : null;
		const stockDot = stock ? stock.querySelector( '[data-stock-dot]' ) : null;
		const image = detail.querySelector( '.js-product-image' );

		if ( price ) {
			detail._originalPriceHtml = price.innerHTML;
		}

		if ( stockText && stockDot ) {
			detail._originalStock = {
				html: stockText.innerHTML,
				dotClass: stockDot.className,
			};
		}

		if ( image ) {
			detail._originalImage = {
				src: image.getAttribute( 'src' ),
				srcset: image.getAttribute( 'srcset' ),
				sizes: image.getAttribute( 'sizes' ),
				alt: image.getAttribute( 'alt' ),
			};
		}

		detail._originalActiveThumb = detail.querySelector( '.gallery-thumb[data-active="true"]' ) || detail.querySelector( '.gallery-thumb' ) || null;
	};

	const updateVariation = function( detail, variation ) {
		if ( ! variation ) {
			return;
		}

		const price = detail.querySelector( '[data-product-price]' );
		const stock = detail.querySelector( '[data-product-stock]' );
		const stockText = stock ? stock.querySelector( '[data-stock-text]' ) : null;
		const stockDot = stock ? stock.querySelector( '[data-stock-dot]' ) : null;
		const image = detail.querySelector( '.js-product-image' );
		const thumbs = Array.from( detail.querySelectorAll( '.gallery-thumb' ) );

		if ( price && variation.price_html ) {
			price.innerHTML = variation.price_html;
		}

		if ( stockText && stockDot ) {
			const available = variation.is_in_stock && variation.is_purchasable && variation.variation_is_visible;
			let text = 'Na stanju, spremno za slanje';

			if ( ! variation.is_in_stock ) {
				text = 'Nema na stanju';
			} else if ( ! variation.is_purchasable || ! variation.variation_is_visible ) {
				text = 'Izabrana kombinacija nije dostupna';
			}

			stockText.textContent = text;
			stockDot.classList.remove( 'bg-[#4CAF50]', 'bg-[#C0392B]' );
			stockDot.classList.add( available ? 'bg-[#4CAF50]' : 'bg-[#C0392B]' );
		}

		if ( image ) {
			const thumb = variation.image_id ? thumbs.find( function( item ) {
				return String( item.dataset.imageId ) === String( variation.image_id );
			} ) : null;
			let src = '';
			let alt = '';

			if ( thumb ) {
				src = thumb.dataset.src;
			} else if ( variation.image && variation.image.src ) {
				src = variation.image.src;
			}

			if ( thumb && thumb.querySelector( 'img' ) ) {
				alt = thumb.querySelector( 'img' ).alt;
			} else if ( variation.image && variation.image.alt ) {
				alt = variation.image.alt;
			}

			if ( src ) {
				image.removeAttribute( 'srcset' );
				image.removeAttribute( 'sizes' );
				image.src = src;

				if ( alt ) {
					image.alt = alt;
				}

				thumbs.forEach( function( item ) {
					item.dataset.active = String( item === thumb );
				} );
			}
		}
	};

	const resetVariation = function( detail ) {
		const price = detail.querySelector( '[data-product-price]' );
		const stock = detail.querySelector( '[data-product-stock]' );
		const stockText = stock ? stock.querySelector( '[data-stock-text]' ) : null;
		const stockDot = stock ? stock.querySelector( '[data-stock-dot]' ) : null;
		const image = detail.querySelector( '.js-product-image' );

		if ( price && 'string' === typeof detail._originalPriceHtml ) {
			price.innerHTML = detail._originalPriceHtml;
		}

		if ( stockText && stockDot && detail._originalStock ) {
			stockText.innerHTML = detail._originalStock.html;
			stockDot.className = detail._originalStock.dotClass;
		}

		if ( image && detail._originalImage ) {
			if ( detail._originalImage.src ) {
				image.setAttribute( 'src', detail._originalImage.src );
			} else {
				image.removeAttribute( 'src' );
			}

			if ( detail._originalImage.srcset ) {
				image.setAttribute( 'srcset', detail._originalImage.srcset );
			} else {
				image.removeAttribute( 'srcset' );
			}

			if ( detail._originalImage.sizes ) {
				image.setAttribute( 'sizes', detail._originalImage.sizes );
			} else {
				image.removeAttribute( 'sizes' );
			}

			if ( detail._originalImage.alt ) {
				image.setAttribute( 'alt', detail._originalImage.alt );
			} else {
				image.removeAttribute( 'alt' );
			}
		}

		const activeThumb = detail._originalActiveThumb || detail.querySelector( '.gallery-thumb' );

		detail.querySelectorAll( '.gallery-thumb' ).forEach( function( item ) {
			item.dataset.active = String( item === activeThumb );
		} );
	};

	const syncGroup = function( detail, group ) {
		const form = getForm( detail );
		const select = getSelect( form, group.dataset.attribute );

		if ( ! select ) {
			return;
		}

		const valueEl = group.querySelector( '[data-swatch-value]' );
		let selectedName = '';

		group.querySelectorAll( '.product-swatch' ).forEach( function( button ) {
			const option = findOption( select, button.dataset.value );
			const available = !! option && ! option.disabled;
			const active = available && button.dataset.value === select.value;

			button.disabled = ! available;
			button.setAttribute( 'aria-pressed', String( active ) );

			if ( active ) {
				selectedName = button.dataset.name || button.textContent.trim();
			}
		} );

		if ( valueEl ) {
			valueEl.textContent = selectedName || 'Izaberite';
		}
	};

	const syncDetail = function( detail ) {
		detail.querySelectorAll( '[data-swatch-group]' ).forEach( function( group ) {
			syncGroup( detail, group );
		} );
	};

	const initColors = function( detail ) {
		detail.querySelectorAll( '.product-swatch--color[data-swatch-color]' ).forEach( function( button ) {
			const color = button.dataset.swatchColor;

			if ( color && window.CSS && CSS.supports( 'color', color ) ) {
				button.style.setProperty( '--swatch-color', color );
			}
		} );
	};

	const bindForm = function( detail ) {
		const form = getForm( detail );

		if ( ! form || 'true' === form.dataset.cartBound ) {
			return;
		}

		form.dataset.cartBound = 'true';

		initVariationState( detail );

		if ( 'undefined' !== typeof fishingStoreCart && fishingStoreCart.ajaxUrl ) {
			form.addEventListener( 'submit', function( event ) {
				event.preventDefault();

				const messages = fishingStoreCart.messages || {};
				const button = getCartButton( form );
				const variationId = getVariationId( form );
				const isVariable = form.classList.contains( 'variations_form' );

				if ( isVariable && ( ! variationId || ( button && button.classList.contains( 'disabled' ) ) ) ) {
					setStatus( detail, messages.selectOptions || 'Izaberite opcije proizvoda.', 'error' );
					return;
				}

				if ( button && button.disabled ) {
					return;
				}

				const quantity = getQuantity( form );
				const attributes = getSelectedAttributes( form );
				const body = new FormData( form );
				body.delete( 'add-to-cart' );
				body.set( 'product_id', String( getProductId( form ) ) );
				body.set( 'variation_id', String( variationId ) );
				body.set( 'quantity', String( quantity ) );
				Object.keys( attributes ).forEach( function( name ) {
					body.set( name, attributes[ name ] );
				} );
				body.append( 'action', 'fishing_store_add_to_cart' );
				body.append( 'nonce', fishingStoreCart.nonce );

				setLoading( button, true );
				setStatus( detail, messages.loading || 'Dodavanje u korpu…', 'loading' );

				fetch( fishingStoreCart.ajaxUrl, {
					method: 'POST',
					credentials: 'same-origin',
					body,
				} )
					.then( function( response ) {
						return response.json();
					} )
					.then( function( json ) {
						if ( ! json || ! json.success ) {
							throw new Error( json && json.data && json.data.message ? json.data.message : ( messages.error || 'Došlo je do greške. Pokušajte ponovo.' ) );
						}

						const data = json.data || {};
						const count = parseInt( data.cart_count, 10 ) || 0;

						setStatus( detail, data.message || messages.success || 'Proizvod je dodat u korpu.', 'success' );
						applyCartFragments( data.fragments || {} );
						updateCartCount( count );

						if ( window.jQuery ) {
							window.jQuery( document.body ).trigger( 'added_to_cart', [ data.fragments || {}, data.cart_hash || '' ] );
						}

						document.body.dispatchEvent( new CustomEvent( 'fishing-store:added-to-cart', {
							detail: {
								productId: getProductId( form ),
								variationId,
								quantity,
								attributes,
								cartCount: count,
								cartHash: data.cart_hash || '',
								cartUrl: data.cart_url || '',
								fragments: data.fragments || {},
							},
						} ) );
					} )
					.catch( function( error ) {
						setStatus( detail, error && error.message ? error.message : ( messages.error || 'Došlo je do greške. Pokušajte ponovo.' ), 'error' );
					} )
					.finally( function() {
						setLoading( button, false );
					} );
			} );
		}

		if ( form.classList.contains( 'variations_form' ) ) {
			form.addEventListener( 'change', function() {
				syncDetail( detail );

				const status = getStatus( detail );

				if ( status && 'error' === status.dataset.state ) {
					setStatus( detail, '', '' );
				}
			} );

			if ( window.jQuery ) {
				const $form = window.jQuery( form );

				$form.on( 'woocommerce_update_variation_values', function() {
					syncDetail( detail );
				} );

				$form.on( 'found_variation', function( event, variation ) {
					updateVariation( detail, variation );
				} );

				$form.on( 'reset_image', function() {
					resetVariation( detail );
				} );
			}
		}
	};

	const init = function( root ) {
		root.querySelectorAll( '.js-product-detail' ).forEach( function( detail ) {
			if ( detail.querySelector( '[data-swatch-group]' ) ) {
				initColors( detail );
				syncDetail( detail );
			}

			bindForm( detail );
		} );
	};

	document.addEventListener( 'click', function( event ) {
		const thumb = event.target.closest( '.gallery-thumb' );

		if ( thumb ) {
			const detail = thumb.closest( '.js-product-detail' );
			const image = detail ? detail.querySelector( '.js-product-image' ) : null;

			if ( ! image || ! thumb.dataset.src ) {
				return;
			}

			// Remove srcset/sizes so the browser actually swaps to the chosen image.
			image.removeAttribute( 'srcset' );
			image.removeAttribute( 'sizes' );
			image.src = thumb.dataset.src;

			const thumbImage = thumb.querySelector( 'img' );

			if ( thumbImage ) {
				image.alt = thumbImage.alt;
			}

			detail.querySelectorAll( '.gallery-thumb' ).forEach( function( item ) {
				item.dataset.active = String( item === thumb );
			} );

			return;
		}

		const swatch = event.target.closest( '.product-swatch' );

		if ( swatch ) {
			event.preventDefault();

			const detail = swatch.closest( '.js-product-detail' );
			const group = swatch.closest( '[data-swatch-group]' );
			const form = getForm( detail );
			const select = group ? getSelect( form, group.dataset.attribute ) : null;

			if ( ! select || swatch.disabled ) {
				return;
			}

			select.value = swatch.dataset.value;
			select.dispatchEvent( new Event( 'change', { bubbles: true } ) );
			syncDetail( detail );

			return;
		}

		const guide = event.target.closest( '[data-size-guide]' );

		if ( guide ) {
			event.preventDefault();

			const detail = guide.closest( '.js-product-detail' );
			const attributes = detail ? detail.querySelector( '.single-product-attributes' ) : null;
			const details = attributes ? attributes.closest( 'details' ) : null;

			if ( details ) {
				details.open = true;
				details.scrollIntoView( { behavior: 'smooth', block: 'center' } );
			}
		}
	} );

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', function() {
			init( document );
		} );
	} else {
		init( document );
	}

	document.addEventListener( 'fishing-store:quick-view-loaded', function( event ) {
		init( event.detail && event.detail.container ? event.detail.container : document );
	} );
}() );
