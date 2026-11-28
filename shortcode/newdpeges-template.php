<?php
$dpe_is_blank      = ( '' === $dpe_value || null === $dpe_value );
$ges_is_blank      = ( '' === $ges_value || null === $ges_value );
$dpe_blank_class   = $dpe_is_blank ? ' dpe-blank-active' : '';
$ges_blank_class   = $ges_is_blank ? ' ges-blank-active' : '';
$not_subject_class = $notSubject ? ' dpeges-not-subject-active' : '';

$DpeGesInline              = $display_inline ? 'energyDiagnosticContainer_inline' : 'energyDiagnosticContainer';
$dpeClass                  = 'newdpe' . $dpe_blank_class . $not_subject_class;
$dpeContainerClass         = 'diagnostic-scale number' . $lettre_dpe;
$dpeDiagramContainerClass  = 'diagnostic-diagram number' . $lettre_dpe;
$gesClass                  = 'newges' . $ges_blank_class . $not_subject_class;
$gesContainerClass         = 'emission-scale number' . $lettre_ges;
$gesDiagramContainerClass  = 'emission-diagram number' . $lettre_ges;
$show_passoire             = in_array( $lettre_dpe, array( 'F', 'G' ), true ) && ! $notSubject && ! $dpe_is_blank;
?>

<div class="<?php echo esc_attr( $DpeGesInline ); ?>">
	<?php if ( $display_dpe ) : ?>
	<div class="<?php echo esc_attr( $dpeClass ); ?>">
		<span class="dpe-title"><?php esc_html_e( 'Energy performance diagnostic', 'wpdpeges' ); ?></span>
		<?php
		if ( ! $notSubject && ! $dpe_is_blank ) {
			echo wpdpeges_sr_measure( $lettre_dpe, $dpe_value, __( 'kWh/m².year', 'wpdpeges' ) );
		}
		?>
		<figure class="diagnostic diagnostic-dpe">
			<div class="diagnostic-container" aria-hidden="true">
				<div class="<?php echo esc_attr( $dpeContainerClass ); ?>">
					<span class="diagnostic-number-container">
						<span class="diagnostic-number" aria-hidden="false"><?php echo esc_html( $dpe_value ); ?></span>
						<abbr title="<?php esc_attr_e( 'Primary Energy Unit', 'wpdpeges' ); ?>"><?php esc_html_e( 'kWh/m².year', 'wpdpeges' ); ?></abbr>
					</span>
					<span class="emission-number-container">
						<span class="emission-number" aria-hidden="false"><?php echo esc_html( $ges_value ); ?>*</span>
						<abbr title="<?php esc_attr_e( 'Quantity of greenhouse gas emissions', 'wpdpeges' ); ?>"><?php esc_html_e( 'kg CO2/m².year', 'wpdpeges' ); ?></abbr>
					</span>
				</div>
				<div class="<?php echo esc_attr( $dpeDiagramContainerClass ); ?>">
					<div class="diagnostic-legend-top"><span><?php esc_html_e( 'Efficient housing', 'wpdpeges' ); ?></span></div>
					<div class="diagnostic-line line-a"><span class="diagnostic-letter letter-a">A</span></div>
					<div class="diagnostic-line line-b"><span class="diagnostic-letter letter-b">B</span></div>
					<div class="diagnostic-line line-c"><span class="diagnostic-letter letter-c">C</span></div>
					<div class="diagnostic-line line-d"><span class="diagnostic-letter letter-d">D</span></div>
					<div class="diagnostic-line line-e"><span class="diagnostic-letter letter-e">E</span></div>
					<div class="diagnostic-line line-f"><span class="diagnostic-letter letter-f">F</span></div>
					<div class="diagnostic-line line-g"><span class="diagnostic-letter letter-g">G</span></div>
					<div class="diagnostic-legend-bottom"><span><?php esc_html_e( 'High energy housing', 'wpdpeges' ); ?></span></div>
				</div>
			</div>
			<div class="dpe-blank">
				<span class="dpe-blank-title"><?php esc_html_e( 'DPE blank', 'wpdpeges' ); ?></span>
				<span class="dpe-blank-legend"><?php esc_html_e( 'Non-usable consumption', 'wpdpeges' ); ?></span>
			</div>
			<div class="dpe-not-subject">
				<span class="dpe-not-subject-title"><?php esc_html_e( 'Not subject to diagnostic', 'wpdpeges' ); ?></span>
			</div>
		</figure>
		<?php if ( $show_passoire ) : ?>
			<p class="dpe-passoire">
				<span class="dpe-passoire-icon" aria-hidden="true">!</span>
				<span class="dpe-passoire-label">Passoire énergétique</span>
			</p>
		<?php endif; ?>
	</div>
	<?php endif; ?>

	<?php if ( $display_ges ) : ?>
	<div class="<?php echo esc_attr( $gesClass ); ?>">
		<span class="ges-title"><?php esc_html_e( '* Of which greenhouse gas emissions', 'wpdpeges' ); ?></span>
		<?php
		if ( ! $notSubject && ! $ges_is_blank ) {
			echo wpdpeges_sr_measure( $lettre_ges, $ges_value, __( 'kg CO2eq/m².year', 'wpdpeges' ) );
		}
		?>
		<figure class="emission emission-ges">
			<div class="emission-container" aria-hidden="true">
				<div class="<?php echo esc_attr( $gesDiagramContainerClass ); ?>">
					<div class="emission-legend-top"><span><?php esc_html_e( 'Low GHG emissions', 'wpdpeges' ); ?></span></div>
					<div class="emission-line line-a"><span class="emission-letter letter-a">A</span></div>
					<div class="emission-line line-b"><span class="emission-letter letter-b">B</span></div>
					<div class="emission-line line-c"><span class="emission-letter letter-c">C</span></div>
					<div class="emission-line line-d"><span class="emission-letter letter-d">D</span></div>
					<div class="emission-line line-e"><span class="emission-letter letter-e">E</span></div>
					<div class="emission-line line-f"><span class="emission-letter letter-f">F</span></div>
					<div class="emission-line line-g"><span class="emission-letter letter-g">G</span></div>
					<div class="emission-legend-bottom"><span><?php esc_html_e( 'High GHG emissions', 'wpdpeges' ); ?></span></div>
				</div>
				<div class="<?php echo esc_attr( $gesContainerClass ); ?>">
					<span class="emission-number-container">
						<span class="emission-number" aria-hidden="false"><?php echo esc_html( $ges_value ); ?></span>
						<abbr title="<?php esc_attr_e( 'Quantity of greenhouse gas emissions', 'wpdpeges' ); ?>"><?php esc_html_e( 'kg CO2eq/m².year', 'wpdpeges' ); ?></abbr>
					</span>
				</div>
			</div>
			<div class="ges-blank">
				<span class="ges-blank-title"><?php esc_html_e( 'GES blank', 'wpdpeges' ); ?></span>
				<span class="ges-blank-legend"><?php esc_html_e( 'Non-usable consumption', 'wpdpeges' ); ?></span>
			</div>
		</figure>
	</div>
	<?php endif; ?>
</div>
