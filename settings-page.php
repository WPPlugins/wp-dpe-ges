<?php
add_filter( 'plugin_action_links_wp-dpe-ges/wp-dpe-ges.php', 'wpdpeges_settings_link' );
function wpdpeges_settings_link( $links_array ){
	array_unshift( $links_array, '<a href="'.menu_page_url( 'wpdpeges', false ).'">'.__('Settings', 'wpdpeges').'</a>' );
	return $links_array;
}

add_action('admin_menu', 'wpdpeges_register_options_page');
function wpdpeges_register_options_page() {
    add_options_page('DPE / GES Settings', 'DPE / GES', 'manage_options', 'wpdpeges', 'wpdpeges_admin_settings');
}

function wpdpeges_admin_settings(){
    // Set and process settings in the Dashboard
    if (!current_user_can('manage_options', __CLASS__)){
        wp_die( esc_html( __('You do not have sufficient permissions to access this page.', 'wpdpeges') ) );
    }
    
    ?>
<div class="wrap banner">
	<h1>DPE / GES</h1>
    <div id="shortcodes" class="section">
        <h2><?php esc_html_e('Shortcodes', 'wpdpeges'); ?></h2>
        <p><?php esc_html_e( 'Since 1 January 2026 the electricity conversion factor is 1.9 instead of 2.3. The A to G thresholds are unchanged. Enter the primary energy shown on the DPE, or on the ADEME certificate when the label was updated. A home of 40 m² or less stays on the standard scale unless you pass its reference surface.', 'wpdpeges' ); ?></p>
        <table class="form-table">
            <tr>
                <th><?php esc_html_e('DPE/GES', 'wpdpeges'); ?></th>
                <td><input name="shortcode[]" style="width:100%" class="shortcode" type="text" value='[dpeges dpe_value="256" ges_value="27" inline="true"]' readonly></td>
            </tr>
            <tr>
                <th><?php esc_html_e('DPE/GES with meta key', 'wpdpeges'); ?></th>
                <td><input name="shortcode[]" style="width:100%" class="shortcode" type="text" value='[dpeges dpe_meta_key="custom_dpe" ges_meta_key="custom_ges" inline="true"]' readonly></td>
            </tr>
            <tr>
                <th><?php esc_html_e('DPE/GES Not subject to diagnostic', 'wpdpeges'); ?></th>
                <td><input name="shortcode[]" style="width:100%" class="shortcode" type="text" value='[dpeges not_subject="true"]' readonly></td>
            </tr>
            <tr>
                <th><?php esc_html_e('DPE/GES Not subject to diagnostic with meta key (must return a boolean)', 'wpdpeges'); ?></th>
                <td><input name="shortcode[]" style="width:100%" class="shortcode" type="text" value='[dpeges not_subject="custom_field"]' readonly></td>
            </tr>
            <tr>
                <th><?php esc_html_e('DPE/GES : diagnostic date', 'wpdpeges'); ?></th>
                <td><input name="shortcode[]" style="width:100%" class="shortcode" type="text" value='[dpeges date_diagnostic="2021-07-01"]' readonly></td>
            </tr>
            <tr>
                <th><?php esc_html_e('DPE/GES : diagnostic date from a custom field', 'wpdpeges'); ?></th>
                <td><input name="shortcode[]" style="width:100%" class="shortcode" type="text" value='[dpeges date_diagnostic_meta_key="custom_field"]' readonly></td>
            </tr>
            <tr>
                <th><?php esc_html_e('DPE/GES : surface, altitude and climate zone', 'wpdpeges'); ?></th>
                <td><input name="shortcode[]" style="width:100%" class="shortcode" type="text" value='[dpeges dpe_value="352" ges_value="5" surface_value="15" altitude_value="900" zone_climatique_value="H1b"]' readonly></td>
            </tr>
            <tr>
                <th><?php esc_html_e('DPE/GES : same values from custom fields', 'wpdpeges'); ?></th>
                <td><input name="shortcode[]" style="width:100%" class="shortcode" type="text" value='[dpeges surface_meta_key="surface" altitude_meta_key="altitude" zone_climatique_meta_key="zone"]' readonly></td>
            </tr>
            <tr>
                <th><?php esc_html_e('DPE/GES : annual energy cost range', 'wpdpeges'); ?></th>
                <td><input name="shortcode[]" style="width:100%" class="shortcode" type="text" value='[dpeges dpe_value="256" ges_value="27" cout_min="890" cout_max="1250" annee_reference="2021"]' readonly></td>
            </tr>
            <tr>
                <th><?php esc_html_e('DPE/GES : energy costs from custom fields', 'wpdpeges'); ?></th>
                <td><input name="shortcode[]" style="width:100%" class="shortcode" type="text" value='[dpeges cout_min_meta_key="cout_min" cout_max_meta_key="cout_max" annee_reference_meta_key="annee_prix"]' readonly></td>
            </tr>
            <tr>
                <th><?php esc_html_e('DPE/GES : Georisques information', 'wpdpeges'); ?></th>
                <td><input name="shortcode[]" style="width:100%" class="shortcode" type="text" value='[dpeges dpe_value="256" ges_value="27" georisques="true"]' readonly></td>
            </tr>
            </table>
    </div>
</div>
<?php

}