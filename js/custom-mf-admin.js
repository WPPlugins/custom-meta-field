jQuery(document).ready(function ($) {
  // Event handler for adding a new row

  function addRow(
    name = '',
    description = '',
    image = '',
    position = 'after',
    referenceRow = null
  ) {
    var row = `
            <tr class="custom-meta-row">
              <td class="custom-mf-row-handle order"></td>
					    <td><input type="text" placeholder="Title" name="TitleItem[]"></td>
					    <td><textarea name="TitleDescription[]" placeholder="Add your Text Here.." rows="4" cols="50"></textarea></td>
					    <td>
						    <input type="hidden" name="TitleImage[]" class="wpse_image_id">
                <div class="image-wrapper" style="max-width: 300px">
	    					  <img src="" class="empty-remove" alt="Selected Image"><br>
                  <div class="icon-overlay wpse_image_upload_button"><i class="fas fa-pencil-alt"></i></div>
                  <div class="icon-overlay wpse_image_remove_button"><i class="fa fa-times"></i></div>
                </div>
                <input type="button" class="button wpse_image_add_button add-image" value="Add Image">
              </td>
              <td class="custom-mf-row-handle">
                <button title="Add Row" class="add_row_before_button"><i class="fa fa-plus"></i></button>
                <button title="Remove Row" class="remove_row_button"><i class="fa fa-trash"></i></button>
              </td>
				    </tr>
        `;
    if (position === 'before' && referenceRow !== null) {
      jQuery(referenceRow).before(row);
    } else {
      jQuery('#custom-meta-box-wrapper tbody').append(row);
    }
    updateRowIndices();
  }

  function updateRowIndices() {
    jQuery('#custom-meta-box-wrapper tbody .custom-meta-row').each(function (
      index
    ) {
      jQuery(this)
        .find('.row-index')
        .text(index + 1);
    });
  }

  jQuery('#add-row').on('click', function (e) {
    e.preventDefault();
    addRow();
    if (jQuery('.custom-meta-row').length >= 1) {
      jQuery('#custom-meta-box-wrapper thead').show(); // Show the table header if there is at least one custom meta row
      jQuery('#remove-all-row').show(); // Show the "remove all" button if there is at least one custom meta row
    }
    return false;
  });

  jQuery(document).on('click', '.add_row_before_button', function (e) {
    e.preventDefault();
    addRow('', '', '', 'before', jQuery(this).closest('tr.custom-meta-row'));
    updateRowIndices();
  });

  // Event handler for removing a single row
  jQuery(document).on('click', '.remove_row_button', function (e) {
    e.preventDefault();
    updateRowIndices();
    jQuery(this).closest('tr.custom-meta-row').remove();
    if (jQuery('.custom-meta-row').length < 1) {
      jQuery('#remove-all-row').hide(); // Hide the "remove all" button if there is only one custom meta row left
    }
  });

  // Event handler for removing all rows except the empty row
  jQuery(document).on('click', '#remove-all-row', function (e) {
    e.preventDefault();
    jQuery('tr.custom-meta-row').remove(); // Remove all custom meta rows except the empty row
    jQuery('#custom-meta-box-wrapper thead').hide(); // Show the table header if there is at least one custom meta row
    updateRowIndices();
    jQuery('#remove-all-row').hide(); // Hide the "remove all" button
  });

  jQuery(document).on('click', '.wpse_image_add_button', function () {
    var mediaUploader = wp.media({
      frame: 'select',
      title: 'Select Image',
      multiple: false,
      library: { type: 'image' },
    });
    var $this = jQuery(this);
    var $imageIdInput = $this.siblings('.wpse_image_id');
    var $img = $this.siblings('div.image-wrapper').find('img.empty-remove');
    var $removebtn = $this
      .siblings('div.image-wrapper')
      .find('.wpse_image_remove_button');

    jQuery($img).show().removeClass('empty-remove'); // Show and remove the empty-remove class from the image
    jQuery($removebtn).removeClass('empty-remove'); // Show and remove the empty-remove class from the image

    mediaUploader.on('select', function () {
      var attachment = mediaUploader.state().get('selection').first().toJSON();
      $imageIdInput.val(attachment.id); // Set the image ID
      $img.attr('src', attachment.url); // Set the image source
      $this.addClass('empty-remove');
    });

    mediaUploader.open(); // Open the media uploader
  });

  // Event handler for uploading an image
  jQuery(document).on('click', '.wpse_image_upload_button', function () {
    var mediaUploader = wp.media({
      frame: 'select',
      title: 'Select Image',
      multiple: false,
      library: { type: 'image' },
    });
    var $this = jQuery(this);
    var $imageIdInput = $this.parent().siblings('.wpse_image_id');
    var $img = $this.siblings('img');

    jQuery($img).show().removeClass('empty-remove'); // Show and remove the empty-remove class from the image

    mediaUploader.on('select', function () {
      var attachment = mediaUploader.state().get('selection').first().toJSON();
      $imageIdInput.val(attachment.id); // Set the image ID
      $img.attr('src', attachment.url); // Set the image source
    });

    mediaUploader.open(); // Open the media uploader
  });

  // Event handler for removing an image
  jQuery(document).on('click', '.wpse_image_remove_button', function () {
    var $this = jQuery(this);
    var $imageIdInput = $this.parent().siblings('.wpse_image_id');
    var $img = $this.siblings('img');
    var $addButton = $this.parent().siblings('.wpse_image_add_button');

    $imageIdInput.val(''); // Clear the image ID
    $img.attr('src', ''); // Clear the image source
    jQuery(this).addClass('empty-remove'); // Hide the remove button
    jQuery($addButton).show().removeClass('empty-remove');
    jQuery($img).addClass('empty-remove'); // Show and remove the empty-remove class from the image
  });
  updateRowIndices();

  jQuery(function () {
    jQuery('.custom-meta-body').sortable();
  });
});
