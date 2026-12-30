/* Home page, three dishes: one full-screen step at a time. Each dish builds itself once. */
( function () {
	const root = document.documentElement;
	const track = document.querySelector( '.bd-track' );
	const secs = [ ...document.querySelectorAll( '.bd-sec' ) ];
	const tabs = [ ...document.querySelectorAll( '.bd-tabs a' ) ];
	const line = document.querySelector( '.bd-line' );
	const calm = matchMedia( '(prefers-reduced-motion: reduce)' );
	const low = matchMedia( '(max-height: 519px) and (min-aspect-ratio: 3/4)' );
	const small = matchMedia( '(max-width: 820px), (max-aspect-ratio: 3/4)' );
	const saver = navigator.connection && navigator.connection.saveData;
	const SLIDE = 800;
	const APART = 1100;
	let idx = 0;
	let busy = false;

	/* ---------- Tabs ---------- */

	const placeLine = () => {
		const a = tabs[ idx ].getBoundingClientRect();
		line.style.width = a.width + 'px';
		line.style.transform = `translateX(${ a.left - line.parentElement.getBoundingClientRect().left }px)`;
	};
	const setTab = ( i ) => {
		tabs.forEach( ( tab, k ) => {
			tab.classList.toggle( 'is-on', k === i );
			if ( k === i ) {
				tab.setAttribute( 'aria-current', 'true' );
			} else {
				tab.removeAttribute( 'aria-current' );
			}
		} );
		placeLine();
	};

	/* ---------- Building a dish ---------- */

	// Empty plate, then the film, then the finished plate for good.
	const load = ( i ) => {
		const sec = secs[ i ];
		const film = sec && sec.querySelector( 'video' );
		if ( ! sec || sec.dataset.loaded ) {
			return;
		}
		sec.dataset.loaded = '1';
		sec.querySelectorAll( 'img' ).forEach( ( img ) => {
			img.loading = 'eager';
		} );
		if ( film && ! calm.matches && ! saver ) {
			film.preload = 'auto';
			film.src = small.matches ? film.dataset.phone : film.dataset.wide;
		}
	};
	const build = ( i ) => {
		const sec = secs[ i ];
		if ( sec.dataset.built ) {
			return;
		}
		sec.dataset.built = '1';
		load( i );
		const media = sec.querySelector( '.bd-media' );
		const film = media.querySelector( 'video' );
		const reveal = parseFloat( sec.dataset.reveal );
		const show = () => sec.classList.add( 'is-shown' );
		const done = () => media.classList.contains( 'is-done' );
		const finish = () => {
			if ( done() ) {
				return;
			}
			media.classList.remove( 'is-playing' );
			media.classList.add( 'is-done' );
			show();
			// The next film is only fetched once this one no longer needs the connection.
			load( i + 1 );
		};
		if ( calm.matches || saver || ! film ) {
			finish();
			return;
		}
		const tick = () => {
			if ( film.currentTime >= reveal ) {
				show();
			}
			if ( ! film.ended && ! done() ) {
				requestAnimationFrame( tick );
			}
		};
		film.addEventListener( 'playing', () => {
			if ( ! done() ) {
				media.classList.add( 'is-playing' );
				tick();
			}
		}, { once: true } );
		film.addEventListener( 'ended', finish, { once: true } );
		film.addEventListener( 'error', finish, { once: true } );
		film.currentTime = 0;
		const started = film.play();
		if ( started && started.catch ) {
			started.catch( finish );
		}
		// On a slow connection nobody waits for the price and the button.
		setTimeout( show, 4000 );
		setTimeout( () => {
			if ( ! media.classList.contains( 'is-playing' ) ) {
				finish();
			}
		}, 9000 );
	};

	/* ---------- Stepping ---------- */

	const stepping = () => root.classList.contains( 'is-stepping' );
	// Dishes off screen cannot be reached with the keyboard or a screen reader.
	const quiet = () => secs.forEach( ( sec, k ) => {
		sec.inert = stepping() && k !== idx;
	} );
	const goTo = ( i ) => {
		i = Math.max( 0, Math.min( secs.length - 1, i ) );
		if ( ! stepping() ) {
			secs[ i ].scrollIntoView( { behavior: calm.matches ? 'auto' : 'smooth' } );
			return;
		}
		if ( i === idx || busy ) {
			return;
		}
		const inside = secs[ idx ].contains( document.activeElement );
		busy = true;
		idx = i;
		setTab( i );
		load( i );
		track.style.transform = `translateY(${ -i * 100 }%)`;
		quiet();
		if ( inside ) {
			secs[ i ].focus( { preventScroll: true } );
		}
		setTimeout( () => {
			busy = false;
			build( i );
		}, calm.matches ? 0 : SLIDE );
	};

	let lastStep = -1e9;
	let pending = 0;
	let timer = 0;
	const step = ( dir ) => {
		if ( ( dir < 0 && idx === 0 ) || ( dir > 0 && idx === secs.length - 1 ) ) {
			return;
		}
		const wait = lastStep + APART - performance.now();
		if ( wait > 0 ) {
			pending = dir;
			clearTimeout( timer );
			timer = setTimeout( () => {
				const next = pending;
				pending = 0;
				if ( next && free() ) {
					step( next );
				}
			}, wait );
			return;
		}
		lastStep = performance.now();
		goTo( idx + dir );
	};
	// The menu, search and cart panels scroll on their own.
	const free = () => stepping() && ! document.querySelector( 'dialog[open]' );

	// A flick, a mouse notch or a new push during the glide after a flick is one step. Holding the scroll keeps stepping.
	const sizes = [];
	let lastEvent = -1e9;
	let armed = true;
	let lastPush = -1e9;
	addEventListener( 'wheel', ( e ) => {
		if ( ! free() || e.ctrlKey ) {
			return;
		}
		e.preventDefault();
		let delta = Math.abs( e.deltaY ) >= Math.abs( e.deltaX ) ? e.deltaY : e.deltaX;
		if ( e.deltaMode === 1 ) {
			delta *= 33;
		} else if ( e.deltaMode === 2 ) {
			delta *= innerHeight;
		}
		const now = performance.now();
		const size = Math.abs( delta );
		const gap = now - lastEvent;
		lastEvent = now;
		if ( size < 1 ) {
			return;
		}
		if ( gap > 180 ) {
			sizes.length = 0;
			armed = true;
		}
		const before = sizes.slice( -4 );
		const average = before.length ? before.reduce( ( sum, x ) => sum + x, 0 ) / before.length : 0;
		sizes.push( size );
		if ( sizes.length > 8 ) {
			sizes.shift();
		}
		if ( before.length && size < before[ before.length - 1 ] * 0.97 ) {
			armed = true;
		}
		// Measured against the strongest recent push, and not within one flick, so a wobble at its peak is no second step.
		const impulse = armed && ( ! before.length || ( size > Math.max( ...before ) * 1.35 + 2 && now - lastPush > 300 ) );
		if ( impulse ) {
			armed = false;
			lastPush = now;
		}
		const held = before.length >= 2 && size >= average * 0.98 && size >= 8 && now - lastStep >= APART;
		if ( impulse || held ) {
			step( delta > 0 ? 1 : -1 );
		}
	}, { passive: false } );

	let x = 0;
	let y = 0;
	let touching = false;
	addEventListener( 'touchstart', ( e ) => {
		touching = free() && e.touches.length === 1;
		x = e.touches[ 0 ].clientX;
		y = e.touches[ 0 ].clientY;
	}, { passive: true } );
	addEventListener( 'touchmove', ( e ) => {
		if ( ! touching || e.touches.length > 1 ) {
			touching = false;
			return;
		}
		const dx = e.touches[ 0 ].clientX - x;
		const dy = e.touches[ 0 ].clientY - y;
		if ( Math.abs( dy ) > 40 && Math.abs( dy ) > Math.abs( dx ) ) {
			touching = false;
			step( dy < 0 ? 1 : -1 );
		}
	}, { passive: true } );
	addEventListener( 'touchend', () => {
		touching = false;
	} );

	addEventListener( 'keydown', ( e ) => {
		if ( ! free() || e.defaultPrevented || e.ctrlKey || e.metaKey || e.altKey ) {
			return;
		}
		// Keys keep their usual job in fields, and Space still presses buttons.
		if ( e.target.closest( 'input, select, textarea' ) || ( e.key === ' ' && e.target.closest( 'button, a' ) ) ) {
			return;
		}
		const dir = { ArrowDown: 1, PageDown: 1, ' ': e.shiftKey ? -1 : 1, ArrowUp: -1, PageUp: -1 }[ e.key ];
		if ( dir ) {
			e.preventDefault();
			step( dir );
		}
	} );

	document.addEventListener( 'click', ( e ) => {
		const jump = e.target.closest( '[data-go], [data-next]' );
		if ( ! jump ) {
			return;
		}
		e.preventDefault();
		if ( 'next' in jump.dataset ) {
			step( 1 );
		} else {
			lastStep = performance.now();
			goTo( Number( jump.dataset.go ) );
		}
	} );

	/* ---------- Order controls ---------- */

	document.querySelectorAll( '.bd-step' ).forEach( ( box ) => {
		const input = box.querySelector( 'input' );
		const clamp = ( value ) => {
			input.value = Math.max( Number( input.min ), Math.min( Number( input.max ), Math.round( value ) || 1 ) );
		};
		box.addEventListener( 'click', ( e ) => {
			const button = e.target.closest( '[data-q]' );
			if ( button ) {
				clamp( Number( input.value ) + Number( button.dataset.q ) );
			}
		} );
		input.addEventListener( 'change', () => clamp( Number( input.value ) ) );
	} );
	document.querySelectorAll( '.bd-opts' ).forEach( ( set ) => {
		const price = set.closest( '.bd-copy' ).querySelector( '.bd-price' );
		const update = () => {
			const picked = set.querySelector( 'input:checked' );
			if ( price && picked ) {
				price.innerHTML = picked.dataset.price; // Written by WooCommerce, escaped in the attribute.
			}
		};
		set.addEventListener( 'change', update );
		update(); // Browsers keep the last choice after a reload.
	} );

	/* ---------- Start ---------- */

	const seen = 'IntersectionObserver' in window ? new IntersectionObserver( ( list ) => list.forEach( ( entry ) => {
		if ( entry.isIntersecting && ! stepping() ) {
			idx = secs.indexOf( entry.target );
			setTab( idx );
			build( idx );
		}
	} ), { threshold: 0.5 } ) : null;
	const arrange = () => {
		const on = ! low.matches;
		root.classList.toggle( 'is-stepping', on );
		track.style.transition = 'none';
		track.style.transform = on ? `translateY(${ -idx * 100 }%)` : '';
		track.getBoundingClientRect();
		track.style.transition = '';
		quiet();
		if ( seen ) {
			secs.forEach( ( sec ) => on ? seen.unobserve( sec ) : seen.observe( sec ) );
		}
		placeLine();
		if ( on ) {
			build( idx );
		}
	};
	low.addEventListener( 'change', arrange );
	addEventListener( 'resize', placeLine );
	if ( document.fonts ) {
		document.fonts.ready.then( placeLine );
	}

	// A link such as /#dish-3 opens that dish.
	idx = Math.max( 0, secs.findIndex( ( sec ) => '#' + sec.id === location.hash ) );
	setTab( idx );
	load( idx );
	const first = secs[ idx ].querySelector( 'video' );
	let begun = false;
	const begin = () => {
		if ( ! begun ) {
			begun = true;
			arrange();
		}
	};
	root.classList.toggle( 'is-stepping', ! low.matches );
	track.style.transform = low.matches ? '' : `translateY(${ -idx * 100 }%)`;
	quiet();
	if ( calm.matches || saver || low.matches || ! first || first.readyState >= 3 ) {
		begin();
	} else {
		first.addEventListener( 'canplaythrough', begin, { once: true } );
		first.addEventListener( 'error', begin, { once: true } );
		setTimeout( begin, 4000 );
	}

	window.__menu = { goTo, step, build, get idx() {
		return idx;
	} };
}() );
