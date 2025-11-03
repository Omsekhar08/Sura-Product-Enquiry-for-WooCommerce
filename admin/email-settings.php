<?php
if (!defined('ABSPATH')) {
    exit;
}

$smtp_enable = get_option('sura_enquiry_smtp_enable', 0);
$smtp_host = get_option('sura_enquiry_smtp_host', '');
$smtp_port = get_option('sura_enquiry_smtp_port', 587);
$smtp_username = get_option('sura_enquiry_smtp_username', '');
$smtp_password = get_option('sura_enquiry_smtp_password', '');
$smtp_encryption = get_option('sura_enquiry_smtp_encryption', 'tls');
$from_email = get_option('sura_enquiry_from_email', get_option('admin_email'));
$from_name = get_option('sura_enquiry_from_name', get_bloginfo('name'));
$recipient_emails = get_option('sura_enquiry_recipient_emails', get_option('admin_email'));
$cc_emails = get_option('sura_enquiry_cc_emails', '');
$bcc_emails = get_option('sura_enquiry_bcc_emails', '');

// Get email template - use the method from admin class
$admin_instance = new sura_Enquiry_Admin();
$email_template = get_option('sura_enquiry_email_template', $admin_instance->get_default_email_template());
?>

<div class="wrap">
    <h1><?php esc_html_e('Email Settings', 'sura-product-enquiry-for-woocommerce'); ?></h1>
    <p><?php esc_html_e('Configure how enquiry emails are sent and received.', 'sura-product-enquiry-for-woocommerce'); ?></p>
    
    <form method="post">
        <?php wp_nonce_field('email_settings_nonce'); ?>
        
        <div class="nav-tab-wrapper">
            <a href="#smtp-settings" class="nav-tab nav-tab-active"><?php esc_html_e('SMTP Settings', 'sura-product-enquiry-for-woocommerce'); ?></a>
            <a href="#email-recipients" class="nav-tab"><?php esc_html_e('Recipients', 'sura-product-enquiry-for-woocommerce'); ?></a>
            <a href="#email-template" class="nav-tab"><?php esc_html_e('Email Template', 'sura-product-enquiry-for-woocommerce'); ?></a>
            <a href="#test-email" class="nav-tab"><?php esc_html_e('Test Email', 'sura-product-enquiry-for-woocommerce'); ?></a>
        </div>
        
        <!-- SMTP Settings Tab -->
        <div id="smtp-settings" class="tab-content">
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Enable Custom SMTP', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="sura_enquiry_smtp_enable" value="1" <?php checked($smtp_enable, 1); ?>>
                            <?php esc_html_e('Use custom SMTP settings instead of WordPress default', 'sura-product-enquiry-for-woocommerce'); ?>
                        </label>
                        <p class="description"><?php esc_html_e('Enable this if you want to use Gmail, Outlook, or another SMTP server.', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
                <tr class="smtp-field">
                    <th scope="row"><?php esc_html_e('SMTP Host', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <input type="text" name="sura_enquiry_smtp_host" value="<?php echo esc_attr($smtp_host); ?>" class="regular-text" placeholder="smtp.gmail.com">
                        <p class="description"><?php esc_html_e('Gmail: smtp.gmail.com | Outlook: smtp-mail.outlook.com', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
                <tr class="smtp-field">
                    <th scope="row"><?php esc_html_e('SMTP Port', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <input type="number" name="sura_enquiry_smtp_port" value="<?php echo esc_attr($smtp_port); ?>" class="small-text">
                        <p class="description"><?php esc_html_e('Usually 587 for TLS or 465 for SSL', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
                <tr class="smtp-field">
                    <th scope="row"><?php esc_html_e('Encryption', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <select name="sura_enquiry_smtp_encryption">
                            <option value="tls" <?php selected($smtp_encryption, 'tls'); ?>>TLS</option>
                            <option value="ssl" <?php selected($smtp_encryption, 'ssl'); ?>>SSL</option>
                            <option value="none" <?php selected($smtp_encryption, 'none'); ?>>None</option>
                        </select>
                    </td>
                </tr>
                <tr class="smtp-field">
                    <th scope="row"><?php esc_html_e('SMTP Username', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <input type="text" name="sura_enquiry_smtp_username" value="<?php echo esc_attr($smtp_username); ?>" class="regular-text" placeholder="your-email@gmail.com">
                        <p class="description"><?php esc_html_e('Your email address for authentication', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
                <tr class="smtp-field">
                    <th scope="row"><?php esc_html_e('SMTP Password', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <input type="password" name="sura_enquiry_smtp_password" value="<?php echo esc_attr($smtp_password); ?>" class="regular-text">
                        <p class="description"><?php esc_html_e('For Gmail, use App Password instead of your regular password', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Email Recipients Tab -->
        <div id="email-recipients" class="tab-content" style="display: none;">
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('From Email', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <input type="email" name="sura_enquiry_from_email" value="<?php echo esc_attr($from_email); ?>" class="regular-text" required>
                        <p class="description"><?php esc_html_e('Email address that enquiries will be sent from', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('From Name', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <input type="text" name="sura_enquiry_from_name" value="<?php echo esc_attr($from_name); ?>" class="regular-text" required>
                        <p class="description"><?php esc_html_e('Name that will appear as the sender', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Recipient Emails', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <textarea name="sura_enquiry_recipient_emails" rows="3" class="large-text"><?php echo esc_textarea($recipient_emails); ?></textarea>
                        <p class="description"><?php esc_html_e('Email addresses that will receive enquiries (one per line)', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('CC Emails', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <textarea name="sura_enquiry_cc_emails" rows="3" class="large-text"><?php echo esc_textarea($cc_emails); ?></textarea>
                        <p class="description"><?php esc_html_e('Additional email addresses to CC (one per line, optional)', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('BCC Emails', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <textarea name="sura_enquiry_bcc_emails" rows="3" class="large-text"><?php echo esc_textarea($bcc_emails); ?></textarea>
                        <p class="description"><?php esc_html_e('Additional email addresses to BCC (one per line, optional)', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Email Template Tab -->
        <div id="email-template" class="tab-content" style="display: none;">
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Email Subject', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <input type="text" name="sura_enquiry_email_subject" value="<?php echo esc_attr(get_option('sura_enquiry_email_subject', 'New Product Enquiry')); ?>" class="large-text">
                        <p class="description"><?php esc_html_e('Subject line for enquiry emails', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Email Template', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <textarea name="sura_enquiry_email_template" rows="15" class="large-text"><?php echo esc_textarea($email_template); ?></textarea>
                        <p class="description">
                            <?php esc_html_e('Available placeholders:', 'sura-product-enquiry-for-woocommerce'); ?><br>
                            <code>{customer_name}</code> - <?php esc_html_e('Customer name', 'sura-product-enquiry-for-woocommerce'); ?><br>
                            <code>{customer_email}</code> - <?php esc_html_e('Customer email', 'sura-product-enquiry-for-woocommerce'); ?><br>
                            <code>{customer_phone}</code> - <?php esc_html_e('Customer phone', 'sura-product-enquiry-for-woocommerce'); ?><br>
                            <code>{product_name}</code> - <?php esc_html_e('Product name', 'sura-product-enquiry-for-woocommerce'); ?><br>
                            <code>{product_url}</code> - <?php esc_html_e('Product URL', 'sura-product-enquiry-for-woocommerce'); ?><br>
                            <code>{message}</code> - <?php esc_html_e('Customer message', 'sura-product-enquiry-for-woocommerce'); ?><br>
                            <code>{enquiry_date}</code> - <?php esc_html_e('Enquiry date', 'sura-product-enquiry-for-woocommerce'); ?><br>
                            <code>{site_name}</code> - <?php esc_html_e('Site name', 'sura-product-enquiry-for-woocommerce'); ?><br>
                            <code>{site_url}</code> - <?php esc_html_e('Site URL', 'sura-product-enquiry-for-woocommerce'); ?>
                        </p>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Test Email Tab -->
        <div id="test-email" class="tab-content" style="display: none;">
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Test Email Address', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <input type="email" id="test_email_address" class="regular-text" placeholder="test@example.com">
                        <p class="description"><?php esc_html_e('Enter an email address to send a test email', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"></th>
                    <td>
                        <button type="button" id="send_test_email" class="button button-primary"><?php esc_html_e('Send Test Email', 'sura-product-enquiry-for-woocommerce'); ?></button>
                        <span id="test_email_result" style="margin-left: 10px;"></span>
                    </td>
                </tr>
            </table>
        </div>
        
        <?php submit_button(__('Save Email Settings', 'sura-product-enquiry-for-woocommerce')); ?>
    </form>
</div>

<style>
.nav-tab-wrapper {
    margin-bottom: 20px;
}

.tab-content {
    background: #fff;
    padding: 20px;
    border: 1px solid #ccd0d4;
    border-top: none;
    min-height: 400px;
}

.smtp-field {
    display: none;
}

.smtp-enabled .smtp-field {
    display: table-row;
}

#test_email_result {
    font-weight: bold;
}

#test_email_result.success {
    color: #46b450;
}

#test_email_result.error {
    color: #dc3232;
}
</style>

<script>
jQuery(document).ready(function($) {
    // Tab switching
    $('.nav-tab').click(function(e) {
        e.preventDefault();
        
        // Remove active class from all tabs
        $('.nav-tab').removeClass('nav-tab-active');
        $('.tab-content').hide();
        
        // Add active class to clicked tab
        $(this).addClass('nav-tab-active');
        
        // Show corresponding content
        var target = $(this).attr('href').substring(1);
        $('#' + target).show();
    });
    
    // SMTP field visibility
    $('input[name="sura_enquiry_smtp_enable"]').change(function() {
        if ($(this).is(':checked')) {
            $('.smtp-field').show();
        } else {
            $('.smtp-field').hide();
        }
    });
    
    // Initialize SMTP field visibility
    if ($('input[name="sura_enquiry_smtp_enable"]').is(':checked')) {
        $('.smtp-field').show();
    }
    
    // Test email functionality
    $('#send_test_email').click(function() {
        var testEmail = $('#test_email_address').val();
        var resultSpan = $('#test_email_result');
        
        if (!testEmail) {
            resultSpan.text('<?php echo esc_js(esc_html__('Please enter a test email address', 'sura-product-enquiry-for-woocommerce')); ?>').removeClass('success').addClass('error');
            return;
        }
        
        resultSpan.text('<?php echo esc_js(esc_html__('Sending test email...', 'sura-product-enquiry-for-woocommerce')); ?>').removeClass('success error');
        
        $.post(ajaxurl, {
            action: 'send_test_email',
            test_email: testEmail,
            nonce: '<?php echo esc_attr(wp_create_nonce('send_test_email_nonce')); ?>'
        }, function(response) {
            if (response.success) {
                resultSpan.text('<?php echo esc_js(esc_html__('Test email sent successfully!', 'sura-product-enquiry-for-woocommerce')); ?>').removeClass('error').addClass('success');
            } else {
                resultSpan.text(response.data.message || '<?php echo esc_js(esc_html__('Failed to send test email', 'sura-product-enquiry-for-woocommerce')); ?>').removeClass('success').addClass('error');
            }
        });
    });
});
</script>
