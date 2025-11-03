<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <h1><?php esc_html_e('Product Enquiry Dashboard', 'sura-product-enquiry-for-woocommerce'); ?></h1>
    
    <div class="dashboard-widgets-wrap">
        <div class="dashboard-widgets">
            <!-- Statistics Cards -->
            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo intval($total_enquiries); ?></div>
                    <div class="stat-label"><?php esc_html_e('Total Enquiries', 'sura-product-enquiry-for-woocommerce'); ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo intval($new_enquiries); ?></div>
                    <div class="stat-label"><?php esc_html_e('New Enquiries', 'sura-product-enquiry-for-woocommerce'); ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo intval($this_month); ?></div>
                    <div class="stat-label"><?php esc_html_e('This Month', 'sura-product-enquiry-for-woocommerce'); ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo intval($total_enquiries > 0 ? ($new_enquiries / $total_enquiries) * 100 : 0); ?>%</div>
                    <div class="stat-label"><?php esc_html_e('Response Rate', 'sura-product-enquiry-for-woocommerce'); ?></div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="dashboard-section">
                <h3><?php esc_html_e('Quick Actions', 'sura-product-enquiry-for-woocommerce'); ?></h3>
                <div class="quick-actions">
                    <a href="<?php echo esc_url(admin_url('admin.php?page=sura-enquiry-list')); ?>" class="button button-primary">
                        <span class="dashicons dashicons-list-view"></span>
                        <?php esc_html_e('View All Enquiries', 'sura-product-enquiry-for-woocommerce'); ?>
                    </a>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=sura-enquiry-form-builder')); ?>" class="button">
                        <span class="dashicons dashicons-forms"></span>
                        <?php esc_html_e('Form Builder', 'sura-product-enquiry-for-woocommerce'); ?>
                    </a>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=sura-enquiry-email')); ?>" class="button">
                        <span class="dashicons dashicons-email-alt"></span>
                        <?php esc_html_e('Email Settings', 'sura-product-enquiry-for-woocommerce'); ?>
                    </a>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=sura-enquiry-styles')); ?>" class="button">
                        <span class="dashicons dashicons-art"></span>
                        <?php esc_html_e('Customize Styles', 'sura-product-enquiry-for-woocommerce'); ?>
                    </a>
                </div>
            </div>
            
            <!-- Recent Enquiries -->
            <div class="dashboard-section">
                <h3><?php esc_html_e('Recent Enquiries', 'sura-product-enquiry-for-woocommerce'); ?></h3>
                <?php if (empty($recent_enquiries)): ?>
                    <p><?php esc_html_e('No enquiries yet.', 'sura-product-enquiry-for-woocommerce'); ?></p>
                <?php else: ?>
                    <div class="recent-enquiries-list">
                        <?php foreach ($recent_enquiries as $enquiry): ?>
                            <div class="enquiry-item">
                                <div class="enquiry-header">
                                    <strong><?php echo esc_html($enquiry->customer_name); ?></strong>
                                    <span class="enquiry-date"><?php echo esc_html(human_time_diff(strtotime($enquiry->enquiry_date), current_time('timestamp'))) . esc_html__(' ago', 'sura-product-enquiry-for-woocommerce'); ?></span>
                                </div>
                                <div class="enquiry-product">
                                    <?php
                                    $product = sura_get_product($enquiry->product_id);
                                    if ($product) {
                                        echo esc_html($product->get_name());
                                    } else {
                                        echo esc_html__('Product not found', 'sura-product-enquiry-for-woocommerce');
                                    }
                                    ?>
                                </div>
                                <div class="enquiry-message">
                                    <?php echo esc_html(wp_trim_words($enquiry->message, 15)); ?>
                                </div>
                                <div class="enquiry-actions">
                                    <a href="mailto:<?php echo esc_attr($enquiry->customer_email); ?>" class="button button-small"><?php esc_html_e('Reply', 'sura-product-enquiry-for-woocommerce'); ?></a>
                                    <a href="<?php echo esc_url(admin_url('admin.php?page=sura-enquiry-list')); ?>" class="button button-small"><?php esc_html_e('View All', 'sura-product-enquiry-for-woocommerce'); ?></a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- System Status -->
            <div class="dashboard-section">
                <h3><?php esc_html_e('System Status', 'sura-product-enquiry-for-woocommerce'); ?></h3>
                <div class="system-status">
                    <div class="status-item">
                        <span class="status-label"><?php esc_html_e('Plugin Version:', 'sura-product-enquiry-for-woocommerce'); ?></span>
                        <span class="status-value"><?php echo esc_html(SURA_ENQUIRY_VERSION); ?></span>
                    </div>
                    <div class="status-item">
                        <span class="status-label"><?php esc_html_e('WooCommerce:', 'sura-product-enquiry-for-woocommerce'); ?></span>
                        <span class="status-value"><?php echo class_exists('WooCommerce') ? esc_html__('Active', 'sura-product-enquiry-for-woocommerce') : esc_html__('Not Active', 'sura-product-enquiry-for-woocommerce'); ?></span>
                    </div>
                    <div class="status-item">
                        <span class="status-label"><?php esc_html_e('Email Settings:', 'sura-product-enquiry-for-woocommerce'); ?></span>
                        <span class="status-value"><?php echo get_option('sura_enquiry_email_enabled', 0) ? esc_html__('Configured', 'sura-product-enquiry-for-woocommerce') : esc_html__('Not Configured', 'sura-product-enquiry-for-woocommerce'); ?></span>
                    </div>
                    <div class="status-item">
                        <span class="status-label"><?php esc_html_e('Captcha:', 'sura-product-enquiry-for-woocommerce'); ?></span>
                        <span class="status-value"><?php echo get_option('sura_enquiry_enable_captcha', 0) ? esc_html__('Enabled', 'sura-product-enquiry-for-woocommerce') : esc_html__('Disabled', 'sura-product-enquiry-for-woocommerce'); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.dashboard-widgets-wrap {
    margin-top: 20px;
}

