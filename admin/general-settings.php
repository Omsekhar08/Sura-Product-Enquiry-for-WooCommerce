<?php
if (!defined('ABSPATH')) {
    exit;
}

$button_text = get_option('sura_enquiry_button_text', 'Send Enquiry');
$button_position = get_option('sura_enquiry_button_position', 'after_add_to_cart');
$show_for_users = get_option('sura_enquiry_show_for_users', 'all');
$show_out_of_stock = get_option('sura_enquiry_show_out_of_stock', 0);
$hide_price = get_option('sura_enquiry_hide_price', 0);
$hide_add_to_cart = get_option('sura_enquiry_hide_add_to_cart', 0);
?>

<div class="wrap">
    <h1><?php esc_html_e('General Settings', 'sura-product-enquiry-for-woocommerce'); ?></h1>
    <p><?php esc_html_e('Configure general settings for your product enquiry system.', 'sura-product-enquiry-for-woocommerce'); ?></p>
    
    <form method="post">
        <?php wp_nonce_field('general_settings_nonce'); ?>
        
        <div class="nav-tab-wrapper">
            <a href="#button-settings" class="nav-tab nav-tab-active"><?php esc_html_e('Button Settings', 'sura-product-enquiry-for-woocommerce'); ?></a>
            <a href="#display-settings" class="nav-tab"><?php esc_html_e('Display Settings', 'sura-product-enquiry-for-woocommerce'); ?></a>
            <a href="#catalog-mode" class="nav-tab"><?php esc_html_e('Catalog Mode', 'sura-product-enquiry-for-woocommerce'); ?></a>
            <a href="#advanced-settings" class="nav-tab"><?php esc_html_e('Advanced', 'sura-product-enquiry-for-woocommerce'); ?></a>
        </div>
        
        <!-- Button Settings Tab -->
        <div id="button-settings" class="tab-content">
            <h3><?php esc_html_e('Enquiry Button Settings', 'sura-product-enquiry-for-woocommerce'); ?></h3>
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Button Text', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <input type="text" name="sura_enquiry_button_text" value="<?php echo esc_attr($button_text); ?>" class="regular-text" required>
                        <p class="description"><?php esc_html_e('Text that appears on the enquiry button', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Button Position', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="radio" name="sura_enquiry_button_position" value="before_add_to_cart" <?php checked($button_position, 'before_add_to_cart'); ?>>
                                <?php esc_html_e('Before Add to Cart button', 'sura-product-enquiry-for-woocommerce'); ?>
                            </label><br>
                            
                            <label>
                                <input type="radio" name="sura_enquiry_button_position" value="after_add_to_cart" <?php checked($button_position, 'after_add_to_cart'); ?>>
                                <?php esc_html_e('After Add to Cart button', 'sura-product-enquiry-for-woocommerce'); ?>
                            </label><br>
                            
                            <label>
                                <input type="radio" name="sura_enquiry_button_position" value="product_tabs" <?php checked($button_position, 'product_tabs'); ?>>
                                <?php esc_html_e('In product tabs', 'sura-product-enquiry-for-woocommerce'); ?>
                            </label><br>
                            
                            <label>
                                <input type="radio" name="sura_enquiry_button_position" value="manual" <?php checked($button_position, 'manual'); ?>>
                                <?php esc_html_e('Manual placement (shortcode only)', 'sura-product-enquiry-for-woocommerce'); ?>
                            </label>
                        </fieldset>
                        <p class="description"><?php esc_html_e('Choose where the enquiry button should appear on product pages', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Button Style', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <select name="sura_enquiry_button_style">
                            <option value="primary" <?php selected(get_option('sura_enquiry_button_style', 'primary'), 'primary'); ?>><?php esc_html_e('Primary Button', 'sura-product-enquiry-for-woocommerce'); ?></option>
                            <option value="secondary" <?php selected(get_option('sura_enquiry_button_style'), 'secondary'); ?>><?php esc_html_e('Secondary Button', 'sura-product-enquiry-for-woocommerce'); ?></option>
                            <option value="link" <?php selected(get_option('sura_enquiry_button_style'), 'link'); ?>><?php esc_html_e('Text Link', 'sura-product-enquiry-for-woocommerce'); ?></option>
                            <option value="custom" <?php selected(get_option('sura_enquiry_button_style'), 'custom'); ?>><?php esc_html_e('Custom Style', 'sura-product-enquiry-for-woocommerce'); ?></option>
                        </select>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Display Settings Tab -->
        <div id="display-settings" class="tab-content" style="display: none;">
            <h3><?php esc_html_e('Display Settings', 'sura-product-enquiry-for-woocommerce'); ?></h3>
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Show Button For', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <select name="sura_enquiry_show_for_users">
                            <option value="all" <?php selected($show_for_users, 'all'); ?>><?php esc_html_e('All Visitors', 'sura-product-enquiry-for-woocommerce'); ?></option>
                            <option value="logged_in" <?php selected($show_for_users, 'logged_in'); ?>><?php esc_html_e('Logged In Users Only', 'sura-product-enquiry-for-woocommerce'); ?></option>
                            <option value="logged_out" <?php selected($show_for_users, 'logged_out'); ?>><?php esc_html_e('Logged Out Users Only', 'sura-product-enquiry-for-woocommerce'); ?></option>
                        </select>
                        <p class="description"><?php esc_html_e('Control who can see the enquiry button', 'sura-product-enquiry-for-woocommerce'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Show for Out of Stock Products', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="sura_enquiry_show_out_of_stock" value="1" <?php checked($show_out_of_stock, 1); ?>>
                            <?php esc_html_e('Display enquiry button when products are out of stock', 'sura-product-enquiry-for-woocommerce'); ?>
                        </label>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Catalog Mode Tab -->
        <div id="catalog-mode" class="tab-content" style="display: none;">
            <h3><?php esc_html_e('Catalog Mode Settings', 'sura-product-enquiry-for-woocommerce'); ?></h3>
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Hide Price', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="sura_enquiry_hide_price" value="1" <?php checked($hide_price, 1); ?>>
                            <?php esc_html_e('Hide product prices when enquiry is enabled', 'sura-product-enquiry-for-woocommerce'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Hide Add to Cart', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="sura_enquiry_hide_add_to_cart" value="1" <?php checked($hide_add_to_cart, 1); ?>>
                            <?php esc_html_e('Hide Add to Cart button when enquiry is enabled', 'sura-product-enquiry-for-woocommerce'); ?>
                        </label>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- Advanced Settings Tab -->
        <div id="advanced-settings" class="tab-content" style="display: none;">
            <h3><?php esc_html_e('Advanced Settings', 'sura-product-enquiry-for-woocommerce'); ?></h3>
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Enable Debug Mode', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="sura_enquiry_debug_mode" value="1" <?php checked(get_option('sura_enquiry_debug_mode', 0), 1); ?>>
                            <?php esc_html_e('Enable debug logging for troubleshooting', 'sura-product-enquiry-for-woocommerce'); ?>
                        </label>
                    </td>
                </tr>
            </table>
        </div>
        
        <?php submit_button(__('Save Settings', 'sura-product-enquiry-for-woocommerce')); ?>
    </form>
</div>

<script>
jQuery(document).ready(function($) {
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
});
</script>
