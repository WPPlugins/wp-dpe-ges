<?php
/**
 * Plugin Name: WP DPE-GES
 * Plugin URI: https://wordpress.org/plugins/wp-dpe-ges/
 * Description: Afficher les étiquettes DPE et GES d'un bien immobilier.
 * Version: 1.0
 * Author: Happy Wordpress
 * Author URI: http://happy-wordpress.fr
 * License:      GPLv2
 *
 * Text Domain: wpdpeges
 * Domain Path: /languages
 *
 * Copyright 2017 Sébastien Renaudeau
 */

defined( 'ABSPATH' ) || die( 'What did you expect ?' );

// WP DPE-GES defines.
define( 'WPDPEGES_VERSION'                , '1.0' );
define( 'WPDPEGES_SLUG'                   , 'wpdpeges' );
define( 'WPDPEGES_FILE'                   , __FILE__ );
define( 'WPDPEGES_PATH'                   , realpath( plugin_dir_path( WPDPEGES_FILE ) ) . '/' );
define( 'WPDPEGES_INC_PATH'               , realpath( WPDPEGES_PATH . 'inc/' ) . '/' );
define( 'WPDPEGES_API_PATH'               , realpath( WPDPEGES_INC_PATH . 'api/' ) . '/' );
define( 'WPDPEGES_URL'                    , plugin_dir_url( WPDPEGES_FILE ) );
define( 'WPDPEGES_INC_URL'                , WPDPEGES_URL . 'inc/' );
define( 'WPDPEGES_ADMIN_URL'              , WPDPEGES_INC_URL . 'admin/' );
define( 'WPDPEGES_ASSETS_URL'             , WPDPEGES_URL . 'assets/' );
define( 'WPDPEGES_ASSETS_JS_URL'          , WPDPEGES_ASSETS_URL . 'js/' );
define( 'WPDPEGES_ASSETS_CSS_URL'         , WPDPEGES_ASSETS_URL . 'css/' );
define( 'WPDPEGES_ASSETS_IMG_URL'         , WPDPEGES_ASSETS_URL . 'images/' );


if( ! class_exists('wpdpeges') ) :
    
    class wpdpeges {
        
        /*
	*  __construct
	*
	*  @type	function
	*  @date	14/09/17
	*  @since	1.0
	*
	*  @param	N/A
	*  @return	N/A
	*/
	
	function __construct() {
            /* Do nothing here */		
	}
        
        /*
	*  initialize
	*
	*  The real constructor to initialize DPE/GES
	*
	*  @type	function
	*  @date	14/09/17
	*  @since	1.0
	*
	*  @param	N/A
	*  @return	N/A
	*/
		
	function initialize() {
            // include helpers
            include_once('inc/api/api-helpers.php');

            // core
            wpdpeges_include('inc/shortcode.php');
            wpdpeges_include('inc/tiny-mce-buttons.php');
            
            // admin
            if( is_admin() ) {
                
            }
            
            // actions
            add_action('init',	array($this, 'init'), 5);
            add_action('init',	array($this, 'register_assets'), 5);
            
            // filters
            
        }
        
        /*
	*  init
	*
	*  This function will run after all plugins and theme functions have been included
	*
	*  @type	action (init)
	*  @date	14/09/17
	*  @since	1.0
	*
	*  @param	N/A
	*  @return	N/A
	*/
	
	function init() {
            
            // Load translations.
            load_plugin_textdomain( 'wpdpeges', false, dirname( plugin_basename( WPDPEGES_FILE ) ) . '/languages/' );
        }
        
        /*
	*  register_assets
	*
	*  This function will register scripts and styles
	*
	*  @type	function
	*  @date	14/09/2017
	*  @since	1.0
	*
	*  @param	n/a
	*  @return	n/a
	*/
	
	function register_assets() {
		
            // scripts
            

            // styles
            wp_register_style('wpdpeges-main', WPDPEGES_URL . 'assets/css/dpe_ges.css', array(), WPDPEGES_VERSION );            
		
	}
        
    }
    
    /*
    *  wpdpeges
    *
    *  The main function responsible for returning the one true wpdpeges Instance to functions everywhere.
    *
    *  @type	function
    *  @date	14/09/17
    *  @since	1.0
    *
    *  @param	N/A
    *  @return	(object)
    */

    function wpdpeges() {

            global $wpdpeges;

            if( !isset($wpdpeges) ) {

                    $wpdpeges = new wpdpeges();

                    $wpdpeges->initialize();

            }

            return $wpdpeges;

    }


    // initialize
    wpdpeges();
    
endif; // class_exists check

