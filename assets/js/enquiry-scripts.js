(function($) {
    'use strict';
    
    // Global variables
    let enquiryForm;
    let currentProductId;
    
    // Initialize when document is ready
    $(document).ready(function() {
        initEnquirySystem();
    });
    
    function initEnquirySystem() {
        enquiryForm = $('#wc-enquiry-form');
        
        // Setup event listeners
        setupEventListeners();
        
        // Setup form validation
        setupFormValidation();
        
        // Setup captcha if enabled
        if ($('.wc-enquiry-captcha').length) {
            generateCaptcha();
        }
    }
    
    function setupEventListeners() {
        // Form submission
        enquiryForm.on('submit', handleFormSubmission);
        
        // Modal close events
        $('.wc-enquiry-close').on('click', closeEnquiryPopup);
        $(document).on('click', function(e) {
            if ($(e.target).is('#wc-enquiry-popup')) {
                closeEnquiryPopup();
            }
        });
        
        // Escape key to close modal
        $(document).on('keydown', function(e) {
            if (e.keyCode === 27 && $('#wc-enquiry-popup').is(':visible')) {
                closeEnquiryPopup();
            }
        });
        
        // Real-time validation
        enquiryForm.find('input, textarea').on('blur', validateField);
        enquiryForm.find('input[type="email"]').on('input', debounce(validateEmail, 500));
    }
    
    function setupFormValidation() {
        // Custom validation messages
        const validationMessages = {
            required: 'This field is required.',
            email: 'Please enter a valid email address.',
            phone: 'Please enter a valid phone number.',
            captcha: 'Please solve the math problem correctly.'
        };
        
        // Store validation messages
        window.wcEnquiryValidation = validationMessages;
    }
    
    // Open enquiry popup
    window.openEnquiryPopup = function(productId, productName) {
        currentProductId = productId;
        
        // Set product ID in form
        $('#enquiry-product-id').val(productId);
        
        // Update product info if available
        if (productName) {
            updateProductInfo(productId, productName);
        }
        
        // Reset form and messages
        resetForm();
        
        // Show popup with animation
        $('#wc-enquiry-popup').fadeIn(300);
        
        // Focus first input
        setTimeout(function() {
            enquiryForm.find('input:first').focus();
        }, 350);
        
        // Trigger custom event
        $(document).trigger('wc_enquiry_popup_opened', [productId]);
    };
    
    // Close enquiry popup
    window.closeEnquiryPopup = function() {
        $('#wc-enquiry-popup').fadeOut(300);
        resetForm();
        $(document).trigger('wc_enquiry_popup_closed');
    };
    
    function updateProductInfo(productId, productName) {
        const productInfo = $('.wc-enquiry-product-info');
        if (productInfo.length && productName) {
            productInfo.find('h4').text(productName);
            productInfo.show();
        }
    }
    
    function resetForm() {
        enquiryForm[0].reset();
        hideMessage();
        clearValidationErrors();
        setFormLoading(false);
        
        if ($('.wc-enquiry-captcha').length) {
            generateCaptcha();
        }
    }
    
    function handleFormSubmission(e) {
        e.preventDefault();
        
        // Validate form
        if (!validateForm()) {
            return;
        }
        
        // Show loading state
        setFormLoading(true);
        
        // Prepare form data
        const formData = {
            action: 'submit_product_enquiry',
            nonce: wc_enquiry_ajax.nonce,
            product_id: $('#enquiry-product-id').val(),
            customer_name: $('input[name="customer_name"]').val().trim(),
            customer_email: $('input[name="customer_email"]').val().trim(),
            customer_phone: $('input[name="customer_phone"]').val().trim(),
            message: $('textarea[name="message"]').val().trim()
        };
        
        // Add captcha if enabled
        if ($('.wc-enquiry-captcha').length) {
            formData.captcha_answer = $('input[name="captcha_answer"]').val();
            formData.captcha_question = $('.wc-enquiry-captcha-question').data('answer');
        }
        
        // Submit via AJAX
        $.ajax({
            url: wc_enquiry_ajax.ajax_url,
            type: 'POST',
            data: formData,
            timeout: 30000,
            success: handleSubmissionSuccess,
            error: handleSubmissionError,
            complete: function() {
                setFormLoading(false);
            }
        });
    }
    
    function handleSubmissionSuccess(response) {
        if (response.success) {
            showMessage(response.data.message, 'success');
            
            // Trigger custom events
            const eventData = {
                productId: currentProductId,
                customerName: $('input[name="customer_name"]').val(),
                customerEmail: $('input[name="customer_email"]').val()
            };
            
            // Custom DOM event for tracking
            window.dispatchEvent(new CustomEvent('Gm_enquiry_submitted', {
                detail: eventData
            }));
            
            // jQuery event
            $(document).trigger('wc_enquiry_submitted', [eventData]);
            
            // Reset form after delay
            setTimeout(function() {
                if ($('#wc-enquiry-popup').is(':visible')) {
                    closeEnquiryPopup();
                }
            }, 2000);
            
        } else {
            const errorMessage = response.data && response.data.message 
                ? response.data.message 
                : 'An error occurred. Please try again.';
            showMessage(errorMessage, 'error');
            
            // Handle field-specific errors
            if (response.data && response.data.field_errors) {
                handleFieldErrors(response.data.field_errors);
            }
        }
    }
    
    function handleSubmissionError(xhr, status, error) {
        let errorMessage = 'An error occurred. Please try again.';
        
        if (status === 'timeout') {
            errorMessage = 'Request timed out. Please try again.';
        } else if (xhr.status === 0) {
            errorMessage = 'No internet connection. Please check your connection.';
        } else if (xhr.status >= 500) {
            errorMessage = 'Server error. Please try again later.';
        }
        
        showMessage(errorMessage, 'error');
        console.error('Enquiry submission error:', error);
    }
    
    function validateForm() {
        let isValid = true;
        clearValidationErrors();
        
        // Validate required fields
        enquiryForm.find('[required]').each(function() {
            if (!validateField.call(this)) {
                isValid = false;
            }
        });
        
        // Validate email format
        const emailField = enquiryForm.find('input[type="email"]');
        if (emailField.length && emailField.val() && !validateEmail.call(emailField[0])) {
            isValid = false;
        }
        
        // Validate captcha if enabled
        if ($('.wc-enquiry-captcha').length && !validateCaptcha()) {
            isValid = false;
        }
        
        return isValid;
    }
    
    function validateField() {
        const $field = $(this);
        const value = $field.val().trim();
        const fieldType = $field.attr('type') || 'text';
        let isValid = true;
        let errorMessage = '';
        
        // Required field validation
        if ($field.attr('required') && !value) {
            isValid = false;
            errorMessage = window.wcEnquiryValidation.required;
        }
        
        // Email validation
        if (fieldType === 'email' && value && !isValidEmail(value)) {
            isValid = false;
            errorMessage = window.wcEnquiryValidation.email;
        }
        
        // Phone validation (basic)
        if (fieldType === 'tel' && value && !isValidPhone(value)) {
            isValid = false;
            errorMessage = window.wcEnquiryValidation.phone;
        }
        
        // Show/hide error
        if (!isValid) {
            showFieldError($field, errorMessage);
        } else {
            hideFieldError($field);
        }
        
        return isValid;
    }
    
    function validateEmail() {
        const $field = $(this);
        const email = $field.val().trim();
        
        if (email && !isValidEmail(email)) {
            showFieldError($field, window.wcEnquiryValidation.email);
            return false;
        } else {
            hideFieldError($field);
            return true;
        }
    }
    
    function validateCaptcha() {
        const answer = parseInt($('input[name="captcha_answer"]').val());
        const correctAnswer = parseInt($('.wc-enquiry-captcha-question').data('answer'));
        
        if (answer !== correctAnswer) {
            showFieldError($('input[name="captcha_answer"]'), window.wcEnquiryValidation.captcha);
            return false;
        } else {
            hideFieldError($('input[name="captcha_answer"]'));
            return true;
        }
    }
    
    function generateCaptcha() {
        const num1 = Math.floor(Math.random() * 10) + 1;
        const num2 = Math.floor(Math.random() * 10) + 1;
        const answer = num1 + num2;
        
        $('.wc-enquiry-captcha-question')
            .text(`What is ${num1} + ${num2}?`)
            .data('answer', answer);
        
        $('input[name="captcha_answer"]').val('');
    }
    
    function showFieldError($field, message) {
        $field.addClass('field-error');
        
        let $errorMsg = $field.siblings('.error-message');
        if (!$errorMsg.length) {
            $errorMsg = $('<span class="error-message"></span>');
            $field.after($errorMsg);
        }
        $errorMsg.text(message);
    }
    
    function hideFieldError($field) {
        $field.removeClass('field-error');
        $field.siblings('.error-message').remove();
    }
    
    function clearValidationErrors() {
        enquiryForm.find('.field-error').removeClass('field-error');
        enquiryForm.find('.error-message').remove();
    }
    
    function handleFieldErrors(fieldErrors) {
        $.each(fieldErrors, function(fieldName, errorMessage) {
            const $field = enquiryForm.find(`[name="${fieldName}"]`);
            if ($field.length) {
                showFieldError($field, errorMessage);
            }
        });
    }
    
    function setFormLoading(loading) {
        const $submitBtn = enquiryForm.find('.wc-enquiry-submit');
        const originalText = $submitBtn.data('original-text') || $submitBtn.text();
        
        if (loading) {
            enquiryForm.addClass('wc-enquiry-loading');
            $submitBtn.data('original-text', originalText)
                     .text('Sending...')
                     .prop('disabled', true);
        } else {
            enquiryForm.removeClass('wc-enquiry-loading');
            $submitBtn.text(originalText)
                     .prop('disabled', false);
        }
    }
    
    function showMessage(message, type) {
        const $messageDiv = $('#wc-enquiry-message');
        $messageDiv.removeClass('wc-enquiry-success wc-enquiry-error')
                   .addClass(`wc-enquiry-${type}`)
                   .text(message)
                   .fadeIn();
    }
    
    function hideMessage() {
        $('#wc-enquiry-message').fadeOut();
    }
    
    // Utility functions
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    function isValidPhone(phone) {
        const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
        return phoneRegex.test(phone.replace(/[\s\-\(\)]/g, ''));
    }
    
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func.apply(this, args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    // Expose global functions
    window.wcEnquiry = {
        openPopup: window.openEnquiryPopup,
        closePopup: window.closeEnquiryPopup,
        validateForm: validateForm,
        resetForm: resetForm
    };
    
})(jQuery);

// Vanilla JS event listener for non-jQuery environments
document.addEventListener('DOMContentLoaded', function() {
    // Additional initialization if needed
    console.log('WC Product Enquiry: System initialized');
});