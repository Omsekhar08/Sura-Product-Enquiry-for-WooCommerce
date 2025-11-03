<?php
if (!defined('ABSPATH')) {
    exit;
}

// Handle form submission
if (isset($_POST['submit']) && isset($_POST['sura_enquiry_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['sura_enquiry_nonce'])), 'sura_enquiry_settings')) {
    // Update all settings
    update_option('sura_enquiry_button_text', sanitize_text_field($_POST['sura_enquiry_button_text']));
    update_option('sura_enquiry_button_bg_color', sanitize_hex_color($_POST['sura_enquiry_button_bg_color']));
    update_option('sura_enquiry_button_text_color', sanitize_hex_color($_POST['sura_enquiry_button_text_color']));
    update_option('sura_enquiry_button_hover_bg', sanitize_hex_color($_POST['sura_enquiry_button_hover_bg']));
    update_option('sura_enquiry_button_hover_text', sanitize_hex_color($_POST['sura_enquiry_button_hover_text']));
    update_option('sura_enquiry_recipient_email', sanitize_email($_POST['sura_enquiry_recipient_email']));
    update_option('sura_enquiry_email_subject', sanitize_text_field($_POST['sura_enquiry_email_subject']));
    update_option('sura_enquiry_success_message', sanitize_textarea_field($_POST['sura_enquiry_success_message']));
    update_option('sura_enquiry_show_for_users', sanitize_text_field($_POST['sura_enquiry_show_for_users']));
    update_option('sura_enquiry_show_out_of_stock', isset($_POST['sura_enquiry_show_out_of_stock']) ? 1 : 0);
    update_option('sura_enquiry_send_customer_email', isset($_POST['sura_enquiry_send_customer_email']) ? 1 : 0);
    update_option('sura_enquiry_enable_captcha', isset($_POST['sura_enquiry_enable_captcha']) ? 1 : 0);
    update_option('sura_enquiry_hide_price', isset($_POST['sura_enquiry_hide_price']) ? 1 : 0);
    update_option('sura_enquiry_hide_add_to_cart', isset($_POST['sura_enquiry_hide_add_to_cart']) ? 1 : 0);
    
    echo '<div class="notice notice-success"><p>Settings saved successfully!</p></div>';
}

// Get current values
$button_text = get_option('sura_enquiry_button_text', 'Send Enquiry');
$button_bg_color = get_option('sura_enquiry_button_bg_color', '#007cba');
$button_text_color = get_option('sura_enquiry_button_text_color', '#ffffff');
$button_hover_bg = get_option('sura_enquiry_button_hover_bg', '#005a87');
$button_hover_text = get_option('sura_enquiry_button_hover_text', '#ffffff');
$recipient_email = get_option('sura_enquiry_recipient_email', get_option('admin_email'));
$email_subject = get_option('sura_enquiry_email_subject', 'New Product Enquiry');
$success_message = get_option('sura_enquiry_success_message', 'Thank you for your enquiry. We will get back to you soon.');
$show_for_users = get_option('sura_enquiry_show_for_users', 'all');
$show_out_of_stock = get_option('sura_enquiry_show_out_of_stock', 0);
$send_customer_email = get_option('sura_enquiry_send_customer_email', 0);
$enable_captcha = get_option('sura_enquiry_enable_captcha', 0);
$hide_price = get_option('sura_enquiry_hide_price', 0);
$hide_add_to_cart = get_option('sura_enquiry_hide_add_to_cart', 0);
?>

<div class="wrap">
    <h1><?php esc_html_e('Product Enquiry Settings', 'sura-product-enquiry-for-woocommerce'); ?></h1>
    
    <div class="nav-tab-wrapper">
        <a href="#general" class="nav-tab nav-tab-active"><?php esc_html_e('General', 'sura-product-enquiry-for-woocommerce'); ?></a>
        <a href="#appearance" class="nav-tab"><?php esc_html_e('Appearance', 'sura-product-enquiry-for-woocommerce'); ?></a>
        <a href="#email" class="nav-tab"><?php esc_html_e('Email Settings', 'sura-product-enquiry-for-woocommerce'); ?></a>
        <a href="#advanced" class="nav-tab"><?php esc_html_e('Advanced', 'sura-product-enquiry-for-woocommerce'); ?></a>
    </div>
    
    <form method="post" action="">
        <?php wp_nonce_field('sura_enquiry_settings', 'sura_enquiry_nonce'); ?>
        
        <!-- General Tab -->
        <div id="general" class="tab-content">
            <h2><?php esc_html_e('General Settings', 'sura-product-enquiry-for-woocommerce'); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Button Text', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <input type="text" name="sura_enquiry_button_text" value="<?php echo esc_attr($button_text); ?>" class="regular-text" />
                        <p class="description"><?php esc_html_e('Text displayed on the enquiry button.', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Show Button For', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <select name="sura_enquiry_show_for_users">
                            <option value="all" <?php selected($show_for_users, 'all'); ?>><?php esc_html_e('All Users', 'sura-product-enquiry-for-woocommerce'); ?></option>
                            <option value="logged_in" <?php selected($show_for_users, 'logged_in'); ?>><?php esc_html_e('Logged In Users Only', 'sura-product-enquiry-for-woocommerce'); ?></option>
                            <option value="logged_out" <?php selected($show_for_users, 'logged_out'); ?>><?php esc_html_e('Logged Out Users Only', 'sura-product-enquiry-for-woocommerce'); ?></option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Show for Out of Stock Products', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="sura_enquiry_show_out_of_stock" value="1" <?php checked($show_out_of_stock, 1); ?> />
                            <?php esc_html_e('Enable enquiry button for out of stock products', 'sura-product-enquiry-for-woocommerce'); ?>
                        </label>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php esc_html_e('Success Message', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <textarea name="sura_enquiry_success_message" rows="3" cols="50" class="large-text"><?php echo esc_textarea($success_message); ?></textarea>
                        <p class="description"><?php esc_html_e('Message shown to customers after successful enquiry submission.', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Appearance Tab -->
        <div id="appearance" class="tab-content" style="display: none;">
            <h2><?php esc_html_e('Button Appearance', 'sura-product-enquiry-for-woocommerce'); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Button Background Color', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <input type="color" name="sura_enquiry_button_bg_color" value="<?php echo esc_attr($button_bg_color); ?>" />
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Button Text Color', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <input type="color" name="sura_enquiry_button_text_color" value="<?php echo esc_attr($button_text_color); ?>" />
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Button Hover Background', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <input type="color" name="sura_enquiry_button_hover_bg" value="<?php echo esc_attr($button_hover_bg); ?>" />
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Button Hover Text Color', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <input type="color" name="sura_enquiry_button_hover_text" value="<?php echo esc_attr($button_hover_text); ?>" />
                    </td>
                </tr>
            </table>
            
            <h3><?php esc_html_e('Button Preview', 'sura-product-enquiry-for-woocommerce'); ?></h3>
            <div class="button-preview">
                <button type="button" class="sura-enquiry-preview-btn" style="
                    background-color: <?php echo esc_attr($button_bg_color); ?>;
                    color: <?php echo esc_attr($button_text_color); ?>;
                    border: none;
                    padding: 12px 24px;
                    border-radius: 4px;
                    cursor: pointer;
                    font-size: 16px;
                ">
                    <?php echo esc_html($button_text); ?>
                </button>
            </div>
        </div>
        
        <!-- Email Tab -->
        <div id="email" class="tab-content" style="display: none;">
            <h2><?php esc_html_e('Email Settings', 'sura-product-enquiry-for-woocommerce'); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Recipient Email', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <input type="email" name="sura_enquiry_recipient_email" value="<?php echo esc_attr($recipient_email); ?>" class="regular-text" />
                        <p class="description"><?php esc_html_e('Email address where enquiries will be sent.', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Email Subject', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <input type="text" name="sura_enquiry_email_subject" value="<?php echo esc_attr($email_subject); ?>" class="regular-text" />
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Send Copy to Customer', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="sura_enquiry_send_customer_email" value="1" <?php checked($send_customer_email, 1); ?> />
                            <?php esc_html_e('Send confirmation email to customer', 'sura-product-enquiry-for-woocommerce'); ?>
                        </label>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Advanced Tab -->
        <div id="advanced" class="tab-content" style="display: none;">
            <h2><?php esc_html_e('Advanced Settings', 'sura-product-enquiry-for-woocommerce'); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Hide Product Price', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="sura_enquiry_hide_price" value="1" <?php checked($hide_price, 1); ?> />
                            <?php esc_html_e('Hide product prices on shop and product pages', 'sura-product-enquiry-for-woocommerce'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Hide Add to Cart Button', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="sura_enquiry_hide_add_to_cart" value="1" <?php checked($hide_add_to_cart, 1); ?> />
                            <?php esc_html_e('Hide add to cart buttons (catalog mode)', 'sura-product-enquiry-for-woocommerce'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Enable Captcha', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="sura_enquiry_enable_captcha" value="1" <?php checked($enable_captcha, 1); ?> />
                            <?php esc_html_e('Add simple math captcha to enquiry form', 'sura-product-enquiry-for-woocommerce'); ?>
                        </label>
                    </td>
                </tr>
            </table>
            
            <h3><?php esc_html_e('Shortcodes', 'sura-product-enquiry-for-woocommerce'); ?></h3>
            <p><?php esc_html_e('Use these shortcodes to display enquiry buttons:', 'sura-product-enquiry-for-woocommerce'); ?></p>
            <code>[sura_enquiry_button]</code> - <?php esc_html_e('Display button for current product', 'sura-product-enquiry-for-woocommerce'); ?><br>
            <code>[sura_enquiry_button product_id="123"]</code> - <?php esc_html_e('Display button for specific product', 'sura-product-enquiry-for-woocommerce'); ?><br>
            <code>[sura_enquiry_button button_text="Custom Text"]</code> - <?php esc_html_e('Display button with custom text', 'sura-product-enquiry-for-woocommerce'); ?>
        </div>
        
        <?php submit_button(); ?>
    </form>
</div>

<style>
.tab-content {
    background: #fff;
    padding: 20px;
    border: 1px solid #ccd0d4;
    border-top: none;
}

.nav-tab-wrapper {
    margin-bottom: 0;
}

.button-preview {
    background: #f9f9f9;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 4px;
    margin-top: 10px;
}

.sura-enquiry-preview-btn:hover {
    background-color: <?php echo esc_attr($button_hover_bg); ?> !important;
    color: <?php echo esc_attr($button_hover_text); ?> !important;
}
</style>

<script>
jQuery(document).ready(function($) {
    // Tab switching
    $('.nav-tab').click(function(e) {
        e.preventDefault();
        $('.nav-tab').removeClass('nav-tab-active');
        $(this).addClass('nav-tab-active');
        $('.tab-content').hide();
        $($(this).attr('href')).show();
    });
    
    // Live preview updates
    $('input[name="sura_enquiry_button_text"]').on('input', function() {
        $('.sura-enquiry-preview-btn').text($(this).val());
    });
    
    $('input[name="sura_enquiry_button_bg_color"]').on('change', function() {
        $('.sura-enquiry-preview-btn').css('background-color', $(this).val());
    });
    
    $('input[name="sura_enquiry_button_text_color"]').on('change', function() {
        $('.sura-enquiry-preview-btn').css('color', $(this).val());
    });
});
</script>
