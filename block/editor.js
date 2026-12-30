( function ( blocks, blockEditor, components, element, i18n, ServerSideRender ) {
	const el = element.createElement;
	const __ = i18n.__;
	const domain = 'discosave-stacked-discount-calculator';
	const name = 'discosave/stacked-discount-calculator';

	blocks.registerBlockType( name, {
		edit( { attributes, setAttributes } ) {
			const text = ( key, label, help ) =>
				el( components.TextControl, {
					key,
					label,
					help,
					value: attributes[ key ] === undefined ? '' : attributes[ key ],
					onChange: ( value ) => setAttributes( { [ key ]: value } ),
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true,
				} );
			const number = ( key, label, max ) =>
				el( components.TextControl, {
					key,
					label,
					type: 'number',
					min: 0,
					max,
					value: attributes[ key ],
					onChange: ( value ) =>
						setAttributes( { [ key ]: Math.min( max, Math.max( 0, parseFloat( value ) || 0 ) ) } ),
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true,
				} );
			return el(
				element.Fragment,
				null,
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: __( 'Calculator', domain ) },
						text( 'title', __( 'Heading', domain ), __( 'Leave this empty to use the usual one.', domain ) ),
						text( 'currency', __( 'Currency sign', domain ), __( 'Leave this empty to use your site\'s own.', domain ) ),
						number( 'price', __( 'Full price to start with', domain ), 9999999 ),
						number( 'first', __( 'First discount to start with (%)', domain ), 100 ),
						number( 'second', __( 'Extra discount to start with (%)', domain ), 100 ),
						el( components.ToggleControl, {
							label: __( 'Ask about delivery', domain ),
							checked: attributes.showDelivery,
							onChange: ( value ) => setAttributes( { showDelivery: value } ),
							__nextHasNoMarginBottom: true,
						} )
					)
				),
				el(
					'div',
					blockEditor.useBlockProps(),
					el( components.Disabled, null, el( ServerSideRender, { block: name, attributes } ) )
				)
			);
		},
		save: () => null,
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.i18n, window.wp.serverSideRender );
