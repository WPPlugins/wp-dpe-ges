<?php
/**
 * Shortcodes [dpe], [ges] et [dpeges].
 */

require_once dirname( __DIR__ ) . '/includes/render.php';

/**
 * La feuille de style n'est enregistrée qu'au besoin : shortcode rendu, ou bloc présent.
 */
function wpdpeges_add_shortcode() {
	wp_register_style( 'wpdpeges-css', plugin_dir_url( WPDPEGES_PLUGIN_FILE ) . 'build/style-index.css', array(), '1.9.3' );
	add_shortcode( 'dpe', 'wpdpeges_html_dpe' );
	add_shortcode( 'ges', 'wpdpeges_html_ges' );
	add_shortcode( 'dpeges', 'wpdpeges_html_dpeges' );
}
add_action( 'init', 'wpdpeges_add_shortcode' );

/**
 * Charge la feuille déjà enregistrée par le bloc si elle existe, sinon celle du shortcode.
 */
function wpdpeges_enqueue_style() {
	if ( wp_style_is( 'cgb-wp-dpe-ges-style', 'registered' ) ) {
		wp_enqueue_style( 'cgb-wp-dpe-ges-style' );
		return;
	}
	wp_enqueue_style( 'wpdpeges-css' );
}

/**
 * Ancien barème DPE seul.
 *
 * @param array $atts Attributs du shortcode.
 * @return string
 */
function wpdpeges_html_dpe( $atts ) {
	$dpe = shortcode_atts(
		array(
			'value'       => '',
			'inline'      => 'false',
			'meta_key'    => '',
			'not_subject' => 'false',
		),
		$atts,
		'dpe'
	);

	wpdpeges_enqueue_style();

	return wpdpeges_render_legacy(
		array(
			'dpe'          => wpdpeges_read_value( $dpe['value'], $dpe['meta_key'] ),
			'ges'          => '',
			'inline'       => 'true' === $dpe['inline'],
			'not_subject'  => wpdpeges_resolve_not_subject( $dpe['not_subject'] ),
			'display_dpe'  => true,
			'display_ges'  => false,
			'shortcode'    => true,
		)
	);
}

/**
 * Ancien barème GES seul.
 *
 * @param array $atts Attributs du shortcode.
 * @return string
 */
function wpdpeges_html_ges( $atts ) {
	$ges = shortcode_atts(
		array(
			'value'       => '',
			'inline'      => 'false',
			'meta_key'    => '',
			'not_subject' => 'false',
		),
		$atts,
		'ges'
	);

	wpdpeges_enqueue_style();

	return wpdpeges_render_legacy(
		array(
			'dpe'          => '',
			'ges'          => wpdpeges_read_value( $ges['value'], $ges['meta_key'] ),
			'inline'       => 'true' === $ges['inline'],
			'not_subject'  => wpdpeges_resolve_not_subject( $ges['not_subject'] ),
			'display_dpe'  => false,
			'display_ges'  => true,
			'shortcode'    => true,
		)
	);
}

/**
 * Étiquette en vigueur, ou ancien barème si la date du diagnostic est antérieure au 1er juillet 2021.
 *
 * @param array $atts Attributs du shortcode.
 * @return string
 */
function wpdpeges_html_dpeges( $atts ) {
	$args = shortcode_atts(
		array(
			'dpe_value'                 => '',
			'ges_value'                 => '',
			'inline'                    => 'true',
			'dpe_meta_key'              => '',
			'ges_meta_key'              => '',
			'not_subject'               => 'false',
			'date_diagnostic'           => '',
			'date_diagnostic_meta_key'  => '',
			'surface_value'             => '',
			'surface_meta_key'          => '',
			'altitude_value'            => '',
			'altitude_meta_key'         => '',
			'zone_climatique_value'     => '',
			'zone_climatique_meta_key'  => '',
			'cout_min'                  => '',
			'cout_min_meta_key'         => '',
			'cout_max'                  => '',
			'cout_max_meta_key'         => '',
			'annee_reference'           => '',
			'annee_reference_meta_key'  => '',
			'georisques'                => 'false',
		),
		$atts,
		'dpeges'
	);

	$date = wpdpeges_read_value( $args['date_diagnostic'], $args['date_diagnostic_meta_key'] );

	wpdpeges_enqueue_style();

	return wpdpeges_render_diagnostic(
		array(
			'dpe'             => wpdpeges_read_value( $args['dpe_value'], $args['dpe_meta_key'] ),
			'ges'             => wpdpeges_read_value( $args['ges_value'], $args['ges_meta_key'] ),
			'inline'          => 'true' === $args['inline'],
			'not_subject'     => wpdpeges_resolve_not_subject( $args['not_subject'] ),
			'date'            => $date,
			'surface'         => wpdpeges_read_value( $args['surface_value'], $args['surface_meta_key'] ),
			'altitude'        => wpdpeges_read_value( $args['altitude_value'], $args['altitude_meta_key'] ),
			'zone'            => wpdpeges_read_value( $args['zone_climatique_value'], $args['zone_climatique_meta_key'] ),
			'cout_min'        => wpdpeges_read_value( $args['cout_min'], $args['cout_min_meta_key'] ),
			'cout_max'        => wpdpeges_read_value( $args['cout_max'], $args['cout_max_meta_key'] ),
			'annee_reference' => wpdpeges_read_value( $args['annee_reference'], $args['annee_reference_meta_key'] ),
			'georisques'      => wpdpeges_resolve_not_subject( $args['georisques'] ),
			'display_dpe'     => true,
			'display_ges'     => true,
			'shortcode'       => true,
		)
	);
}
