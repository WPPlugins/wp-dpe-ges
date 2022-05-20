<?php
function wpdpeges_add_shortcode(){
    wp_enqueue_style( 'wpdpeges-css', plugin_dir_url( WPDPEGES_PLUGIN_FILE ) . 'build/style-index.css' );
    add_shortcode('dpe', 'wpdpeges_html_dpe');
    add_shortcode('ges', 'wpdpeges_html_ges');
    add_shortcode('dpeges', 'wpdpeges_html_dpeges');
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
    $dpe = shortcode_atts( array(
        'value' => '',
        'inline' => 'false',
        'meta_key' => null
    ), $atts );
    ob_start();
    // Get template
    $shortcode = true;
    if(!empty($dpe['meta_key'])){
        global $post;
        $valueDPE = get_post_meta(get_the_ID(), $dpe['meta_key'], true);
    }else {
        $valueDPE = $dpe['value'];
    }
    $valueGES = 0;
    $displayInline = $dpe['inline'];
    $displayDPE = true;
    $displayGES = false;
    include apply_filters( 'wpdpeges_shorcode_template', plugin_dir_path( __FILE__ ) . 'dpeges-template.php', 'dpeges' );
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
    $ges = shortcode_atts( array(
        'value' => '',
        'inline' => 'false',
        'meta_key' => null
    ), $atts );
    ob_start();
    // Get template
    $shortcode = true;
    $valueDPE = 0;
    if(!empty($ges['meta_key'])){
        global $post;
        $valueGES = get_post_meta(get_the_ID(), $ges['meta_key'], true);
    }else {
        $valueGES = $ges['value'];
    }
    $displayInline = $ges['inline'];
    $displayDPE = false;
    $displayGES = true;
    include apply_filters( 'wpdpeges_shorcode_template', plugin_dir_path( __FILE__ ) . 'dpeges-template.php', 'dpeges' );
    $output = ob_get_clean();
    return $output;
}

/*
*  wpdpeges_html_dpeges
*
*  This function will return the html of DPE
*
*  @type	function
*  @date	15/01/2022
*  @since	1.4
*
*  @param	$atts (array) User defined attributes in shortcode tag
*  @return	(string)
*/
function wpdpeges_html_dpeges( $atts ){
    $args = shortcode_atts( array(
        'dpe_value' => '',
        'ges_value' => '',
        'inline' => 'true',
        'dpe_meta_key' => null,
        'ges_meta_key' => null
    ), $atts );
    ob_start();
    // Get template
    if(!empty($args['dpe_meta_key'])){
        global $post;
        $dpe_value = get_post_meta(get_the_ID(), $args['dpe_meta_key'], true);
    }else {
        $dpe_value = $args['dpe_value'];
    }
    if(!empty($args['ges_meta_key'])){
        $ges_value = get_post_meta(get_the_ID(), $args['ges_meta_key'], true);
    }else {
        $ges_value = $args['ges_value'];
    }
    $display_inline = 'true' === $args['inline'];
    include apply_filters( 'wpdpeges_shorcode_template', plugin_dir_path( __FILE__ ) . 'newdpeges-template.php', 'newdpeges' );
    $output = ob_get_clean();
    return $output;
}