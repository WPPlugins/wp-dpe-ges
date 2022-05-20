<?php
$dpeBlankDisplay = $dpe_value ? '' : ' dpe-blank-active';
$gesBlankDisplay = $ges_value ? '' : ' ges-blank-active';
$DpeGesInline = $display_inline ? 'energyDiagnosticContainer_inline' : 'energyDiagnosticContainer';
$lettre_dpe = '';
$lettre_ges = '';
$dpe_value = str_replace(',','.',$dpe_value);
$ges_value = str_replace(',','.',$ges_value);

if ( (is_numeric($dpe_value) && $dpe_value < 70) || (is_string($dpe_value) && strtoupper($dpe_value) == 'A') ) { $lettre_dpe = 'A';
}else if ( (is_numeric($dpe_value) && $dpe_value < 110) || (is_string($dpe_value) && strtoupper($dpe_value) == 'B') ){ $lettre_dpe = 'B';
}else if ( (is_numeric($dpe_value) && $dpe_value < 180) || (is_string($dpe_value) && strtoupper($dpe_value) == 'C') ){ $lettre_dpe = 'C';
}else if ( (is_numeric($dpe_value) && $dpe_value < 250) || (is_string($dpe_value) && strtoupper($dpe_value) == 'D') ){ $lettre_dpe = 'D';
}else if ( (is_numeric($dpe_value) && $dpe_value < 330) || (is_string($dpe_value) && strtoupper($dpe_value) == 'E') ){ $lettre_dpe = 'E';
}else if ( (is_numeric($dpe_value) && $dpe_value < 420) || (is_string($dpe_value) && strtoupper($dpe_value) == 'F') ){ $lettre_dpe = 'F';
}else if ( (is_numeric($dpe_value) && $dpe_value >= 420) || (is_string($dpe_value) && strtoupper($dpe_value) == 'G') ){ $lettre_dpe = 'G';
};

if ( (is_numeric($ges_value) && $ges_value < 6) || (is_string($ges_value) && strtoupper($ges_value) == 'A') ) { $lettre_ges = 'A';
}else if( (is_numeric($ges_value) && $ges_value < 11) || (is_string($ges_value) && strtoupper($ges_value) == 'B') ){ $lettre_ges = 'B';
}else if( (is_numeric($ges_value) && $ges_value < 30) || (is_string($ges_value) && strtoupper($ges_value) == 'C') ){ $lettre_ges = 'C';
}else if( (is_numeric($ges_value) && $ges_value < 50) || (is_string($ges_value) && strtoupper($ges_value) == 'D') ){ $lettre_ges = 'D';
}else if( (is_numeric($ges_value) && $ges_value < 70) || (is_string($ges_value) && strtoupper($ges_value) == 'E') ){ $lettre_ges = 'E';
}else if( (is_numeric($ges_value) && $ges_value < 100) || (is_string($ges_value) && strtoupper($ges_value) == 'F') ){ $lettre_ges = 'F';
}else if( (is_numeric($ges_value) && $ges_value >= 100) || (is_string($ges_value) && strtoupper($ges_value) == 'G') ){ $lettre_ges = 'G';
};

$comparer_lettre = ['' => 0, 'A' => 1, 'B' => 2, 'C' => 3, 'D' => 4, 'E' => 5, 'F' => 6, 'G' => 7];
if( $comparer_lettre[$lettre_ges] > $comparer_lettre[$lettre_dpe] ){
    $lettre_dpe = $lettre_ges;
}

$dpeClass = 'newdpe ' . $dpeBlankDisplay;
$dpeContainerClass = 'diagnostic-scale number' . $lettre_dpe;
$dpeDiagramContainerClass = 'diagnostic-diagram number' . $lettre_dpe;
$gesClass = 'newges ' . $gesBlankDisplay;
$gesContainerClass = 'emission-scale  number' . $lettre_ges;
$gesDiagramContainerClass = 'emission-diagram number' . $lettre_ges;
?>

