<?php
// Database Configuration
define('DB_HOST', 'localhost'); // Replace with your actual host
define('DB_USER', 'root');      // Replace with your actual database username
define('DB_PASS', '');          // Replace with your actual database password
define('DB_NAME', 'short_courses_db'); // Replace with your actual database name

// Site Configuration
define('SITE_URL', 'http://localhost/short-courses-registration-system'); // Replace with your actual site URL
define('APP_ROOT', dirname(__DIR__)); // Gets the parent directory of 'includes', which should be the project root

// Session Configuration
define('SESSION_NAME', 'ShortCoursesRegSession');

// Email Configuration (for PHPMailer - placeholders for now)
define('SMTP_HOST', 'smtp.example.com');
define('SMTP_USER', 'your_email@example.com');
define('SMTP_PASS', 'your_email_password');
define('SMTP_PORT', 587); // Or 465 for SSL
define('SMTP_SECURE', 'tls'); // or 'ssl'

// Admin email for notifications
define('ADMIN_EMAIL', 'admin@example.com');

// Timezone
date_default_timezone_set('UTC'); // Set your preferred timezone

// Debug mode
define('DEBUG_MODE', true); // Set to false in production

?>
