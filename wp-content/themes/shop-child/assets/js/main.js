/**
 * Shop Child front-end: full screen menu, cart count after Ajax add to cart, product picture switcher.
 */
( function () {
	'use strict';

	// ----- Full screen menu -----
	var toggle = document.querySelector( '.menu-toggle' );
	var menu = document.getElementById( 'site-menu' );

	if ( toggle && menu ) {
		var closeButton = menu.querySelector( '.menu-overlay__close' );

		var setOpen = function ( open ) {
			menu.hidden = ! open;
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			document.body.classList.toggle( 'menu-open', open );
			if ( open && closeButton ) {
				closeButton.focus();
			} else {
				toggle.focus();
			}
		};

		toggle.addEventListener( 'click', function () {
			setOpen( menu.hidden );
		} );

		if ( closeButton ) {
			closeButton.addEventListener( 'click', function () {
				setOpen( false );
			} );
		}

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && ! menu.hidden ) {
				setOpen( false );
			}
		} );

		menu.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( 'a' ) ) {
				document.body.classList.remove( 'menu-open' );
			}
		} );
	}

	// ----- Cart number after "add to bag" -----
	// WooCommerce sends back HTML fragments, we only apply them if its own script did not.
	if ( window.jQuery ) {
		window.jQuery( document.body ).on( 'added_to_cart', function ( event, fragments ) {
			if ( ! fragments ) {
				return;
			}
			Object.keys( fragments ).forEach( function ( selector ) {
				if ( 'span.cart-count' !== selector ) {
					return;
				}
				document.querySelectorAll( selector ).forEach( function ( element ) {
					element.outerHTML = fragments[ selector ];
				} );
			} );
		} );
	}

	// ----- Product picture switcher -----
	document.querySelectorAll( '.detail' ).forEach( function ( detail ) {
		var stageImage = detail.querySelector( '.detail__img' );
		var thumbs = detail.querySelectorAll( '.detail__thumb' );

		if ( ! stageImage || ! thumbs.length ) {
			return;
		}

		thumbs.forEach( function ( thumb ) {
			thumb.addEventListener( 'click', function () {
				stageImage.removeAttribute( 'srcset' );
				stageImage.removeAttribute( 'sizes' );
				stageImage.src = thumb.getAttribute( 'data-full' );
				thumbs.forEach( function ( other ) {
					other.classList.toggle( 'is-active', other === thumb );
				} );
			} );
		} );
	} );
}() );
