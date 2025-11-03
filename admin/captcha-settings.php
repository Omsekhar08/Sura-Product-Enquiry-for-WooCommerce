<?php
if (!defined('ABSPATH')) {
    exit;
}

$captcha_type = get_option('sura_enquiry_captcha_type', 'none');
$recaptcha_site_key = get_option('sura_enquiry_recaptcha_site_key', '');
$recaptcha_secret_key = get_option('sura_enquiry_recaptcha_secret_key', '');
$math_captcha_difficulty = get_option('sura_enquiry_math_captcha_difficulty', 'easy');
?>

<div class="wrap">
    <h1><?php esc_html_e('Captcha Settings', 'sura-product-enquiry-for-woocommerce'); ?></h1>
    <p><?php esc_html_e('Configure captcha protection to prevent spam enquiries.', 'sura-product-enquiry-for-woocommerce'); ?></p>
    
    <form method="post">
        <?php wp_nonce_field('captcha_settings_nonce'); ?>
        
        <table class="form-table">
            <tr>
                <th scope="row"><?php esc_html_e('Captcha Type', 'sura-product-enquiry-for-woocommerce'); ?></th>
                <td>
                    <fieldset>
                        <label>
                            <input type="radio" name="sura_enquiry_captcha_type" value="none" <?php checked($captcha_type, 'none'); ?>>
                            <?php esc_html_e('No Captcha', 'sura-product-enquiry-for-woocommerce'); ?>
                        </label><br><br>
                        
                        <label>
                            <input type="radio" name="sura_enquiry_captcha_type" value="math" <?php checked($captcha_type, 'math'); ?>>
                            <?php esc_html_e('Math Captcha', 'sura-product-enquiry-for-woocommerce'); ?>
                        </label>
                        <p class="description"><?php echo esc_html__('Simple math questions (e.g., "What is 2 + 3?")', 'sura-product-enquiry-for-woocommerce'); ?></p><br>
                        
                        <label>
                            <input type="radio" name="sura_enquiry_captcha_type" value="recaptcha" <?php checked($captcha_type, 'recaptcha'); ?>>
                            <?php esc_html_e('Google reCAPTCHA v2', 'sura-product-enquiry-for-woocommerce'); ?>
                        </label>
                        <p class="description"><?php echo esc_html__('Google\'s reCAPTCHA service (requires API keys)', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </fieldset>
                </td>
            </tr>
        </table>
        
        <!-- Math Captcha Settings -->
        <div id="math-captcha-settings" class="captcha-section" style="<?php echo $captcha_type !== 'math' ? 'display: none;' : ''; ?>">
            <h3><?php esc_html_e('Math Captcha Settings', 'sura-product-enquiry-for-woocommerce'); ?></h3>
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Difficulty Level', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <select name="sura_enquiry_math_captcha_difficulty">
                            <option value="easy" <?php selected($math_captcha_difficulty, 'easy'); ?>><?php esc_html_e('Easy (1-10 addition)', 'sura-product-enquiry-for-woocommerce'); ?></option>
                            <option value="medium" <?php selected($math_captcha_difficulty, 'medium'); ?>><?php esc_html_e('Medium (1-50 addition/subtraction)', 'sura-product-enquiry-for-woocommerce'); ?></option>
                            <option value="hard" <?php selected($math_captcha_difficulty, 'hard'); ?>><?php esc_html_e('Hard (1-12 multiplication)', 'sura-product-enquiry-for-woocommerce'); ?></option>
                        </select>
                        <p class="description"><?php esc_html_e('Choose the difficulty level for math questions', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
            </table>
            
            <div class="captcha-preview">
                <h4><?php esc_html_e('Preview', 'sura-product-enquiry-for-woocommerce'); ?></h4>
                <div class="math-captcha-preview">
                    <label><?php esc_html_e('Security Question', 'sura-product-enquiry-for-woocommerce'); ?> *</label>
                    <div style="display: flex; align-items: center; gap: 10px; margin-top: 5px;">
                        <span id="math-question">5 + 3 = ?</span>
                        <input type="number" style="width: 80px;" placeholder="Answer">
                        <button type="button" onclick="generatePreviewQuestion()" style="padding: 5px 10px;">↻</button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- reCAPTCHA Settings -->
        <div id="recaptcha-settings" class="captcha-section" style="<?php echo $captcha_type !== 'recaptcha' ? 'display: none;' : ''; ?>">
            <h3><?php esc_html_e('Google reCAPTCHA Settings', 'sura-product-enquiry-for-woocommerce'); ?></h3>
            <p><?php esc_html_e('To use reCAPTCHA, you need to register your site with Google and get API keys.', 'sura-product-enquiry-for-woocommerce'); ?></p>
            <p><a href="https://www.google.com/recaptcha/admin" target="_blank"><?php echo esc_html__('Get reCAPTCHA Keys', 'sura-product-enquiry-for-woocommerce'); ?></a></p>
            
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Site Key', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <input type="text" name="sura_enquiry_recaptcha_site_key" value="<?php echo esc_attr($recaptcha_site_key); ?>" class="large-text">
                        <p class="description"><?php esc_html_e('The site key from your reCAPTCHA admin panel', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Secret Key', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <input type="password" name="sura_enquiry_recaptcha_secret_key" value="<?php echo esc_attr($recaptcha_secret_key); ?>" class="large-text">
                        <p class="description"><?php esc_html_e('The secret key from your reCAPTCHA admin panel (kept private)', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
            </table>
            
            <?php if (!empty($recaptcha_site_key)): ?>
            <div class="captcha-preview">
                <h4><?php esc_html_e('Preview', 'sura-product-enquiry-for-woocommerce'); ?></h4>
                <div class="recaptcha-preview">
                    <div style="background: #f9f9f9; border: 1px solid #ddd; padding: 20px; text-align: center; border-radius: 4px;">
                        <p><?php esc_html_e('reCAPTCHA widget will appear here', 'sura-product-enquiry-for-woocommerce'); ?></p>
                        <small><?php esc_html_e('(Preview not available in admin)', 'sura-product-enquiry-for-woocommerce'); ?></small>
                    </div>
                </div>
                <p>
                    <button type="button" class="button" onclick="testRecaptcha()"><?php esc_html_e('Test reCAPTCHA', 'sura-product-enquiry-for-woocommerce'); ?></button>
                </p>
                <div id="recaptcha-test-result"></div>
            </div>
            <?php endif; ?>
        </div>
        
        <?php if ($captcha_type !== 'none'): ?>
        <!-- General Captcha Settings -->
        <h3><?php esc_html_e('General Captcha Settings', 'sura-product-enquiry-for-woocommerce'); ?></h3>
        <table class="form-table">
            <tr>
                <th scope="row"><?php esc_html_e('Failed Attempts', 'sura-product-enquiry-for-woocommerce'); ?></th>
                <td>
                    <input type="number" name="sura_enquiry_captcha_max_attempts" value="<?php echo esc_attr(get_option('sura_enquiry_captcha_max_attempts', 3)); ?>" min="1" max="10" class="small-text">
                    <p class="description"><?php esc_html_e('Maximum number of failed captcha attempts before blocking (temporarily)', 'sura-product-enquiry-for-woocommerce'); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row"><?php esc_html_e('Block Duration', 'sura-product-enquiry-for-woocommerce'); ?></th>
                <td>
                    <select name="sura_enquiry_captcha_block_duration">
                        <option value="300" <?php selected(get_option('sura_enquiry_captcha_block_duration', 300), 300); ?>><?php esc_html_e('5 minutes', 'sura-product-enquiry-for-woocommerce'); ?></option>
                        <option value="600" <?php selected(get_option('sura_enquiry_captcha_block_duration'), 600); ?>><?php esc_html_e('10 minutes', 'sura-product-enquiry-for-woocommerce'); ?></option>
                        <option value="1800" <?php selected(get_option('sura_enquiry_captcha_block_duration'), 1800); ?>><?php esc_html_e('30 minutes', 'sura-product-enquiry-for-woocommerce'); ?></option>
                        <option value="3600" <?php selected(get_option('sura_enquiry_captcha_block_duration'), 3600); ?>><?php esc_html_e('1 hour', 'sura-product-enquiry-for-woocommerce'); ?></option>
                    </select>
                    <p class="description"><?php esc_html_e('How long to block after maximum failed attempts', 'sura-product-enquiry-for-woocommerce'); ?></p>
                </td>
            </tr>
        </table>
        <?php endif; ?>
        
        <?php submit_button(__('Save Captcha Settings', 'sura-product-enquiry-for-woocommerce')); ?>
    </form>
</div>

<style>
.captcha-section {
    background: #f9f9f9;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 4px;
    margin: 20px 0;
}

.captcha-preview {
    background: white;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
    margin-top: 20px;
}

.math-captcha-preview {
    max-width: 300px;
}

.math-captcha-preview label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
}

#recaptcha-test-result .notice {
    margin-top: 10px;
}
</style>

<script>
jQuery(document).ready(function($) {
    // Show/hide captcha settings based on selection
    $('input[name="sura_enquiry_captcha_type"]').change(function() {
        var selectedType = $(this).val();
        $('.captcha-section').hide();
        
        if (selectedType === 'math') {
            $('#math-captcha-settings').show();
        } else if (selectedType === 'recaptcha') {
            $('#recaptcha-settings').show();
        }
    });
    
    // Generate preview question based on difficulty
    $('#sura_enquiry_math_captcha_difficulty').change(function() {
        generatePreviewQuestion();
    });
});

function generatePreviewQuestion() {
    var difficulty = jQuery('select[name="sura_enquiry_math_captcha_difficulty"]').val();
    var question = '';
    
    switch (difficulty) {
        case 'easy':
            var num1 = Math.floor(Math.random() * 10) + 1;
            var num2 = Math.floor(Math.random() * 10) + 1;
            question = num1 + ' + ' + num2 + ' = ?';
            break;
        case 'medium':
            var num1 = Math.floor(Math.random() * 40) + 10;
            var num2 = Math.floor(Math.random() * 20) + 1;
            var operator = Math.random() > 0.5 ? '+' : '-';
            question = num1 + ' ' + operator + ' ' + num2 + ' = ?';
            break;
        case 'hard':
            var num1 = Math.floor(Math.random() * 11) + 2;
            var num2 = Math.floor(Math.random() * 11) + 2;
            question = num1 + ' × ' + num2 + ' = ?';
            break;
    }
    
    jQuery('#math-question').text(question);
}

function testRecaptcha() {
    var siteKey = jQuery('input[name="sura_enquiry_recaptcha_site_key"]').val();
    var secretKey = jQuery('input[name="sura_enquiry_recaptcha_secret_key"]').val();
    
    if (!siteKey || !secretKey) {
        jQuery('#recaptcha-test-result').html('<div class="notice notice-error"><p><?php echo esc_html__('Please enter both site key and secret key first.', 'sura-product-enquiry-for-woocommerce'); ?></p></div>');
        return;
    }
    
    // Test the keys by making a simple API call
    jQuery.post(ajaxurl, {
        action: 'test_recaptcha_keys',
        site_key: siteKey,
        secret_key: secretKey,
        nonce: '<?php echo esc_attr(wp_create_nonce('test_recaptcha')); ?>'
    }, function(response) {
        var resultDiv = jQuery('#recaptcha-test-result');
        if (response.success) {
            resultDiv.html('<div class="notice notice-success"><p>' + response.data.message + '</p></div>');
        } else {
            resultDiv.html('<div class="notice notice-error"><p>' + response.data.message + '</p></div>');
        }
    });
}

// Generate initial preview question
generatePreviewQuestion();
</script>
