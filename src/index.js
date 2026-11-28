/**
 * Registers a new block provided by the metadata in block.json.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-registration/
 */
import { registerBlockType } from '@wordpress/blocks';

/**
 * Lets webpack process CSS, SASS or SCSS files referenced in JavaScript files.
 * All files containing `style` keyword are bundled together. The code used
 * gets applied both to the front of your site and to the editor.
 *
 * @see https://www.npmjs.com/package/@wordpress/scripts#using-css
 */
import './style.scss';

/**
 * Internal dependencies
 */
import Edit from './edit';
import save from './save';

const legacyAttributes = {
	not_subject: {
		type: 'boolean',
		default: false,
	},
	new_dpe: {
		type: 'boolean',
		default: false,
	},
	dpe_value: {
		type: 'text',
	},
	ges_value: {
		type: 'text',
	},
	display_dpe: {
		type: 'boolean',
		default: true,
	},
	display_ges: {
		type: 'boolean',
		default: true,
	},
	display_inline: {
		type: 'boolean',
		default: true,
	},
};

/**
 * Every block starts by registering a block type definition.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-registration/
 */
registerBlockType( 'cgb/wp-dpe-ges', {
	edit: Edit,
	save: () => null,
	deprecated: [
		{
			attributes: legacyAttributes,
			save,
		},
	],
} );
