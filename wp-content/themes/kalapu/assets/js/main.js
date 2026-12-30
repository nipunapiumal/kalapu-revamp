/* Header, drawers and reveals. */
( function () {
	const header = document.getElementById( 'site-header' );
	const stick = () => header && header.classList.toggle( 'is-stuck', window.scrollY > 24 );
	addEventListener( 'scroll', stick, { passive: true } );
	stick();

	// <dialog> brings focus handling and Escape with it.
	const open = ( id ) => {
		const box = document.getElementById( id );
		if ( box && ! box.open ) {
			document.querySelectorAll( 'dialog[open]' ).forEach( ( d ) => d.close() );
			box.showModal();
		}
		return box;
	};
	window.kalapuOpen = open;
	document.addEventListener( 'click', ( e ) => {
		const opener = e.target.closest( '[data-open]' );
		if ( opener && ! e.metaKey && ! e.ctrlKey && ! e.shiftKey && document.getElementById( opener.dataset.open ) ) {
			e.preventDefault();
			const box = open( opener.dataset.open );
			const field = opener.dataset.open === 'site-search' && box.querySelector( 'input[type=search]' );
			if ( field ) {
				field.focus();
			}
			return;
		}
		if ( e.target.closest( '[data-close]' ) || e.target.matches( 'dialog[open]' ) ) {
			const box = e.target.closest( 'dialog' );
			const r = box.getBoundingClientRect();
			const outside = e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
			if ( e.target.closest( '[data-close]' ) || outside ) {
				box.close();
			}
		}
	} );

	const calm = matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	const items = document.querySelectorAll( '.reveal, .wave' );
	if ( calm || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}
	const seen = new IntersectionObserver( ( entries ) => entries.forEach( ( entry ) => {
		if ( entry.isIntersecting ) {
			entry.target.classList.replace( 'is-waiting', 'is-seen' );
			seen.unobserve( entry.target );
		}
	} ), { rootMargin: '0px 0px -8% 0px' } );
	items.forEach( ( item ) => {
		item.classList.add( 'is-waiting' );
		seen.observe( item );
	} );
}() );
