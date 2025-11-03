<?php
if (!defined('ABSPATH')) {
    exit;
}

class SURA_Enquiry_Captcha {
    
    public function __construct() {
        add_action('wp_ajax_check_recaptcha', array($this, 'check_recaptcha'));
        add_action('wp_ajax_nopriv_check_recaptcha', array($this, 'verify_recaptcha'));
        add_action('wp_ajax_create_math_captcha', array($this, 'create_math_captcha'));
        add_action('wp_ajax_nopriv_create_math_captcha', array($this, 'generate_math_captcha'));
    }
    
    public function render_captcha() {
        $captcha_type = get_option('sura_enquiry_captcha_type', 'none');
        
        switch ($captcha_type) {
            case 'math':
                return $this->render_math_captcha();
            case 'recaptcha':
                return $this->render_recaptcha();
            default:
                return '';
        }
    }
    
    private function render_math_captcha() {
        $difficulty = get_option('sura_enquiry_math_captcha_difficulty', 'easy');
        $captcha_data = $this->generate_math_question($difficulty);
        
        $html = '<div class="sura-enquiry-captcha math-captcha">';
        $html .= '<label for="captcha_answer">' . esc_html__('Security Question', 'sura-product-enquiry-for-woocommerce') . ' *</label>';
        $html .= '<div class="captcha-question">';
        $html .= '<span class="question">' . esc_html($captcha_data['question']) . '</span>';
        $html .= '<input type="number" name="captcha_answer" id="captcha_answer" required>';
        $html .= '<input type="hidden" name="captcha_hash" value="' . esc_attr($captcha_data['hash']) . '">';
        $html .= '<button type="button" class="refresh-captcha" onclick="refreshMathCaptcha()">↻</button>';
        $html .= '</div>';
        $html .= '</div>';
        
        return $html;
    }
    
    private function render_recaptcha() {
        $site_key = get_option('sura_enquiry_recaptcha_site_key');
        
        if (empty($site_key)) {
            return '<p style="color: red;">' . esc_html__('reCAPTCHA site key not configured.', 'sura-product-enquiry-for-woocommerce') . '</p>';
        }
        
        $html = '<div class="sura-enquiry-captcha recaptcha">';
        $html .= '<div class="g-recaptcha" data-sitekey="' . esc_attr($site_key) . '"></div>';
        $html .= '</div>';
        
        return $html;
    }
    
    public function generate_math_question($difficulty = 'easy') {
        switch ($difficulty) {
            case 'easy':
                $num1 = wp_rand(1, 10);
                $num2 = wp_rand(1, 10);
                $operator = '+';
                $answer = $num1 + $num2;
                break;
            case 'medium':
                $num1 = wp_rand(10, 50);
                $num2 = wp_rand(1, 20);
                $operators = array('+', '-');
                $operator = $operators[array_rand($operators)];
                $answer = ($operator === '+') ? $num1 + $num2 : $num1 - $num2;
                break;
            case 'hard':
                $num1 = wp_rand(2, 12);
                $num2 = wp_rand(2, 12);
                $operators = array('+', '-', '*');
                $operator = $operators[array_rand($operators)];
                switch ($operator) {
                    case '+':
                        $answer = $num1 + $num2;
                        break;
                    case '-':
                        $answer = $num1 - $num2;
                        break;
                    case '*':
                        $answer = $num1 * $num2;
                        break;
                }
                break;
            default:
                $num1 = wp_rand(1, 10);
                $num2 = wp_rand(1, 10);
                $operator = '+';
                $answer = $num1 + $num2;
        }
        
        $question = "$num1 $operator $num2 = ?";
        $hash = wp_hash($answer . session_id());
        
        return array(
            'question' => $question,
            'answer' => $answer,
            'hash' => $hash
        );
    }
    
    public function verify_math_captcha($user_answer, $hash) {
        if (empty($user_answer) || empty($hash)) {
            return false;
        }
        
        $expected_hash = wp_hash($user_answer . session_id());
        return hash_equals($expected_hash, $hash);
    }
    
    public function verify_recaptcha() {
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        if (!wp_verify_nonce($nonce, 'recaptcha_nonce')) {
            wp_send_json_error(array('message' => esc_html__('Security check failed', 'sura-product-enquiry-for-woocommerce')));
        }
        
        $recaptcha_response = isset($_POST['g-recaptcha-response']) ? sanitize_text_field(wp_unslash($_POST['g-recaptcha-response'])) : '';
        $secret_key = get_option('sura_enquiry_recaptcha_secret_key');
        
        if (empty($recaptcha_response) || empty($secret_key)) {
            wp_send_json_error(array('message' => esc_html__('Invalid captcha response', 'sura-product-enquiry-for-woocommerce')));
        }
        
        $response = wp_remote_post('https://www.google.com/recaptcha/api/siteverify', array(
            'body' => array(
                'secret' => $secret_key,
                'response' => $recaptcha_response,
                'remoteip' => isset($_SERVER['REMOTE_ADDR']) ? filter_var(wp_unslash($_SERVER['REMOTE_ADDR']), FILTER_VALIDATE_IP) : ''
            )
        ));
        
        if (is_wp_error($response)) {
            wp_send_json_error(array('message' => esc_html__('Failed to verify captcha', 'sura-product-enquiry-for-woocommerce')));
        }
        
        $body = wp_remote_retrieve_body($response);
        $result = json_decode($body, true);
        
        if ($result && isset($result['success']) && $result['success']) {
            wp_send_json_success(array('message' => esc_html__('Captcha verified successfully', 'sura-product-enquiry-for-woocommerce')));
        } else {
            wp_send_json_error(array('message' => esc_html__('Captcha verification failed', 'sura-product-enquiry-for-woocommerce')));
        }
    }
    
    public function generate_math_captcha() {
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        if (!wp_verify_nonce($nonce, 'captcha_nonce')) {
            wp_send_json_error(array('message' => esc_html__('Security check failed', 'sura-product-enquiry-for-woocommerce')));
        }
        
        $difficulty = get_option('sura_enquiry_math_captcha_difficulty', 'easy');
        $captcha_data = $this->generate_math_question($difficulty);
        
        wp_send_json_success(array(
            'question' => $captcha_data['question'],
            'hash' => $captcha_data['hash']
        ));
    }
    
    public function validate_captcha($form_data) {
        $captcha_type = get_option('sura_enquiry_captcha_type', 'none');
        
        if ($captcha_type === 'none') {
            return true;
        }
        
        switch ($captcha_type) {
            case 'math':
                $user_answer = sanitize_text_field($form_data['captcha_answer'] ?? '');
                $hash = sanitize_text_field($form_data['captcha_hash'] ?? '');
                return $this->verify_math_captcha($user_answer, $hash);
                
            case 'recaptcha':
                $recaptcha_response = sanitize_text_field($form_data['g-recaptcha-response'] ?? '');
                $secret_key = get_option('sura_enquiry_recaptcha_secret_key');
                
                if (empty($recaptcha_response) || empty($secret_key)) {
                    return false;
                }
                
                $response = wp_remote_post('https://www.google.com/recaptcha/api/siteverify', array(
                    'body' => array(
                        'secret' => $secret_key,
                        'response' => $recaptcha_response,
                        'remoteip' => $_SERVER['REMOTE_ADDR']
                    )
                ));
                
                if (is_wp_error($response)) {
                    return false;
                }
                
                $body = wp_remote_retrieve_body($response);
                $result = json_decode($body, true);
                
                return $result && isset($result['success']) && $result['success'];
                
            default:
                return true;
        }
    }
}
