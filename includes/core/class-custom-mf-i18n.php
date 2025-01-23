<?php
/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    Custom_MF
 * @subpackage Custom_MF/core
 */

namespace Custom_MF\Core;

class Custom_MF_I18n {
	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {

		load_plugin_textdomain(
			'custom-meta-field',
			false,
			CUSTOM_MF_PLUGIN_DIR . '/languages/'
		);
	}
}
