( function () {
	const start = ( box ) => {
		const field = ( name ) => {
			const input = box.querySelector( '[data-field="' + name + '"]' );
			return input ? Math.min( Number( input.max ), Math.max( 0, parseFloat( input.value ) || 0 ) ) : 0;
		};
		const say = ( name, words ) => {
			box.querySelector( '[data-out="' + name + '"]' ).textContent = words;
		};
		const money = ( n ) =>
			box.dataset.currency + n.toFixed( 2 ).replace( /\B(?=(\d{3})+(?!\d))/g, ',' );
		const tidy = ( n ) => String( Math.round( n * 10 ) / 10 );

		box.addEventListener( 'input', () => {
			const [ price, first, second ] = [ 'price', 'first', 'second' ].map( field );
			// The second discount comes off what's left after the first.
			const share = ( 1 - first / 100 ) * ( 1 - second / 100 );
			const left = Math.round( price * share * 100 + 1e-7 ) / 100;
			say( 'pay', money( left + field( 'delivery' ) ) );
			say( 'saved', money( price - left ) );
			say(
				'real',
				( first > 0 && second > 0
					? box.dataset.real.replace( '%1$s', tidy( ( 1 - share ) * 100 ) ).replace( '%2$s', tidy( first + second ) )
					: box.dataset.one.replace( '%s', tidy( ( 1 - share ) * 100 ) )
				).replace( /%%/g, '%' )
			);
		} );
	};
	const all = () => document.querySelectorAll( '[data-discosave-sdc]' ).forEach( start );
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', all );
	} else {
		all();
	}
} )();
