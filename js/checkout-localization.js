( function() {
	const translations = new Map( [
		[ 'Contact information', 'Informacije za dostavu' ],
		[ 'Shipping address', 'Adresa za dostavu' ],
		[ 'Country / Region', 'Država / region' ],
		[ 'Street address', 'Ulica i kućni broj' ],
		[ 'Town / City', 'Grad' ],
		[ 'District', 'Okrug' ],
		[ 'District (optional)', 'Okrug (opciono)' ],
		[ 'Postcode / ZIP', 'Poštanski broj' ],
		[ 'Phone', 'Telefon' ],
		[ '(optional)', '(opciono)' ],
	] );

	const translateTextNode = function( textNode ) {
		if ( ! textNode.parentElement || textNode.parentElement.closest( 'script, style, noscript, textarea' ) ) {
			return;
		}

		const currentText = textNode.nodeValue;
		const normalizedText = currentText.trim().replace( /\u00a0/g, ' ' ).replace( /\s+/g, ' ' );
		const translatedText = translations.get( normalizedText );

		if ( translatedText ) {
			const leadingSpace = currentText.match( /^\s*/ )[ 0 ];
			const trailingSpace = currentText.match( /\s*$/ )[ 0 ];
			textNode.nodeValue = leadingSpace + translatedText + trailingSpace;
		}
	};

	const translateTree = function( root ) {
		if ( root.nodeType === Node.TEXT_NODE ) {
			translateTextNode( root );
			return;
		}

		const walker = document.createTreeWalker( root, NodeFilter.SHOW_TEXT );
		let textNode;
		while ( ( textNode = walker.nextNode() ) ) {
			translateTextNode( textNode );
		}
	};

	const removeCouponPrompt = function() {
		document.querySelectorAll( 'a' ).forEach( function( link ) {
			const linkText = link.textContent.trim().replace( /\s+/g, ' ' );
			if ( linkText !== 'Click here to enter your code' ) {
				return;
			}

			const prompt = link.closest( '.woocommerce-form-coupon-toggle' );
			if ( prompt ) {
				prompt.remove();
			}
		} );
	};

	const startLocalization = function() {
		translateTree( document.body );
		removeCouponPrompt();

		const observer = new MutationObserver( function( mutations ) {
			mutations.forEach( function( mutation ) {
				if ( mutation.type === 'characterData' ) {
					translateTextNode( mutation.target );
					return;
				}

				mutation.addedNodes.forEach( translateTree );
			} );
			removeCouponPrompt();
		} );

		observer.observe( document.body, { childList: true, characterData: true, subtree: true } );
	};

	if ( document.body ) {
		startLocalization();
	} else {
		document.addEventListener( 'DOMContentLoaded', startLocalization, { once: true } );
	}
}() );
