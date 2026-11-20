/* global externalPermalinksReduxConfig */

/**
 * Compatibility notes. This script must run on every WordPress release since
 * 5.3, so:
 *
 * - Elements are built with `createElement()` rather than JSX. Current build
 *   tooling compiles JSX against the `react-jsx-runtime` script, which is not
 *   registered before WordPress 6.6, and WordPress silently skips a script
 *   whose dependencies are missing.
 * - Only import `@wordpress/*` packages whose script handles exist in
 *   WordPress 5.3. A PHPUnit test enforces the resulting dependency list.
 * - `PluginDocumentSettingPanel` is looked up at render time because it has
 *   moved between packages.
 */

import { useSelect } from '@wordpress/data';
import { createElement } from '@wordpress/element';
import { registerPlugin } from '@wordpress/plugins';

import icon from './icon';
import PanelBody from './panel-body';

const postTypes = externalPermalinksReduxConfig.postTypes || {};
const slug = 'external-permalinks-redux';

/**
 * Find the panel component provided by this version of WordPress.
 *
 * It was introduced in `wp.editPost` in WordPress 5.3 and moved to `wp.editor`
 * in 6.6, where it also renders in the site editor. The original is deprecated.
 * Neither package is declared as a script dependency, as the editor that hosts
 * the panel has always loaded before this renders.
 *
 * @return {import("react").ComponentType|null} Panel component, if available.
 */
const getPanelComponent = () => {
	const { editor, editPost } = window.wp || {};

	if ( editor && editor.PluginDocumentSettingPanel ) {
		return editor.PluginDocumentSettingPanel;
	}

	if ( editPost && editPost.PluginDocumentSettingPanel ) {
		return editPost.PluginDocumentSettingPanel;
	}

	return null;
};

/**
 * Render sidebar panel for supported post types.
 *
 * @return {Object|null} Sidebar panel.
 */
const Panel = () => {
	const { postType, hasMeta } = useSelect( ( select ) => {
		const { getCurrentPostType, getEditedPostAttribute } =
			select( 'core/editor' );

		return {
			postType: getCurrentPostType(),
			// Absent when the post type does not support custom fields.
			hasMeta: !! getEditedPostAttribute( 'meta' ),
		};
	}, [] );

	if (
		! postType ||
		! hasMeta ||
		! Object.prototype.hasOwnProperty.call( postTypes, postType )
	) {
		return null;
	}

	const PluginDocumentSettingPanel = getPanelComponent();

	if ( ! PluginDocumentSettingPanel ) {
		return null;
	}

	return createElement(
		PluginDocumentSettingPanel,
		{
			name: slug,
			title: postTypes[ postType ],
			className: slug,
		},
		createElement( PanelBody )
	);
};

registerPlugin( slug, {
	icon,
	render: Panel,
} );
