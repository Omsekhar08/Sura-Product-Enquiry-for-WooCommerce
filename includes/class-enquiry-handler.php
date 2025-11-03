<?php
if (!defined('ABSPATH')) {
    exit;
}

class SURA_Enquiry_Handler {
    
    public function __construct() {
        add_action('wp_ajax_send_product_enquiry', array($this, 'handle_enquiry_submission'));
        add_action('wp_ajax_nopriv_send_product_enquiry', array($this, 'handle_enquiry_submission'));
        add_shortcode('sura_enquiry_button', array($this, 'enquiry_button_shortcode'));
    }
    
    public function handle_enquiry_submission() {
        // Verify nonce
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        if (!wp_verify_nonce($nonce, 'sura_enquiry_nonce')) {
            wp_send_json_error(array('message' => esc_html__('Security check failed', 'sura-product-enquiry-for-woocommerce')));
        }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'sura_product_enquiries';
        
        $product_id = isset($_POST['product_id']) ? intval(wp_unslash($_POST['product_id'])) : 0;
        $customer_name = isset($_POST['customer_name']) ? sanitize_text_field(wp_unslash($_POST['customer_name'])) : '';
        $customer_email = isset($_POST['customer_email']) ? sanitize_email(wp_unslash($_POST['customer_email'])) : '';
        $customer_phone = isset($_POST['customer_phone']) ? sanitize_text_field(wp_unslash($_POST['customer_phone'])) : '';
        $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';
        
        // Insert enquiry into database
        $result = $wpdb->insert(
            $table_name,
            array(
                'product_id' => $product_id,
                'customer_name' => $customer_name,
                'customer_email' => $customer_email,
                'customer_phone' => $customer_phone,
                'message' => $message,
                'enquiry_date' => current_time('mysql'),
                'status' => 'new'
            ),
            array('%d', '%s', '%s', '%s', '%s', '%s', '%s')
        );
        
        if ($result) {
            // Send email notification
            $this->send_enquiry_email($product_id, $customer_name, $customer_email, $customer_phone, $message);
            
            // Trigger custom event
            do_action('sura_enquiry_submitted', $product_id, $customer_name, $customer_email);
            
            wp_send_json_success(array(
                'message' => get_option('sura_enquiry_success_message', 'Thank you for your enquiry. We will get back to you soon.')
            ));
        } else {
            wp_send_json_error(array(
                'message' => 'Failed to submit enquiry. Please try again.'
            ));
        }
    }
    
    private function send_enquiry_email($product_id, $name, $email, $phone, $message) {
        $product = sura_get_product($product_id);
        $recipient = get_option('sura_enquiry_recipient_email', get_option('admin_email'));
        $subject = get_option('sura_enquiry_email_subject', 'New Product Enquiry');
        
        $email_body = "New enquiry received for product: " . $product->get_name() . "\n\n";
        $email_body .= "Customer Details:\n";
        $email_body .= "Name: " . $name . "\n";
        $email_body .= "Email: " . $email . "\n";
        $email_body .= "Phone: " . $phone . "\n\n";
        $email_body .= "Message: " . $message . "\n\n";
        $email_body .= "Product URL: " . get_permalink($product_id);
        
        wp_mail($recipient, $subject, $email_body);
    }
    
    public function enquiry_button_shortcode($atts) {
        $atts = shortcode_atts(array(
            'product_id' => get_the_ID(),
            'button_text' => get_option('sura_enquiry_button_text', 'Send Enquiry')
        ), $atts);
        
        return $this->render_enquiry_button($atts['product_id'], $atts['button_text']);
    }
    
    public function render_enquiry_button($product_id = null, $button_text = null) {
        if (!$product_id) {
            global $product;
            if (!$product) return '';
            $product_id = $product->get_id();
        }
        
        if (!$button_text) {
            $button_text = get_option('sura_enquiry_button_text', 'Send Enquiry');
        }
        
        // Check user permissions
        $show_for = get_option('sura_enquiry_show_for_users', 'all');
        if ($show_for === 'logged_in' && !is_user_logged_in()) {
            return '';
        }
        if ($show_for === 'logged_out' && is_user_logged_in()) {
            return '';
        }
        
        ob_start();
        include SURA_ENQUIRY_PLUGIN_PATH . 'templates/enquiry-form.php';
        return ob_get_clean();
    }
}
