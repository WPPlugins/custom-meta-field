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

class Custom_MF_Settings {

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
		add_action( 'admin_menu', array( $this, 'custom_mf_add_options_page' ) );
	}
	/**
	 * Add Options Page for Custom meta fields settings.
	 */
	public function custom_mf_add_options_page() {
		add_options_page(
			esc_html__('Custom Meta Fields', 'custom-meta-field'),
			esc_html__('Custom Meta Fields', 'custom-meta-field'),
			'manage_options',
			'custom_mf_settings',
			array( $this, 'custom_mf_callback' )
		);
	}
	/**
	 * Callback function for custom meta field options
	 */
	public function custom_mf_callback() {
		if ( isset( $_POST['submit_custom_mf_posttype_field'] ) ) {

			// Verify nonce.
			if ( ! isset( $_POST['custom_mf_settings_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['custom_mf_settings_nonce'] ) ), 'save_custom_mf_posttype_field' ) ) {
				die( esc_html__( 'Security check failed', 'custom-meta-field' ) );
			}

			// Sanitize and update options.
			$selected_post_types = isset( $_POST['custom_mf_posttype_field'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST['custom_mf_posttype_field'] ) ) : array();
			update_option( 'custom_mf_posttype_field', $selected_post_types );

			// Display success message.
			echo '<div class="updated-settings"><p>';
			esc_html_e( 'Settings saved.', 'custom-meta-field' );
			echo '</p></div>';
		}
		$saved_post_types = get_option( 'custom_mf_posttype_field', array() );
		?>
		<div class="wrap" bis_skin_checked="1">
			<h1><?php esc_html_e( 'Custom Fields Settings', 'custom-meta-field' ); ?></h1>
			<p><?php esc_html_e( 'Please select post types when you show custom meta fields:', 'custom-meta-field' ); ?></p>
				<form method="post">
				<?php wp_nonce_field( 'save_custom_mf_posttype_field', 'custom_mf_settings_nonce' ); ?>
					<ul>
						<?php
						$custom_mf_post_types = get_post_types(
							array(
								'public'  => true,
								'show_ui' => true,
							),
							'objects' 
						);

						$exclude = array( 'attachment' , 'elementor_library' , 'e-landing-page' );
						foreach ( $custom_mf_post_types as $custom_mf_post_type ) {
							if( !in_array( $custom_mf_post_type->name, $exclude ) ) {

								$checked = in_array( $custom_mf_post_type->name, $saved_post_types, true ) ? 'checked' : '';
								echo '<li><label><input type="checkbox" name="custom_mf_posttype_field[]" value="' . esc_attr( $custom_mf_post_type->name ) . '" ' . esc_attr( $checked ) . '>' . esc_html( $custom_mf_post_type->label ) . '</label></li>';

							}
						}
						?>
					</ul>
					<input type="submit" name="submit_custom_mf_posttype_field" class="button-primary" value="<?php esc_attr_e( 'Save Settings', 'custom-meta-field' ); ?>">
				</form>
			</div>
		<?php
	}
}
