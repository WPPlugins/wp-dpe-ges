<?php
add_action( 'init', 'wpdpeges_buttons' );
function wpdpeges_buttons() {
    add_filter( "mce_external_plugins", "wpdpeges_add_buttons" );
    add_filter( 'mce_buttons', 'wpdpeges_register_buttons' );
    add_filter( 'mce_external_languages', 'wpdpeges_tinymce_languages' );
}
function wpdpeges_add_buttons( $wpdpeges_array ) {
    $wpdpeges_array['wpdpeges'] = WPDPEGES_ASSETS_JS_URL . 'wpdpeges-tinymce-plugin.js';
    return $wpdpeges_array;
}
function wpdpeges_register_buttons( $buttons ) {
    array_push( $buttons, 'DPE', 'GES' );
    return $buttons;
}
function wpdpeges_tinymce_languages( $wpdpeges_locales) {
    $wpdpeges_locales[ 'wpdpeges' ] = WPDPEGES_INC_PATH . '/tiny-mce-locale.php';
    return $wpdpeges_locales;
}