<?php
/**
 * Define the config const
 *
 * @since      1.0.0
 *
 * @package    Custom_MF
 * @subpackage Custom_MF\config
 */

namespace Custom_MF\Config;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Custom_MF_Config {

	const PLUGIN_NAME = 'Custom_MF';
	const PLUGIN_VERSION = '1.0';
	const WC_MIN_PLUGIN_VERSION = '1.0';
	const WC_TAB_NAME = 'test';
}
