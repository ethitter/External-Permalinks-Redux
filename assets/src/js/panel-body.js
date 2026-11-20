/* global externalPermalinksReduxConfig */

import { TextControl, SelectControl } from '@wordpress/components';
import { useDispatch, useSelect } from '@wordpress/data';
import { createElement, Fragment } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

const {
	metaKeys: { target: metaKeyTarget, type: metaKeyType },
	statusCodes,
	useNextControlStyles,
} = externalPermalinksReduxConfig;

const statusCodeOptions = statusCodes.map( ( { label, value } ) => ( {
	label,
	value: String( value ),
} ) );

/**
 * Opt in to the current control styles where WordPress otherwise logs
 * deprecation notices. Older versions pass unknown props through to the DOM,
 * so the props are omitted there.
 */
const controlProps = useNextControlStyles
	? {
			__nextHasNoMarginBottom: true,
			__next40pxDefaultSize: true,
		}
	: {};

/**
 * Render fields for editing a post's redirect.
 *
 * @return {Object} Panel contents.
 */
const PanelBody = () => {
	const { target, type } = useSelect( ( select ) => {
		const meta =
			select( 'core/editor' ).getEditedPostAttribute( 'meta' ) || {};

		return {
			target: meta[ metaKeyTarget ],
			type: meta[ metaKeyType ],
		};
	}, [] );

	const { editPost } = useDispatch( 'core/editor' );

	const setTarget = ( newTarget ) => {
		editPost( {
			meta: {
				[ metaKeyTarget ]: newTarget.trim(),
			},
		} );
	};

	const setType = ( newType ) => {
		editPost( {
			meta: {
				[ metaKeyType ]: parseInt( newType, 10 ) || 0,
			},
		} );
	};

	return createElement(
		Fragment,
		null,
		createElement( TextControl, {
			...controlProps,
			label: __( 'Destination Address:', 'external-permalinks-redux' ),
			help: __(
				'To restore the original permalink, remove the link entered above.',
				'external-permalinks-redux'
			),
			onChange: setTarget,
			type: 'url',
			value: target || '',
		} ),
		createElement(
			'div',
			// With the current styles, controls provide no spacing.
			useNextControlStyles ? { style: { marginTop: '16px' } } : null,
			createElement( SelectControl, {
				...controlProps,
				label: __( 'Redirect Type:', 'external-permalinks-redux' ),
				onChange: setType,
				options: statusCodeOptions,
				value: String( type || 0 ),
			} )
		)
	);
};

export default PanelBody;
