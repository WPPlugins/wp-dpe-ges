<?php
function wpdpeges_add_shortcode(){
    add_shortcode('dpe', 'wpdpeges_html_dpe');
    add_shortcode('ges', 'wpdpeges_html_ges');
}
add_action( 'init', 'wpdpeges_add_shortcode');
/*
*  wpdpeges_html_dpe
*
*  This function will return the html of DPE
*
*  @type	function
*  @date	14/09/2017
*  @since	1.0
*
*  @param	$atts (array) User defined attributes in shortcode tag
*  @return	(string)
*/
function wpdpeges_html_dpe( $atts ){
    wp_enqueue_style('wpdpeges-main');
    $dpe = shortcode_atts( array(
        'value' => '',
        'inline' => 'false'
    ), $atts );
    ob_start();
    // Get template
    $shortcode = true;
    $valueDPE = ! isset( $dpe['value'] ) ? 0 : $dpe['value'];
    $valueGES = 0;
    $displayInline = ! isset( $dpe['inline'] ) ? true : $dpe['inline'];
    $displayDPE = true;
    $displayGES = false;
    include apply_filters( 'advanced_gutenberg_blocks_template', WP_PLUGIN_DIR . '/wp-dpe-ges/public/templates/dpeges.php', 'dpeges' );
    $output = ob_get_clean();
    return $output;
}
/*
*  wpdpeges_html_ges
*
*  This function will return the html of GES
*
*  @type	function
*  @date	14/09/2017
*  @since	1.0
*
*  @param	$atts (array) User defined attributes in shortcode tag
*  @return	(string)
*/
function wpdpeges_html_ges( $atts ){
    wp_enqueue_style('wpdpeges-main');
    $ges = shortcode_atts( array(
        'value' => '',
        'inline' => 'false'
    ), $atts );
    ob_start();
    // Get template
    $shortcode = true;
    $valueDPE = 0;
    $valueGES = ! isset( $ges['value'] ) ? 0 : $ges['value'];
    $displayInline = ! isset( $ges['inline'] ) ? true : $ges['inline'];
    $displayDPE = false;
    $displayGES = true;
    include apply_filters( 'advanced_gutenberg_blocks_template', WP_PLUGIN_DIR . '/wp-dpe-ges/public/templates/dpeges.php', 'dpeges' );
    $output = ob_get_clean();
    return $output;
}