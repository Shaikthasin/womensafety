/**
 * Women Safety App - Registration Module
 * Handles user registration, validation, and form submission
 */

$(document).ready(function() {
    // Initialize registration form
    initRegistrationForm();
    
    // Real-time validation
    setupRealTimeValidation();
    
    // Password strength meter
    setupPasswordStrengthMeter();
    
    // Phone number formatting
    setupPhoneNumberFormatting();
    
    // OTP verification (if enabled)
    setupOTPVerification();
});

/**
 * Initialize Registration Form
 */
function initRegistrationForm() {
    const form = $('#registerForm');
    
    if(form.length === 0) return;
    
    // Handle form submission
    form.on('submit', function(e) {
        e.preventDefault();
        validateAndSubmit();
    });
    
    // Clear errors on input
    $('.form-control').on('input', function() {
        clearFieldError($(this).attr('id'));
    });
}

/**
 * Setup Real-time Validation
 */
function setupRealTimeValidation() {
    // Full Name validation
    $('#full_name').on('blur', function() {
        validateFullName($(this).val());
    });
    
    // Email validation
    $('#email').on('blur', function() {
        validateEmail($(this).val());
    });
    
    // Phone validation
    $('#phone').on('blur', function() {
        validatePhone($(this).val());
    });
    
    // Password validation
    $('#password').on('keyup', function() {
        validatePassword($(this).val());
    });
    
    // Confirm password validation
    $('#confirm_password').on('keyup', function() {
        validateConfirmPassword($('#password').val(), $(this).val());
    });
}

/**
 * Setup Password Strength Meter
 */
function setupPasswordStrengthMeter() {
    const passwordField = $('#password');
    const strengthBar = $('#passwordStrength');
    
    if(passwordField.length === 0 || strengthBar.length === 0) return;
    
    passwordField.on('keyup', function() {
        const password = $(this).val();
        const strength = calculatePasswordStrength(password);
        updateStrengthMeter(strength);
    });
}

/**
 * Calculate Password Strength
 */
