/* Text tools for the editor, for people who are used to Word. Loaded in the editor only, never for visitors.
   Toolbar: Underline, "Aa" (font, size, colour and highlight of the selected words) and Justify.
   Panel on the right: font, size, style and underline of the whole paragraph are visible from the start. */
( function ( wp ) {
	const el = wp.element.createElement;
	const { __ } = wp.i18n;
	const { BlockControls, useSettings } = wp.blockEditor;
	const { ToolbarButton, Dropdown, SelectControl, ColorPalette, BaseControl, Button } = wp.components;
	const { registerFormatType, applyFormat, removeFormat, getActiveFormat } = wp.richText;
	const { addFilter } = wp.hooks;
	const icon = ( d ) => el( wp.primitives.SVG, { viewBox: '0 0 24 24', xmlns: 'http://www.w3.org/2000/svg' }, el( wp.primitives.Path, { d } ) );
	const icons = {
		underline: icon( 'M7 18v1h10v-1H7zm5-2c1.5 0 2.6-.4 3.4-1.2.8-.8 1.1-2 1.1-3.5V5H15v5.8c0 1.2-.2 2.1-.6 2.8-.4.7-1.2 1-2.4 1s-2-.3-2.4-1c-.4-.7-.6-1.6-.6-2.8V5H7.5v6.2c0 1.5.4 2.7 1.1 3.5.8.9 1.9 1.3 3.4 1.3z' ),
		text: icon( 'M8.2 5 3.5 18h1.9l1.2-3.5h5l1.2 3.5h1.9L10 5H8.2zm-1 7.9 1.9-5.6 1.9 5.6H7.2zM18.3 9c-1.300 0-2.300.5-2.900 1.500l1.200.8c.4-.6.9-.9 1.600-.9.9 0 1.400.5 1.400 1.300v.4h-1.700c-1.900 0-2.900.8-2.900 2.200 0 1.300 1 2.100 2.400 2.100 1 0 1.800-.4 2.300-1.100v1h1.500v-4.500C21.200 10 20.100 9 18.300 9zm1.300 4.900c0 .9-.8 1.600-1.900 1.600-.7 0-1.200-.3-1.200-.9s.4-1 1.500-1h1.600v.3z' ),
		justify: icon( 'M4 5h16v1.500H4zM4 9.200h16v1.500H4zM4 13.300h16v1.500H4zM4 17.500h16V19H4z' ),
	};
	const SIZES = [ 12, 14, 16, 18, 20, 22, 24, 28, 32, 36, 42, 48, 60, 72 ];
	// Without a selection the tools work on the whole text of the block.
	const range = ( value ) => {
		const none = value.start === undefined || value.start === value.end;
		return none ? [ 0, value.text.length ] : [ value.start, value.end ];
	};
	const active = ( value, type ) => {
		const [ start ] = range( value );
		return getActiveFormat( value, type ) || ( value.formats[ start ] || [] ).find( ( f ) => f.type === type );
	};
	const attrs = ( format ) => Object.assign( {}, format && format.unregisteredAttributes, format && format.attributes );
	const put = ( value, type, attributes ) => {
		const [ start, end ] = range( value );
		return attributes ? applyFormat( value, { type, attributes }, start, end ) : removeFormat( value, type, start, end );
	};

	function TextTools( { value, onChange } ) {
		const [ families, palette ] = useSettings( 'typography.fontFamilies', 'color.palette' );
		const list = ( Array.isArray( families ) ? families : Object.values( families || {} ).flat() ).filter( ( f, i, all ) => f && all.findIndex( ( g ) => g.fontFamily === f.fontFamily ) === i );
		const colors = palette || [];

		const font = ( ( attrs( active( value, 'koshas/font' ) ).class || '' ).match( /has-([\w-]+)-font-family/ ) || [] )[ 1 ] || '';
		const size = ( ( attrs( active( value, 'koshas/size' ) ).style || '' ).match( /(\d+)px/ ) || [] )[ 1 ] || '';
		const mark = attrs( active( value, 'core/text-color' ) );
		const slug = ( ( mark.class || '' ).match( /has-(?!inline-color)([\w-]+)-color/ ) || [] )[ 1 ];
		const style = ( name ) => ( ( ';' + ( mark.style || '' ) ).match( new RegExp( ';\\s*' + name + '\\s*:\\s*([^;]+)' ) ) || [] )[ 1 ];
		const color = slug ? ( colors.find( ( c ) => c.slug === slug ) || {} ).color : style( 'color' );
		const back = /^rgba\(0, ?0, ?0, ?0\)$/.test( style( 'background-color' ) || '' ) ? undefined : style( 'background-color' );

		// Same way of saving as WordPress's own "Highlight", so both can change it.
		const paint = ( text, background ) => {
			if ( ! text && ! background ) {
				return onChange( put( value, 'core/text-color' ) );
			}
			const known = text && colors.find( ( c ) => c.color.toLowerCase() === text.toLowerCase() );
			const styles = [ 'background-color:' + ( background || 'rgba(0, 0, 0, 0)' ) ];
			if ( text && ! known ) {
				styles.push( 'color:' + text );
			}
			const next = { style: styles.join( ';' ) };
			if ( known ) {
				next.class = 'has-' + known.slug + '-color';
			}
			onChange( put( value, 'core/text-color', next ) );
		};
		const clear = () => onChange( [ 'koshas/font', 'koshas/size', 'core/text-color', 'core/bold', 'core/italic', 'core/underline', 'core/strikethrough' ].reduce( ( v, type ) => put( v, type ), value ) );
		const underlined = !! active( value, 'core/underline' );
		const [ start, end ] = range( value );

		return el( BlockControls, { group: 'inline' },
			el( ToolbarButton, {
				icon: icons.underline,
				title: __( 'Underline', 'koshas' ),
				isActive: underlined,
				onClick: () => onChange( put( value, 'core/underline', underlined ? null : { style: 'text-decoration: underline;' } ) ),
			} ),
			el( Dropdown, {
				popoverProps: { placement: 'bottom-start' },
				renderToggle: ( { isOpen, onToggle } ) => el( ToolbarButton, {
					icon: icons.text,
					title: __( 'Font, size and colour', 'koshas' ),
					isActive: !! ( font || size || color || back ),
					'aria-expanded': isOpen,
					onClick: onToggle,
				} ),
				renderContent: () => el( 'div', { className: 'koshas-text-tools', style: { width: 260, padding: 8 } },
					el( 'p', { style: { margin: '0 0 12px', color: '#555' } }, value.start === value.end ? __( 'Changes this whole text. To change a few words, select them first.', 'koshas' ) : __( 'Changes the selected words.', 'koshas' ) ),
					el( SelectControl, {
						label: __( 'Font', 'koshas' ),
						value: font,
						options: [ { label: __( 'As designed', 'koshas' ), value: '' } ].concat( list.map( ( f ) => ( { label: f.name || f.slug, value: f.slug } ) ) ),
						onChange: ( v ) => onChange( put( value, 'koshas/font', v ? { class: 'has-' + v + '-font-family' } : null ) ),
						__next40pxDefaultSize: true,
						__nextHasNoMarginBottom: true,
					} ),
					el( 'div', { style: { height: 12 } } ),
					el( SelectControl, {
						label: __( 'Size', 'koshas' ),
						value: size,
						options: [ { label: __( 'As designed', 'koshas' ), value: '' } ].concat( SIZES.map( ( n ) => ( { label: String( n ), value: String( n ) } ) ) ),
						// Large sizes shrink on a phone, so that no word runs off the screen.
						onChange: ( v ) => onChange( put( value, 'koshas/size', v ? { style: 'font-size:' + ( v > 32 ? 'min(' + v + 'px, 11vw)' : v + 'px' ) } : null ) ),
						__next40pxDefaultSize: true,
						__nextHasNoMarginBottom: true,
					} ),
					el( 'div', { style: { height: 12 } } ),
					el( BaseControl, { __nextHasNoMarginBottom: true, id: 'koshas-text-color', label: __( 'Text colour', 'koshas' ) },
						el( ColorPalette, { colors, value: color, onChange: ( v ) => paint( v, back ), 'aria-label': __( 'Text colour', 'koshas' ) } ) ),
					el( 'div', { style: { height: 12 } } ),
					el( BaseControl, { __nextHasNoMarginBottom: true, id: 'koshas-back-color', label: __( 'Highlight colour', 'koshas' ) },
						el( ColorPalette, { colors, value: back, onChange: ( v ) => paint( color, v ), 'aria-label': __( 'Highlight colour', 'koshas' ) } ) ),
					el( Button, { variant: 'secondary', onClick: clear, disabled: start === end, style: { marginTop: 12 }, __next40pxDefaultSize: true }, __( 'Remove all formatting', 'koshas' ) )
				),
			} )
		);
	}

	registerFormatType( 'koshas/font', { title: __( 'Font', 'koshas' ), tagName: 'span', className: 'koshas-font', attributes: { class: 'class' }, edit: TextTools } );
	registerFormatType( 'koshas/size', { title: __( 'Size', 'koshas' ), tagName: 'span', className: 'koshas-size', attributes: { style: 'style' }, edit: () => null } );

	// Font, size, style and underline of a whole block: visible in the panel on the right, not behind the three dots.
	addFilter( 'blocks.registerBlockType', 'koshas/text-panel', ( settings, name ) => {
		const type = settings.supports && settings.supports.typography;
		if ( ! type || ! [ 'core/paragraph', 'core/heading', 'core/list', 'core/list-item', 'core/quote', 'core/pullquote', 'core/button' ].includes( name ) ) {
			return settings;
		}
		const show = Object.assign( {}, type.defaultControls || type.__experimentalDefaultControls, { fontFamily: true, fontSize: true, fontAppearance: true, textDecoration: true } );
		return Object.assign( {}, settings, { supports: Object.assign( {}, settings.supports, { typography: Object.assign( {}, type, { defaultControls: show, __experimentalDefaultControls: show } ) } ) } );
	} );

	// Justify, next to the other alignments of a paragraph.
	const CLASS = 'has-text-align-justify';
	addFilter( 'editor.BlockEdit', 'koshas/justify', wp.compose.createHigherOrderComponent( ( BlockEdit ) => ( props ) => {
		if ( props.name !== 'core/paragraph' || ! props.isSelected ) {
			return el( BlockEdit, props );
		}
		const names = ( props.attributes.className || '' ).split( /\s+/ ).filter( Boolean );
		const on = names.includes( CLASS );
		const toggle = () => {
			const next = { className: ( on ? names.filter( ( n ) => n !== CLASS ) : names.concat( CLASS ) ).join( ' ' ) || undefined };
			const s = props.attributes.style;
			if ( ! on && props.attributes.align ) {
				next.align = undefined;
			}
			if ( ! on && s && s.typography && s.typography.textAlign ) {
				next.style = Object.assign( {}, s, { typography: Object.assign( {}, s.typography, { textAlign: undefined } ) } );
			}
			props.setAttributes( next );
		};
		return el( wp.element.Fragment, null,
			el( BlockEdit, props ),
			el( BlockControls, { group: 'block' }, el( ToolbarButton, { icon: icons.justify, title: __( 'Justify', 'koshas' ), isActive: on, onClick: toggle } ) )
		);
	}, 'withKoshasJustify' ) );
} )( window.wp );
