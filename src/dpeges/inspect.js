//const { __ } = wp.i18n
const { Component } = wp.element
const { InspectorControls } = wp.editor
const { PanelBody, ToggleControl, TextControl } = wp.components

export default class Inspector extends Component {

    

  render() {

		const { attributes: { dpe_value, ges_value, display_dpe, display_ges, display_inline }, setAttributes } = this.props

        function onChangeDPEValue ( value ) {
            setAttributes({dpe_value: Number( value ) });
        }
        function onChangeGESValue ( value ) {
            setAttributes({ges_value: Number( value ) });
        }
    return (
      <InspectorControls>
        <PanelBody title={ window.dpegesL10n.DPE_GES_Values }>
            <label for="inspector-text-control-0">{ window.dpegesL10n.DPE_Value }</label>
            <TextControl
                type="text"
                placeholder={ window.dpegesL10n.DPE_Value }
                onChange={ onChangeDPEValue }
                value={dpe_value.toString()}
            />
            <label for="inspector-text-control-1">{ window.dpegesL10n.GES_Value }</label>
            <TextControl
                type="text"
                placeholder={ window.dpegesL10n.GES_Value }
                onChange={onChangeGESValue}
                value={ges_value.toString()}
            />
        </PanelBody>

        <PanelBody title={ window.dpegesL10n.Display }>

            <ToggleControl
                label={ window.dpegesL10n.Display_DPE }
                checked={ display_dpe }
                onChange={ () => setAttributes( { display_dpe: ! display_dpe } ) }
            />

            <ToggleControl
                label={ window.dpegesL10n.Display_GES }
                checked={ display_ges }
                onChange={ () => setAttributes( { display_ges: ! display_ges } ) }
            />

            <ToggleControl
                label={ window.dpegesL10n.Display_Inline }
                checked={ display_inline }
                onChange={ () => setAttributes( { display_inline: ! display_inline } ) }
            />

        </PanelBody>	

      </InspectorControls>
    )
  }
}