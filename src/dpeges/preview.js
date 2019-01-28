//const { __ } = wp.i18n
const { Component } = wp.element

export default class Preview extends Component {

  render() {

    const { dpe_value, ges_value, display_inline, display_dpe, display_ges } = this.props.attributes
    
    const Dpe = parseInt( dpe_value );
    const Ges = parseInt( ges_value );
    const DpeGesInline = display_inline ? 'dpe-ges-inline' : '';

    if( display_dpe ) {
      let lettre_dpe;
      if (Dpe <= 50) { lettre_dpe = 'A';
        }else if (Dpe <= 90){ lettre_dpe = 'B';
        }else if (Dpe <= 150){ lettre_dpe = 'C';
        }else if (Dpe <= 230){ lettre_dpe = 'D';
        }else if (Dpe <= 330){ lettre_dpe = 'E';
        }else if (Dpe <= 450){ lettre_dpe = 'F';
        }else if (Dpe > 450){ lettre_dpe = 'G';
        };
        var dpeContainerClass = 'diagnostic-number-container number' + lettre_dpe;
        
        var output_dpe = (
            <div className="dpe">
                  <span className="dpe-title">{ window.dpegesL10n.Energy_performance_diagnostic }</span>
                  <figure className="diagnostic diagnostic-dpe">
                      <figcaption className="diagnostic-title hidden">{ window.dpegesL10n.Energy_performance_diagnostic }</figcaption>
                      <div className="diagnostic-container" aria-hidden="true">
                          <div className="diagnostic-legend"><span>{ window.dpegesL10n.Efficient_housing }</span> <span><abbr title="Primary Energy Unit">{ window.dpegesL10n.KWhep_year }</abbr></span></div>
                          <div className="diagnostic-diagram">
                              <div className="diagnostic-line line-a"><span className="diagnostic-value">{ window.dpegesL10n.inf_50 }</span><span className="diagnostic-letter letter-a">A</span></div>
                              <div className="diagnostic-line line-b"><span className="diagnostic-value">{ window.dpegesL10n._51_to_90 }</span><span className="diagnostic-letter letter-b">B</span></div>
                              <div className="diagnostic-line line-c"><span className="diagnostic-value">{ window.dpegesL10n._91_to_150 }</span><span className="diagnostic-letter letter-c">C</span></div>
                              <div className="diagnostic-line line-d"><span className="diagnostic-value">{ window.dpegesL10n._151_to_230 }</span><span className="diagnostic-letter letter-d">D</span></div>
                              <div className="diagnostic-line line-e"><span className="diagnostic-value">{ window.dpegesL10n._231_to_330 }</span><span className="diagnostic-letter letter-e">E</span></div>
                              <div className="diagnostic-line line-f"><span className="diagnostic-value">{ window.dpegesL10n._331_to_450 }</span><span className="diagnostic-letter letter-f">F</span></div>
                              <div className="diagnostic-line line-g"><span className="diagnostic-value">{ window.dpegesL10n.sup_450 }</span><span className="diagnostic-letter letter-g">G</span></div>
                          </div>
                          <div className="diagnostic-scale">
                              <span className={ dpeContainerClass }>
                                  <span className="diagnostic-number" aria-hidden="false">{Dpe}<abbr className="hidden" title="Primary Energy Unit">{ window.dpegesL10n.KWhep_year }</abbr></span>
                              </span>
                          </div>
                          <span>{ window.dpegesL10n.High_energy_housing }</span>
                      </div>
                  </figure>
              </div>
        );
    }

    if( display_ges ) {
        let lettre_ges;
        if (Ges <= 5) { lettre_ges = 'A';
        }else if(Ges <= 10){ lettre_ges = 'B';
        }else if(Ges <= 20){ lettre_ges = 'C';
        }else if(Ges <= 35){ lettre_ges = 'D';
        }else if(Ges <= 55){ lettre_ges = 'E';
        }else if(Ges <= 80){ lettre_ges = 'F';
        }else if(Ges > 80){ lettre_ges = 'G';
        };
        var gesContainerClass = 'emission-number-container number' + lettre_ges;
        var output_ges = (
            <div className="ges">
                <span className="ges-title">{ window.dpegesL10n.Emission_of_greenhouse_gases }</span>
                <figure className="emission emission-ges">
                    <figcaption className="emission-title hidden">{ window.dpegesL10n.Emission_of_greenhouse_gases }</figcaption>
                    <div className="emission-container " aria-hidden="true">
                        <div className="emission-legend"><span>{ window.dpegesL10n.Low_GHG_emissions }</span> <span><abbr title="Quantity of greenhouse gas emissions">KgeqCO2 / m².year</abbr></span></div>
                        <div className="emission-diagram">
                            <div className="emission-line line-a"><span className="emission-value">{ window.dpegesL10n.inf_5 }</span><span className="emission-letter letter-a">A</span></div>
                            <div className="emission-line line-b"><span className="emission-value">{ window.dpegesL10n._6_to_10 }</span><span className="emission-letter letter-b">B</span></div>
                            <div className="emission-line line-c"><span className="emission-value">{ window.dpegesL10n._11_to_20 }</span><span className="emission-letter letter-c">C</span></div>
                            <div className="emission-line line-d"><span className="emission-value">{ window.dpegesL10n._21_to_35 }</span><span className="emission-letter letter-d">D</span></div>
                            <div className="emission-line line-e"><span className="emission-value">{ window.dpegesL10n._36_to_55 }</span><span className="emission-letter letter-e">E</span></div>
                            <div className="emission-line line-f"><span className="emission-value">{ window.dpegesL10n._56_to_80 }</span><span className="emission-letter letter-f">F</span></div>
                            <div className="emission-line line-g"><span className="emission-value">{ window.dpegesL10n.sup_80 }</span><span className="emission-letter letter-g">G</span></div>
                        </div>
                        <div className="emission-scale">
                            <span className={ gesContainerClass }>
                                <span className="emission-number" aria-hidden="false">{Ges}
                                    <abbr title="Quantity of greenhouse gas emissions" className="hidden">{ window.dpegesL10n.KgeqCO2_year }</abbr>
                                </span>
                            </span>
                        </div>
                        <span>{ window.dpegesL10n.High_GHG_emissions }</span>
                    </div>
                </figure>
            </div>
        );
    }
    
    if( display_dpe && display_ges ) {
        return (<div className={DpeGesInline}>{output_dpe}{output_ges}</div>);
    }else if( display_dpe ){
        return output_dpe;
    }else if( display_ges ){
        return output_ges;
    }else{
        return ;
    }
  }
}