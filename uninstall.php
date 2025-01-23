<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @link       https://wordpress.org
 * @since      1.0.0
 *
 * @package    Custom_MF
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Remove plugin settings when the plugin is uninstalled.
delete_option( 'custom_mf_posttype_field' ); // Updated option name with new prefix
