/* Home page: pinned dishes, category photo, optional video. */
( function () {
	const calm = matchMedia( '(prefers-reduced-motion: reduce)' );
	const wide = matchMedia( '(min-width: 900px) and (min-height: 560px)' );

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
		const scroll = () => {
			if ( show.classList.contains( 'is-pinned' ) ) {
				const box = show.getBoundingClientRect();
				const part = -box.top / ( box.height - innerHeight );
				pick( Math.min( dishes.length - 1, Math.max( 0, Math.floor( part * dishes.length ) ) ) );
			}
		};
		const mode = () => {
			show.classList.toggle( 'is-pinned', wide.matches && ! calm.matches );
			scroll();
		};
		wide.addEventListener( 'change', mode );
		calm.addEventListener( 'change', mode );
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
