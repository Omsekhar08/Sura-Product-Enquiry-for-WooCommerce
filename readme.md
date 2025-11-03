# Sura Product Enquiry for WooCommerce
Tested up to: 6.8
Stable tag: 2.1.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Advanced product enquiry system for WooCommerce: custom form builder, email notifications, captcha (Math or Google reCAPTCHA), and modern styling.

## 🚀 Features

### Core Functionality
- **Product Enquiry System** - Allow customers to enquire about products without purchasing
- **Custom Form Builder** - Create and customize enquiry forms with drag-and-drop interface
- **Email Notifications** - Configure SMTP settings and email templates
- **Captcha Protection** - Math captcha and Google reCAPTCHA integration
- **Admin Dashboard** - Complete enquiry management system
- **Responsive Design** - Works on all devices and themes

### Advanced Features
- **Multiple Form Fields** - Text, email, phone, textarea, select, radio, checkbox
- **Form Field Reordering** - Drag and drop to arrange form fields
- **Custom Styling** - Multiple themes and custom CSS support
- **Email Templates** - Rich HTML email templates with placeholders
- **Bulk Actions** - Delete multiple enquiries at once
- **Search & Filter** - Find enquiries by status, date, or content
- **Export Functionality** - Export enquiries to CSV
- **Elementor Integration** - Widget for Elementor page builder

## 📋 Requirements

- WordPress 5.0 or higher
- WooCommerce 3.0 or higher
- PHP 7.4 or higher
- MySQL 5.6 or higher

## 🛠️ Installation

1. **Upload Plugin Files**
   ```bash
   # Upload the plugin folder to your WordPress plugins directory
   wp-content/plugins/sura-product-enquiry-for-woocommerce/
   ```

2. **Activate Plugin**
   - Go to WordPress Admin → Plugins
   - Find "Sura Product Enquiry for WooCommerce" and click "Activate"

3. **Database Setup**
   - The plugin will automatically create required database tables

4. **Configure Settings**
   - Go to Product Enquiry (WP Admin menu)
   - Configure email settings, form builder, and styling

## ⚙️ Configuration

### 1. Email Settings
Navigate to **WooCommerce → Product Enquiry Pro → Email Settings**

#### SMTP Configuration
- Enable custom SMTP for better email delivery
- Configure Gmail, Outlook, or other SMTP servers
- Test email functionality

#### Email Recipients
- Set primary recipients for enquiry notifications
- Configure CC and BCC recipients
- Customize "From" email and name

#### Email Templates
- Rich HTML email templates with placeholders
- Available placeholders: `{customer_name}`, `{customer_email}`, `{product_name}`, `{message}`, etc.

### 2. Form Builder
Navigate to **WooCommerce → Product Enquiry Pro → Form Builder**

#### Field Types Available
- **Text** - Single line text input
- **Email** - Email address validation
- **Phone** - Telephone number input
- **Textarea** - Multi-line text input
- **Select** - Dropdown selection
- **Radio** - Radio button group
- **Checkbox** - Checkbox group

#### Form Customization
- Add/remove form fields
- Reorder fields with drag-and-drop
- Set field requirements
- Add placeholders and descriptions
- Configure field options for select/radio/checkbox

### 3. Captcha Settings
Navigate to **Product Enquiry → Captcha Settings**

#### Captcha Types
- **None** - No captcha protection
- **Math Captcha** - Simple mathematical questions
- **Google reCAPTCHA** - Advanced bot protection

#### Math Captcha Options
- Easy, Medium, Hard difficulty levels
- Customizable question types

#### reCAPTCHA Setup (optional)
- Get site key and secret key from Google
- Configure reCAPTCHA v2

### 4. Styling Options
Navigate to **Product Enquiry → Styles**

#### Predefined Themes
- **Default** - Clean and simple design
- **Modern** - Sleek design with rounded corners
- **Minimal** - Ultra-clean minimal design
- **Colorful** - Vibrant colors and gradients

#### Custom CSS
- Advanced CSS editor with syntax highlighting
- Quick style presets
- Live preview functionality

### 5. General Settings
Navigate to **Product Enquiry → General Settings**

#### Button Configuration
- Customize button text
- Set button colors and hover effects
- Configure button positioning

#### Form Display
- Set form title and description
- Configure success/error messages
- Enable/disable features

## 📊 Admin Dashboard

### Dashboard Overview
- **Statistics Cards** - Total enquiries, new enquiries, monthly stats
- **Quick Actions** - Links to all major sections
- **Recent Enquiries** - Latest enquiry submissions
- **System Status** - Plugin health and configuration status

### Enquiry Management
- **List View** - All enquiries with search and filter
- **Status Management** - New, Replied, Resolved, Spam
- **Bulk Actions** - Delete multiple enquiries
- **Export Functionality** - Export to CSV
- **Individual Actions** - View, reply, delete individual enquiries

## 🎨 Frontend Display

