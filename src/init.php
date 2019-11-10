<?php
/**
 * Blocks Initializer
 *
 * Enqueue CSS/JS of all the blocks.
 *
 * @since   1.0.0
 * @package CGB
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue Gutenberg block assets for both frontend + backend.
 *
 * @uses {wp-editor} for WP editor styles.
 * @since 1.0.0
 */
function wp_dpe_ges_cgb_block_assets() { // phpcs:ignore
	// Styles.
	wp_enqueue_style(
		'wp_dpe_ges-cgb-style-css', // Handle.
		plugins_url( 'dist/blocks.style.build.css', dirname( __FILE__ ) ), // Block style CSS.
		array( 'wp-editor' ) // Dependency to include the CSS after it.
		// filemtime( plugin_dir_path( __DIR__ ) . 'dist/blocks.style.build.css' ) // Version: File modification time.
	);
}

// Hook: Frontend assets.
add_action( 'enqueue_block_assets', 'wp_dpe_ges_cgb_block_assets' );

/**
 * Enqueue Gutenberg block assets for backend editor.
 *
 * @uses {wp-blocks} for block type registration & related functions.
 * @uses {wp-element} for WP Element abstraction — structure of blocks.
 * @uses {wp-i18n} to internationalize the block's text.
 * @uses {wp-editor} for WP editor styles.
 * @since 1.0.0
 */
function wp_dpe_ges_cgb_editor_assets() { // phpcs:ignore
	// Scripts.
	wp_enqueue_script(
		'wp_dpe_ges-cgb-block-js', // Handle.
		plugins_url( '/dist/blocks.build.js', dirname( __FILE__ ) ), // Block.build.js: We register the block here. Built with Webpack.
		array( 'wp-editor', 'wp-blocks', 'wp-element', 'wp-i18n' ), // Dependencies, defined above.
		// filemtime( plugin_dir_path( __DIR__ ) . 'dist/blocks.build.js' ), // Version: File modification time.
		true // Enqueue the script in the footer.
	);
	// Internationalization
	wp_localize_script( 'wp_dpe_ges-cgb-block-js', 'dpegesL10n', array(
		'You_must_display_at_least_1_value' => esc_html__( 'You must display at least 1 value', 'wpdpeges' ),
		'Energy_performance_diagnostic' => esc_html__( 'Energy performance diagnostic', 'wpdpeges' ),
		'Efficient_housing' => esc_html__( 'Efficient housing', 'wpdpeges' ),
		'KWhep_year' => esc_html__( 'KWhep / m².year', 'wpdpeges' ),
		'inf_50' => esc_html__( '≤ 50', 'wpdpeges' ),
		'_51_to_90' => esc_html__( '51 to 90', 'wpdpeges' ),
		'_91_to_150' => esc_html__( '91 to 150', 'wpdpeges' ),
		'_151_to_230' => esc_html__( '151 to 230', 'wpdpeges' ),
		'_231_to_330' => esc_html__( '231 to 330', 'wpdpeges' ),
		'_331_to_450' => esc_html__( '331 to 450', 'wpdpeges' ),
		'sup_450' => esc_html__( '> 450', 'wpdpeges' ),
		'High_energy_housing' => esc_html__( 'High energy housing', 'wpdpeges' ),
		'Emission_of_greenhouse_gases' => esc_html__( 'Emission of greenhouse gases', 'wpdpeges' ),
		'Low_GHG_emissions' => esc_html__( 'Low GHG emissions', 'wpdpeges' ),
		'KgeqCO2_year' => esc_html__( 'KgeqCO2 / m².year', 'wpdpeges' ),
		'inf_5' => esc_html__( '≤ 5', 'wpdpeges' ),
		'_6_to_10' => esc_html__( '6 to 10', 'wpdpeges' ),
		'_11_to_20' => esc_html__( '11 to 20', 'wpdpeges' ),
		'_21_to_35' => esc_html__( '21 to 35', 'wpdpeges' ),
		'_36_to_55' => esc_html__( '36 to 55', 'wpdpeges' ),
		'_56_to_80' => esc_html__( '56 to 80', 'wpdpeges' ),
		'sup_80' => esc_html__( '> 80', 'wpdpeges' ),
		'High_GHG_emissions' => esc_html__( 'High GHG emissions', 'wpdpeges' ),
		'DPE_GES_Values' => esc_html__( 'DPE-GES Values', 'wpdpeges' ),
		'DPE_Value' => esc_html__( 'DPE Value', 'wpdpeges' ),
		'GES_Value' => esc_html__( 'GES Value', 'wpdpeges' ),
		'Display' => esc_html__( 'Display', 'wpdpeges' ),
		'Display_DPE' => esc_html__( 'Display DPE', 'wpdpeges' ),
		'Display_GES' => esc_html__( 'Display GES', 'wpdpeges' ),
		'Display_Inline' => esc_html__( 'Display Inline', 'wpdpeges' ),
		'DPE_blank' => esc_html__( 'DPE blank', 'wpdpeges' ),
		'GES_blank' => esc_html__( 'GES blank', 'wpdpeges' ),
		'Non_usable_consumption' => esc_html__( 'Non-usable consumption', 'wpdpeges' ),
	) );	

	// Styles.
	wp_enqueue_style(
		'wp_dpe_ges-cgb-block-editor-css', // Handle.
		plugins_url( 'dist/blocks.editor.build.css', dirname( __FILE__ ) ), // Block editor CSS.
		array( 'wp-edit-blocks' ) // Dependency to include the CSS after it.
		// filemtime( plugin_dir_path( __DIR__ ) . 'dist/blocks.editor.build.css' ) // Version: File modification time.
	);	
}
// Hook: Editor assets.
add_action( 'enqueue_block_editor_assets', 'wp_dpe_ges_cgb_editor_assets' );
