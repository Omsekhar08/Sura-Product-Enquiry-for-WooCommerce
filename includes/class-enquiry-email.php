<?php
if (!defined('ABSPATH')) {
    exit;
}

class SURA_Enquiry_Email {
    
    public function __construct() {
        add_action('sura_enquiry_submitted', array($this, 'send_enquiry_email'), 10, 3);
        add_filter('wp_mail_content_type', array($this, 'set_html_content_type'));
    }
    
    public function send_enquiry_email($product_id, $customer_name, $customer_email) {
        $product = sura_get_product($product_id);
        $recipient = get_option('sura_enquiry_recipient_email', get_option('admin_email'));
        $subject = get_option('sura_enquiry_email_subject', 'New Product Enquiry');
        
        // Get form data
        $customer_phone = isset($_POST['customer_phone']) ? sanitize_text_field(wp_unslash($_POST['customer_phone'])) : '';
        $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';
        
        // Build email content
        $email_content = $this->get_email_template($product, $customer_name, $customer_email, $customer_phone, $message);
        
        // Send email to admin
        wp_mail($recipient, $subject, $email_content);
        
        // Send confirmation email to customer if enabled
        if (get_option('sura_enquiry_send_customer_email', 0)) {
            $this->send_customer_confirmation($customer_email, $customer_name, $product);
        }
    }
    
    private function get_email_template($product, $name, $email, $phone, $message) {
        $product_image = wp_get_attachment_image_src(get_post_thumbnail_id($product->get_id()), 'medium');
        $product_url = get_permalink($product->get_id());
        
        ob_start();
        ?>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #f8f9fa; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #ffffff; }
                .product-info { background-color: #f8f9fa; padding: 15px; margin: 15px 0; border-radius: 5px; }
                .product-image { max-width: 150px; height: auto; }
                .customer-details { background-color: #e9ecef; padding: 15px; margin: 15px 0; border-radius: 5px; }
                .message-box { background-color: #fff3cd; padding: 15px; margin: 15px 0; border-radius: 5px; border-left: 4px solid #ffc107; }
                .footer { background-color: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; color: #6c757d; }
                .btn { display: inline-block; padding: 10px 20px; background-color: #007cba; color: white; text-decoration: none; border-radius: 5px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h2>New Product Enquiry Received</h2>
                </div>
                <div class="content">
                    <div class="product-info">
                        <h3>Product Details</h3>
                        <?php if ($product_image): ?>
                        <img src="<?php echo esc_url($product_image[0]); ?>" alt="<?php echo esc_attr($product->get_name()); ?>" class="product-image">
                        <?php endif; ?>
                        <p><strong>Product Name:</strong> <?php echo esc_html($product->get_name()); ?></p>
                        <p><strong>Product Price:</strong> <?php echo wp_kses_post($product->get_price_html()); ?></p>
                        <p><strong>Product URL:</strong> <a href="<?php echo esc_url($product_url); ?>"><?php echo esc_url($product_url); ?></a></p>
                    </div>
                    
                    <div class="customer-details">
                        <h3>Customer Information</h3>
                        <p><strong>Name:</strong> <?php echo esc_html($name); ?></p>
                        <p><strong>Email:</strong> <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></p>
                        <?php if ($phone): ?>
                        <p><strong>Phone:</strong> <?php echo esc_html($phone); ?></p>
                        <?php endif; ?>
                        <p><strong>Enquiry Date:</strong> <?php echo esc_html(current_time('F j, Y g:i a')); ?></p>
                    </div>
                    
                    <div class="message-box">
                        <h3>Customer Message</h3>
                        <p><?php echo nl2br(esc_html($message)); ?></p>
                    </div>
                    
                    <div style="text-align: center; margin: 20px 0;">
                        <a href="mailto:<?php echo esc_attr($email); ?>" class="btn">Reply to Customer</a>
                    </div>
                </div>
                <div class="footer">
                    <p>This email was sent from <?php echo esc_html(get_bloginfo('name')); ?> - Product Enquiry System</p>
                </div>
            </div>
        </body>
        </html>
        <?php
        return ob_get_clean();
    }
    
    private function send_customer_confirmation($email, $name, $product) {
        $subject = 'Thank you for your enquiry - ' . $product->get_name();
        $message = $this->get_customer_email_template($name, $product);
        wp_mail($email, $subject, $message);
    }
    
    private function get_customer_email_template($name, $product) {
        ob_start();
        ?>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #007cba; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #ffffff; }
                .footer { background-color: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; color: #6c757d; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h2>Thank You for Your Enquiry</h2>
                </div>
                <div class="content">
                    <p>Dear <?php echo esc_html($name); ?>,</p>
                    <p>Thank you for your interest in <strong><?php echo esc_html($product->get_name()); ?></strong>.</p>
                    <p>We have received your enquiry and our team will get back to you within 24 hours.</p>
                    <p>If you have any urgent questions, please feel free to contact us directly.</p>
                    <p>Best regards,<br><?php echo esc_html(get_bloginfo('name')); ?> Team</p>
                </div>
                <div class="footer">
                    <p><?php echo esc_html(get_bloginfo('name')); ?> - <?php echo esc_url(get_bloginfo('url')); ?></p>
                </div>
            </div>
        </body>
        </html>
        <?php
        return ob_get_clean();
    }
    
    public function set_html_content_type() {
        return 'text/html';
    }
}
