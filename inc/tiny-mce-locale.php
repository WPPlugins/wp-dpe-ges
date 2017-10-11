<?php
if ( ! defined( 'ABSPATH' ) )
    exit;

if ( ! class_exists( '_WP_Editors' ) )
    require( ABSPATH . WPINC . '/class-wp-editor.php' );

function wpdpeges_tinymce_plugin_translation() {
    $strings = array(
        'promptDPEValue' => __('Enter the DPE value', 'wpdpeges'),
        'promptGESValue' => __('Enter the GES value', 'wpdpeges'),
        'alertDPEValue' => __('The value is invalid. It should be > 0.', 'wpdpeges'),
        'alertGESValue' => __('The value is invalid. It should be > 0.', 'wpdpeges'),
        'titleDPE'      => __('Insert DPE Shortcode', 'wpdpeges'),
        'titleGES'      => __('Insert GES Shortcode', 'wpdpeges')
    );
    $locale = _WP_Editors::$mce_locale;
    $translated = 'tinyMCE.addI18n("' . $locale . '.wpdpeges_tinymce_plugin", ' . json_encode( $strings ) . ");\n";

     return $translated;
}

$strings = wpdpeges_tinymce_plugin_translation();