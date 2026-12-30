( function ( $ ) {
	$( document ).on( 'click', '.kalapu-gallery [data-pick]', function () {
		const box = $( this ).closest( '.kalapu-gallery' );
		const input = box.find( 'input' );
		const frame = wp.media( { library: { type: 'image' }, multiple: 'add' } );
		frame.on( 'open', () => input.val().split( ',' ).filter( Boolean ).forEach( ( id ) => {
			const item = wp.media.attachment( id );
			item.fetch();
			frame.state().get( 'selection' ).add( item );
		} ) );
		frame.on( 'select', () => {
			const items = frame.state().get( 'selection' ).toJSON();
			box.find( '.kalapu-gallery__items' ).empty().append( items.map( ( i ) => $( '<img>', { src: i.sizes && i.sizes.thumbnail ? i.sizes.thumbnail.url : i.url, width: 60, height: 60, alt: '' } ) ) );
			input.val( items.map( ( i ) => i.id ).join( ',' ) ).trigger( 'change' );
		} );
		frame.open();
	} );
	$( document ).on( 'click', '.kalapu-gallery [data-clear]', function () {
		const box = $( this ).closest( '.kalapu-gallery' );
		box.find( '.kalapu-gallery__items' ).empty();
		box.find( 'input' ).val( '' ).trigger( 'change' );
	} );
}( jQuery ) );