.dashboard-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    text-align: center;
}

.stat-number {
    font-size: 2em;
    font-weight: bold;
    color: #007cba;
    margin-bottom: 10px;
}

.stat-label {
    color: #666;
    font-size: 0.9em;
}

.dashboard-section {
    background: #fff;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.dashboard-section h3 {
    margin-top: 0;
    color: #23282d;
    border-bottom: 2px solid #007cba;
    padding-bottom: 10px;
}

.quick-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-top: 15px;
}

.quick-actions .button {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 15px;
    text-decoration: none;
    border-radius: 6px;
    transition: all 0.3s ease;
}

.quick-actions .button:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.quick-actions .dashicons {
    margin-right: 8px;
    font-size: 18px;
}

.recent-enquiries-list {
    max-height: 400px;
    overflow-y: auto;
}

.enquiry-item {
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 15px;
    margin-bottom: 15px;
    background: #f9f9f9;
}

.enquiry-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.enquiry-date {
    color: #666;
    font-size: 0.9em;
}

.enquiry-product {
    font-weight: bold;
    color: #007cba;
    margin-bottom: 8px;
}

.enquiry-message {
    color: #555;
    margin-bottom: 10px;
    line-height: 1.4;
}

.enquiry-actions {
    display: flex;
    gap: 10px;
}

.enquiry-actions .button {
    padding: 5px 10px;
    font-size: 0.9em;
}

.system-status {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 15px;
}

.status-item {
    display: flex;
    justify-content: space-between;
    padding: 10px;
    background: #f5f5f5;
    border-radius: 4px;
}

.status-label {
    font-weight: bold;
    color: #333;
}

.status-value {
    color: #007cba;
    font-weight: bold;
}
</style>
