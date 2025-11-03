# Product Enquiry Pro - Developer Notes

Technical documentation for developers working with the Product Enquiry Pro WordPress plugin.

## 📋 Table of Contents

1. [Architecture Overview](#architecture-overview)
2. [Database Schema](#database-schema)
3. [Class Structure](#class-structure)
4. [Hooks and Filters](#hooks-and-filters)
5. [AJAX Handlers](#ajax-handlers)
6. [Form Builder API](#form-builder-api)
7. [Email System](#email-system)
8. [Captcha Integration](#captcha-integration)
9. [Frontend Integration](#frontend-integration)
10. [Admin Interface](#admin-interface)
11. [Security Considerations](#security-considerations)
12. [Performance Optimization](#performance-optimization)
13. [Testing Guidelines](#testing-guidelines)
14. [Deployment Notes](#deployment-notes)

## 🏗️ Architecture Overview

### Plugin Structure
```
Product Enquiry Pro/
├── Main Plugin File (product-enquiry.php)
├── Core Classes (includes/)
├── Admin Interface (admin/)
├── Frontend Templates (templates/)
└── Assets (assets/)
```

### Core Components
- **WC_Product_Enquiry** - Main plugin class
- **WC_Enquiry_Admin** - Admin interface management
- **WC_Enquiry_Handler** - Form processing and AJAX
- **WC_Enquiry_Email** - Email functionality
- **WC_Enquiry_Form_Builder** - Form field management
- **WC_Enquiry_Captcha** - Captcha validation

## 🗄️ Database Schema

### Enquiries Table
```sql
CREATE TABLE `wp_wc_product_enquiries` (
    `id` mediumint(9) NOT NULL AUTO_INCREMENT,
    `product_id` bigint(20) NOT NULL,
    `customer_name` varchar(100) NOT NULL,
    `customer_email` varchar(100) NOT NULL,
    `customer_phone` varchar(20),
    `message` text,
    `custom_fields` longtext,
    `enquiry_date` datetime DEFAULT CURRENT_TIMESTAMP,
    `status` varchar(20) DEFAULT 'new',
    `admin_notes` text,
    PRIMARY KEY (`id`)
);
```

### Form Fields Table
```sql
CREATE TABLE `wp_wc_enquiry_form_fields` (
    `id` mediumint(9) NOT NULL AUTO_INCREMENT,
    `field_name` varchar(100) NOT NULL,
    `field_label` varchar(200) NOT NULL,
    `field_type` varchar(50) NOT NULL,
    `field_options` longtext,
    `is_required` tinyint(1) DEFAULT 0,
    `field_order` int(11) DEFAULT 0,
    `is_active` tinyint(1) DEFAULT 1,
    `field_placeholder` varchar(200),
    `field_description` text,
    PRIMARY KEY (`id`)
);
```

### Database Operations
```php
// Get enquiries with pagination
$enquiries = $wpdb->get_results($wpdb->prepare(
    "SELECT * FROM {$wpdb->prefix}wc_product_enquiries 
     ORDER BY enquiry_date DESC LIMIT %d OFFSET %d",
    $per_page, $offset
));

// Insert new enquiry
$wpdb->insert(
    $wpdb->prefix . 'wc_product_enquiries',
    array(
        'product_id' => $product_id,
        'customer_name' => $customer_name,
        'customer_email' => $customer_email,
        'message' => $message
    ),
    array('%d', '%s', '%s', '%s')
);
```

## 🏛️ Class Structure

### Main Plugin Class
```php
class WC_Product_Enquiry {
    public function __construct() {
        // Initialize plugin
        add_action('init', array($this, 'init'));
        add_action('plugins_loaded', array($this, 'load_textdomain'));
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }
    
    public function init() {
        // Load dependencies
        $this->includes();
        
        // Initialize components
        new WC_Enquiry_Admin();
        new WC_Enquiry_Handler();
        new WC_Enquiry_Email();
        new WC_Enquiry_Form_Builder();
        new WC_Enquiry_Captcha();
    }
}
```

### Form Builder Class
```php
class WC_Enquiry_Form_Builder {
    public function get_field_types() {
        return array(
            'text' => 'Text Input',
            'email' => 'Email Input',
            'tel' => 'Phone Number',
            'textarea' => 'Text Area',
            'select' => 'Dropdown Select',
            'radio' => 'Radio Buttons',
            'checkbox' => 'Checkboxes'
        );
    }
    
    public function render_form_field($field) {
        // Generate HTML for form field
        switch ($field->field_type) {
            case 'text':
                return $this->render_text_field($field);
            case 'email':
                return $this->render_email_field($field);
            // ... other field types
        }
    }
}
```

## 🔗 Hooks and Filters

### Available Filters
```php
// Customize button text
add_filter('wc_enquiry_button_text', function($text) {
    return 'Custom Enquiry Text';
});

// Modify form fields
add_filter('wc_enquiry_form_fields', function($fields) {
    // Add custom fields or modify existing ones
    return $fields;
});

// Customize email template
add_filter('wc_enquiry_email_template', function($template) {
    return $template;
});

// Modify enquiry data before save
add_filter('wc_enquiry_data_before_save', function($data) {
    // Validate or modify enquiry data
    return $data;
});
```

### Available Actions
```php
// After enquiry is submitted
add_action('wc_enquiry_submitted', function($enquiry_id, $data) {
    // Custom logic after enquiry submission
}, 10, 2);

// Before email is sent
add_action('wc_enquiry_before_email_send', function($enquiry_id, $email_data) {
    // Modify email data or add custom logic
}, 10, 2);

// After email is sent
add_action('wc_enquiry_after_email_send', function($enquiry_id, $email_data) {
    // Log email sending or perform other actions
}, 10, 2);
```

## ⚡ AJAX Handlers

### Frontend AJAX
```php
// Submit enquiry
add_action('wp_ajax_submit_enquiry', 'handle_enquiry_submission');
add_action('wp_ajax_nopriv_submit_enquiry', 'handle_enquiry_submission');

function handle_enquiry_submission() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'wc_enquiry_nonce')) {
        wp_send_json_error(array('message' => 'Security check failed'));
    }
    
    // Validate captcha
    $captcha = new WC_Enquiry_Captcha();
    if (!$captcha->validate_captcha($_POST)) {
        wp_send_json_error(array('message' => 'Captcha validation failed'));
    }
    
    // Process enquiry
    $handler = new WC_Enquiry_Handler();
    $result = $handler->process_enquiry($_POST);
    
    if ($result['success']) {
        wp_send_json_success($result);
    } else {
        wp_send_json_error($result);
    }
}
```

### Admin AJAX
```php
// Form builder actions
add_action('wp_ajax_add_form_field', 'add_form_field');
add_action('wp_ajax_update_form_field', 'update_form_field');
add_action('wp_ajax_delete_form_field', 'delete_form_field');
add_action('wp_ajax_reorder_form_fields', 'reorder_form_fields');

// Admin enquiry actions
add_action('wp_ajax_get_enquiry_details', 'get_enquiry_details');
add_action('wp_ajax_send_test_enquiry_email', 'send_test_email');
```

## 🛠️ Form Builder API

### Field Management
```php
// Add new field
$field_data = array(
    'field_name' => 'custom_field',
    'field_label' => 'Custom Field',
    'field_type' => 'text',
    'is_required' => 1,
    'field_order' => 5
);

$form_builder = new WC_Enquiry_Form_Builder();
$field_id = $form_builder->add_form_field($field_data);

// Update field
$form_builder->update_form_field($field_id, $field_data);

// Delete field
$form_builder->delete_form_field($field_id);

// Reorder fields
$field_orders = array(
    1 => 1,
    2 => 2,
    3 => 3
);
$form_builder->reorder_form_fields($field_orders);
```

### Field Rendering
```php
// Get all form fields
$fields = $form_builder->get_form_fields();

// Render specific field
$field_html = $form_builder->render_form_field($field);

// Render complete form
$form_html = $form_builder->render_form_preview();
```

## 📧 Email System

### Email Configuration
```php
// Configure SMTP settings
add_action('phpmailer_init', function($phpmailer) {
    if (get_option('wc_enquiry_smtp_enable')) {
        $phpmailer->isSMTP();
        $phpmailer->Host = get_option('wc_enquiry_smtp_host');
        $phpmailer->SMTPAuth = true;
        $phpmailer->Username = get_option('wc_enquiry_smtp_username');
        $phpmailer->Password = get_option('wc_enquiry_smtp_password');
        $phpmailer->SMTPSecure = get_option('wc_enquiry_smtp_encryption');
        $phpmailer->Port = get_option('wc_enquiry_smtp_port');
    }
});
```

### Email Templates
```php
// Default email template
$template = "
<h2>New Product Enquiry</h2>
<p><strong>Customer Name:</strong> {customer_name}</p>
<p><strong>Email:</strong> {customer_email}</p>
<p><strong>Product:</strong> {product_name}</p>
<p><strong>Message:</strong> {message}</p>
<p><strong>Date:</strong> {date}</p>
";

// Send email
$email = new WC_Enquiry_Email();
$email->send_enquiry_email($enquiry_data, $template);
```

## 🛡️ Captcha Integration

### Math Captcha
```php
// Generate math question
$captcha = new WC_Enquiry_Captcha();
$captcha_data = $captcha->generate_math_question('medium');

// Verify answer
$is_valid = $captcha->verify_math_captcha($user_answer, $hash);
```

### reCAPTCHA
```php
// Render reCAPTCHA
$recaptcha_html = $captcha->render_recaptcha();

// Verify reCAPTCHA
$is_valid = $captcha->validate_recaptcha($recaptcha_response);
```

## 🎨 Frontend Integration

### Button Display
```php
// Add enquiry button to product pages
add_action('woocommerce_after_add_to_cart_button', 'display_enquiry_button');

function display_enquiry_button() {
    global $product;
    
    $button_text = get_option('wc_enquiry_button_text', 'Send Enquiry');
    $product_id = $product->get_id();
    
    echo '<button class="wc-enquiry-btn" onclick="openEnquiryPopup(' . $product_id . ')">';
    echo esc_html($button_text);
    echo '</button>';
}
```

### Form Display
```php
// Render enquiry form
function render_enquiry_form($product_id) {
    $form_builder = new WC_Enquiry_Form_Builder();
    $fields = $form_builder->get_form_fields();
    
    ob_start();
    include(WC_ENQUIRY_PLUGIN_PATH . 'templates/enquiry-form.php');
    return ob_get_clean();
}
```

### JavaScript Integration
```javascript
// Open enquiry popup
function openEnquiryPopup(productId) {
    document.getElementById('enquiry-product-id').value = productId;
    document.getElementById('wc-enquiry-popup').style.display = 'block';
}

// Submit enquiry form
jQuery('#wc-enquiry-form').on('submit', function(e) {
    e.preventDefault();
    
    var formData = new FormData(this);
    formData.append('action', 'submit_enquiry');
    formData.append('nonce', wc_enquiry_ajax.nonce);
    
    jQuery.post(wc_enquiry_ajax.ajax_url, formData, function(response) {
        if (response.success) {
            showMessage('Enquiry sent successfully!', 'success');
        } else {
            showMessage('Error: ' + response.data.message, 'error');
        }
    });
});
```

## 🖥️ Admin Interface

### Menu Registration
```php
// Add admin menu
add_action('admin_menu', function() {
    add_submenu_page(
        'woocommerce',
        'Product Enquiry Pro',
        'Product Enquiry',
        'manage_woocommerce',
        'product-enquiry-pro',
        array($this, 'admin_dashboard')
    );
});
```

### Settings Registration
```php
// Register settings
add_action('admin_init', function() {
    register_setting('wc_enquiry_options', 'wc_enquiry_button_text');
    register_setting('wc_enquiry_options', 'wc_enquiry_from_email');
    register_setting('wc_enquiry_options', 'wc_enquiry_smtp_enable');
    // ... more settings
});
```

### Admin Pages
```php
// Dashboard page
public function admin_dashboard() {
    include(WC_ENQUIRY_PLUGIN_PATH . 'admin/dashboard.php');
}

// Enquiry list page
public function enquiry_list_page() {
    include(WC_ENQUIRY_PLUGIN_PATH . 'admin/enquiry-list.php');
}

// Form builder page
public function form_builder_page() {
    include(WC_ENQUIRY_PLUGIN_PATH . 'admin/form-builder.php');
}
```

## 🔒 Security Considerations

### Data Validation
```php
// Sanitize input data
$customer_name = sanitize_text_field($_POST['customer_name']);
$customer_email = sanitize_email($_POST['customer_email']);
$message = sanitize_textarea_field($_POST['message']);

// Validate email
if (!is_email($customer_email)) {
    wp_send_json_error(array('message' => 'Invalid email address'));
}
```

### Nonce Verification
```php
// Verify nonce for all AJAX requests
if (!wp_verify_nonce($_POST['nonce'], 'wc_enquiry_nonce')) {
    wp_send_json_error(array('message' => 'Security check failed'));
}
```

### SQL Injection Prevention
```php
// Use prepared statements
$wpdb->prepare("SELECT * FROM {$wpdb->prefix}wc_product_enquiries WHERE id = %d", $enquiry_id);

// Escape output
echo esc_html($enquiry->customer_name);
echo esc_attr($enquiry->customer_email);
```

### XSS Prevention
```php
// Sanitize output
echo wp_kses_post($enquiry->message);

// Use WordPress escaping functions
echo esc_url($product_url);
echo esc_js($javascript_data);
```

## ⚡ Performance Optimization

### Database Optimization
```php
// Use indexes for frequently queried columns
ALTER TABLE wp_wc_product_enquiries ADD INDEX idx_status_date (status, enquiry_date);
ALTER TABLE wp_wc_product_enquiries ADD INDEX idx_product_id (product_id);

// Limit query results
$enquiries = $wpdb->get_results($wpdb->prepare(
    "SELECT * FROM {$wpdb->prefix}wc_product_enquiries 
     ORDER BY enquiry_date DESC LIMIT %d",
    20
));
```

### Caching
```php
// Cache form fields
$form_fields = wp_cache_get('wc_enquiry_form_fields');
if (false === $form_fields) {
    $form_fields = $form_builder->get_form_fields();
    wp_cache_set('wc_enquiry_form_fields', $form_fields, '', 3600);
}
```

### Asset Optimization
```php
// Enqueue scripts only when needed
add_action('wp_enqueue_scripts', function() {
    if (is_product()) {
        wp_enqueue_script('wc-enquiry-scripts');
        wp_enqueue_style('wc-enquiry-styles');
    }
});
```

## 🧪 Testing Guidelines

### Unit Testing
```php
// Test form field creation
public function test_add_form_field() {
    $form_builder = new WC_Enquiry_Form_Builder();
    $field_data = array(
        'field_name' => 'test_field',
        'field_label' => 'Test Field',
        'field_type' => 'text'
    );
    
    $field_id = $form_builder->add_form_field($field_data);
    $this->assertGreaterThan(0, $field_id);
}
```

### Integration Testing
```php
// Test enquiry submission
public function test_enquiry_submission() {
    $enquiry_data = array(
        'product_id' => 123,
        'customer_name' => 'Test User',
        'customer_email' => 'test@example.com',
        'message' => 'Test enquiry'
    );
    
    $handler = new WC_Enquiry_Handler();
    $result = $handler->process_enquiry($enquiry_data);
    
    $this->assertTrue($result['success']);
}
```

### Browser Testing
- Test form submission in different browsers
- Verify responsive design on mobile devices
- Check JavaScript functionality
- Test email delivery

## 🚀 Deployment Notes

### Pre-deployment Checklist
- [ ] Test all functionality in staging environment
- [ ] Verify database migrations
- [ ] Check email configuration
- [ ] Test captcha functionality
- [ ] Verify admin interface
- [ ] Check frontend display

### Database Migration
```php
// Version control for database changes
function wc_enquiry_db_version() {
    return get_option('wc_enquiry_db_version', '1.0.0');
}

function wc_enquiry_update_db() {
    $current_version = wc_enquiry_db_version();
    
    if (version_compare($current_version, '2.0.0', '<')) {
        // Add new columns or tables
        $wpdb->query("ALTER TABLE {$wpdb->prefix}wc_product_enquiries ADD COLUMN custom_fields longtext");
        update_option('wc_enquiry_db_version', '2.0.0');
    }
}
```

### Backup Strategy
```php
// Backup enquiries before major updates
function backup_enquiries() {
    global $wpdb;
    $enquiries = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}wc_product_enquiries");
    update_option('wc_enquiry_backup_' . time(), $enquiries);
}
```

### Error Handling
```php
// Log errors for debugging
function wc_enquiry_log_error($message, $data = array()) {
    error_log('WC Enquiry Error: ' . $message . ' - ' . json_encode($data));
}

// Graceful degradation
try {
    $result = $form_builder->add_form_field($field_data);
} catch (Exception $e) {
    wc_enquiry_log_error('Failed to add form field', array(
        'error' => $e->getMessage(),
        'field_data' => $field_data
    ));
    return false;
}
```

## 📚 Additional Resources

### WordPress Coding Standards
- Follow [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/)
- Use WordPress naming conventions
- Implement proper security measures

### Plugin Development Best Practices
- Use WordPress hooks and filters
- Implement proper error handling
- Follow WordPress database conventions
- Use WordPress built-in functions

### Debugging Tools
- Enable WordPress debug mode
- Use Query Monitor plugin
- Check browser developer tools
- Monitor server error logs

---

**Note**: This documentation is for developers working with the Product Enquiry Pro plugin. Always test changes in a development environment before deploying to production. 