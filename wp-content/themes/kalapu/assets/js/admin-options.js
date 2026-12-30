/* Product editor: form for the dish options JSON field. */
( function () {
	const box = document.querySelector( '.kalapu-options' );
	if ( ! box ) {
		return;
	}
	const t = window.kalapuOptions;
	const field = box.querySelector( 'textarea' );
	const list = box.querySelector( '.kalapu-options__groups' );
	let groups = [];
	try {
		groups = JSON.parse( field.value ) || [];
	} catch ( e ) {
		groups = [];
	}

	const save = () => {
		field.value = JSON.stringify( groups );
	};
	const el = ( tag, props, ...kids ) => {
		const node = Object.assign( document.createElement( tag ), props );
		node.append( ...kids );
		return node;
	};
	// A labelled control bound to one property.
	const bind = ( tag, object, key, label, props = {}, style = '' ) => {
		const node = el( tag, props );
		if ( props.type === 'checkbox' ) {
			node.checked = !! object[ key ];
		} else {
			node.value = object[ key ] ?? '';
			node.setAttribute( 'aria-label', label );
			node.placeholder = label;
		}
		node.style.cssText = 'float:none;margin:0;' + style;
		node.addEventListener( 'input', () => {
			object[ key ] = props.type === 'checkbox' ? node.checked : node.value;
			save();
		} );
		return node;
	};
	const select = ( object, key, label, options ) => {
		const node = el( 'select', {}, ...options.map( ( [ value, text ] ) => el( 'option', { value, textContent: text } ) ) );
		node.value = object[ key ];
		node.setAttribute( 'aria-label', label );
		node.style.cssText = 'float:none;margin:0;width:auto';
		node.addEventListener( 'change', () => {
			object[ key ] = node.value;
			save();
		} );
		return node;
	};
	const button = ( text, onclick, link = true ) => el( 'button', { type: 'button', className: link ? 'button-link' : 'button', textContent: text, onclick: () => {
		onclick();
		save();
		draw();
	} } );
	const up = ( array, i ) => array.splice( i - 1, 2, array[ i ], array[ i - 1 ] );

	function draw() {
		list.replaceChildren( ...groups.map( ( group, g ) => {
			const row = 'display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin:0 0 8px';
			const head = el( 'div', {}, bind( 'input', group, 'name', t.name, { type: 'text' }, 'width:min(320px,100%)' ),
				select( group, 'type', t.name, [ [ 'radio', t.radio ], [ 'select', t.select ], [ 'checkbox', t.checkbox ] ] ),
				( () => {
					const label = el( 'label', {}, bind( 'input', group, 'required', t.required, { type: 'checkbox' }, 'width:auto' ), ' ' + t.required );
					label.style.cssText = 'float:none;width:auto;margin:0';
					return label;
				} )() );
			head.style.cssText = row;
			if ( g ) {
				head.append( button( t.up, () => up( groups, g ) ) );
			}
			head.append( button( t.group, () => groups.splice( g, 1 ) ) );
			const choices = group.choices.map( ( choice, c ) => {
				const line = el( 'div', {}, bind( 'input', choice, 'label', t.choice, { type: 'text' }, 'width:min(320px,100%)' ),
					bind( 'input', choice, 'price', t.price, { type: 'number', min: 0, step: '0.01' }, 'width:110px' ),
					select( choice, 'per', t.price, [ [ 'line', t.line ], [ 'item', t.item ] ] ) );
				line.style.cssText = row + ';padding-left:16px';
				if ( c ) {
					line.append( button( t.up, () => up( group.choices, c ) ) );
				}
				line.append( button( t.remove, () => group.choices.splice( c, 1 ) ) );
				return line;
			} );
			const wrap = el( 'div', {}, head, ...choices, button( t.addChoice, () => group.choices.push( { label: '', price: '', per: 'line' } ), false ) );
			wrap.style.cssText = 'border:1px solid #c3c4c7;padding:12px;margin:0 0 12px';
			return wrap;
		} ) );
	}
	box.querySelector( '[data-add-group]' ).addEventListener( 'click', () => {
		groups.push( { name: '', type: 'radio', required: true, choices: [ { label: '', price: '', per: 'line' } ] } );
		save();
		draw();
	} );
	draw();
}() );
