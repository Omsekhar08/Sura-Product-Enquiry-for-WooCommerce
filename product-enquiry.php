<?php
/**
 * Plugin Name: Sura Product Enquiry for WooCommerce
 * Description: Advanced enquiry system with custom form builder, email settings, and captcha
 * Version: 2.1.2
 * Author: Om Sekhar Sura 
 * Text Domain: sura-product-enquiry-for-woocommerce
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires Plugins: woocommerce
 * Plugin URI: https://homexfashions.com/sura-product-enquiry-for-woocommerce/
 * namespace omsekhar08\suraproductenquiryforwoocommerce;
 */

if (!defined('ABSPATH')) {
    exit;
}

define('SURA_ENQUIRY_VERSION', '2.1.2');
define('SURA_ENQUIRY_PLUGIN_URL', plugin_dir_url(__FILE__));
define('SURA_ENQUIRY_PLUGIN_PATH', plugin_dir_path(__FILE__));

class SURA_Product_Enquiry {
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
        
        // Force table creation if they don't exist
        add_action('admin_init', array($this, 'check_tables'));
    }
    
    public function check_tables() {
        // Only run in admin and if tables don't exist
        if (!is_admin()) return;
        
        global $wpdb;
        $enquiries_table = $wpdb->prefix . 'sura_product_enquiries';
        $fields_table = $wpdb->prefix . 'sura_enquiry_form_fields';
        
        $enquiries_exists = $wpdb->get_var("SHOW TABLES LIKE '$enquiries_table'") == $enquiries_table;
        $fields_exists = $wpdb->get_var("SHOW TABLES LIKE '$fields_table'") == $fields_table;
        
        if (!$enquiries_exists || !$fields_exists) {
            $this->create_tables();
        }
    }
    
    public function init() {
        if (!class_exists('WooCommerce')) {
            add_action('admin_notices', array($this, 'woocommerce_missing_notice'));
            return;
        }
        
        $this->includes();
        
        new SURA_Enquiry_Admin();
        new SURA_Enquiry_Handler();
        new SURA_Enquiry_Email();
        new SURA_Enquiry_Form_Builder();
        new SURA_Enquiry_Captcha();
        
        add_action('elementor/widgets/widgets_registered', array($this, 'register_elementor_widgets'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
    }
    
    private function includes() {
        require_once SURA_ENQUIRY_PLUGIN_PATH . 'includes/class-enquiry-admin.php';
        require_once SURA_ENQUIRY_PLUGIN_PATH . 'includes/class-enquiry-handler.php';
        require_once SURA_ENQUIRY_PLUGIN_PATH . 'includes/class-enquiry-email.php';
        require_once SURA_ENQUIRY_PLUGIN_PATH . 'includes/class-form-builder.php';
        require_once SURA_ENQUIRY_PLUGIN_PATH . 'includes/class-captcha.php';
        
        if (did_action('elementor/loaded')) {
            require_once SURA_ENQUIRY_PLUGIN_PATH . 'includes/class-elementor-widget.php';
        }
    }
    
    public function register_elementor_widgets() {
        if (did_action('elementor/loaded')) {
            \Elementor\Plugin::instance()->widgets_manager->register_widget_type(new \SURA_Enquiry_Elementor_Widget());
        }
    }
    
    public function enqueue_scripts() {
        wp_enqueue_style('sura-enquiry-styles', SURA_ENQUIRY_PLUGIN_URL . 'assets/css/enquiry-styles.css', array(), SURA_ENQUIRY_VERSION);
        
        // Add custom CSS
        $custom_css = get_option('sura_enquiry_custom_css', '');
        if (!empty($custom_css)) {
            wp_add_inline_style('sura-enquiry-styles', $custom_css);
        }
        
        wp_enqueue_script('sura-enquiry-scripts', 
                            SURA_ENQUIRY_PLUGIN_URL . 'assets/js/enquiry-scripts.js', 
                            array('jquery'),
                            SURA_ENQUIRY_VERSION, true
                        );
        
        wp_localize_script('sura-enquiry-scripts', 'sura_enquiry_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('sura_enquiry_nonce'),
            'captcha_enabled' => get_option('sura_enquiry_enable_captcha', 0),
            'recaptcha_site_key' => get_option('sura_enquiry_recaptcha_site_key', '')
        ));
        
        // Load reCAPTCHA if enabled
        if (get_option('sura_enquiry_captcha_type') === 'recaptcha' && get_option('sura_enquiry_recaptcha_site_key')) {
            wp_enqueue_script('google-recaptcha', 'https://www.google.com/recaptcha/api.js', array(), null, true);
        }
    }
    
    public function enqueue_admin_scripts($hook) {
        if (strpos($hook, 'sura-product-enquiry-for-woocommerce') !== false) {
            wp_enqueue_style('sura-enquiry-admin',
                                SURA_ENQUIRY_PLUGIN_URL . 'assets/css/admin-styles.css',
                                array(),
                                SURA_ENQUIRY_VERSION
                            );
            wp_enqueue_script('sura-enquiry-admin', 
                                SURA_ENQUIRY_PLUGIN_URL . 'assets/js/admin-scripts.js', 
                                array('jquery', 'wp-color-picker'), 
                                SURA_ENQUIRY_VERSION, true
                            );
            wp_enqueue_style('wp-color-picker');
            
            // CodeMirror for CSS editor
            wp_enqueue_code_editor(array('type' => 'text/css'));
            wp_enqueue_script('wp-theme-plugin-editor');
            wp_enqueue_style('wp-codemirror');
        }
    }
    
    public function activate() {
        $this->create_tables();
        
        // Set default options
        add_option('sura_enquiry_button_text', 'Send Enquiry');
        add_option('sura_enquiry_from_email', get_option('admin_email'));
        add_option('sura_enquiry_from_name', get_bloginfo('name'));
        add_option('sura_enquiry_recipient_emails', get_option('admin_email'));
        add_option('sura_enquiry_success_message', 'Thank you for your enquiry. We will get back to you soon.');
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    public function deactivate() {
        // Clean up temporary data
        flush_rewrite_rules();
    }
    
    private function create_tables() {
        global $wpdb;
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        
        // Create enquiries table
        $enquiries_table = $wpdb->prefix . 'sura_product_enquiries';
        $sql1 = "CREATE TABLE $enquiries_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            product_id bigint(20) NOT NULL,
            customer_name varchar(100) NOT NULL,
            customer_email varchar(100) NOT NULL,
            customer_phone varchar(20),
            message text,
            custom_fields longtext,
            enquiry_date datetime DEFAULT CURRENT_TIMESTAMP,
            status varchar(20) DEFAULT 'new',
            admin_notes text,
            PRIMARY KEY (id)
        ) {$wpdb->get_charset_collate()};";
        
        dbDelta($sql1);
        
        // Create form fields table
        $fields_table = $wpdb->prefix . 'sura_enquiry_form_fields';
        $sql2 = "CREATE TABLE $fields_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            field_name varchar(100) NOT NULL,
            field_label varchar(200) NOT NULL,
            field_type varchar(50) NOT NULL,
            field_options longtext,
            is_required tinyint(1) DEFAULT 0,
            field_order int(11) DEFAULT 0,
            is_active tinyint(1) DEFAULT 1,
            field_placeholder varchar(200),
            field_description text,
            PRIMARY KEY (id)
        ) {$wpdb->get_charset_collate()};";
        
        dbDelta($sql2);
        
        // Insert default form fields if table is empty
        $existing = $wpdb->get_var("SELECT COUNT(*) FROM $fields_table");
        if ($existing == 0) {
            $this->create_default_form_fields();
        }
    }
    
    private function create_default_form_fields() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sura_enquiry_form_fields';
        
        $default_fields = array(
            array(
                'field_name' => 'customer_name',
                'field_label' => 'Your Name',
                'field_type' => 'text',
                'is_required' => 1,
                'field_order' => 1,
                'field_placeholder' => 'Enter your full name'
            ),
            array(
                'field_name' => 'customer_email',
                'field_label' => 'Email Address',
                'field_type' => 'email',
                'is_required' => 1,
                'field_order' => 2,
                'field_placeholder' => 'Enter your email address'
            ),
            array(
                'field_name' => 'customer_phone',
                'field_label' => 'Phone Number',
                'field_type' => 'tel',
                'is_required' => 0,
                'field_order' => 3,
                'field_placeholder' => 'Enter your phone number (optional)'
            ),
            array(
                'field_name' => 'message',
                'field_label' => 'Your Message',
                'field_type' => 'textarea',
                'is_required' => 1,
                'field_order' => 4,
                'field_placeholder' => 'Please describe your enquiry...'
            )
        );
        
        foreach ($default_fields as $field) {
            $wpdb->insert($table_name, $field);
        }
    }
    
    public function woocommerce_missing_notice() {
        echo '<div class="error"><p><strong>Product Enquiry Pro</strong> requires WooCommerce to be installed and active.</p></div>';
    }
}

new SURA_Product_Enquiry();