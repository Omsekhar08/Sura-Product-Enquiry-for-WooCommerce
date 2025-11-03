<?php
if (!defined('ABSPATH')) {
    exit;
}

$button_bg = get_option('sura_enquiry_button_bg_color', '#007cba');
$button_text_color = get_option('sura_enquiry_button_text_color', '#ffffff');
$button_hover_bg = get_option('sura_enquiry_button_hover_bg', '#005a87');
$button_hover_text = get_option('sura_enquiry_button_hover_text', '#ffffff');
?>

<style>
.sura-enquiry-btn {
    background-color: <?php echo esc_attr($button_bg); ?> !important;
    color: <?php echo esc_attr($button_text_color); ?> !important;
    border: none;
    padding: 12px 24px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    margin: 10px 0;
    transition: all 0.3s ease;
}

.sura-enquiry-btn:hover {
    background-color: <?php echo esc_attr($button_hover_bg); ?> !important;
    color: <?php echo esc_attr($button_hover_text); ?> !important;
}

.sura-enquiry-popup {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.7);
    z-index: 9999;
}

.sura-enquiry-popup-content {
    position: relative;
    background-color: #fff;
    margin: 5% auto;
    padding: 20px;
    border-radius: 8px;
    width: 90%;
    max-width: 500px;
}

.sura-enquiry-close {
    position: absolute;
    right: 10px;
    top: 10px;
    font-size: 24px;
    cursor: pointer;
}

.sura-enquiry-form {
    margin-top: 20px;
}

.sura-enquiry-form input,
.sura-enquiry-form textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
}

.sura-enquiry-submit {
    background-color: <?php echo esc_attr($button_bg); ?>;
    color: <?php echo esc_attr($button_text_color); ?>;
    border: none;
    padding: 12px 24px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
}

.sura-enquiry-message {
    margin-top: 15px;
    padding: 10px;
    border-radius: 4px;
}

.sura-enquiry-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.sura-enquiry-error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
</style>

<div class="sura-enquiry-popup" id="sura-enquiry-popup">
    <div class="sura-enquiry-popup-content">
        <span class="sura-enquiry-close" onclick="closeEnquiryPopup()">&times;</span>
        <h3><?php esc_html_e('Product Enquiry', 'sura-product-enquiry-for-woocommerce'); ?></h3>
        
        <form class="sura-enquiry-form" id="sura-enquiry-form">
            <input type="hidden" name="product_id" value="<?php echo esc_attr($product_id); ?>">
            <input type="hidden" name="action" value="submit_enquiry">
            <?php wp_nonce_field('submit_enquiry_nonce', 'enquiry_nonce'); ?>
            
            <div class="form-group">
                <label for="customer_name"><?php esc_html_e('Name', 'sura-product-enquiry-for-woocommerce'); ?> *</label>
                <input type="text" id="customer_name" name="customer_name" required>
            </div>
            
            <div class="form-group">
                <label for="customer_email"><?php esc_html_e('Email', 'sura-product-enquiry-for-woocommerce'); ?> *</label>
                <input type="email" id="customer_email" name="customer_email" required>
            </div>
            
            <div class="form-group">
                <label for="customer_phone"><?php esc_html_e('Phone', 'sura-product-enquiry-for-woocommerce'); ?></label>
                <input type="tel" id="customer_phone" name="customer_phone">
            </div>
            
            <div class="form-group">
                <label for="subject"><?php esc_html_e('Subject', 'sura-product-enquiry-for-woocommerce'); ?></label>
                <?php /* translators: %s is the product name used in the enquiry subject */ ?>
                <input type="text" id="subject" name="subject" value="<?php echo esc_attr(sprintf(__('Enquiry about %s', 'sura-product-enquiry-for-woocommerce'), $product_name)); ?>">
            </div>
            
            <div class="form-group">
                <label for="message"><?php esc_html_e('Message', 'sura-product-enquiry-for-woocommerce'); ?> *</label>
                <textarea id="message" name="message" rows="5" required placeholder="<?php esc_attr_e('Please provide details about your enquiry...', 'sura-product-enquiry-for-woocommerce'); ?>"></textarea>
            </div>
            
            <?php if (get_option('sura_enquiry_enable_captcha', 0)): ?>
                <div class="form-group">
                    <label for="captcha"><?php esc_html_e('Captcha', 'sura-product-enquiry-for-woocommerce'); ?> *</label>
                    <div class="captcha-container">
                        <img src="<?php echo esc_url(admin_url('admin-ajax.php?action=generate_captcha&nonce=' . wp_create_nonce('captcha_nonce'))); ?>" alt="Captcha" id="captcha-image">
                        <button type="button" onclick="refreshCaptcha()" class="button button-small"><?php esc_html_e('Refresh', 'sura-product-enquiry-for-woocommerce'); ?></button>
                    </div>
                    <input type="text" id="captcha" name="captcha" required placeholder="<?php esc_attr_e('Enter the code above', 'sura-product-enquiry-for-woocommerce'); ?>">
                </div>
            <?php endif; ?>
            
            <button type="submit" class="sura-enquiry-submit"><?php esc_html_e('Send Enquiry', 'sura-product-enquiry-for-woocommerce'); ?></button>
        </form>
        
        <div id="sura-enquiry-message"></div>
    </div>
</div>

<script>
function openEnquiryPopup() {
    document.getElementById('sura-enquiry-popup').style.display = 'block';
}

function closeEnquiryPopup() {
    document.getElementById('sura-enquiry-popup').style.display = 'none';
}

function refreshCaptcha() {
    var captchaImg = document.getElementById('captcha-image');
    if (captchaImg) {
        captchaImg.src = captchaImg.src + '&t=' + new Date().getTime();
    }
}

jQuery(document).ready(function($) {
    $('#sura-enquiry-form').submit(function(e) {
        e.preventDefault();
        
        var formData = $(this).serialize();
        formData += '&action=submit_enquiry&nonce=' + '<?php echo esc_attr(wp_create_nonce('submit_enquiry_nonce')); ?>';
        
        $.post(sura_enquiry_ajax.ajax_url, formData, function(response) {
            if (response.success) {
                $('#sura-enquiry-message').html('<div class="sura-enquiry-success">' + response.data.message + '</div>');
                $('#sura-enquiry-form')[0].reset();
                setTimeout(function() {
                    closeEnquiryPopup();
                }, 3000);
            } else {
                $('#sura-enquiry-message').html('<div class="sura-enquiry-error">' + response.data.message + '</div>');
            }
        });
    });
    
    // Close popup when clicking outside
    $(window).click(function(e) {
        if (e.target == document.getElementById('sura-enquiry-popup')) {
            closeEnquiryPopup();
        }
    });
});
</script>