<div class="<?php echo $DpeGesInline; ?>">
    <div class="<?php echo $dpeClass; ?>">
        <span class="dpe-title"><?php _e( 'Energy performance diagnostic', 'wpdpeges' ); ?></span>
        <figure class="diagnostic diagnostic-dpe">
            <div class="diagnostic-container" aria-hidden="true">
                <div class="<?php echo $dpeContainerClass; ?>">
                    <span class="diagnostic-number-container">
                        <span class="diagnostic-number" aria-hidden="false"><?php echo $dpe_value; ?></span>
                        <abbr title="<?php _e('Primary Energy Unit', 'wpdpeges'); ?>"><?php _e( 'KWh/m².year', 'wpdpeges' ); ?></abbr>
                    </span>
                    <span class="emission-number-container">
                        <span class="emission-number" aria-hidden="false"><?php echo $ges_value; ?>*</span>
                        <abbr title="<?php _e('Quantity of greenhouse gas emissions', 'wpdpeges'); ?>"><?php _e( 'kg CO2/m².year', 'wpdpeges' ); ?></abbr>
                    </span>
                </div>
                <div class="<?php echo $dpeDiagramContainerClass; ?>">
                    <div class="diagnostic-legend-top"><span><?php _e( 'Efficient housing', 'wpdpeges' ); ?></span></div>
                    <div class="diagnostic-line line-a"><span class="diagnostic-letter letter-a">A</span></div>
                    <div class="diagnostic-line line-b"><span class="diagnostic-letter letter-b">B</span></div>
                    <div class="diagnostic-line line-c"><span class="diagnostic-letter letter-c">C</span></div>
                    <div class="diagnostic-line line-d"><span class="diagnostic-letter letter-d">D</span></div>
                    <div class="diagnostic-line line-e"><span class="diagnostic-letter letter-e">E</span></div>
                    <div class="diagnostic-line line-f"><span class="diagnostic-letter letter-f">F</span></div>
                    <div class="diagnostic-line line-g"><span class="diagnostic-letter letter-g">G</span></div>
                    <div class="diagnostic-legend-bottom"><span><?php _e( 'High energy housing', 'wpdpeges' ); ?></span></div>
                </div>
            </div>
            <div class="dpe-blank">
                <span class="dpe-blank-title"><?php _e( 'DPE blank', 'wpdpeges' ); ?></span>
                <span class="dpe-blank-legend"><?php _e( 'Non-usable consumption', 'wpdpeges' ); ?></span>
            </div>
        </figure>
    </div>

    <div class="<?php echo $gesClass; ?>">
        <span class="ges-title"><?php _e( '* Of which greenhouse gas emissions', 'wpdpeges' ); ?></span>
        <figure class="emission emission-ges">
            <div class="emission-container " aria-hidden="true">
                <div class="<?php echo $gesDiagramContainerClass; ?>">
                    <div class="emission-legend-top"><span><?php _e( 'Low GHG emissions', 'wpdpeges' ); ?></span> </div>
                    <div class="emission-line line-a"><span class="emission-letter letter-a">A</span></div>
                    <div class="emission-line line-b"><span class="emission-letter letter-b">B</span></div>
                    <div class="emission-line line-c"><span class="emission-letter letter-c">C</span></div>
                    <div class="emission-line line-d"><span class="emission-letter letter-d">D</span></div>
                    <div class="emission-line line-e"><span class="emission-letter letter-e">E</span></div>
                    <div class="emission-line line-f"><span class="emission-letter letter-f">F</span></div>
                    <div class="emission-line line-g"><span class="emission-letter letter-g">G</span></div>
                    <div class="emission-legend-bottom"><span><?php _e( 'High GHG emissions', 'wpdpeges' ); ?></span></div>
                </div>
                <div class="<?php echo $gesContainerClass; ?>">
                    <span class="emission-number-container">
                        <span class="emission-number" aria-hidden="false"><?php echo $ges_value; ?></span>
                        <abbr title="<?php _e('Quantity of greenhouse gas emissions', 'wpdpeges'); ?>"><?php _e( 'KgeqCO2 / m².year', 'wpdpeges' ); ?></abbr>
                    </span>
                </div>
                
            </div>
            <div class="ges-blank">
                <span class="ges-blank-title"><?php _e( 'GES blank', 'wpdpeges' ); ?></span>
                <span class="ges-blank-legend"><?php _e( 'Non-usable consumption', 'wpdpeges' ); ?></span>
            </div>
        </figure>
    </div>
</div>