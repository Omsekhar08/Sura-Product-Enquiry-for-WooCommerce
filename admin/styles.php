<?php
if (!defined('ABSPATH')) {
    exit;
}

$custom_css = get_option('sura_enquiry_custom_css', '');
$form_theme = get_option('sura_enquiry_form_theme', 'default');
?>

<div class="wrap">
    <h1><?php esc_html_e('Style Customizer', 'sura-product-enquiry-for-woocommerce'); ?></h1>
    <p><?php esc_html_e('Customize the appearance of your enquiry forms and buttons.', 'sura-product-enquiry-for-woocommerce'); ?></p>
    
    <div class="nav-tab-wrapper">
        <a href="#predefined-themes" class="nav-tab nav-tab-active"><?php esc_html_e('Themes', 'sura-product-enquiry-for-woocommerce'); ?></a>
        <a href="#custom-css" class="nav-tab"><?php esc_html_e('Custom CSS', 'sura-product-enquiry-for-woocommerce'); ?></a>
        <a href="#style-preview" class="nav-tab"><?php esc_html_e('Preview', 'sura-product-enquiry-for-woocommerce'); ?></a>
    </div>
    
    <form method="post">
        <?php wp_nonce_field('styles_nonce'); ?>
        
        <!-- Predefined Themes Tab -->
        <div id="predefined-themes" class="tab-content">
            <h3><?php esc_html_e('Choose a Theme', 'sura-product-enquiry-for-woocommerce'); ?></h3>
            <p><?php esc_html_e('Select a predefined theme for your enquiry forms.', 'sura-product-enquiry-for-woocommerce'); ?></p>
            
            <div class="theme-selector">
                <div class="theme-option">
                    <input type="radio" name="sura_enquiry_form_theme" value="default" id="theme_default" <?php checked($form_theme, 'default'); ?>>
                    <label for="theme_default">
                        <div class="theme-preview">
                            <div class="theme-screenshot">
                                <div class="mock-form default-theme">
                                    <div class="mock-field">
                                        <label>Name</label>
                                        <input type="text" placeholder="Your name">
                                    </div>
                                    <button class="mock-button">Send Enquiry</button>
                                </div>
                            </div>
                            <h4><?php esc_html_e('Default Theme', 'sura-product-enquiry-for-woocommerce'); ?></h4>
                            <p><?php esc_html_e('Clean and simple design', 'sura-product-enquiry-for-woocommerce'); ?></p>
                        </div>
                    </label>
                </div>
                
                <div class="theme-option">
                    <input type="radio" name="sura_enquiry_form_theme" value="modern" id="theme_modern" <?php checked($form_theme, 'modern'); ?>>
                    <label for="theme_modern">
                        <div class="theme-preview">
                            <div class="theme-screenshot">
                                <div class="mock-form modern-theme">
                                    <div class="mock-field">
                                        <label>Name</label>
                                        <input type="text" placeholder="Your name">
                                    </div>
                                    <button class="mock-button">Send Enquiry</button>
                                </div>
                            </div>
                            <h4><?php esc_html_e('Modern Theme', 'sura-product-enquiry-for-woocommerce'); ?></h4>
                            <p><?php esc_html_e('Sleek modern design with rounded corners', 'sura-product-enquiry-for-woocommerce'); ?></p>
                        </div>
                    </label>
                </div>
                
                <div class="theme-option">
                    <input type="radio" name="sura_enquiry_form_theme" value="minimal" id="theme_minimal" <?php checked($form_theme, 'minimal'); ?>>
                    <label for="theme_minimal">
                        <div class="theme-preview">
                            <div class="theme-screenshot">
                                <div class="mock-form minimal-theme">
                                    <div class="mock-field">
                                        <label>Name</label>
                                        <input type="text" placeholder="Your name">
                                    </div>
                                    <button class="mock-button">Send Enquiry</button>
                                </div>
                            </div>
                            <h4><?php esc_html_e('Minimal Theme', 'sura-product-enquiry-for-woocommerce'); ?></h4>
                            <p><?php esc_html_e('Ultra-clean minimal design', 'sura-product-enquiry-for-woocommerce'); ?></p>
                        </div>
                    </label>
                </div>
                
                <div class="theme-option">
                    <input type="radio" name="sura_enquiry_form_theme" value="colorful" id="theme_colorful" <?php checked($form_theme, 'colorful'); ?>>
                    <label for="theme_colorful">
                        <div class="theme-preview">
                            <div class="theme-screenshot">
                                <div class="mock-form colorful-theme">
                                    <div class="mock-field">
                                        <label>Name</label>
                                        <input type="text" placeholder="Your name">
                                    </div>
                                    <button class="mock-button">Send Enquiry</button>
                                </div>
                            </div>
                            <h4><?php esc_html_e('Colorful Theme', 'sura-product-enquiry-for-woocommerce'); ?></h4>
                            <p><?php esc_html_e('Vibrant colors and gradients', 'sura-product-enquiry-for-woocommerce'); ?></p>
                        </div>
                    </label>
                </div>
            </div>
        </div>
        
        <!-- Custom CSS Tab -->
        <div id="custom-css" class="tab-content" style="display: none;">
            <h3><?php esc_html_e('Custom CSS', 'sura-product-enquiry-for-woocommerce'); ?></h3>
            <p><?php esc_html_e('Add your own custom CSS to further customize the appearance.', 'sura-product-enquiry-for-woocommerce'); ?></p>
            
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Custom CSS', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <textarea name="sura_enquiry_custom_css" id="custom_css_editor" rows="20" class="large-text code"><?php echo esc_textarea($custom_css); ?></textarea>
                        <p class="description"><?php esc_html_e('Add custom CSS to override default styles. Use the preview tab to see your changes.', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Preview Tab -->
        <div id="style-preview" class="tab-content" style="display: none;">
            <h3><?php esc_html_e('Style Preview', 'sura-product-enquiry-for-woocommerce'); ?></h3>
            <p><?php esc_html_e('Preview how your enquiry form will look with the selected theme and custom CSS.', 'sura-product-enquiry-for-woocommerce'); ?></p>
            
            <div class="preview-container">
                <div class="preview-form">
                    <h4><?php esc_html_e('Product Enquiry Form', 'sura-product-enquiry-for-woocommerce'); ?></h4>
                    <form class="sura-enquiry-form preview-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="preview_name"><?php esc_html_e('Name', 'sura-product-enquiry-for-woocommerce'); ?> *</label>
                                <input type="text" id="preview_name" name="customer_name" required>
                            </div>
                            <div class="form-group">
                                <label for="preview_email"><?php esc_html_e('Email', 'sura-product-enquiry-for-woocommerce'); ?> *</label>
                                <input type="email" id="preview_email" name="customer_email" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="preview_phone"><?php esc_html_e('Phone', 'sura-product-enquiry-for-woocommerce'); ?></label>
                                <input type="tel" id="preview_phone" name="customer_phone">
                            </div>
                            <div class="form-group">
                                <label for="preview_subject"><?php esc_html_e('Subject', 'sura-product-enquiry-for-woocommerce'); ?></label>
                                <input type="text" id="preview_subject" name="subject">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="preview_message"><?php esc_html_e('Message', 'sura-product-enquiry-for-woocommerce'); ?> *</label>
                            <textarea id="preview_message" name="message" rows="5" required></textarea>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="sura-enquiry-btn"><?php esc_html_e('Send Enquiry', 'sura-product-enquiry-for-woocommerce'); ?></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <?php submit_button(__('Save Styles', 'sura-product-enquiry-for-woocommerce')); ?>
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

.theme-selector {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.theme-option {
    border: 2px solid #ddd;
    border-radius: 8px;
    padding: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.theme-option:hover {
    border-color: #007cba;
}

.theme-option input[type="radio"] {
    display: none;
}

.theme-option input[type="radio"]:checked + label .theme-preview {
    border-color: #007cba;
    box-shadow: 0 0 10px rgba(0, 124, 186, 0.3);
}

.theme-preview {
    border: 2px solid #ddd;
    border-radius: 6px;
    padding: 10px;
    transition: all 0.3s ease;
}

.theme-screenshot {
    margin-bottom: 15px;
}

.mock-form {
    padding: 15px;
    border-radius: 6px;
}

.mock-field {
    margin-bottom: 15px;
}

.mock-field label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

.mock-field input {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.mock-button {
    background: #007cba;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

/* Theme Styles */
.default-theme {
    background: #f9f9f9;
}

.modern-theme {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.modern-theme input {
    border-radius: 8px;
    border: none;
    padding: 12px;
}

.modern-theme .mock-button {
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
}

.minimal-theme {
    background: white;
    border: 1px solid #eee;
}

.minimal-theme input {
    border: none;
    border-bottom: 2px solid #eee;
    border-radius: 0;
    padding: 10px 0;
}

.minimal-theme .mock-button {
    background: #333;
    border-radius: 0;
}

.colorful-theme {
    background: linear-gradient(45deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4);
    background-size: 400% 400%;
    animation: gradient 3s ease infinite;
}

@keyframes gradient {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.colorful-theme input {
    border-radius: 20px;
    border: none;
    padding: 12px 20px;
    background: rgba(255, 255, 255, 0.9);
}

.colorful-theme .mock-button {
    border-radius: 20px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
}

.preview-container {
    max-width: 600px;
    margin: 0 auto;
}

.preview-form {
    background: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.preview-form h4 {
    margin-top: 0;
    margin-bottom: 20px;
    color: #333;
    border-bottom: 2px solid #007cba;
    padding-bottom: 10px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #333;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
}

.form-group textarea {
    resize: vertical;
    min-height: 100px;
}

.sura-enquiry-btn {
    background: #007cba;
    color: white;
    padding: 12px 24px;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.sura-enquiry-btn:hover {
    background: #005a87;
}

#custom_css_editor {
    font-family: 'Courier New', monospace;
    font-size: 14px;
    line-height: 1.4;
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
    
    // Theme selection
    $('input[name="sura_enquiry_form_theme"]').change(function() {
        var selectedTheme = $(this).val();
        updatePreviewTheme(selectedTheme);
    });
    
    // Custom CSS live preview
    $('#custom_css_editor').on('input', function() {
        var customCSS = $(this).val();
        updateCustomCSS(customCSS);
    });
    
    function updatePreviewTheme(theme) {
        $('.preview-form').removeClass('default-theme modern-theme minimal-theme colorful-theme');
        $('.preview-form').addClass(theme + '-theme');
    }
    
    function updateCustomCSS(css) {
        // Remove existing custom CSS
        $('#custom-css-style').remove();
        
        if (css.trim()) {
            $('head').append('<style id="custom-css-style">' + css + '</style>');
        }
    }
    
    // Initialize preview with current theme
    updatePreviewTheme('<?php echo esc_js($form_theme); ?>');
    updateCustomCSS('<?php echo esc_js($custom_css); ?>');
});
</script>
