<?php
if (!defined('ABSPATH')) {
    exit;
}

class SURA_Enquiry_Form_Builder {
    
    public function __construct() {
        add_action('wp_ajax_add_form_field', array($this, 'add_form_field'));
        add_action('wp_ajax_update_form_field', array($this, 'update_form_field'));
        add_action('wp_ajax_delete_form_field', array($this, 'delete_form_field'));
        add_action('wp_ajax_update_form_field_order', array($this, 'update_form_field_order'));
        add_action('wp_ajax_duplicate_form_field', array($this, 'duplicate_form_field'));
    }
    
    public function get_form_fields() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sura_enquiry_form_fields';
        return $wpdb->get_results("SELECT * FROM $table_name WHERE is_active = 1 ORDER BY field_order ASC");
    }
    
    public function get_field_types() {
        return array(
            'text' => esc_html__('Text Input', 'sura-product-enquiry-for-woocommerce'),
            'email' => esc_html__('Email', 'sura-product-enquiry-for-woocommerce'),
            'tel' => esc_html__('Phone', 'sura-product-enquiry-for-woocommerce'),
            'textarea' => esc_html__('Textarea', 'sura-product-enquiry-for-woocommerce'),
            'select' => esc_html__('Dropdown', 'sura-product-enquiry-for-woocommerce'),
            'radio' => esc_html__('Radio Buttons', 'sura-product-enquiry-for-woocommerce'),
            'checkbox' => esc_html__('Checkboxes', 'sura-product-enquiry-for-woocommerce'),
            'number' => esc_html__('Number', 'sura-product-enquiry-for-woocommerce'),
            'date' => esc_html__('Date', 'sura-product-enquiry-for-woocommerce'),
            'url' => esc_html__('URL', 'sura-product-enquiry-for-woocommerce'),
            'file' => esc_html__('File Upload', 'sura-product-enquiry-for-woocommerce'),
            'hidden' => esc_html__('Hidden Field', 'sura-product-enquiry-for-woocommerce')
        );
    }
    
    public function add_form_field() {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => esc_html__('Insufficient permissions', 'sura-product-enquiry-for-woocommerce')));
        }
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        if (!wp_verify_nonce($nonce, 'add_form_field_nonce')) {
            wp_send_json_error(array('message' => esc_html__('Security check failed', 'sura-product-enquiry-for-woocommerce')));
        }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'sura_enquiry_form_fields';
        
        $field_data = array(
            'field_name' => sanitize_title($_POST['field_name']),
            'field_label' => sanitize_text_field($_POST['field_label']),
            'field_type' => sanitize_text_field($_POST['field_type']),
            'field_options' => sanitize_textarea_field($_POST['field_options'] ?? ''),
            'is_required' => isset($_POST['is_required']) ? 1 : 0,
            'field_order' => intval($_POST['field_order'] ?? 0),
            'field_placeholder' => sanitize_text_field($_POST['field_placeholder'] ?? ''),
            'field_description' => sanitize_text_field($_POST['field_description'] ?? '')
        );
        
        $result = $wpdb->insert($table_name, $field_data);
        
        if ($result) {
            wp_send_json_success(array(
                'message' => esc_html__('Field added successfully!', 'sura-product-enquiry-for-woocommerce'),
                'field_id' => $wpdb->insert_id
            ));
        } else {
            wp_send_json_error(array('message' => esc_html__('Failed to add field.', 'sura-product-enquiry-for-woocommerce')));
        }
    }
    
    public function update_form_field() {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => esc_html__('Insufficient permissions', 'sura-product-enquiry-for-woocommerce')));
        }
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        if (!wp_verify_nonce($nonce, 'update_form_field_nonce')) {
            wp_send_json_error(array('message' => esc_html__('Security check failed', 'sura-product-enquiry-for-woocommerce')));
        }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'sura_enquiry_form_fields';
        
        $field_id = intval($_POST['field_id']);
        $field_data = array(
            'field_name' => sanitize_title($_POST['field_name']),
            'field_label' => sanitize_text_field($_POST['field_label']),
            'field_type' => sanitize_text_field($_POST['field_type']),
            'field_options' => sanitize_textarea_field($_POST['field_options'] ?? ''),
            'is_required' => isset($_POST['is_required']) ? 1 : 0,
            'field_placeholder' => sanitize_text_field($_POST['field_placeholder'] ?? ''),
            'field_description' => sanitize_text_field($_POST['field_description'] ?? '')
        );
        
        $result = $wpdb->update($table_name, $field_data, array('id' => $field_id));
        
        if ($result !== false) {
            wp_send_json_success(array('message' => esc_html__('Field updated successfully!', 'sura-product-enquiry-for-woocommerce')));
        } else {
            wp_send_json_error(array('message' => esc_html__('Failed to update field.', 'sura-product-enquiry-for-woocommerce')));
        }
    }
    
    public function delete_form_field() {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => esc_html__('Insufficient permissions', 'sura-product-enquiry-for-woocommerce')));
        }
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        if (!wp_verify_nonce($nonce, 'delete_form_field_nonce')) {
            wp_send_json_error(array('message' => esc_html__('Security check failed', 'sura-product-enquiry-for-woocommerce')));
        }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'sura_enquiry_form_fields';
        
        $field_id = intval($_POST['field_id']);
        $result = $wpdb->delete($table_name, array('id' => $field_id), array('%d'));
        
        if ($result) {
            wp_send_json_success(array('message' => esc_html__('Field deleted successfully!', 'sura-product-enquiry-for-woocommerce')));
        } else {
            wp_send_json_error(array('message' => esc_html__('Failed to delete field.', 'sura-product-enquiry-for-woocommerce')));
        }
    }
    
    public function update_form_field_order() {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => esc_html__('Insufficient permissions', 'sura-product-enquiry-for-woocommerce')));
        }
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        if (!wp_verify_nonce($nonce, 'update_form_field_order_nonce')) {
            wp_send_json_error(array('message' => esc_html__('Security check failed', 'sura-product-enquiry-for-woocommerce')));
        }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'sura_enquiry_form_fields';
        
        $field_orders = array_map('intval', $_POST['field_orders']);
        
        foreach ($field_orders as $field_id => $order) {
            $wpdb->update($table_name, array('field_order' => $order), array('id' => $field_id));
        }
        
        wp_send_json_success(array('message' => esc_html__('Field order updated successfully!', 'sura-product-enquiry-for-woocommerce')));
    }
    
    public function duplicate_form_field() {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => esc_html__('Insufficient permissions', 'sura-product-enquiry-for-woocommerce')));
        }
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        if (!wp_verify_nonce($nonce, 'duplicate_form_field_nonce')) {
            wp_send_json_error(array('message' => esc_html__('Security check failed', 'sura-product-enquiry-for-woocommerce')));
        }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'sura_enquiry_form_fields';
        
        $field_id = intval($_POST['field_id']);
        $original_field = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $field_id));
        
        if (!$original_field) {
            wp_send_json_error(array('message' => esc_html__('Field not found.', 'sura-product-enquiry-for-woocommerce')));
        }
        
        $duplicate_data = array(
            'field_name' => $original_field->field_name . '_copy',
            'field_label' => $original_field->field_label . ' (Copy)',
            'field_type' => $original_field->field_type,
            'field_options' => $original_field->field_options,
            'is_required' => $original_field->is_required,
            'field_order' => $original_field->field_order + 1,
            'field_placeholder' => $original_field->field_placeholder,
            'field_description' => $original_field->field_description
        );
        
        $result = $wpdb->insert($table_name, $duplicate_data);
        
        if ($result) {
            wp_send_json_success(array(
                'message' => esc_html__('Field duplicated successfully!', 'sura-product-enquiry-for-woocommerce'),
                'field_id' => $wpdb->insert_id
            ));
        } else {
            wp_send_json_error(array('message' => esc_html__('Failed to duplicate field.', 'sura-product-enquiry-for-woocommerce')));
        }
    }
    
    public function render_form_field($field) {
        $html = '<div class="form-group">';
        $html .= '<label for="' . esc_attr($field->field_name) . '">' . esc_html($field->field_label);
        if ($field->is_required) {
            $html .= ' *';
        }
        $html .= '</label>';
        
        switch ($field->field_type) {
            case 'text':
            case 'email':
            case 'tel':
            case 'number':
            case 'url':
                $html .= '<input type="' . esc_attr($field->field_type) . '" name="' . esc_attr($field->field_name) . '" id="' . esc_attr($field->field_name) . '"';
                if ($field->is_required) {
                    $html .= ' required';
                }
                if (!empty($field->field_placeholder)) {
                    $html .= ' placeholder="' . esc_attr($field->field_placeholder) . '"';
                }
                $html .= '>';
                break;
                
            case 'textarea':
                $html .= '<textarea name="' . esc_attr($field->field_name) . '" id="' . esc_attr($field->field_name) . '" rows="4"';
                if ($field->is_required) {
                    $html .= ' required';
                }
                if (!empty($field->field_placeholder)) {
                    $html .= ' placeholder="' . esc_attr($field->field_placeholder) . '"';
                }
                $html .= '></textarea>';
                break;
                
            case 'select':
                $html .= '<select name="' . esc_attr($field->field_name) . '" id="' . esc_attr($field->field_name) . '"';
                if ($field->is_required) {
                    $html .= ' required';
                }
                $html .= '>';
                $html .= '<option value="">' . esc_html__('Select an option', 'sura-product-enquiry-for-woocommerce') . '</option>';
                
                if (!empty($field->field_options)) {
                    $options = explode("\n", $field->field_options);
                    foreach ($options as $option) {
                        $option = trim($option);
                        if (!empty($option)) {
                            $html .= '<option value="' . esc_attr($option) . '">' . esc_html($option) . '</option>';
                        }
                    }
                }
                $html .= '</select>';
                break;
                
            case 'radio':
                if (!empty($field->field_options)) {
                    $options = explode("\n", $field->field_options);
                    foreach ($options as $option) {
                        $option = trim($option);
                        if (!empty($option)) {
                            $html .= '<label><input type="radio" name="' . esc_attr($field->field_name) . '" value="' . esc_attr($option) . '"';
                            if ($field->is_required) {
                                $html .= ' required';
                            }
                            $html .= '> ' . esc_html($option) . '</label><br>';
                        }
                    }
                }
                break;
                
            case 'checkbox':
                if (!empty($field->field_options)) {
                    $options = explode("\n", $field->field_options);
                    foreach ($options as $option) {
                        $option = trim($option);
                        if (!empty($option)) {
                            $html .= '<label><input type="checkbox" name="' . esc_attr($field->field_name) . '[]" value="' . esc_attr($option) . '"> ' . esc_html($option) . '</label><br>';
                        }
                    }
                }
                break;
                
            case 'date':
                $html .= '<input type="date" name="' . esc_attr($field->field_name) . '" id="' . esc_attr($field->field_name) . '"';
                if ($field->is_required) {
                    $html .= ' required';
                }
                $html .= '>';
                break;
                
            case 'file':
                $html .= '<input type="file" name="' . esc_attr($field->field_name) . '" id="' . esc_attr($field->field_name) . '"';
                if ($field->is_required) {
                    $html .= ' required';
                }
                $html .= '>';
                break;
                
            case 'hidden':
                $html .= '<input type="hidden" name="' . esc_attr($field->field_name) . '" id="' . esc_attr($field->field_name) . '" value="">';
                break;
        }
        
        if (!empty($field->field_description)) {
            $html .= '<small class="description">' . esc_html($field->field_description) . '</small>';
        }
        
        $html .= '</div>';
        
        return $html;
    }
    
    public function render_form_preview() {
        $fields = $this->get_form_fields();
        $html = '<form class="sura-enquiry-form-preview">';
        
        foreach ($fields as $field) {
            $html .= $this->render_form_field($field);
        }
        
        $html .= '<button type="submit" class="sura-enquiry-submit">' . esc_html__('Submit', 'sura-product-enquiry-for-woocommerce') . '</button>';
        $html .= '</form>';
        
        return $html;
    }
}
