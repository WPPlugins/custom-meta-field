<?php
/**
 * The core plugin class.
 *
 * @package    Custom_MF
 * @version      1.0.0
 */

namespace Custom_MF;

use Custom_MF\Helper\Custom_MF_Loader;
use Custom_MF\Config\Custom_MF_Config;
use Custom_MF\Core\Custom_MF_i18n;
use Custom_MF\Admin\Custom_MF_Admin;

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    Custom_MF
 * @subpackage Custom_MF/includes
 */
class Custom_MF_Run {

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
	 * Fired during plugin activation.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      Custom_MF_Activator    $activator    Defines all code necessary to run during the plugin's activation.
	 */
	public $activator;

	/**
	 * Fired during plugin deactivation.
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   public
	 * @var      Custom_MF_Deactivator    $deactivator    Defines all code necessary to run during the plugin's deactivation.
	 */
	public $deactivator;
	
	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name = Custom_MF_Config::PLUGIN_NAME;
	
	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version = Custom_MF_Config::PLUGIN_VERSION;
	
	/**
	 * Min required WC version.
	 *
	 * @var string
	 */
	private $wc_min_version = Custom_MF_Config::WC_MIN_PLUGIN_VERSION;

	/**
	 * The single instance of the class.
	 *
	 * @var WC_Custom_MF
	 */
	protected static $_instance = null;
	
	/**
	 * Tab name for settings.
	 *
	 * @var WC_Custom_MF
	 */
	protected $tab_name = Custom_MF_Config::WC_TAB_NAME;
	
	/**
	 * @var $request
	 */
	protected $request;
	
	/**
	 * Main WC_InstaView instance. Ensures only one instance is loaded or can be loaded - @see 'WC_Custom_MF()'.
	 *
	 * @static
	 * @return  WC_Custom_MF
	 */
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {

		add_option( 'custom_mf_posttype_field', array('post') );
		
		// Initialize object for actions and filters hooks.
		$this->loader = new Custom_MF_Loader();

		// Initialize languages translations.
		$this->set_locale_lang();

		// Load Admin Settings.
		$admin_setting = new Custom_MF_Admin();
	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the Custom_MF_i18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function set_locale_lang() {

		$plugin_i18n = new Custom_MF_i18n();

		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );

	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
		$this->loader->run();
	}

}