### Enquiry Button
The plugin adds an enquiry button to product pages with customizable:
- Button text and styling
- Position and appearance
- Hover effects

### Enquiry Form
- **Popup Modal** - Clean, responsive popup form
- **Custom Fields** - All configured form fields
- **Validation** - Client and server-side validation
- **Captcha** - Math or reCAPTCHA protection
- **Success/Error Messages** - User feedback

## 🔧 Developer Features

### Hooks and Filters
```php
// Customize enquiry button display
add_filter('wc_enquiry_button_text', 'custom_button_text');
add_filter('wc_enquiry_button_html', 'custom_button_html');

// Modify form fields
add_filter('wc_enquiry_form_fields', 'custom_form_fields');
add_filter('wc_enquiry_form_html', 'custom_form_html');

// Customize email content
add_filter('wc_enquiry_email_subject', 'custom_email_subject');
add_filter('wc_enquiry_email_content', 'custom_email_content');
```

### AJAX Actions
```php
// Handle enquiry submission
add_action('wp_ajax_submit_enquiry', 'handle_enquiry_submission');
add_action('wp_ajax_nopriv_submit_enquiry', 'handle_enquiry_submission');

// Form builder actions
add_action('wp_ajax_add_form_field', 'add_form_field');
add_action('wp_ajax_update_form_field', 'update_form_field');
add_action('wp_ajax_delete_form_field', 'delete_form_field');
```

## 📁 File Structure

```
product-enquiry-pro/
├── product-enquiry.php          # Main plugin file
├── fix-activation.php           # Database setup fix
├── readme.md                    # This file
├── admin/                       # Admin interface files
│   ├── dashboard.php            # Dashboard page
│   ├── enquiry-list.php         # Enquiry management
│   ├── form-builder.php         # Form builder interface
│   ├── email-settings.php       # Email configuration
│   ├── styles.php               # Styling options
│   ├── captcha-settings.php     # Captcha configuration
│   └── general-settings.php     # General settings
├── includes/                    # Core functionality
│   ├── class-enquiry-admin.php  # Admin class
│   ├── class-enquiry-handler.php # Form processing
│   ├── class-enquiry-email.php  # Email functionality
│   ├── class-form-builder.php   # Form builder logic
│   └── class-captcha.php        # Captcha handling
├── templates/                   # Frontend templates
│   └── enquiry-form.php         # Form template
└── assets/                      # CSS, JS, images
    ├── css/
    │   ├── enquiry-styles.css   # Frontend styles
    │   └── admin-styles.css     # Admin styles
    └── js/
        ├── enquiry-scripts.js    # Frontend scripts
        └── admin-scripts.js      # Admin scripts
```

## 🐛 Troubleshooting

### Common Issues

1. **Tables Not Created**
   - Run `fix-activation.php` file once
   - Check WordPress database permissions

2. **Emails Not Sending**
   - Configure SMTP settings
   - Check server email configuration
   - Verify recipient email addresses

3. **Form Not Displaying**
   - Ensure WooCommerce is active
   - Check theme compatibility
   - Verify shortcode placement

4. **Captcha Not Working**
   - Verify reCAPTCHA keys
   - Check JavaScript console for errors
   - Ensure proper domain configuration

### Debug Mode
Enable WordPress debug mode to see detailed error messages:
```php
// In wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
```

## 🔄 Updates

### Version 2.0.1
- Security and compliance improvements (nonce/capability checks, escaping)
- Sanitized reCAPTCHA IP usage
- Name updated to distinctive, trademark‑safe form

### Version 2.0.0
- Complete rewrite with modern architecture
- Advanced form builder with drag-and-drop
- Multiple captcha options
- Enhanced email system with SMTP support
- Beautiful admin dashboard
- Responsive design improvements

### Upcoming Features
- Multi-language support
- Advanced analytics
- Integration with popular page builders
- API endpoints for external integrations

## 📞 Support

For support and feature requests:
- Check the troubleshooting section above
- Review WordPress error logs
- Contact plugin developer

## 📄 License

This plugin is licensed under the **GNU General Public License v2.0 or later**.

```
Copyright (C) 2024 Product Enquiry Pro

This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License along
with this program; if not, write to the Free Software Foundation, Inc.,
51 Franklin Street, Fifth Floor, Boston, MA 02110-1301 USA.
```

License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

**License URI**: https://www.gnu.org/licenses/gpl-2.0.html

## 🤝 Contributing

Contributions are welcome! Please:
1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

---

**Sura Product Enquiry for WooCommerce** - Advanced product enquiry system for better customer engagement and lead generation.

## Privacy and External Services

- No tracking or analytics are performed by this plugin without consent.
- If Google reCAPTCHA is enabled, the reCAPTCHA response token and user IP are sent to Google for verification. See:
  - Google Privacy Policy: https://policies.google.com/privacy
  - Google Terms of Service: https://policies.google.com/terms
