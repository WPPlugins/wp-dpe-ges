<?php
$class = 'wpdpeges';
$classSC = '';
$classBlank = '';
if( $displayInline ) {
    if( ! $shortcode ):
        $class .= ' dpe-ges-inline';
    else:
        $classSC .= ' dpeges-inline';
    endif;
}
?>
<?php if( ! $shortcode ): ?>
<div class="<?php echo esc_attr($class); ?>">
<?php endif; ?>
    <?php
    // DPE
    if ($displayDPE):
        $classBlank = '';
        if( $notSubject ):
            $classBlank = ' dpeges-not-subject-active';
        elseif( '' === $valueDPE || null === $valueDPE ):
            $classBlank = ' dpe-blank-active';
        endif;
        $lettre_dpe = '';
        if ( is_numeric( $valueDPE ) ):
            if($valueDPE <= 50): $lettre_dpe = 'A';
            elseif($valueDPE <= 90): $lettre_dpe = 'B';
            elseif($valueDPE <= 150): $lettre_dpe = 'C';
            elseif($valueDPE <= 230): $lettre_dpe = 'D';
            elseif($valueDPE <= 330): $lettre_dpe = 'E';
            elseif($valueDPE <= 450): $lettre_dpe = 'F';
            else: $lettre_dpe = 'G';
            endif;
        elseif ( is_string( $valueDPE ) && preg_match( '/^[A-G]$/', $valueDPE ) ):
            $lettre_dpe = $valueDPE;
        endif;
        ?>
        <div class="dpe<?php echo esc_attr($classSC.$classBlank); ?>">
            <span class="dpe-title"><?php esc_html_e('Energy performance diagnostic', 'wpdpeges'); ?></span>
            <?php
            if ( ! $notSubject && '' !== $valueDPE && null !== $valueDPE ) {
                echo wpdpeges_sr_measure( $lettre_dpe, $valueDPE, __( 'kWhEP/m².year', 'wpdpeges' ) );
            }
            ?>
            <figure class="diagnostic diagnostic-dpe">
                <figcaption class="diagnostic-title hidden"><?php esc_html_e('Energy performance diagnostic', 'wpdpeges'); ?></figcaption>
                <div class="diagnostic-container" aria-hidden="true">
                    <div class="diagnostic-legend"><span><?php esc_html_e('Efficient housing', 'wpdpeges'); ?></span> <span><abbr title="<?php esc_html_e('Primary Energy Unit', 'wpdpeges'); ?>"><?php esc_html_e('kWhEP/m².year', 'wpdpeges'); ?></abbr></span></div>
                    <div class="diagnostic-diagram">
                        <div class="diagnostic-line line-a"><span class="diagnostic-value"><?php esc_html_e('≤ 50', 'wpdpeges'); ?></span><span class="diagnostic-letter letter-a">A</span></div>
                        <div class="diagnostic-line line-b"><span class="diagnostic-value"><?php esc_html_e('51 to 90', 'wpdpeges'); ?></span><span class="diagnostic-letter letter-b">B</span></div>
                        <div class="diagnostic-line line-c"><span class="diagnostic-value"><?php esc_html_e('91 to 150', 'wpdpeges'); ?></span><span class="diagnostic-letter letter-c">C</span></div>
                        <div class="diagnostic-line line-d"><span class="diagnostic-value"><?php esc_html_e('151 to 230', 'wpdpeges'); ?></span><span class="diagnostic-letter letter-d">D</span></div>
                        <div class="diagnostic-line line-e"><span class="diagnostic-value"><?php esc_html_e('231 to 330', 'wpdpeges'); ?></span><span class="diagnostic-letter letter-e">E</span></div>
                        <div class="diagnostic-line line-f"><span class="diagnostic-value"><?php esc_html_e('331 to 450', 'wpdpeges'); ?></span><span class="diagnostic-letter letter-f">F</span></div>
                        <div class="diagnostic-line line-g"><span class="diagnostic-value"><?php esc_html_e('> 450', 'wpdpeges'); ?></span><span class="diagnostic-letter letter-g">G</span></div>
                    </div>
                    <div class="diagnostic-scale">
                        <span class="diagnostic-number-container number<?php echo esc_html($lettre_dpe); ?>">
                            <span class="diagnostic-number" aria-hidden="false"><?php echo esc_html($valueDPE); ?><abbr class="hidden" title="<?php esc_html_e('Primary Energy Unit', 'wpdpeges'); ?>"><?php esc_html_e('kWhEP/m².year', 'wpdpeges'); ?></abbr></span>
                        </span>
                    </div>
                    <span><?php esc_html_e('High energy housing', 'wpdpeges'); ?></span>
                </div>
                <div class="dpe-blank">
                    <span class="dpe-blank-title"><?php esc_html_e('DPE blank', 'wpdpeges'); ?></span>
                    <span class="dpe-blank-legend"><?php esc_html_e('Non-usable consumption', 'wpdpeges'); ?></span>
                </div>
                <div class="dpe-not-subject">
                    <span class="dpe-not-subject-title"><?php esc_html_e( 'Not subject to diagnostic', 'wpdpeges' ); ?></span>
                </div>
            </figure>
        </div>
    <?php endif; ?>

    <?php 
    // GES
    if ( $displayGES ):
        $classBlank = '';
        if( $notSubject ):
            $classBlank = ' dpeges-not-subject-active';
        elseif( '' === $valueGES || null === $valueGES ):
            $classBlank = ' ges-blank-active';
        endif;
        $lettre_ges = '';
        if ( is_numeric( $valueGES ) ):
            if($valueGES <= 5): $lettre_ges = 'A';
            elseif($valueGES <= 10): $lettre_ges = 'B';
            elseif($valueGES <= 20): $lettre_ges = 'C';
            elseif($valueGES <= 35): $lettre_ges = 'D';
            elseif($valueGES <= 55): $lettre_ges = 'E';
            elseif($valueGES <= 80): $lettre_ges = 'F';
            else: $lettre_ges = 'G';
            endif;
        elseif ( is_string( $valueGES ) && preg_match( '/^[A-G]$/', $valueGES ) ):
            $lettre_ges = $valueGES;
        endif;
    ?>
    <div class="ges<?php echo esc_attr($classSC.$classBlank); ?>">
        <span class="ges-title"><?php esc_html_e('Emission of greenhouse gases', 'wpdpeges'); ?></span>
        <?php
        if ( ! $notSubject && '' !== $valueGES && null !== $valueGES ) {
            echo wpdpeges_sr_measure( $lettre_ges, $valueGES, __( 'kg CO2eq/m².year', 'wpdpeges' ) );
        }
        ?>
        <figure class="emission emission-ges">
            <figcaption class="emission-title hidden"><?php esc_html_e('Emission of greenhouse gases', 'wpdpeges'); ?></figcaption>
            <div class="emission-container " aria-hidden="true">
                <div class="emission-legend"><span><?php esc_html_e('Low GHG emissions', 'wpdpeges'); ?></span> <span><abbr title="<?php esc_html_e('Quantity of greenhouse gas emissions', 'wpdpeges'); ?>"><?php esc_html_e('kg CO2eq/m².year', 'wpdpeges'); ?></abbr></span></div>
                <div class="emission-diagram">
                    <div class="emission-line line-a"><span class="emission-value"><?php esc_html_e('≤ 5', 'wpdpeges'); ?></span><span class="emission-letter letter-a">A</span></div>
                    <div class="emission-line line-b"><span class="emission-value"><?php esc_html_e('6 to 10', 'wpdpeges'); ?></span><span class="emission-letter letter-b">B</span></div>
                    <div class="emission-line line-c"><span class="emission-value"><?php esc_html_e('11 to 20', 'wpdpeges'); ?></span><span class="emission-letter letter-c">C</span></div>
                    <div class="emission-line line-d"><span class="emission-value"><?php esc_html_e('21 to 35', 'wpdpeges'); ?></span><span class="emission-letter letter-d">D</span></div>
                    <div class="emission-line line-e"><span class="emission-value"><?php esc_html_e('36 to 55', 'wpdpeges'); ?></span><span class="emission-letter letter-e">E</span></div>
                    <div class="emission-line line-f"><span class="emission-value"><?php esc_html_e('56 to 80', 'wpdpeges'); ?></span><span class="emission-letter letter-f">F</span></div>
                    <div class="emission-line line-g"><span class="emission-value"><?php esc_html_e('> 80', 'wpdpeges'); ?></span><span class="emission-letter letter-g">G</span></div>
                </div>
                <div class="emission-scale">
                    <span class="emission-number-container number<?php echo esc_html($lettre_ges); ?>">
                        <span class="emission-number" aria-hidden="false"><?php echo esc_html($valueGES); ?>
                            <abbr title="<?php esc_html_e('Quantity of greenhouse gas emissions', 'wpdpeges'); ?>" class="hidden"><?php esc_html_e('kg CO2eq/m².year', 'wpdpeges'); ?></abbr>
                        </span>
                    </span>
                </div>
                <span><?php esc_html_e('High GHG emissions', 'wpdpeges'); ?></span>
            </div>
            <div class="ges-blank">
                <span class="ges-blank-title"><?php esc_html_e('GES blank', 'wpdpeges'); ?></span>
                <span class="ges-blank-legend"><?php esc_html_e('Non-usable consumption', 'wpdpeges'); ?></span>
            </div>
            <div class="ges-not-subject">
                <span class="ges-not-subject-title"><?php esc_html_e( 'Not subject to diagnostic', 'wpdpeges' ); ?></span>
            </div>
        </figure>
    </div>
    <?php endif; ?>
<?php if( ! $shortcode ): ?>
</div>
<?php endif; ?>