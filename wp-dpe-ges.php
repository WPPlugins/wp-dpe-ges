<?php
/**
 * Plugin Name: WP DPE-GES
 * Description: Afficher les étiquettes DPE et GES d'un bien immobilier.
 * Author: Sébastien Renaudeau
 * Author URI: https://www.renaudeau.fr
 * Version: 1.3
 * License: GPL2+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: wpdpeges
 * Domain Path: /languages
 *
 */

defined( 'ABSPATH' ) || die( 'What did you expect ?' );
define( 'WPDPEGES_VERSION', '1.3' );
define( 'WPDPEGES_FILE', __FILE__ );
define( 'WPDPEGES_PATH', realpath( plugin_dir_path( WPDPEGES_FILE ) ) . '/' );
define( 'WPDPEGES_URL', plugin_dir_url( WPDPEGES_FILE ) );

/**
 * i18n
 */
function wpdpeges_languages(){
    load_plugin_textdomain( 'wpdpeges', false, dirname( plugin_basename( WPDPEGES_FILE ) ) . '/languages/' );
}
add_action('plugins_loaded', 'wpdpeges_languages' );

/**
 * Settings Page
 */
require_once WPDPEGES_PATH . 'settings-page.php';

/**
 * Assets
 */
function wpdpeges_register_assets() {
    wp_enqueue_style('wpdpeges-main', WPDPEGES_URL . 'styles/dpe_ges.css', array(), WPDPEGES_VERSION );            
}
add_action('init', 'wpdpeges_register_assets' );

/**
 * Classic Editor Initializer.
 */
require_once WPDPEGES_PATH . 'TinyMCE/tiny-mce-buttons.php';
require_once WPDPEGES_PATH . 'TinyMCE/shortcode.php';

/**
 * Gutenberg Block Initializer.
 */
require_once plugin_dir_path( __FILE__ ) . 'src/init.php';

require plugin_dir_path( __FILE__ ) . 'classes/wp-dpe-ges.php';
$WPDpeGes = new WPDpeGes();
$WPDpeGes->run();   