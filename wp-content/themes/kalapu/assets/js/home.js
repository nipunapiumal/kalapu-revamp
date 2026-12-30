/* Home page: pinned dishes with a scroll-driven film, category photo, optional video. */
( function () {
	const calm = matchMedia( '(prefers-reduced-motion: reduce)' );
	const wide = matchMedia( '(min-width: 900px) and (min-height: 560px)' );

	/**
	 * The film moves with the scroll position: forwards, backwards, or not at all.
	 * It has one equal part per dish and holds on each finished plate while its text is shown.
	 */
	function filmFor( box, dishes ) {
		const video = box.querySelector( '.showcase__film' );
		const net = navigator.connection || {};
		const roomy = matchMedia( '(min-height: 480px)' );
		const tall = matchMedia( '(max-width: 899px), (max-aspect-ratio: 5/4)' );
		const MOVE = 1;
		const HOLD = 0.75;
		const LEAD = 0.5; // Starts when the section is half a screen away.
		const total = dishes.length * ( MOVE + HOLD );
		let src = '';
		let near = false;
		let broken = false;
		let at = 0;
		let frame = 0;
		let last = 0;

		// Scroll position as film position, where 1.5 means halfway through the second part.
		const target = () => {
			const top = box.getBoundingClientRect().top;
			const span = box.offsetHeight - innerHeight * ( 1 - LEAD );
			const step = Math.min( 1, Math.max( 0, ( innerHeight * LEAD - top ) / span ) ) * total;
			const part = Math.min( dishes.length - 1, Math.floor( step / ( MOVE + HOLD ) ) );
			return part + Math.min( 1, ( step - part * ( MOVE + HOLD ) ) / MOVE );
		};
		const label = () => {
			dishes.forEach( ( dish, i ) => {
				dish.classList.toggle( 'is-on', at > i + 0.7 && at < i + 1.14 );
				dish.classList.toggle( 'is-near', i === Math.min( dishes.length - 1, Math.max( 0, Math.round( at ) - 1 ) ) );
			} );
		};
		const draw = ( time ) => {
			const to = target();
			const gap = to - at;
			at = Math.abs( gap ) < 0.002 ? to : at + gap * ( 1 - Math.exp( -Math.min( 100, time - last ) / 90 ) );
			last = time;
			label();
			let settled = at === to;
			if ( box.classList.contains( 'is-ready' ) ) {
				const want = Math.max( 0, at / dishes.length * video.duration - 0.025 ); // The last picture of a part, not the first of the next.
				if ( Math.abs( want - video.currentTime ) > 0.015 ) {
					settled = false;
					if ( ! video.seeking ) {
						video.currentTime = want;
					}
				}
			}
			frame = settled || ! self.on ? 0 : requestAnimationFrame( draw );
		};
		const load = () => {
			const file = tall.matches ? box.dataset.filmPhone : box.dataset.film;
			if ( near && self.on && file !== src ) {
				src = file;
				box.classList.remove( 'is-ready' );
				video.preload = 'auto';
				video.src = src;
				video.load();
				// Phones only fetch the pictures once the film has been started.
				const start = video.play();
				if ( start ) {
					start.then( () => video.pause() ).catch( () => {} );
				}
			}
		};
		const self = {
			on: false,
			changed: () => {},
			wanted: () => !! video && ! broken && ! calm.matches && roomy.matches && ! net.saveData && ! /2g/.test( net.effectiveType || '' ),
			mode() {
				self.on = self.wanted();
				box.classList.toggle( 'is-film', self.on );
				box.classList.toggle( 'is-tall', self.on && tall.matches );
				if ( ! self.on ) {
					dishes.forEach( ( dish ) => dish.classList.remove( 'is-near' ) );
				}
				load();
				self.follow();
			},
			follow() {
				if ( self.on && ! frame ) {
					last = performance.now();
					frame = requestAnimationFrame( draw );
				}
			},
		};
		if ( video ) {
			const fail = () => {
				broken = true;
				self.changed();
			};
			video.addEventListener( 'loadeddata', () => {
				video.pause();
				// Some servers cannot send part of a file, and then a film cannot be moved.
				if ( ! video.seekable.length || video.seekable.end( 0 ) < video.duration - 0.5 ) {
					fail();
					return;
				}
				box.classList.add( 'is-ready' );
				self.follow();
			} );
			video.addEventListener( 'error', () => src && fail() );
			// The first screen comes first. Phones wait for the first scroll as well, to spare mobile data.
			const watch = () => new IntersectionObserver( ( seen, watcher ) => {
				if ( seen.some( ( s ) => s.isIntersecting ) ) {
					watcher.disconnect();
					near = true;
					load();
				}
			}, { rootMargin: '150% 0px' } ).observe( box );
			const ready = () => {
				if ( tall.matches && scrollY < 1 ) {
					addEventListener( 'scroll', watch, { once: true, passive: true } );
				} else {
					watch();
				}
			};
			if ( 'complete' === document.readyState ) {
				ready();
			} else {
				addEventListener( 'load', ready, { once: true } );
			}
			// Tabbing to a dish's link moves the film to that dish.
			box.addEventListener( 'focusin', ( e ) => {
				const i = dishes.findIndex( ( dish ) => dish.contains( e.target ) );
				if ( self.on && i > -1 && e.target.matches( ':focus-visible' ) ) {
					const span = box.offsetHeight - innerHeight * ( 1 - LEAD );
					const step = ( i * ( MOVE + HOLD ) + MOVE + HOLD / 2 ) / total;
					scrollTo( { top: scrollY + box.getBoundingClientRect().top - innerHeight * LEAD + step * span, behavior: 'instant' } );
				}
			} );
		}
		return self;
	}

	const show = document.querySelector( '.showcase' );
	const dishes = show ? [ ...show.querySelectorAll( '.showcase__dish' ) ] : [];
	if ( dishes.length > 1 ) {
		let now = -1;
		const pick = ( n ) => {
			if ( n !== now ) {
				now = n;
				dishes.forEach( ( d, i ) => d.classList.toggle( 'is-on', i === n ) );
			}
		};
		const film = filmFor( show, dishes );
		const scroll = () => {
			if ( film.on ) {
				film.follow();
			} else if ( show.classList.contains( 'is-pinned' ) ) {
				const box = show.getBoundingClientRect();
				const part = -box.top / ( box.height - innerHeight );
				pick( Math.min( dishes.length - 1, Math.max( 0, Math.floor( part * dishes.length ) ) ) );
			}
		};
		const mode = () => {
			film.mode();
			show.classList.toggle( 'is-pinned', ! film.on && wide.matches && ! calm.matches );
			now = -1;
			scroll();
		};
		wide.addEventListener( 'change', mode );
		calm.addEventListener( 'change', mode );
		film.changed = mode;
		addEventListener( 'resize', () => film.on ? film.mode() : film.wanted() && mode() );
		addEventListener( 'scroll', scroll, { passive: true } );
		mode();
	}

	// One large photo beside the list follows the pointer or keyboard.
	const list = document.querySelector( '.cats__list' );
	if ( list && wide.matches ) {
		const view = document.createElement( 'div' );
		view.className = 'cats__view';
		view.setAttribute( 'aria-hidden', 'true' );
		const frame = view.appendChild( document.createElement( 'div' ) );
		const photos = new Map();
		const show = ( li ) => {
			if ( ! photos.has( li ) ) {
				const img = li.querySelector( 'img' ).cloneNode();
				img.loading = 'eager';
				img.sizes = '38vw';
				photos.set( li, frame.appendChild( img ) );
				img.getBoundingClientRect();
			}
			photos.forEach( ( img, key ) => img.classList.toggle( 'is-on', key === li ) );
		};
		list.after( view );
		show( list.querySelector( 'li' ) );
		[ 'pointerover', 'focusin' ].forEach( ( type ) => list.addEventListener( type, ( e ) => {
			const li = e.target.closest( 'li' );
			if ( li ) {
				show( li );
			}
		} ) );
	}

	const video = document.querySelector( '.hero video[data-src]' );
	const saving = navigator.connection && navigator.connection.saveData;
	if ( video && wide.matches && ! calm.matches && ! saving ) {
		video.src = video.dataset.src;
		video.addEventListener( 'playing', () => video.classList.add( 'is-playing' ), { once: true } );
		video.play().catch( () => {} );
	}
}() );
