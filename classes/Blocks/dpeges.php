<?php

class DpeGes {
    public function run() {
        add_action( 'init', array( $this, 'register_render' ) );
    }

    public function register_render() {
		if ( ! function_exists( 'register_block_type' ) or is_admin() ) {
			return;
		}
		register_block_type(
			'cgb/wp-dpe-ges',
			[ 'render_callback' => array( $this, 'render_block' ) ]
		);
    }

    public function render_block( $attributes ) {
        // Start cached output
		$output = "";
		ob_start();
        // Get template
        $shortcode = false;
        $valueDPE = ! isset( $attributes['dpe_value'] ) ? 0 : $attributes['dpe_value'];
        $valueGES = ! isset( $attributes['ges_value'] ) ? 0 : $attributes['ges_value'];
        $DPEBlank = empty( $attributes['dpe_value'] ) ? true : false;
        $GESBlank = empty( $attributes['ges_value'] ) ? true : false;
        $displayInline = ! isset( $attributes['display_inline'] ) ? true : $attributes['display_inline'];
        $displayDPE = ! isset( $attributes['display_dpe'] ) ? true : $attributes['display_dpe'];
        $displayGES = ! isset( $attributes['display_ges'] ) ? true : $attributes['display_ges'];
        include apply_filters( 'wpdpeges_blocks_template', WPDPEGES_PATH . '/public/templates/dpeges.php', 'dpeges' );
		// En cached output
		$output = ob_get_contents();
		ob_end_clean();
		return $output;
    }
    
}