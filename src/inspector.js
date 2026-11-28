import { __ } from '@wordpress/i18n';
import { Component } from '@wordpress/element';
import { InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, ToggleControl } from '@wordpress/components';

export default class Inspector extends Component {
	render() {
		const {
			attributes: {
				dpe_value,
				ges_value,
				not_subject,
				new_dpe,
				display_dpe,
				display_ges,
				display_inline,
				surface,
				altitude,
				zone_climatique,
				date_diagnostic,
				cout_min,
				cout_max,
				annee_reference,
				georisques,
			},
			setAttributes,
		} = this.props;

		return (
			<InspectorControls key="setting">
				<PanelBody title={ __( 'DPE-GES Values', 'wpdpeges' ) }>
					<TextControl
						label={ __( 'DPE Value', 'wpdpeges' ) }
						type="text"
						placeholder={ __( 'DPE Value', 'wpdpeges' ) }
						onChange={ ( val ) => setAttributes( { dpe_value: val } ) }
						value={ dpe_value || '' }
					/>
					<TextControl
						label={ __( 'GES Value', 'wpdpeges' ) }
						type="text"
						placeholder={ __( 'GES Value', 'wpdpeges' ) }
						onChange={ ( val ) => setAttributes( { ges_value: val } ) }
						value={ ges_value || '' }
					/>
				</PanelBody>
				<PanelBody title={ __( 'Property and energy costs', 'wpdpeges' ) } initialOpen={ false }>
					<p className="wpdpeges-inspector-help">
						{ __( 'Below 40 m², enter the reference surface. At 800 m or more in zones H1b, H1c or H2d, enter the altitude and the climate zone. Enter the primary energy already shown on the DPE or on the ADEME certificate.', 'wpdpeges' ) }
					</p>
					<TextControl
						label={ __( 'Reference surface (m²)', 'wpdpeges' ) }
						value={ surface || '' }
						onChange={ ( val ) => setAttributes( { surface: val } ) }
					/>
					<TextControl
						label={ __( 'Altitude (m)', 'wpdpeges' ) }
						value={ altitude || '' }
						onChange={ ( val ) => setAttributes( { altitude: val } ) }
					/>
					<TextControl
						label={ __( 'Climate zone', 'wpdpeges' ) }
						placeholder="H1b"
						value={ zone_climatique || '' }
						onChange={ ( val ) => setAttributes( { zone_climatique: val } ) }
					/>
					<TextControl
						label={ __( 'Diagnostic date', 'wpdpeges' ) }
						placeholder="2024-07-01"
						help={ __( 'YYYY-MM-DD or DD/MM/YYYY. A date before 1 July 2021 uses the previous scale.', 'wpdpeges' ) }
						value={ date_diagnostic || '' }
						onChange={ ( val ) => setAttributes( { date_diagnostic: val } ) }
					/>
					<TextControl
						label={ __( 'Minimum annual energy cost (€)', 'wpdpeges' ) }
						value={ cout_min || '' }
						onChange={ ( val ) => setAttributes( { cout_min: val } ) }
					/>
					<TextControl
						label={ __( 'Maximum annual energy cost (€)', 'wpdpeges' ) }
						value={ cout_max || '' }
						onChange={ ( val ) => setAttributes( { cout_max: val } ) }
					/>
					<TextControl
						label={ __( 'Energy price reference year', 'wpdpeges' ) }
						placeholder="2021"
						value={ annee_reference || '' }
						onChange={ ( val ) => setAttributes( { annee_reference: val } ) }
					/>
					<ToggleControl
						label={ __( 'Georisques information', 'wpdpeges' ) }
						help={ __( 'Shows the mandatory listing sentence with the link to georisques.gouv.fr.', 'wpdpeges' ) }
						checked={ !! georisques }
						onChange={ ( val ) => setAttributes( { georisques: val } ) }
					/>
				</PanelBody>
				<PanelBody title={ __( 'Display', 'wpdpeges' ) }>
					<ToggleControl
						label={ __( 'Not subject', 'wpdpeges' ) }
						checked={ not_subject }
						onChange={ () => setAttributes( { not_subject: ! not_subject } ) }
					/>
					<ToggleControl
						label={ __( 'New DPE', 'wpdpeges' ) }
						checked={ new_dpe }
						onChange={ () => setAttributes( { new_dpe: ! new_dpe } ) }
					/>
					<ToggleControl
						label={ __( 'Display DPE', 'wpdpeges' ) }
						checked={ display_dpe }
						onChange={ () => setAttributes( { display_dpe: ! display_dpe } ) }
					/>
					<ToggleControl
						label={ __( 'Display GES', 'wpdpeges' ) }
						checked={ display_ges }
						onChange={ () => setAttributes( { display_ges: ! display_ges } ) }
					/>
					<ToggleControl
						label={ __( 'Display Inline', 'wpdpeges' ) }
						checked={ display_inline }
						onChange={ () => setAttributes( { display_inline: ! display_inline } ) }
					/>
				</PanelBody>
			</InspectorControls>
		);
	}
}
