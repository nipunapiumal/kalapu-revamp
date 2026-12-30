/* Ordering: dish form, cart drawer, cart page, checkout times. */
( function ( $ ) {
	const shop = window.kalapuShop;
	const body = $( document.body );

	const money = ( value ) => {
		const p = shop.price;
		const [ whole, part ] = Math.abs( value ).toFixed( p.decimals ).split( '.' );
		return p.format.replace( '%v', whole.replace( /\B(?=(\d{3})+$)/g, p.thousand ) + ( part ? p.decimal + part : '' ) );
	};

	/* ---------- Drawer ---------- */

	const message = ( text ) => {
		const box = document.querySelector( '#site-cart .drawer__message' );
		if ( box ) {
			box.textContent = text;
			box.hidden = ! text;
		}
	};
	const apply = ( data ) => {
		$.each( data.fragments, ( selector, html ) => $( selector ).replaceWith( html ) );
		// Keep WooCommerce's saved copy current, so the next page shows the same cart.
		const params = window.wc_cart_fragments_params;
		try {
			sessionStorage.setItem( params.fragment_name, JSON.stringify( data.fragments ) );
			sessionStorage.setItem( params.cart_hash_key, data.cart_hash );
			localStorage.setItem( params.cart_hash_key, data.cart_hash );
		} catch ( e ) {} // Storage can be blocked. WooCommerce then asks the server.
	};
	const send = async ( url, data ) => {
		const answer = await fetch( url, { method: 'POST', body: data, credentials: 'same-origin' } );
		if ( ! answer.ok ) {
			throw new Error( answer.status );
		}
		return answer.json();
	};

	body.on( 'added_to_cart', () => {
		message( '' );
		window.kalapuOpen( 'site-cart' );
	} );

	let busy = false;
	document.addEventListener( 'click', async ( e ) => {
		const button = e.target.closest( '#site-cart [data-step]' );
		if ( ! button || busy ) {
			return;
		}
		busy = true;
		const stepper = button.closest( '.stepper' );
		const step = Number( button.dataset.step );
		const data = new FormData();
		data.set( 'key', stepper.dataset.key );
		data.set( 'qty', Math.max( 0, parseFloat( stepper.querySelector( '[data-qty]' ).textContent ) + step ) );
		data.set( 'nonce', document.querySelector( '#site-cart [data-nonce]' ).dataset.nonce );
		stepper.setAttribute( 'aria-busy', 'true' );
		try {
			const result = await send( shop.update, data );
			apply( result );
			message( result.message );
			// The buttons were replaced, so put the focus back where it was.
			const same = document.querySelector( `#site-cart .stepper[data-key="${ stepper.dataset.key }"] [data-step="${ step }"]` );
			( same || document.querySelector( '#site-cart [data-close]' ) ).focus();
		} catch ( error ) {
			stepper.removeAttribute( 'aria-busy' );
			message( shop.text.error );
		}
		busy = false;
	} );

	/* ---------- Dish form ---------- */

	// Add without leaving the page, then open the drawer.
	const order = ( form ) => form.addEventListener( 'submit', async ( e ) => {
		const button = e.submitter || form.querySelector( '.single_add_to_cart_button, .bd-add' );
		// Gateways can add their own buttons to this form. Leave those alone.
		if ( ! shop.add || ! document.getElementById( 'site-cart' ) || ! button || ! button.matches( '.single_add_to_cart_button, .bd-add' ) || form.method !== 'post' ) {
			return;
		}
		e.preventDefault();
		if ( button.classList.contains( 'disabled' ) || button.classList.contains( 'loading' ) ) {
			return;
		}
		const data = new FormData( form );
		if ( button.name ) {
			data.set( button.name, button.value );
		}
		let note = form.querySelector( '.dish-error' );
		if ( ! note ) {
			note = document.createElement( 'p' );
			note.className = 'dish-error note note--bad';
			note.setAttribute( 'role', 'alert' );
			form.append( note );
		}
		note.hidden = true;
		button.classList.add( 'loading' );
		try {
			const result = await send( shop.add, data );
			if ( result.ok ) {
				apply( result );
				body.trigger( 'added_to_cart', [ result.fragments, result.cart_hash, $( button ) ] );
			} else {
				note.textContent = result.message || shop.text.error;
				note.hidden = false;
			}
		} catch ( error ) {
			note.textContent = shop.text.error;
			note.hidden = false;
		}
		button.classList.remove( 'loading' );
	} );
	document.querySelectorAll( 'form.bd-form' ).forEach( order );

	const form = document.querySelector( '.product form.cart' );
	if ( form ) {
		const total = form.querySelector( '.dish-total' );
		let base = total && total.dataset.base ? Number( total.dataset.base ) : null;

		const count = () => {
			if ( ! total || base === null ) {
				if ( total ) {
					total.hidden = true;
				}
				return;
			}
			let line = 0;
			let item = 0;
			form.querySelectorAll( '.dish-options input:checked, .dish-options option:checked' ).forEach( ( o ) => {
				const price = Number( o.dataset.price || 0 );
				if ( o.dataset.per === 'item' ) {
					item += price;
				} else {
					line += price;
				}
			} );
			const quantity = form.querySelector( 'input.qty' );
			total.querySelector( 'strong' ).textContent = money( ( base + item ) * Math.max( 1, Number( quantity ? quantity.value : 1 ) || 1 ) + line );
			total.hidden = false;
		};
		const needOne = () => form.querySelectorAll( '[data-need-one]' ).forEach( ( set ) => {
			const boxes = set.querySelectorAll( 'input' );
			boxes[ 0 ].setCustomValidity( [ ...boxes ].some( ( b ) => b.checked ) ? '' : shop.text.choose );
		} );
		form.addEventListener( 'change', () => {
			needOne();
			count();
		} );
		form.addEventListener( 'input', count );
		$( form ).on( 'found_variation', ( e, variation ) => {
			base = Number( variation.display_price );
			count();
		} ).on( 'reset_data', () => {
			base = null;
			count();
		} );
		needOne();
		count();

		order( form );
	}

	/* ---------- Quantity buttons ---------- */

	const dress = () => document.querySelectorAll( '.quantity:not(.hidden, .is-dressed)' ).forEach( ( box ) => {
		const input = box.querySelector( 'input.qty:not([type=hidden], [readonly])' );
		if ( ! input ) {
			return;
		}
		box.classList.add( 'is-dressed' );
		[ -1, 1 ].forEach( ( dir ) => {
			const b = document.createElement( 'button' );
			b.type = 'button';
			b.className = 'qty-step';
			b.textContent = dir < 0 ? '−' : '+';
			// The number field is the accessible control. These are a shortcut for touch.
			b.tabIndex = -1;
			b.setAttribute( 'aria-hidden', 'true' );
			b.addEventListener( 'click', () => {
				const before = input.value;
				if ( dir < 0 ) {
					input.stepDown();
				} else {
					input.stepUp();
				}
				if ( input.value !== before ) {
					$( input ).trigger( 'change' );
					input.dispatchEvent( new Event( 'input', { bubbles: true } ) );
				}
			} );
			if ( dir < 0 ) {
				input.before( b );
			} else {
				input.after( b );
			}
		} );
	} );
	dress();
	body.on( 'updated_wc_div', dress );

	/* ---------- Cart page: totals follow the quantity ---------- */

	let wait;
	body.on( 'change', '.woocommerce-cart-form input.qty', () => {
		clearTimeout( wait );
		wait = setTimeout( () => $( '.woocommerce-cart-form [name=update_cart]' ).prop( 'disabled', false ).trigger( 'click' ), 600 );
	} );

	/* ---------- Checkout: delivery or pickup, date, time ---------- */

	const slot = document.getElementById( 'kalapu-slot' );
	if ( slot ) {
		const date = slot.querySelector( '#kalapu_date' );
		const time = slot.querySelector( '#kalapu_time' );
		const status = slot.querySelector( '.slot__status' );
		const mode = () => ( slot.querySelector( '[name=kalapu_mode]:checked' ) || {} ).value || '';
		const fields = document.querySelectorAll( '.only-delivery' );
		fields.forEach( ( f ) => {
			f.dataset.required = f.classList.contains( 'validate-required' ) ? '1' : '';
		} );
		// The page may have loaded in pickup mode, where the server marks nothing as required.
		const always = [ 'billing_address_1_field', 'billing_city_field' ];

		const address = () => {
			const pickup = mode() === 'pickup';
			fields.forEach( ( f ) => {
				f.hidden = pickup;
				f.classList.toggle( 'validate-required', ! pickup && ( f.dataset.required === '1' || always.includes( f.id ) ) );
				if ( pickup ) {
					f.classList.remove( 'woocommerce-invalid', 'woocommerce-invalid-required-field' );
				}
			} );
			const note = slot.querySelector( '[data-pickup-note]' );
			if ( note ) {
				note.hidden = ! pickup;
			}
		};
		let turn = 0;
		const load = async () => {
			const mine = ++turn;
			const url = new URL( shop.slots, location.href );
			url.searchParams.set( 'mode', mode() );
			url.searchParams.set( 'date', date.value );
			const keep = time.value;
			time.disabled = true;
			try {
				const data = await ( await fetch( url, { credentials: 'same-origin' } ) ).json();
				if ( mine !== turn ) {
					return;
				}
				date.replaceChildren( ...data.dates.map( ( [ value, label ] ) => new Option( label, value, false, value === data.date ) ) );
				time.replaceChildren( new Option( shop.text.time, '' ), ...data.times.map( ( [ value, label ] ) => new Option( label, value, false, value === keep ) ) );
				status.textContent = data.message;
			} catch ( error ) {
				if ( mine === turn ) {
					status.textContent = shop.text.error;
				}
			}
			if ( mine === turn ) {
				time.disabled = false;
			}
		};
		slot.addEventListener( 'change', ( e ) => {
			if ( e.target.name === 'kalapu_mode' ) {
				address();
				load();
				body.trigger( 'update_checkout' );
			} else if ( e.target === date ) {
				load();
			}
		} );
		// WooCommerce re-applies address rules when the country is set. Ours come last.
		body.on( 'country_to_state_changed', () => setTimeout( address, 0 ) );
		// After a refused order the times may have changed.
		body.on( 'checkout_error', load );
		address();
	}
}( jQuery ) );
