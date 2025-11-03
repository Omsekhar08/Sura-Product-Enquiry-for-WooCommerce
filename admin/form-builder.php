<?php
if (!defined('ABSPATH')) {
    exit;
}

// Handle form field actions
if (isset($_POST['add_field'])) {
    // This will be handled via AJAX, but we can add a fallback here
}

// Get existing form fields
$form_builder = new SURA_Enquiry_Form_Builder();
$form_fields = $form_builder->get_form_fields();
$field_types = $form_builder->get_field_types();
?>

<div class="wrap">
    <h1><?php esc_html_e('Form Builder', 'sura-product-enquiry-for-woocommerce'); ?></h1>
    <p><?php esc_html_e('Create and customize your enquiry form by adding, editing, and reordering fields.', 'sura-product-enquiry-for-woocommerce'); ?></p>
    
    <div class="form-builder-container">
        <div class="form-builder-sidebar">
            <div class="add-field-panel">
                <h3><?php esc_html_e('Add New Field', 'sura-product-enquiry-for-woocommerce'); ?></h3>
                <form id="add-field-form">
                    <table class="form-table">
                        <tr>
                            <th><label for="field_type"><?php esc_html_e('Field Type', 'sura-product-enquiry-for-woocommerce'); ?></label></th>
                            <td>
                                <select name="field_type" id="field_type" required>
                                    <option value=""><?php esc_html_e('Select field type...', 'sura-product-enquiry-for-woocommerce'); ?></option>
                                    <?php foreach ($field_types as $type => $label): ?>
                                        <option value="<?php echo esc_attr($type); ?>"><?php echo esc_html($label); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="field_label"><?php esc_html_e('Field Label', 'sura-product-enquiry-for-woocommerce'); ?></label></th>
                            <td><input type="text" name="field_label" id="field_label" required></td>
                        </tr>
                        <tr>
                            <th><label for="field_name"><?php esc_html_e('Field Name', 'sura-product-enquiry-for-woocommerce'); ?></label></th>
                            <td>
                                <input type="text" name="field_name" id="field_name" required>
                                <p class="description"><?php esc_html_e('Unique identifier for this field (auto-generated from label)', 'sura-product-enquiry-for-woocommerce'); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="field_placeholder"><?php esc_html_e('Placeholder', 'sura-product-enquiry-for-woocommerce'); ?></label></th>
                            <td><input type="text" name="field_placeholder" id="field_placeholder"></td>
                        </tr>
                        <tr>
                            <th><label for="field_description"><?php esc_html_e('Description', 'sura-product-enquiry-for-woocommerce'); ?></label></th>
                            <td><input type="text" name="field_description" id="field_description"></td>
                        </tr>
                        <tr class="field-options-row" style="display: none;">
                            <th><label for="field_options"><?php esc_html_e('Options', 'sura-product-enquiry-for-woocommerce'); ?></label></th>
                            <td>
                                <textarea name="field_options" id="field_options" rows="4"></textarea>
                                <p class="description"><?php esc_html_e('For select, radio, or checkbox fields. One option per line.', 'sura-product-enquiry-for-woocommerce'); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th></th>
                            <td>
                                <label>
                                    <input type="checkbox" name="is_required" id="is_required">
                                    <?php esc_html_e('Required Field', 'sura-product-enquiry-for-woocommerce'); ?>
                                </label>
                            </td>
                        </tr>
                    </table>
                    <p class="submit">
                        <button type="submit" class="button button-primary"><?php esc_html_e('Add Field', 'sura-product-enquiry-for-woocommerce'); ?></button>
                    </p>
                </form>
            </div>

            <!-- Form Settings -->
            <div class="form-settings-panel" style="margin-top: 30px;">
                <h3><?php esc_html_e('Form Settings', 'sura-product-enquiry-for-woocommerce'); ?></h3>
                <form id="form-settings-form" method="post">
                    <?php wp_nonce_field('form_settings_nonce'); ?>
                    <table class="form-table">
                        <tr>
                            <th><label for="form_title"><?php esc_html_e('Form Title', 'sura-product-enquiry-for-woocommerce'); ?></label></th>
                            <td><input type="text" name="form_title" id="form_title" value="<?php echo esc_attr(get_option('sura_enquiry_form_title', 'Product Enquiry')); ?>" class="regular-text"></td>
                        </tr>
                        <tr>
                            <th><label for="form_description"><?php esc_html_e('Form Description', 'sura-product-enquiry-for-woocommerce'); ?></label></th>
                            <td><textarea name="form_description" id="form_description" rows="3" class="large-text"><?php echo esc_textarea(get_option('sura_enquiry_form_description', '')); ?></textarea></td>
                        </tr>
                    </table>
                    <p class="submit">
                        <button type="submit" name="save_form_settings" class="button button-secondary"><?php esc_html_e('Save Form Settings', 'sura-product-enquiry-for-woocommerce'); ?></button>
                    </p>
                </form>
            </div>
        </div>
        
        <div class="form-builder-main">
            <div class="form-preview-panel">
                <h3><?php esc_html_e('Form Preview', 'sura-product-enquiry-for-woocommerce'); ?></h3>
                <div id="form-preview">
                    <?php echo wp_kses_post($form_builder->render_form_preview()); ?>
                </div>
            </div>
            
            <div class="form-fields-panel">
                <h3><?php esc_html_e('Form Fields', 'sura-product-enquiry-for-woocommerce'); ?></h3>
                <div id="form-fields-list">
                    <?php if (empty($form_fields)): ?>
                        <p><?php esc_html_e('No fields added yet. Use the sidebar to add your first field.', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    <?php else: ?>
                        <div class="fields-list">
                            <?php foreach ($form_fields as $field): ?>
                                <div class="field-item" data-field-id="<?php echo esc_attr($field->id); ?>">
                                    <div class="field-header">
                                        <span class="field-label"><?php echo esc_html($field->field_label); ?></span>
                                        <span class="field-type"><?php echo esc_html($field_types[$field->field_type] ?? $field->field_type); ?></span>
                                        <div class="field-actions">
                                            <button type="button" class="button button-small edit-field" data-field-id="<?php echo esc_attr($field->id); ?>">
                                                <?php esc_html_e('Edit', 'sura-product-enquiry-for-woocommerce'); ?>
                                            </button>
                                            <button type="button" class="button button-small delete-field" data-field-id="<?php echo esc_attr($field->id); ?>">
                                                <?php esc_html_e('Delete', 'sura-product-enquiry-for-woocommerce'); ?>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="field-details">
                                        <small>
                                            <?php if ($field->is_required): ?>
                                                <span class="required-badge"><?php esc_html_e('Required', 'sura-product-enquiry-for-woocommerce'); ?></span>
                                            <?php endif; ?>
                                            <?php if ($field->field_placeholder): ?>
                                                <?php /* translators: %s is the placeholder text for a field */ ?>
                                                <span class="placeholder-text"><?php echo esc_html(sprintf(__('Placeholder: %s', 'sura-product-enquiry-for-woocommerce'), $field->field_placeholder)); ?></span>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Field Modal -->
<div id="edit-field-modal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3><?php esc_html_e('Edit Field', 'sura-product-enquiry-for-woocommerce'); ?></h3>
        <form id="edit-field-form">
            <input type="hidden" name="field_id" id="edit_field_id">
            <table class="form-table">
                <tr>
                    <th><label for="edit_field_label"><?php esc_html_e('Field Label', 'sura-product-enquiry-for-woocommerce'); ?></label></th>
                    <td><input type="text" name="field_label" id="edit_field_label" required></td>
                </tr>
                <tr>
                    <th><label for="edit_field_placeholder"><?php esc_html_e('Placeholder', 'sura-product-enquiry-for-woocommerce'); ?></label></th>
                    <td><input type="text" name="field_placeholder" id="edit_field_placeholder"></td>
                </tr>
                <tr>
                    <th><label for="edit_field_description"><?php esc_html_e('Description', 'sura-product-enquiry-for-woocommerce'); ?></label></th>
                    <td><input type="text" name="field_description" id="edit_field_description"></td>
                </tr>
                <tr class="edit-field-options-row" style="display: none;">
                    <th><label for="edit_field_options"><?php esc_html_e('Options', 'sura-product-enquiry-for-woocommerce'); ?></label></th>
                    <td>
                        <textarea name="field_options" id="edit_field_options" rows="4"></textarea>
                        <p class="description"><?php esc_html_e('For select, radio, or checkbox fields. One option per line.', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th></th>
                    <td>
                        <label>
                            <input type="checkbox" name="is_required" id="edit_is_required">
                            <?php esc_html_e('Required Field', 'sura-product-enquiry-for-woocommerce'); ?>
                        </label>
                    </td>
                </tr>
            </table>
            <p class="submit">
                <button type="submit" class="button button-primary"><?php esc_html_e('Update Field', 'sura-product-enquiry-for-woocommerce'); ?></button>
                <button type="button" class="button cancel-edit"><?php esc_html_e('Cancel', 'sura-product-enquiry-for-woocommerce'); ?></button>
            </p>
        </form>
    </div>
</div>

<style>
.form-builder-container {
    display: flex;
    gap: 30px;
    margin-top: 20px;
}

.form-builder-sidebar {
    flex: 0 0 350px;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.form-builder-main {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.form-preview-panel,
.form-fields-panel {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.field-item {
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 15px;
    margin-bottom: 10px;
    background: #f9f9f9;
}

.field-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

.field-label {
    font-weight: bold;
    color: #333;
}

.field-type {
    background: #007cba;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.8em;
}

.field-actions {
    display: flex;
    gap: 5px;
}

.required-badge {
    background: #dc3545;
    color: white;
    padding: 2px 6px;
    border-radius: 10px;
    font-size: 0.7em;
    margin-right: 10px;
}

.placeholder-text {
    color: #666;
    font-style: italic;
}

.modal {
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}

.modal-content {
    background-color: #fff;
    margin: 5% auto;
    padding: 20px;
    border-radius: 8px;
    width: 80%;
    max-width: 600px;
    position: relative;
}

.close {
    position: absolute;
    right: 20px;
    top: 15px;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover {
    color: #007cba;
}
</style>

<script>
jQuery(document).ready(function($) {
    // Field type change handler
    $('#field_type').change(function() {
        var fieldType = $(this).val();
        if (fieldType === 'select' || fieldType === 'radio' || fieldType === 'checkbox') {
            $('.field-options-row').show();
        } else {
            $('.field-options-row').hide();
        }
    });
    
    // Auto-generate field name from label
    $('#field_label').on('input', function() {
        var label = $(this).val();
        var name = label.toLowerCase().replace(/[^a-z0-9]/g, '_');
        $('#field_name').val(name);
    });
    
    // Add field form submission
    $('#add-field-form').submit(function(e) {
        e.preventDefault();
        
        var formData = $(this).serialize();
        formData += '&action=add_form_field&nonce=' + '<?php echo esc_attr(wp_create_nonce('add_form_field_nonce')); ?>';
        
        $.post(ajaxurl, formData, function(response) {
            if (response.success) {
                location.reload();
            } else {
                alert(response.data.message || 'Error adding field');
            }
        });
    });
    
    // Edit field functionality
    $('.edit-field').click(function() {
        var fieldId = $(this).data('field-id');
        
        // Load field data via AJAX
        $.post(ajaxurl, {
            action: 'get_form_field',
            field_id: fieldId,
            nonce: '<?php echo esc_attr(wp_create_nonce('get_form_field_nonce')); ?>'
        }, function(response) {
            if (response.success) {
                var field = response.data.field;
                $('#edit_field_id').val(field.id);
                $('#edit_field_label').val(field.field_label);
                $('#edit_field_placeholder').val(field.field_placeholder);
                $('#edit_field_description').val(field.field_description);
                $('#edit_field_options').val(field.field_options);
                $('#edit_is_required').prop('checked', field.is_required == 1);
                
                if (field.field_type === 'select' || field.field_type === 'radio' || field.field_type === 'checkbox') {
                    $('.edit-field-options-row').show();
                }
                
                $('#edit-field-modal').show();
            }
        });
    });
    
    // Close modal
    $('.close, .cancel-edit').click(function() {
        $('#edit-field-modal').hide();
    });
    
    // Update field form submission
    $('#edit-field-form').submit(function(e) {
        e.preventDefault();
        
        var formData = $(this).serialize();
        formData += '&action=update_form_field&nonce=' + '<?php echo esc_attr(wp_create_nonce('update_form_field_nonce')); ?>';
        
        $.post(ajaxurl, formData, function(response) {
            if (response.success) {
                location.reload();
            } else {
                alert(response.data.message || 'Error updating field');
            }
        });
    });
    
    // Delete field
    $('.delete-field').click(function() {
        if (confirm('<?php esc_html_e('Are you sure you want to delete this field?', 'sura-product-enquiry-for-woocommerce'); ?>')) {
            var fieldId = $(this).data('field-id');
            
            $.post(ajaxurl, {
                action: 'delete_form_field',
                field_id: fieldId,
                nonce: '<?php echo esc_attr(wp_create_nonce('delete_form_field_nonce')); ?>'
            }, function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    alert(response.data.message || 'Error deleting field');
                }
            });
        }
    });
});
</script>

<?php
// Handle form settings save
if (isset($_POST['save_form_settings']) && isset($_POST['_wpnonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), 'form_settings_nonce')) {
    update_option('sura_enquiry_form_title', sanitize_text_field($_POST['form_title']));
    update_option('sura_enquiry_form_description', sanitize_textarea_field($_POST['form_description']));
    echo '<div class="notice notice-success"><p>' . esc_html__('Form settings saved!', 'sura-product-enquiry-for-woocommerce') . '</p></div>';
}
?>
