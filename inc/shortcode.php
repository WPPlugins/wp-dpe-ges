<?php
add_shortcode('dpe', 'wpdpeges_html_dpe');
add_shortcode('ges', 'wpdpeges_html_ges');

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
        'value' => ''
    ), $atts );
    ob_start();
    ?>
    <?php if ( $dpe['value'] ): ?>
    <?php
    wp_enqueue_style('wpdpeges-main');
    $lettre_dpe = '';
    if ($dpe['value'] <= 50): $lettre_dpe = 'A';
    elseif($dpe['value'] <= 90): $lettre_dpe = 'B';
    elseif($dpe['value'] <= 150): $lettre_dpe = 'C';
    elseif($dpe['value'] <= 230): $lettre_dpe = 'D';
    elseif($dpe['value'] <= 330): $lettre_dpe = 'E';
    elseif($dpe['value'] <= 450): $lettre_dpe = 'F';
    elseif($dpe['value'] > 450): $lettre_dpe = 'G';
    endif;
    ?>
    <div class="dpe">
        <span class="title"><?php _e('Energy performance diagnostic', 'wpdpeges'); ?></span>
        <figure class="diagnostic diagnostic_dpe">
            <figcaption class="diagnostic-title hidden"><?php _e('Energy performance diagnostic', 'wpdpeges'); ?></figcaption>
            <div class="diagnostic-container" aria-hidden="true">
                <div class="diagnostic-legend"><span><?php _e('Efficient housing', 'wpdpeges'); ?></span> <span><abbr title="<?php _e('Primary Energy Unit', 'wpdpeges'); ?>"><?php _e('KWhep / m².year', 'wpdpeges'); ?></abbr></span></div>
                <div class="diagnostic-diagram">
                    <div class="diagnostic-line line-a"><span class="diagnostic-value"><?php _e('≤ 50', 'wpdpeges'); ?></span><span class="diagnostic-letter letter-a">A</span></div>
                    <div class="diagnostic-line line-b"><span class="diagnostic-value"><?php _e('51 to 90', 'wpdpeges'); ?></span><span class="diagnostic-letter letter-b">B</span></div>
                    <div class="diagnostic-line line-c"><span class="diagnostic-value"><?php _e('91 to 150', 'wpdpeges'); ?></span><span class="diagnostic-letter letter-c">C</span></div>
                    <div class="diagnostic-line line-d"><span class="diagnostic-value"><?php _e('151 to 230', 'wpdpeges'); ?></span><span class="diagnostic-letter letter-d">D</span></div>
                    <div class="diagnostic-line line-e"><span class="diagnostic-value"><?php _e('231 to 330', 'wpdpeges'); ?></span><span class="diagnostic-letter letter-e">E</span></div>
                    <div class="diagnostic-line line-f"><span class="diagnostic-value"><?php _e('331 to 450', 'wpdpeges'); ?></span><span class="diagnostic-letter letter-f">F</span></div>
                    <div class="diagnostic-line line-g"><span class="diagnostic-value"><?php _e('&gt; 450', 'wpdpeges'); ?></span><span class="diagnostic-letter letter-g">G</span></div>
                </div>
                <div class="diagnostic-scale">
                    <span class="diagnostic-number-container number<?php echo $lettre_dpe; ?>">
                        <span class="diagnostic-number" aria-hidden="false"><?php echo $dpe['value']; ?><abbr class="hidden" title="<?php _e('Primary Energy Unit', 'wpdpeges'); ?>"><?php _e('KWhep / m².year', 'wpdpeges'); ?></abbr></span>
                    </span>
                </div>
                <span><?php _e('High energy housing', 'wpdpeges'); ?></span>
            </div>
        </figure>
    </div>
    <?php endif; ?>
    <?php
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
        'value' => ''
    ), $atts );
    ob_start();
    ?>
    <?php if ( $ges['value'] ): ?>
    <?php
    wp_enqueue_style('wpdpeges-main');
    $lettre_ges = '';
    if ($ges['value'] <= 5): $lettre_ges = 'A';
    elseif($ges['value'] <= 10): $lettre_ges = 'B';
    elseif($ges['value'] <= 20): $lettre_ges = 'C';
    elseif($ges['value'] <= 35): $lettre_ges = 'D';
    elseif($ges['value'] <= 55): $lettre_ges = 'E';
    elseif($ges['value'] <= 80): $lettre_ges = 'F';
    elseif($ges['value'] > 80): $lettre_ges = 'G';
    endif;
    ?>
    <div class="ges">
        <span class="title"><?php _e('Emission of greenhouse gases', 'wpdpeges'); ?></span>
        <figure class="emission emission_ges">
            <figcaption class="emission-title hidden"><?php _e('Emission of greenhouse gases', 'wpdpeges'); ?></figcaption>
            <div class="emission-container " aria-hidden="true">
                <div class="emission-legend"><span><?php _e('Low GHG emissions', 'wpdpeges'); ?></span> <span><abbr title="<?php _e('Quantity of greenhouse gas emissions', 'wpdpeges'); ?>"><?php _e('KgeqCO2 / m².year', 'wpdpeges'); ?></abbr></span></div>
                <div class="emission-diagram">
                    <div class="emission-line line-a"><span class="emission-value"><?php _e('≤ 5', 'wpdpeges'); ?></span><span class="emission-letter letter-a">A</span></div>
                    <div class="emission-line line-b"><span class="emission-value"><?php _e('6 to 10', 'wpdpeges'); ?></span><span class="emission-letter letter-b">B</span></div>
                    <div class="emission-line line-c"><span class="emission-value"><?php _e('11 to 20', 'wpdpeges'); ?></span><span class="emission-letter letter-c">C</span></div>
                    <div class="emission-line line-d"><span class="emission-value"><?php _e('21 to 35', 'wpdpeges'); ?></span><span class="emission-letter letter-d">D</span></div>
                    <div class="emission-line line-e"><span class="emission-value"><?php _e('36 to 55', 'wpdpeges'); ?></span><span class="emission-letter letter-e">E</span></div>
                    <div class="emission-line line-f"><span class="emission-value"><?php _e('56 to 80', 'wpdpeges'); ?></span><span class="emission-letter letter-f">F</span></div>
                    <div class="emission-line line-g"><span class="emission-value"><?php _e('&gt; 80', 'wpdpeges'); ?></span><span class="emission-letter letter-g">G</span></div>
                </div>
                <div class="emission-scale">
                    <span class="emission-number-container number<?php echo $lettre_ges; ?>">
                        <span class="emission-number" aria-hidden="false"><?php echo $ges['value']; ?>
                            <abbr title="<?php _e('Quantity of greenhouse gas emissions', 'wpdpeges'); ?>" class="hidden"><?php _e('KgeqCO2 / m².year', 'wpdpeges'); ?></abbr>
                        </span>
                    </span>
                </div>
                <span><?php _e('High GHG emissions', 'wpdpeges'); ?></span>
            </div>

        </figure>
    </div>
    <?php endif; ?>
    <?php
    $output = ob_get_clean();
    return $output;
}