<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Custom_MF
 * @subpackage Custom_MF/admin
 */

namespace Custom_MF\Admin;

use Custom_MF\Helper\Custom_MF_Loader;
use Custom_MF\Config\Custom_MF_Config;
use Custom_MF\Admin\Custom_MF_Settings;
class Custom_MF_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	protected $plugin_name = Custom_MF_Config::PLUGIN_NAME;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	protected $version = Custom_MF_Config::PLUGIN_VERSION;

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      Custom_MF_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param string $plugin_name The name of this plugin.
	 * @param string $version The version of this plugin.
	 */
	public function __construct() {

		$this->loader = new Custom_MF_Loader();

		$this->loader->run();

		$this->loader = new Custom_MF();

		$this->loader = new Custom_MF_Settings();
	}
}
