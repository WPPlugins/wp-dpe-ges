/**
 * Retrieves the translation of text.
 *
 * @see https://developer.wordpress.org/block-editor/packages/packages-i18n/
 */
import { __ } from '@wordpress/i18n';

/**
 * React hook that is used to mark the block wrapper element.
 *
 * @see https://developer.wordpress.org/block-editor/packages/packages-block-editor/#useBlockProps
 */
import { useBlockProps } from '@wordpress/block-editor';
import { Fragment } from '@wordpress/element';

import Inspector from './inspector';
import './editor.scss';

/**
 * Aperçu servi par PHP, pour utiliser le même classement que le site.
 *
 * @param {Object} props Propriétés du bloc.
 * @return {WPElement} Élément à afficher.
 */
function ServerSidePreview( props ) {
	const mod = window.wp && window.wp.serverSideRender;
	const Component = mod && ( mod.default || mod );
	if ( ! Component ) {
		return <p className="WP-DPE-GES-message">{ __( 'Preview unavailable.', 'wpdpeges' ) }</p>;
	}
	return <Component block="cgb/wp-dpe-ges" attributes={ props.attributes } />;
}

/**
 * The edit function describes the structure of your block in the context of the
 * editor. This represents what the editor will render when the block is used.
 *
 * @param {Object} props Propriétés du bloc.
 * @return {WPElement} Element to render.
 */
export default function Edit( props ) {
	return (
		<Fragment>
			<div { ...useBlockProps() }>
				<Inspector { ...props } />
				{ !! ( props.attributes.display_dpe || props.attributes.display_ges ) ? (
					<ServerSidePreview { ...props } />
				) : (
					<p className="WP-DPE-GES-message">{ __( 'You must display at least 1 value', 'wpdpeges' ) }</p>
				) }
			</div>
		</Fragment>
	);
}