function calculatePasswordStrength(password) {
    let strength = 0;
    
    if(password.length === 0) return 0;
    
    // Length check
    if(password.length >= 8) strength += 25;
    else if(password.length >= 6) strength += 15;
    
    // Contains lowercase
    if(/[a-z]/.test(password)) strength += 20;
    
    // Contains uppercase
    if(/[A-Z]/.test(password)) strength += 20;
    
    // Contains numbers
    if(/[0-9]/.test(password)) strength += 20;
    
    // Contains special characters
    if(/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength += 15;
    
    return Math.min(strength, 100);
}

/**
 * Update Password Strength Meter
 */
function updateStrengthMeter(strength) {
    const strengthBar = $('#passwordStrength');
    const strengthText = $('#passwordStrengthText');
    
    if(strength === 0) {
        strengthBar.css('width', '0%');
        strengthBar.removeClass('bg-success bg-warning bg-danger');
        strengthText.text('');
        return;
    }
    
    let color = '';
    let text = '';
    
    if(strength < 40) {
        color = 'bg-danger';
        text = 'Weak Password';
    } else if(strength < 70) {
        color = 'bg-warning';
        text = 'Medium Password';
    } else {
        color = 'bg-success';
        text = 'Strong Password';
    }
    
    strengthBar.css('width', strength + '%');
    strengthBar.removeClass('bg-danger bg-warning bg-success').addClass(color);
    strengthText.text(text);
}

/**
 * Setup Phone Number Formatting
 */
function setupPhoneNumberFormatting() {
    const phoneField = $('#phone');
    
    if(phoneField.length === 0) return;
    
    phoneField.on('input', function() {
        let value = $(this).val().replace(/\D/g, '');
        
        // Limit to 10 digits
        if(value.length > 10) {
            value = value.slice(0, 10);
        }
        
        // Format as XXX-XXX-XXXX
        if(value.length > 6) {
            value = value.slice(0, 3) + '-' + value.slice(3, 6) + '-' + value.slice(6);
        } else if(value.length > 3) {
            value = value.slice(0, 3) + '-' + value.slice(3);
        }
        
        $(this).val(value);
    });
}

/**
 * Setup OTP Verification
 */
function setupOTPVerification() {
    const enableOTP = $('#enableOTP');
    const otpSection = $('#otpSection');
    
    if(enableOTP.length === 0) return;
    
    enableOTP.on('change', function() {
        if($(this).is(':checked')) {
            otpSection.slideDown();
        } else {
            otpSection.slideUp();
        }
    });
}

/**
 * Validate Full Name
 */
function validateFullName(name) {
    if(!name || name.trim() === '') {
        showFieldError('full_name', 'Please enter your full name');
        return false;
    }
    
    if(name.length < 3) {
        showFieldError('full_name', 'Name must be at least 3 characters');
        return false;
    }
    
    if(name.length > 50) {
        showFieldError('full_name', 'Name is too long (max 50 characters)');
        return false;
    }
    
    if(!/^[a-zA-Z\s\-']+$/.test(name)) {
        showFieldError('full_name', 'Name can only contain letters, spaces, hyphens, and apostrophes');
        return false;
    }
    
    clearFieldError('full_name');
    return true;
}

/**
 * Validate Email
 */
function validateEmail(email) {
    if(!email || email.trim() === '') {
        showFieldError('email', 'Please enter your email address');
        return false;
    }
    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if(!emailRegex.test(email)) {
        showFieldError('email', 'Please enter a valid email address');
        return false;
    }
    
    // Check if email already exists (AJAX)
    checkEmailExists(email);
    
    clearFieldError('email');
    return true;
}

/**
 * Check if Email Exists (AJAX)
 */
function checkEmailExists(email) {
    $.ajax({
        url: APP_URL + '/api/check-email.php',
        method: 'POST',
        data: { email: email },
        success: function(response) {
            const data = JSON.parse(response);
            if(data.exists) {
                showFieldError('email', 'This email is already registered. Please login instead.');
            }
        }
    });
}

/**
 * Validate Phone Number
 */
function validatePhone(phone) {
    if(!phone || phone.trim() === '') {
        showFieldError('phone', 'Please enter your phone number');
        return false;
    }
    
    // Remove formatting
    const cleanPhone = phone.replace(/\D/g, '');
    
    if(cleanPhone.length !== 10) {
        showFieldError('phone', 'Please enter a valid 10-digit phone number');
        return false;
    }
    
    // Check if phone starts with valid Indian prefix
    if(!/^[6-9]\d{9}$/.test(cleanPhone)) {
        showFieldError('phone', 'Please enter a valid Indian mobile number');
        return false;
    }
    
    // Check if phone already exists
    checkPhoneExists(cleanPhone);
    
    clearFieldError('phone');
    return true;
}

/**
 * Check if Phone Exists (AJAX)
 */
function checkPhoneExists(phone) {
    $.ajax({
        url: APP_URL + '/api/check-phone.php',
        method: 'POST',
        data: { phone: phone },
        success: function(response) {
            const data = JSON.parse(response);
            if(data.exists) {
                showFieldError('phone', 'This phone number is already registered');
            }
        }
    });
}

/**
 * Validate Password
 */
function validatePassword(password) {
    if(!password) {
        showFieldError('password', 'Please enter a password');
        return false;
    }
    
    if(password.length < 6) {
        showFieldError('password', 'Password must be at least 6 characters');
        return false;
    }
    
    if(password.length > 50) {
        showFieldError('password', 'Password is too long (max 50 characters)');
        return false;
    }
    
    // Check password strength
    const strength = calculatePasswordStrength(password);
    if(strength < 40) {
        showFieldError('password', 'Please use a stronger password (include uppercase, numbers, or special characters)');
        return false;
    }
    
    clearFieldError('password');
    return true;
}

/**
 * Validate Confirm Password
 */
function validateConfirmPassword(password, confirmPassword) {
    if(password !== confirmPassword) {
        showFieldError('confirm_password', 'Passwords do not match');
        return false;
    }
    
    if(confirmPassword === '') {
        showFieldError('confirm_password', 'Please confirm your password');
        return false;
    }
    
    clearFieldError('confirm_password');
    return true;
}

/**
 * Validate Terms & Conditions
 */
function validateTerms() {
    const termsCheckbox = $('#terms');
    
    if(!termsCheckbox.is(':checked')) {
        showTermsError('Please accept the Terms & Conditions');
        return false;
    }
    
    clearTermsError();
    return true;
}

/**
 * Show Field Error
 */
function showFieldError(fieldId, message) {
    const field = $('#' + fieldId);
    const formGroup = field.closest('.mb-3');
    
    // Remove existing error
    formGroup.find('.invalid-feedback').remove();
    field.removeClass('is-invalid');
    
    // Add error class
    field.addClass('is-invalid');
    
    // Add error message
    const errorDiv = $('<div class="invalid-feedback">' + message + '</div>');
    formGroup.append(errorDiv);
}

/**
 * Clear Field Error
 */
function clearFieldError(fieldId) {
    const field = $('#' + fieldId);
    const formGroup = field.closest('.mb-3');
    
    field.removeClass('is-invalid');
    formGroup.find('.invalid-feedback').remove();
}

/**
 * Show Terms Error
 */
function showTermsError(message) {
    const termsGroup = $('#termsGroup');
    termsGroup.find('.terms-error').remove();
    
    const errorDiv = $('<div class="text-danger small mt-1 terms-error">' + message + '</div>');
    termsGroup.append(errorDiv);
    
    $('#terms').addClass('is-invalid');
}

/**
 * Clear Terms Error
 */
function clearTermsError() {
    $('#termsGroup').find('.terms-error').remove();
    $('#terms').removeClass('is-invalid');
}

/**
 * Validate and Submit Form
 */
function validateAndSubmit() {
    // Validate all fields
    const isValidFullName = validateFullName($('#full_name').val());
    const isValidEmail = validateEmail($('#email').val());
    const isValidPhone = validatePhone($('#phone').val());
    const isValidPassword = validatePassword($('#password').val());
    const isValidConfirm = validateConfirmPassword($('#password').val(), $('#confirm_password').val());
    const isValidTerms = validateTerms();
    
    if(isValidFullName && isValidEmail && isValidPhone && isValidPassword && isValidConfirm && isValidTerms) {
        submitRegistration();
    } else {
        showToast('Please fix the errors before submitting', 'error');
        // Scroll to first error
        $('.is-invalid:first').focus();
    }
}

/**
 * Submit Registration Data
 */
function submitRegistration() {
    const formData = {
        full_name: $('#full_name').val().trim(),
        email: $('#email').val().trim(),
        phone: $('#phone').val().replace(/\D/g, ''),
        password: $('#password').val(),
        user_role: $('#user_role').val(),
        is_anonymous: $('#anonymousRegister').is(':checked') ? 1 : 0
    };
    
    // Show loading spinner
    showLoading();
    
    // Disable submit button
    const submitBtn = $('#registerForm button[type="submit"]');
    submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Registering...');
    
    $.ajax({
        url: APP_URL + '/api/register.php',
        method: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            hideLoading();
            
            if(response.success) {
                showSuccessMessage(response);
            } else {
                showErrorMessage(response);
                submitBtn.prop('disabled', false).html('Register Now');
            }
        },
        error: function(xhr, status, error) {
            hideLoading();
            console.error('Registration error:', error);
            showToast('Network error. Please try again.', 'error');
            submitBtn.prop('disabled', false).html('Register Now');
        }
    });
}

/**
 * Show Success Message
 */
function showSuccessMessage(response) {
    // Show success toast
    showToast(response.message || 'Registration successful!', 'success');
    
    // Show success modal
    const modalHtml = `
        <div class="modal fade" id="successModal" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title"><i class="fas fa-check-circle"></i> Registration Successful!</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <i class="fas fa-envelope fa-4x text-success mb-3"></i>
                        <h5>Welcome to Women Safety App!</h5>
                        <p>${response.message}</p>
                        ${response.requires_verification ? 
                            '<p class="text-muted">A verification email has been sent to your inbox.</p>' : 
                            '<p class="text-muted">You can now login to your account.</p>'
                        }
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-info-circle"></i> 
                            Please save your registered email and phone number for future login.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" onclick="redirectToLogin()">
                            <i class="fas fa-sign-in-alt"></i> Go to Login
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    $('body').append(modalHtml);
    $('#successModal').modal('show');
    
    // Auto redirect after 3 seconds
    setTimeout(() => {
        redirectToLogin();
    }, 3000);
}

/**
 * Show Error Message
 */
function showErrorMessage(response) {
    let errorMessage = response.message || 'Registration failed. Please try again.';
    
    if(response.errors) {
        errorMessage = '<ul class="mb-0">';
        response.errors.forEach(error => {
            errorMessage += '<li>' + error + '</li>';
        });
        errorMessage += '</ul>';
    }
    
    // Show error modal
    const modalHtml = `
        <div class="modal fade" id="errorModal" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title"><i class="fas fa-exclamation-triangle"></i> Registration Failed</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-danger">${errorMessage}</div>
                        <p class="text-muted">Please check your information and try again.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Try Again</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    $('body').append(modalHtml);
    $('#errorModal').modal('show');
}

/**
 * Redirect to Login Page
 */
function redirectToLogin() {
    window.location.href = APP_URL + '/auth/login.php';
}

/**
 * Resend Verification Email
 */
function resendVerificationEmail() {
    const email = $('#email').val();
    
    $.ajax({
        url: APP_URL + '/api/resend-verification.php',
        method: 'POST',
        data: { email: email },
        success: function(response) {
            const data = JSON.parse(response);
            if(data.success) {
                showToast('Verification email resent!', 'success');
            } else {
                showToast('Failed to resend email. Please try again.', 'error');
            }
        }
    });
}

/**
 * Show Loading Spinner
 */
function showLoading() {
    const overlay = `
        <div id="loadingOverlay" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; align-items: center; justify-content: center;">
            <div class="spinner-border text-danger" style="width: 3rem; height: 3rem;" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;
    $('body').append(overlay);
}

/**
 * Hide Loading Spinner
 */
function hideLoading() {
    $('#loadingOverlay').remove();
}

/**
 * Show Toast Notification
 */
function showToast(message, type = 'success') {
    const toastHtml = `
        <div class="toast align-items-center text-white bg-${type} border-0 position-fixed bottom-0 end-0 m-3" role="alert" style="z-index: 10000;">
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    
    $('body').append(toastHtml);
    const toast = new bootstrap.Toast($('.toast').last());
    toast.show();
    
    // Remove toast after 3 seconds
    setTimeout(() => {
        $('.toast').last().remove();
    }, 3000);
}

/**
 * Social Media Registration (Optional)
 */
function registerWithGoogle() {
    window.location.href = APP_URL + '/auth/google-login.php';
}

function registerWithFacebook() {
    window.location.href = APP_URL + '/auth/facebook-login.php';
}

/**
 * Export functions for global use
 */
window.validateFullName = validateFullName;
window.validateEmail = validateEmail;
window.validatePhone = validatePhone;
window.validatePassword = validatePassword;
window.validateConfirmPassword = validateConfirmPassword;
window.submitRegistration = submitRegistration;
window.registerWithGoogle = registerWithGoogle;
window.registerWithFacebook = registerWithFacebook;
window.resendVerificationEmail = resendVerificationEmail;