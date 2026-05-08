// Authentication Functions
$(document).ready(function() {
    // Login Form Handler
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();
        
        const email = $('#email').val();
        const password = $('#password').val();
        const remember = $('#remember').is(':checked');
        
        if(!email || !password) {
            showToast('Please fill all fields', 'error');
            return;
        }
        
        showLoading();
        
        $.ajax({
            url: APP_URL + '/api/login.php',
            method: 'POST',
            data: {
                email: email,
                password: password,
                remember: remember
            },
            success: function(response) {
                hideLoading();
                if(response.success) {
                    showToast('Login successful! Redirecting...', 'success');
                    setTimeout(() => {
                        window.location.href = response.redirect;
                    }, 1000);
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function() {
                hideLoading();
                showToast('Login failed. Please try again.', 'error');
            }
        });
    });
    
    // Registration Form Handler
    $('#registerForm').on('submit', function(e) {
        e.preventDefault();
        
        const full_name = $('#full_name').val();
        const email = $('#email').val();
        const phone = $('#phone').val();
        const password = $('#password').val();
        const confirm_password = $('#confirm_password').val();
        
        // Validation
        if(!full_name || !email || !phone || !password) {
            showToast('Please fill all required fields', 'error');
            return;
        }
        
        if(!validateEmail(email)) {
            showToast('Please enter a valid email address', 'error');
            return;
        }
        
        if(!validatePhone(phone)) {
            showToast('Please enter a valid 10-digit phone number', 'error');
            return;
        }
        
        if(password.length < 6) {
            showToast('Password must be at least 6 characters', 'error');
            return;
        }
        
        if(password !== confirm_password) {
            showToast('Passwords do not match', 'error');
            return;
        }
        
        showLoading();
        
        $.ajax({
            url: APP_URL + '/api/register.php',
            method: 'POST',
            data: {
                full_name: full_name,
                email: email,
                phone: phone,
                password: password
            },
            success: function(response) {
                hideLoading();
                if(response.success) {
                    showToast('Registration successful! Please login.', 'success');
                    setTimeout(() => {
                        window.location.href = APP_URL + '/auth/login.php';
                    }, 1500);
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function() {
                hideLoading();
                showToast('Registration failed. Please try again.', 'error');
            }
        });
    });
    
    // Forgot Password Handler
    $('#forgotForm').on('submit', function(e) {
        e.preventDefault();
        
        const email = $('#email').val();
        
        if(!email) {
            showToast('Please enter your email', 'error');
            return;
        }
        
        showLoading();
        
        $.ajax({
            url: APP_URL + '/api/forgot-password.php',
            method: 'POST',
            data: { email: email },
            success: function(response) {
                hideLoading();
                if(response.success) {
                    showToast('Password reset link sent to your email', 'success');
                    setTimeout(() => {
                        window.location.href = APP_URL + '/auth/login.php';
                    }, 2000);
                } else {
                    showToast(response.message, 'error');
                }
            }
        });
    });
    
    // Reset Password Handler
    $('#resetForm').on('submit', function(e) {
        e.preventDefault();
        
        const password = $('#password').val();
        const confirm_password = $('#confirm_password').val();
        const token = getUrlParams().token;
        
        if(password.length < 6) {
            showToast('Password must be at least 6 characters', 'error');
            return;
        }
        
        if(password !== confirm_password) {
            showToast('Passwords do not match', 'error');
            return;
        }
        
        showLoading();
        
        $.ajax({
            url: APP_URL + '/api/reset-password.php',
            method: 'POST',
            data: {
                token: token,
                password: password
            },
            success: function(response) {
                hideLoading();
                if(response.success) {
                    showToast('Password reset successful! Please login.', 'success');
                    setTimeout(() => {
                        window.location.href = APP_URL + '/auth/login.php';
                    }, 1500);
                } else {
                    showToast(response.message, 'error');
                }
            }
        });
    });
    
    // Logout Handler
    $('#logoutBtn').on('click', function(e) {
        e.preventDefault();
        
        if(confirm('Are you sure you want to logout?')) {
            $.ajax({
                url: APP_URL + '/api/logout.php',
                method: 'POST',
                success: function() {
                    window.location.href = APP_URL + '/index.php';
                }
            });
        }
    });
});