<?php
if (!defined('ABSPATH')) {
    exit;
}

class SURA_Enquiry_Admin {
    
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('wp_ajax_save_custom_css', array($this, 'save_custom_css'));
        add_action('wp_ajax_get_form_preview', array($this, 'get_form_preview'));
        add_action('wp_ajax_send_test_enquiry_email', array($this, 'send_test_email'));
        add_action('wp_ajax_get_enquiry_details', array($this, 'get_enquiry_details'));
        add_action('wp_ajax_get_form_field', array($this, 'get_form_field'));
    }
    
    public function add_admin_menu() {
        add_menu_page(
            'Product Enquiry Pro',
            'Product Enquiry',
            'manage_options',
            'product-enquiry-pro',
            array($this, 'admin_dashboard'),
            'dashicons-email-alt',
            30
        );
        
        add_submenu_page(
            'product-enquiry-pro',
            'Email Settings',
            'Email Settings',
            'manage_options',
            'product-enquiry-email',
            array($this, 'email_settings_page')
        );
        
        add_submenu_page(
            'product-enquiry-pro',
            'Form Builder',
            'Form Builder',
            'manage_options',
            'product-enquiry-form-builder',
            array($this, 'form_builder_page')
        );
        
        add_submenu_page(
            'product-enquiry-pro',
            'Style Customizer',
            'Style Customizer',
            'manage_options',
            'product-enquiry-styles',
            array($this, 'styles_page')
        );
        
        add_submenu_page(
            'product-enquiry-pro',
            'Captcha Settings',
            'Captcha Settings',
            'manage_options',
            'product-enquiry-captcha',
            array($this, 'captcha_settings_page')
        );
        
        add_submenu_page(
            'product-enquiry-pro',
            'General Settings',
            'General Settings',
            'manage_options',
            'product-enquiry-settings',
            array($this, 'general_settings_page')
        );
        
        add_submenu_page(
            'product-enquiry-pro',
            'Enquiry List',
            'Enquiry List',
            'manage_options',
            'product-enquiry-list',
            array($this, 'enquiry_list_page')
        );
    }
    
    public function register_settings() {
        // === Email Settings ===
        register_setting('sura_enquiry_email_settings', 'sura_enquiry_smtp_enable', [
            'sanitize_callback' => 'absint',
        ]);
        register_setting('sura_enquiry_email_settings', 'sura_enquiry_smtp_host', [
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        register_setting('sura_enquiry_email_settings', 'sura_enquiry_smtp_port', [
            'sanitize_callback' => 'absint',
        ]);
        register_setting('sura_enquiry_email_settings', 'sura_enquiry_smtp_username', [
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        register_setting('sura_enquiry_email_settings', 'sura_enquiry_smtp_password', [
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        register_setting('sura_enquiry_email_settings', 'sura_enquiry_smtp_encryption', [
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        register_setting('sura_enquiry_email_settings', 'sura_enquiry_from_email', [
            'sanitize_callback' => 'sanitize_email',
        ]);
        register_setting('sura_enquiry_email_settings', 'sura_enquiry_from_name', [
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        register_setting('sura_enquiry_email_settings', 'sura_enquiry_recipient_emails', [
            'sanitize_callback' => 'sanitize_textarea_field',
        ]);
        register_setting('sura_enquiry_email_settings', 'sura_enquiry_cc_emails', [
            'sanitize_callback' => 'sanitize_textarea_field',
        ]);
        register_setting('sura_enquiry_email_settings', 'sura_enquiry_bcc_emails', [
            'sanitize_callback' => 'sanitize_textarea_field',
        ]);
        register_setting('sura_enquiry_email_settings', 'sura_enquiry_email_template', [
            'sanitize_callback' => 'wp_kses_post',
        ]);
    
        // === Form Builder Settings ===
        register_setting('sura_enquiry_form_settings', 'sura_enquiry_form_title', [
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        register_setting('sura_enquiry_form_settings', 'sura_enquiry_form_description', [
            'sanitize_callback' => 'sanitize_textarea_field',
        ]);
        register_setting('sura_enquiry_form_settings', 'sura_enquiry_success_redirect', [
            'sanitize_callback' => 'esc_url_raw',
        ]);
    
        // === Style Settings ===
        register_setting('sura_enquiry_style_settings', 'sura_enquiry_custom_css', [
            'sanitize_callback' => 'wp_kses_post', // or just 'sanitize_textarea_field' if no HTML allowed
        ]);
        register_setting('sura_enquiry_style_settings', 'sura_enquiry_form_theme', [
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        
        // === Captcha Settings ===
        register_setting('sura_enquiry_captcha_settings', 'sura_enquiry_captcha_type', [
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        register_setting('sura_enquiry_captcha_settings', 'sura_enquiry_recaptcha_site_key', [
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        register_setting('sura_enquiry_captcha_settings', 'sura_enquiry_recaptcha_secret_key', [
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        register_setting('sura_enquiry_captcha_settings', 'sura_enquiry_math_captcha_difficulty', [
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        
        // === General Settings ===
        register_setting('sura_enquiry_general_settings', 'sura_enquiry_button_text', [
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        register_setting('sura_enquiry_general_settings', 'sura_enquiry_button_position', [
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        register_setting('sura_enquiry_general_settings', 'sura_enquiry_show_for_users', [
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        register_setting('sura_enquiry_general_settings', 'sura_enquiry_show_out_of_stock', [
            'sanitize_callback' => 'absint',
        ]);
        register_setting('sura_enquiry_general_settings', 'sura_enquiry_hide_price', [
            'sanitize_callback' => 'absint',
        ]);
        register_setting('sura_enquiry_general_settings', 'sura_enquiry_hide_add_to_cart', [
            'sanitize_callback' => 'absint',
        ]);
    }
    
    
    public function admin_dashboard() {
        global $wpdb;
        
        // Get statistics
        $enquiries_table = $wpdb->prefix . 'sura_product_enquiries';
        $total_enquiries = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$enquiries_table}" ) );
        $new_enquiries = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$enquiries_table} WHERE status = %s", 'new' ) );
        $this_month = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$enquiries_table} WHERE MONTH(enquiry_date) = MONTH(CURRENT_DATE()) AND YEAR(enquiry_date) = YEAR(CURRENT_DATE())" ) );
        $recent_enquiries = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$enquiries_table} ORDER BY enquiry_date DESC LIMIT %d", 5 ) );

        include SURA_ENQUIRY_PLUGIN_PATH . 'admin/dashboard.php';
    }
    
    public function email_settings_page() {
        if (isset($_POST['submit'])) {
            $this->save_email_settings();
            echo '<div class="notice notice-success"><p>Email settings saved successfully!</p></div>';
        }
        include SURA_ENQUIRY_PLUGIN_PATH . 'admin/email-settings.php';
    }
    
    public function form_builder_page() {
        include SURA_ENQUIRY_PLUGIN_PATH . 'admin/form-builder.php';
    }
    
    public function styles_page() {
        if (isset($_POST['submit'])) {
            update_option('sura_enquiry_custom_css', wp_unslash($_POST['sura_enquiry_custom_css']));
            update_option('sura_enquiry_form_theme', sanitize_text_field($_POST['sura_enquiry_form_theme']));
            echo '<div class="notice notice-success"><p>Styles saved successfully!</p></div>';
        }
        include SURA_ENQUIRY_PLUGIN_PATH . 'admin/styles.php';
    }
    
    public function captcha_settings_page() {
        if (isset($_POST['submit'])) {
            $this->save_captcha_settings();
            echo '<div class="notice notice-success"><p>Captcha settings saved successfully!</p></div>';
        }
        include SURA_ENQUIRY_PLUGIN_PATH . 'admin/captcha-settings.php';
    }
    
    public function general_settings_page() {
        if (isset($_POST['submit'])) {
            $this->save_general_settings();
            echo '<div class="notice notice-success"><p>General settings saved successfully!</p></div>';
        }
        include SURA_ENQUIRY_PLUGIN_PATH . 'admin/general-settings.php';
    }
    
    public function enquiry_list_page() {
        include SURA_ENQUIRY_PLUGIN_PATH . 'admin/enquiry-list.php';
    }
    
    public function get_default_email_template() {
        return '
        <h2>New Product Enquiry</h2>
        <p><strong>Customer Name:</strong> {customer_name}</p>
        <p><strong>Email:</strong> {customer_email}</p>
        <p><strong>Phone:</strong> {customer_phone}</p>
        <p><strong>Product:</strong> {product_name}</p>
        <p><strong>Product URL:</strong> <a href="{product_url}">{product_url}</a></p>
        <p><strong>Message:</strong></p>
        <p>{message}</p>
        <p><strong>Date:</strong> {date}</p>
        <p><strong>Site:</strong> {site_name}</p>
        ';
    }
    
    public function export_enquiries_csv() {
        if (!isset($_GET['_wpnonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce'])), 'export_enquiries')) {
            wp_die('Security check failed');
        }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'sura_product_enquiries';
        
        $enquiries = $wpdb->get_results("SELECT * FROM $table_name ORDER BY enquiry_date DESC");
        
        $filename = 'enquiries-' . gmdate('Y-m-d') . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // Add headers
        fputcsv($output, array('ID', 'Product ID', 'Customer Name', 'Email', 'Phone', 'Message', 'Date', 'Status'));
        
        // Add data
        foreach ($enquiries as $enquiry) {
            $product = sura_get_product($enquiry->product_id);
            $product_name = $product ? $product->get_name() : 'Product not found';
            
            fputcsv($output, array(
                $enquiry->id,
                $enquiry->product_id,
                $enquiry->customer_name,
                $enquiry->customer_email,
                $enquiry->customer_phone,
                $enquiry->message,
                $enquiry->enquiry_date,
                $enquiry->status
            ));
        }
        
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
        fclose($output);

        exit;
    }
    
    public function get_enquiry_details() {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Insufficient permissions'));
        }
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        if (!wp_verify_nonce($nonce, 'get_enquiry_details_nonce')) {
            wp_send_json_error(array('message' => 'Security check failed'));
        }
        
        $enquiry_id = intval($_POST['enquiry_id']);
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'sura_product_enquiries';
        
        $enquiry = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $enquiry_id));
        
        if (!$enquiry) {
            wp_send_json_error(array('message' => 'Enquiry not found'));
        }
        
        $product = sura_get_product($enquiry->product_id);
        $product_name = $product ? $product->get_name() : 'Product not found';
        $product_url = $product ? get_permalink($enquiry->product_id) : '';
        
        $html = '
        <div class="enquiry-details">
            <h3>Enquiry Details</h3>
            <table class="form-table">
                <tr>
                    <th>Customer Name:</th>
                    <td>' . esc_html($enquiry->customer_name) . '</td>
                </tr>
                <tr>
                    <th>Email:</th>
                    <td><a href="mailto:' . esc_attr($enquiry->customer_email) . '">' . esc_html($enquiry->customer_email) . '</a></td>
                </tr>
                <tr>
                    <th>Phone:</th>
                    <td>' . esc_html($enquiry->customer_phone) . '</td>
                </tr>
                <tr>
                    <th>Product:</th>
                    <td><a href="' . esc_url($product_url) . '" target="_blank">' . esc_html($product_name) . '</a></td>
                </tr>
                <tr>
                    <th>Message:</th>
                    <td>' . wp_kses_post($enquiry->message) . '</td>
                </tr>
                <tr>
                    <th>Date:</th>
                    <td>' . esc_html($enquiry->enquiry_date) . '</td>
                </tr>
                <tr>
                    <th>Status:</th>
                    <td>' . esc_html(ucfirst($enquiry->status)) . '</td>
                </tr>
            </table>
        </div>
        ';
        
        wp_send_json_success(array('html' => $html));
    }
    
    public function get_form_field() {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Insufficient permissions'));
        }
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        if (!wp_verify_nonce($nonce, 'get_form_field_nonce')) {
            wp_send_json_error(array('message' => 'Security check failed'));
        }
        
        $field_id = intval($_POST['field_id']);
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'sura_enquiry_form_fields';
        
        $field = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $field_id));
        
        if (!$field) {
            wp_send_json_error(array('message' => 'Field not found'));
        }
        
        wp_send_json_success($field);
    }
    
    private function save_email_settings() {
        // Email settings are handled by WordPress settings API
        // This method can be used for additional processing if needed
    }
    
    private function save_captcha_settings() {
        // Captcha settings are handled by WordPress settings API
        // This method can be used for additional processing if needed
    }
    
    private function save_general_settings() {
        // General settings are handled by WordPress settings API
        // This method can be used for additional processing if needed
    }
    public function get_form_preview() {
    if (!wp_verify_nonce($_POST['nonce'], 'preview_form')) {
        wp_send_json_error(array('message' => 'Security check failed'));
    }

    $form_builder = new SURA_Enquiry_Form_Builder();
    $html = $form_builder->render_form_preview();

    wp_send_json_success(array('html' => $html));
}
    public function save_custom_css() {
        if (!wp_verify_nonce($_POST['nonce'], 'save_custom_css')) {
            wp_send_json_error(array('message' => 'Security check failed'));
        }
        
        $css = wp_kses_post($_POST['css']);
        update_option('sura_enquiry_custom_css', $css);
        
        wp_send_json_success(array('message' => 'CSS saved successfully'));
    }
    
    public function preview_form() {
        if (!wp_verify_nonce($_POST['nonce'], 'preview_form')) {
            wp_send_json_error(array('message' => 'Security check failed'));
        }
        
        $form_builder = new SURA_Enquiry_Form_Builder();
        $html = $form_builder->render_form_preview();
        
        wp_send_json_success(array('html' => $html));
    }
    
    public function send_test_email() {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Insufficient permissions'));
        }
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        if (!wp_verify_nonce($nonce, 'send_test_email_nonce')) {
            wp_send_json_error(array('message' => 'Security check failed'));
        }
        
        $test_email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
        
        if (!is_email($test_email)) {
            wp_send_json_error(array('message' => 'Invalid email address'));
        }
        
        $subject = 'Test Email - Product Enquiry Pro';
        $message = '
        <h2>Test Email</h2>
        <p>This is a test email from Product Enquiry Pro plugin.</p>
        <p><strong>Test Details:</strong></p>
        <ul>
            <li>Customer Name: Test User</li>
            <li>Email: test@example.com</li>
            <li>Product: Test Product</li>
            <li>Message: This is a test enquiry message</li>
            <li>Date: ' . current_time('Y-m-d H:i:s') . '</li>
        </ul>
        ';
        
        $headers = array('Content-Type: text/html; charset=UTF-8');
        
        $sent = wp_mail($test_email, $subject, $message, $headers);
        
        if ($sent) {
            wp_send_json_success(array('message' => 'Test email sent successfully!'));
        } else {
            wp_send_json_error(array('message' => 'Failed to send test email. Check your email configuration.'));
        }
    }
    
    public function configure_smtp($phpmailer) {
        if (get_option('sura_enquiry_smtp_enable')) {
            $phpmailer->isSMTP();
            $phpmailer->Host = get_option('sura_enquiry_smtp_host');
            $phpmailer->SMTPAuth = true;
            $phpmailer->Username = get_option('sura_enquiry_smtp_username');
            $phpmailer->Password = get_option('sura_enquiry_smtp_password');
            $phpmailer->SMTPSecure = get_option('sura_enquiry_smtp_encryption');
            $phpmailer->Port = get_option('sura_enquiry_smtp_port');
        }
    }
}