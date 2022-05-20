<?php
add_filter( 'plugin_action_links_wp-dpe-ges/wp-dpe-ges.php', 'wpdpeges_settings_link' );
function wpdpeges_settings_link( $links_array ){
	array_unshift( $links_array, '<a href="'.menu_page_url( 'wpdpeges' ).'">'.__('Settings', 'wpdpeges').'</a>' );
	return $links_array;
}

add_action('admin_menu', 'wpdpeges_register_options_page');
function wpdpeges_register_options_page() {
    add_options_page('DPE / GES Settings', 'DPE / GES', 'manage_options', 'wpdpeges', 'wpdpeges_admin_settings');
}

function wpdpeges_admin_settings(){
    // Set and process settings in the Dashboard
    if (!current_user_can('manage_options', __CLASS__)){
        wp_die(__('You do not have sufficient permissions to access this page.', 'wpdpeges'));
    }
    
    ?>
<div class="wrap banner">
	<h1>DPE / GES</h1>
    <div id="shortcodes" class="section">
        <h2><?php echo __('Shortcodes', 'wpdpeges'); ?></h2>
        <table class="form-table">
            <tr>
                <th><?php echo __('DPE', 'wpdpeges'); ?></th>
                <td><input id="shortcode-1" name="shortcode[]" style="width:100%" class="shortcode" type="text" value='[dpe value="10" inline="true"]' readonly></td>
            </tr>
            <tr>
                <th><?php echo __('DPE blank', 'wpdpeges'); ?></th>
                <td><input id="shortcode-2" name="shortcode[]" style="width:100%" class="shortcode" type="text" value='[dpe value="" inline="true"]' readonly></td>
            </tr>
            <tr>
                <th><?php echo __('DPE with meta key', 'wpdpeges'); ?></th>
                <td><input id="shortcode-7" name="shortcode[]" style="width:100%" class="shortcode" type="text" value='[dpe dpe_meta_key="custom_dpe" inline="true"]' readonly></td>
            </tr>
            <tr>
                <th><?php echo __('GES', 'wpdpeges'); ?></th>
                <td><input id="shortcode-3" name="shortcode[]" style="width:100%" class="shortcode" type="text" value='[ges value="79" inline="true"]' readonly></td>
            </tr>
            <tr>
                <th><?php echo __('GES blank', 'wpdpeges'); ?></th>
                <td><input id="shortcode-4" name="shortcode[]" style="width:100%" class="shortcode" type="text" value='[ges value="" inline="true"]' readonly></td>
            </tr>
            <tr>
                <th><?php echo __('GES with meta key', 'wpdpeges'); ?></th>
                <td><input id="shortcode-8" name="shortcode[]" style="width:100%" class="shortcode" type="text" value='[ges ges_meta_key="custom_ges" inline="true"]' readonly></td>
            </tr>
            <tr>
                <th><?php echo __('New DPE/GES', 'wpdpeges'); ?></th>
                <td><input id="shortcode-5" name="shortcode[]" style="width:100%" class="shortcode" type="text" value='[dpeges dpe_value="256" ges_value="27" inline="true"]' readonly></td>
            </tr>
            <tr>
                <th><?php echo __('New DPE/GES with meta key', 'wpdpeges'); ?></th>
                <td><input id="shortcode-6" name="shortcode[]" style="width:100%" class="shortcode" type="text" value='[dpeges dpe_meta_key="custom_dpe" ges_meta_key="custom_ges" inline="true"]' readonly></td>
            </tr>
            </table>
    </div>
<?php

}