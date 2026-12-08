( function ( wp ) {
	const { registerBlockType } = wp.blocks;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	const { PanelBody, TextControl, SelectControl } = wp.components;
	const { createElement: el, Fragment } = wp.element;
	const { __, sprintf } = wp.i18n;

	registerBlockType( 'elementary/dynamic-image', {
		apiVersion: 3,
		title: __( 'Elementary Dynamic Image', 'elementary-dynamic-image' ),
		category: 'elementary',
		icon: 'format-image',

		edit: function ( props ) {
			const attributes = props.attributes;
			const setAttributes = props.setAttributes;

			const blockProps = useBlockProps( {
				className: 'eldi-editor-placeholder',
			} );

			const ratioLabels = {
				'auto': __( 'Original', 'elementary-dynamic-image' ),
				'1-1': '1:1',
				'4-5': '4:5',
				'3-4': '3:4',
				'4-3': '4:3',
				'16-9': '16:9',
			};

			const ratioText = ratioLabels[ attributes.aspectRatio ] || __( 'Original', 'elementary-dynamic-image' );
			const summaryParts = [ ratioText ];

			if ( attributes.aspectRatio !== 'auto' ) {
				summaryParts.push(
					attributes.objectFit === 'contain'
						? __( 'Contain', 'elementary-dynamic-image' )
						: __( 'Cover', 'elementary-dynamic-image' )
				);
			}
			summaryParts.push( ( attributes.imageSize || 'full' ).toUpperCase() );

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{
							title: __( 'Image Settings', 'elementary-dynamic-image' ),
							initialOpen: true,
						},
						el( TextControl, {
							label: __( 'Custom Field Key (Meta Key)', 'elementary-dynamic-image' ),
							help: __( 'Enter the post meta key storing the image ID or URL (e.g. gallery_img_1).', 'elementary-dynamic-image' ),
							value: attributes.metaKey,
							placeholder: 'gallery_img_1',
							onChange: function ( value ) {
								setAttributes( { metaKey: value } );
							},
							__nextHasNoMarginBottom: true,
							__next40pxDefaultSize: true,
						} ),
						el( SelectControl, {
							label: __( 'Aspect Ratio', 'elementary-dynamic-image' ),
							value: attributes.aspectRatio,
							options: [
								{ label: __( 'Original (Auto)', 'elementary-dynamic-image' ), value: 'auto' },
								{ label: __( '1:1 Square', 'elementary-dynamic-image' ), value: '1-1' },
								{ label: __( '4:5 Catalog Portrait', 'elementary-dynamic-image' ), value: '4-5' },
								{ label: __( '3:4 Portrait', 'elementary-dynamic-image' ), value: '3-4' },
								{ label: __( '4:3 Standard', 'elementary-dynamic-image' ), value: '4-3' },
								{ label: __( '16:9 Wide', 'elementary-dynamic-image' ), value: '16-9' },
							],
							onChange: function ( value ) {
								setAttributes( { aspectRatio: value } );
							},
							__nextHasNoMarginBottom: true,
							__next40pxDefaultSize: true,
						} ),
						attributes.aspectRatio !== 'auto' &&
							el( SelectControl, {
								label: __( 'Image Fit', 'elementary-dynamic-image' ),
								value: attributes.objectFit,
								options: [
									{ label: __( 'Cover (Fill Frame)', 'elementary-dynamic-image' ), value: 'cover' },
									{ label: __( 'Contain (Show Whole Image)', 'elementary-dynamic-image' ), value: 'contain' },
								],
								onChange: function ( value ) {
									setAttributes( { objectFit: value } );
								},
								__nextHasNoMarginBottom: true,
								__next40pxDefaultSize: true,
							} ),
						el( SelectControl, {
							label: __( 'Resolution', 'elementary-dynamic-image' ),
							value: attributes.imageSize,
							options: [
								{ label: __( 'Full (Original Resolution)', 'elementary-dynamic-image' ), value: 'full' },
								{ label: __( 'Large', 'elementary-dynamic-image' ), value: 'large' },
								{ label: __( 'Medium Large', 'elementary-dynamic-image' ), value: 'medium_large' },
								{ label: __( 'Medium', 'elementary-dynamic-image' ), value: 'medium' },
							],
							onChange: function ( value ) {
								setAttributes( { imageSize: value } );
							},
							__nextHasNoMarginBottom: true,
							__next40pxDefaultSize: true,
						} ),
						el( SelectControl, {
							label: __( 'Loading Priority', 'elementary-dynamic-image' ),
							value: attributes.loadingMode,
							options: [
								{ label: __( 'Lazy (Recommended for Galleries)', 'elementary-dynamic-image' ), value: 'lazy' },
								{ label: __( 'Eager (Above the Fold / Hero)', 'elementary-dynamic-image' ), value: 'eager' },
							],
							onChange: function ( value ) {
								setAttributes( { loadingMode: value } );
							},
							__nextHasNoMarginBottom: true,
							__next40pxDefaultSize: true,
						} )
					)
				),
				el(
					'div',
					blockProps,
					el(
						'span',
						{ className: 'eldi-editor-label' },
						attributes.metaKey
							? sprintf(
									/* translators: %s: Custom field (post meta) key name. */
									__( 'Target: %s', 'elementary-dynamic-image' ),
									attributes.metaKey
							  )
							: __( 'Dynamic Image — Set Meta Key in Sidebar', 'elementary-dynamic-image' )
					),
					attributes.metaKey &&
						el(
							'span',
							{ className: 'eldi-editor-meta' },
							summaryParts.join( ' · ' )
						)
				)
			);
		},

		save: function () {
			return null;
		},
	} );
} )( window.wp );