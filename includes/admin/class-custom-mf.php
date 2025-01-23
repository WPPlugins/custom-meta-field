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

class Custom_MF {

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'custom_mf_add_meta_box' ) );
		add_action( 'save_post', array( $this, 'custom_mf_save_fields' ) );
	}

	/**
	 * Adds a custom meta box to the post edit screen.
	 *
	 * @since    1.0.0
	 */
	public function custom_mf_add_meta_box() {
		$custom_mf_posttype_field = get_option( 'custom_mf_posttype_field', array() );
		if( ! empty( $custom_mf_posttype_field ) ) {
			add_meta_box(
				'custom-mp-group',
				esc_html__( 'Custom Meta Fields', 'custom-meta-field' ), // Title
				array( $this, 'custom_mf_meta_box_fields' ), // Callback function
				$custom_mf_posttype_field, // Post type
				'normal', // Context
				'core' // Priority
			);
		}
	}

	/**
	 * Outputs the content of the custom meta box.
	 *
	 * @since    1.0.0
	 */
	public function custom_mf_meta_box_fields( $post ) {
		wp_nonce_field( 'custom_mf_meta_box_nonce', 'custom_mf_meta_box_nonce' );
		$custom_mfs = get_post_meta( $post->ID, 'custom_mfs', true );
		?>
			<table id="custom-meta-box-wrapper" class="form-table">
					<thead style="display: <?php echo $custom_mfs ? 'table-header-group' : 'none'; ?>">
					<tr>
					<th class="custom-mf-row-handle"></th>
					<th><?php esc_html_e( 'Name', 'custom-meta-field' ); ?></th>
					<th><?php esc_html_e( 'Description', 'custom-meta-field' ); ?></th>
					<th><?php esc_html_e( 'Image', 'custom-meta-field' ); ?></th>
					<th class="custom-mf-row-handle"></th>
					</tr>
				</thead>
				<tbody class="custom-meta-body">
				<?php
				if ( $custom_mfs ) :
					foreach ( $custom_mfs as $index => $field ) {
						$title_description = esc_textarea( $field['TitleDescription'] );
						$image_id = isset( $field['TitleImage'] ) ? esc_attr( $field['TitleImage'] ) : '';
						$image_url = wp_get_attachment_image_url( $image_id, '' );
						$image_class = ( $image_url ) ? '' : 'empty-remove';
						$add_image_class = ( $image_url ) ? 'empty-remove' : '';
						
						?>
						<tr class="custom-meta-row">
							<td class="custom-mf-row-handle order"></td>
							<td><input type="text" placeholder="<?php esc_attr_e( 'Title', 'custom-meta-field' ); ?>" name="TitleItem[]" value="<?php echo esc_attr( $field['TitleItem'] ); ?>" /></td>
							<td><textarea name="TitleDescription[]" placeholder="<?php esc_attr_e( 'Add your Text Here..', 'custom-meta-field' ); ?>" rows="4" cols="50"><?php echo esc_textarea( $title_description ); ?></textarea></td>
							<td>
								<input type="hidden" name="TitleImage[]" class="wpse_image_id" value="<?php echo esc_attr( $field['TitleImage'] ); ?>">
								<div class="image-wrapper" style="max-width: 300px">
										<img class="<?php echo esc_attr( $image_class ); ?>" src="<?php echo esc_url( $image_url ); ?>" alt="<?php esc_attr_e( 'Selected Image', 'custom-meta-field' ); ?>"><br>
										<div class="icon-overlay wpse_image_upload_button"><i class="fas fa-pencil-alt"></i></div>
										<div class="icon-overlay wpse_image_remove_button"><i class="fa fa-times"></i></div>
								</div>
								<input type="button" class="button wpse_image_add_button add-image <?php echo esc_attr( $add_image_class ); ?>" value="<?php esc_attr_e( 'Add Image', 'custom-meta-field' ); ?>">	
							</td>
							<td class="custom-mf-row-handle">
							<button title="<?php esc_attr_e( 'Add Row', 'custom-meta-field' ); ?>" class="add_row_before_button"><i class="fa fa-plus"></i></button>
							<button title="<?php esc_attr_e( 'Remove Row', 'custom-meta-field' ); ?>" class="remove_row_button"><i class="fa fa-trash"></i></button>
							</td>
						</tr>
						<?php
					}
				endif;
				?>
				</tbody>
			</table>
			<button class="button button-primary button-large" id="add-row"><?php esc_attr_e( 'Add Row', 'custom-meta-field' ); ?></button>
			<?php if ( ! empty( $custom_mfs ) ) { ?>
				<button class="button button-primary button-large" id="remove-all-row"><?php esc_attr_e( 'Remove All', 'custom-meta-field' ); ?></button>
			<?php } ?>
		<?php
	}

	/**
	 * Saves the custom fields when the post is saved.
	 *
	 * @since    1.0.0
	 * @param    int $post_id The ID of the post being saved.
	 */
	public function custom_mf_save_fields ( $post_id ) {
		// Verify nonce.
		$nonce = isset( $_POST['custom_mf_meta_box_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['custom_mf_meta_box_nonce'] ) ) : '';
		if ( ! $nonce || ! wp_verify_nonce( $nonce, 'custom_mf_meta_box_nonce' ) )
			return;

		// Check for autosave.
		if (defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
			return;

		// Check user permissions.
		if ( ! current_user_can( 'edit_post', $post_id ) )
			return;

		$old = get_post_meta( $post_id, 'custom_mfs', true );
		$new = array();

		$title_item = isset( $_POST['TitleItem'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST['TitleItem'] ) ) : array();
		$title_description = isset( $_POST['TitleDescription'] ) ? array_map( 'sanitize_textarea_field', wp_unslash( $_POST['TitleDescription'] ) ) : array();
		$title_image = isset( $_POST['TitleImage'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST['TitleImage'] ) ) : array();
		$count = count( $title_item );

		for ( $i = 0; $i < $count; $i++ ) {
			if ( ! empty( $title_item[ $i ] ) ) {
				$new[ $i ]['TitleItem'] = wp_strip_all_tags( stripslashes( $title_item[ $i ] ) );
				$new[ $i ]['TitleDescription'] = wp_kses_post( stripslashes( $title_description[ $i ] ) );
				$new[ $i ]['TitleImage'] = sanitize_text_field( stripslashes( $title_image[ $i ] ) );
			}
		}

		if ( ! empty( $new ) && $new !== $old )
			update_post_meta( $post_id, 'custom_mfs', $new );
		elseif ( empty( $new ) && $old )
			delete_post_meta( $post_id, 'custom_mfs', $old );
	}
}
