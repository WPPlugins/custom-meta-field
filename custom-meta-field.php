<?php
/**
 * @wordpress-plugin
 * Plugin Name:       Custom Meta Field
 * Plugin URI:        https://wordpress.org/plugins/custom-meta-field
 * Description:       This plugin allows you to add custom meta fields to your WordPress posts, pages, and custom post types. Easily manage additional information with a user-friendly interface.
 * Version:           1.0.1
 * Requires PHP:      7.0
 * Author:            Megha Shah
 * Author URI:        https://profiles.wordpress.org/rathimegha/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       custom-meta-field
 * Domain Path:       /languages
 * 
 * @package           Custom_Meta_Field
 */

use Custom_MF\Config\Custom_MF_Config;

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

if ( ! defined( 'CUSTOM_MF_PLUGIN_URL' ) ) {
	define( 'CUSTOM_MF_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
}
if ( ! defined( 'CUSTOM_MF_ABSPATH' ) ) {
	define( 'CUSTOM_MF_ABSPATH', trailingslashit( plugin_dir_path( __FILE__ ) ) );
}
if ( ! defined( 'CUSTOM_MF_PLUGIN_DIR' ) ) {
	define( 'CUSTOM_MF_PLUGIN_DIR', CUSTOM_MF_ABSPATH );
}
if ( ! defined( 'CUSTOM_MF_PLUGIN_BASENAME' ) ) {
	define( 'CUSTOM_MF_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
}
if ( ! defined( 'CUSTOM_MF_VERSION' ) ) {
	define( 'CUSTOM_MF_VERSION', '1.0.0' );
}

if ( ! function_exists( 'custom_mf_plugin' ) ) {
	/**
	 * Custom Meta Field function.
	 */
	function custom_mf_plugin() {

		require_once CUSTOM_MF_ABSPATH . 'autoload.php';
		/**
		 * The code that runs during plugin activation.
		 * This action is documented in includes/class-custom-mf-activator.php
		 */

		if ( ! function_exists( 'custom_mf_activate' ) ) {
			/**
			 * The code that runs during plugin activation.
			 */
			function custom_mf_activate() {
				\Custom_MF\Core\Custom_MF_Activator::activate();
			}
			register_activation_hook( __FILE__, 'custom_mf_activate' );
		}
		/**
		 * The code that runs during plugin deactivation.
		 * This action is documented in includes/class-custom-mf-deactivator.php
		 */
		
		if ( ! function_exists( 'custom_mf_deactivate' ) ) {
			/**
			 * The code that runs during plugin deactivation.
			 */
			function custom_mf_deactivate() {
				\Custom_MF\Core\Custom_MF_Deactivator::deactivate();
			}
			register_deactivation_hook( __FILE__, 'custom_mf_deactivate' );
		}

		if ( ! function_exists( 'custom_mf_enqueue_custom_style' ) ) {
			/**
			 * Admin Enqueue Styles and Scripts.
			 */
			function custom_mf_enqueue_custom_style() {

				wp_register_style( 'custom-mf', CUSTOM_MF_PLUGIN_URL . 'css/custom-mf-admin.css', null, CUSTOM_MF_VERSION );
				wp_enqueue_style( 'custom-mf' );

				wp_register_script( 'custom-mf-solid-js', CUSTOM_MF_PLUGIN_URL . 'js/solid.js', array( 'jquery' ), '6.6.0', true );
				wp_enqueue_script( 'custom-mf-solid-js' );

				wp_register_script( 'custom-mf-fontawesome-js', CUSTOM_MF_PLUGIN_URL . 'js/fontawesome.js', array( 'jquery' ), '6.6.0', true );
				wp_enqueue_script( 'custom-mf-fontawesome-js' );

				$custom_mf_nonce = wp_create_nonce( 'custom_mf_ajax_nonce' );
				wp_register_script( 'custom-mf-custom-js', CUSTOM_MF_PLUGIN_URL . 'js/custom-mf-admin.js', array( 'jquery' ), CUSTOM_MF_VERSION, true );
				wp_enqueue_script( 'custom-mf-custom-js' );
				
				wp_enqueue_script( 'jquery-ui-sortable' );  
				
			}
			add_action( 'admin_enqueue_scripts', 'custom_mf_enqueue_custom_style' );
		}
		if( ! function_exists( 'custom_mf_action_links' ) ) {
					
			function custom_mf_action_links( $links ) {
				
				$url = 'options-general.php?page=custom_mf_settings';
				
				$settings_link = '<a href="'. esc_url( $url ) .'">'. esc_html__( 'Settings', 'custom-meta-field' ) .'</a>';
				
				array_unshift( $links, $settings_link );
				
				return $links;
			}

			add_filter( 'plugin_action_links_' . CUSTOM_MF_PLUGIN_BASENAME, 'custom_mf_action_links' );
		}	
		if ( ! function_exists( 'custom_mf_run' ) ) {
			/**
			 * Begins execution of the plugin.
			 *
			 * Since everything within the plugin is registered via hooks,
			 * then kicking off the plugin from this point in the file does
			 * not affect the page life cycle.
			 *
			 * @since    1.0.0
			 */
			function custom_mf_run() {
				return \Custom_MF\Custom_MF_Run::instance();
			}
			custom_mf_run();
		}
	}
}
add_action( 'plugins_loaded', 'custom_mf_plugin', 999 );
