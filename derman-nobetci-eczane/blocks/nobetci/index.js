/**
 * Editor UI for the Nöbetçi Eczane Kutusu block. Plain ES5, no build step.
 * The front end is rendered in PHP (derman_ne_block_render); the editor shows a placeholder
 * so that editing a post does not load the derman.life iframe.
 */
( function ( blocks, blockEditor, components, element, i18n ) {
	var el = element.createElement;
	var __ = i18n.__;
	var districts = window.dermanNeDistricts || [];

	var options = [ { value: '', label: __( '— Select —', 'derman-nobetci-eczane' ) } ].concat(
		districts.map( function ( d ) {
			return { value: d[ 0 ], label: d[ 1 ] };
		} )
	);

	function labelFor( value ) {
		for ( var i = 0; i < districts.length; i++ ) {
			if ( districts[ i ][ 0 ] === value ) {
				return districts[ i ][ 1 ];
			}
		}
		return '';
	}

	blocks.registerBlockType( 'derman-nobetci-eczane/kutu', {
		edit: function ( props ) {
			var attrs = props.attributes;
			var value = attrs.il && attrs.ilce ? attrs.il + '/' + attrs.ilce : '';
			var blockProps = blockEditor.useBlockProps();

			function onChange( next ) {
				var parts = ( next || '' ).split( '/' );
				props.setAttributes( { il: parts[ 0 ] || '', ilce: parts[ 1 ] || '' } );
			}

			var select = el( components.SelectControl, {
				label: __( 'Province / district', 'derman-nobetci-eczane' ),
				value: value,
				options: options,
				onChange: onChange,
				__nextHasNoMarginBottom: true,
			} );

			return el(
				'div',
				blockProps,
				el( blockEditor.InspectorControls, null, el( components.PanelBody, { title: __( 'District', 'derman-nobetci-eczane' ) }, select ) ),
				el(
					components.Placeholder,
					{
						icon: 'location',
						label: __( 'Nöbetçi Eczane Kutusu', 'derman-nobetci-eczane' ),
						instructions: value
							? labelFor( value ) + ' — ' + __( "today's list from derman.life is shown on the published page.", 'derman-nobetci-eczane' )
							: __( 'Pick a province / district.', 'derman-nobetci-eczane' ),
					},
					select
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.i18n );
