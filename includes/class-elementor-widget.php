<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class SURA_Enquiry_Elementor_Widget extends Widget_Base {
    
    public function get_name() {
        return 'sura-product-enquiry-for-woocommerce';
    }
    
    public function get_title() {
        return __('Product Enquiry Button', 'sura-product-enquiry-for-woocommerce');
    }
    
    public function get_icon() {
        return 'eicon-email-field';
    }
    
    public function get_categories() {
        return ['woocommerce-elements'];
    }
    
    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'sura-product-enquiry-for-woocommerce'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
        
        $this->add_control(
            'button_text',
            [
                'label' => __('Button Text', 'sura-product-enquiry-for-woocommerce'),
                'type' => Controls_Manager::TEXT,
                'default' => get_option('sura_enquiry_button_text', 'Send Enquiry'),
                'placeholder' => __('Enter button text', 'sura-product-enquiry-for-woocommerce'),
            ]
        );
        
        $this->add_control(
            'product_id',
            [
                'label' => __('Product ID', 'sura-product-enquiry-for-woocommerce'),
                'type' => Controls_Manager::NUMBER,
                'default' => '',
                'description' => __('Leave empty to use current product', 'sura-product-enquiry-for-woocommerce'),
            ]
        );
        
        $this->end_controls_section();
        
        // Style section
        $this->start_controls_section(
            'style_section',
            [
                'label' => __('Button Style', 'sura-product-enquiry-for-woocommerce'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        
        $this->add_control(
            'button_background_color',
            [
                'label' => __('Background Color', 'sura-product-enquiry-for-woocommerce'),
                'type' => Controls_Manager::COLOR,
                'default' => get_option('sura_enquiry_button_bg_color', '#007cba'),
                'selectors' => [
                    '{{WRAPPER}} .sura-enquiry-btn' => 'background-color: {{VALUE}}',
                ],
            ]
        );
        
        $this->add_control(
            'button_text_color',
            [
                'label' => __('Text Color', 'sura-product-enquiry-for-woocommerce'),
                'type' => Controls_Manager::COLOR,
                'default' => get_option('sura_enquiry_button_text_color', '#ffffff'),
                'selectors' => [
                    '{{WRAPPER}} .sura-enquiry-btn' => 'color: {{VALUE}}',
                ],
            ]
        );
        
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        $product_id = !empty($settings['product_id']) ? $settings['product_id'] : null;
        $button_text = !empty($settings['button_text']) ? $settings['button_text'] : get_option('sura_enquiry_button_text', 'Send Enquiry');
        
        $enquiry_handler = new SURA_Enquiry_Handler();
        echo esc_html($enquiry_handler->render_enquiry_button($product_id, $button_text));
    }
}
