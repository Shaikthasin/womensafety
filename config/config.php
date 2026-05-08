<?php
// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Application Configuration
define('APP_NAME', 'Women Safety App');
define('APP_URL', 'http://localhost/women-safety-app');
define('APP_VERSION', '1.0.0');
define('APP_DEBUG', true);

// Emergency Numbers
define('POLICE_EMERGENCY', '100');
define('WOMEN_HELPLINE', '1091');
define('AMBULANCE', '102');
define('NATIONAL_HUMAN_RIGHTS', '1092');

// API Keys
define('GOOGLE_MAPS_API_KEY', 'YOUR_GOOGLE_MAPS_API_KEY');
define('TWILIO_ACCOUNT_SID', 'YOUR_TWILIO_SID');
define('TWILIO_AUTH_TOKEN', 'YOUR_TWILIO_TOKEN');
define('TWILIO_PHONE_NUMBER', '+1234567890');

// Email Configuration
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your_email@gmail.com');
define('SMTP_PASS', 'your_password');
define('SMTP_FROM', 'noreply@womensafety.com');

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Error Reporting
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// File Upload Settings
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'mp4']);
define('UPLOAD_PATH', dirname(__DIR__) . '/uploads/');
?>