<?php
/*
 * Library Management System - Configuration File
 * 
 * This file contains all the configurable settings for the library system.
 * Modify these values according to your requirements.
 */

// ====================
// DATABASE SETTINGS
// ====================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'library_db');

// ====================
// SYSTEM SETTINGS
// ====================
define('SITE_NAME', 'Library Management System');
define('ADMIN_EMAIL', 'admin@library.com');
define('TIMEZONE', 'Asia/Karachi'); // Set your timezone

// ====================
// FILE UPLOAD SETTINGS
// ====================
define('UPLOAD_PATH', 'uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png']);
define('DEFAULT_BOOK_IMAGE', 'default_book.jpg');

// ====================
// PAGINATION SETTINGS
// ====================
define('BOOKS_PER_PAGE', 12);
define('USERS_PER_PAGE', 20);
define('TRANSACTIONS_PER_PAGE', 20);

// ====================
// SESSION SETTINGS
// ====================
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds

// ====================
// BORROWING RULES
// ====================
define('MAX_BOOKS_PER_USER', 3); // Maximum books a user can borrow at once
define('BORROW_DURATION_DAYS', 14); // Default borrow duration

// ====================
// EMAIL SETTINGS (for future use)
// ====================
define('ENABLE_EMAIL', false);
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-password');

// ====================
// SECURITY SETTINGS
// ====================
define('MIN_PASSWORD_LENGTH', 6);
define('ENABLE_REGISTRATION', true); // Set to false to disable new registrations

// ====================
// DISPLAY SETTINGS
// ====================
define('DATE_FORMAT', 'M d, Y h:i A'); // Date display format
define('SHORT_DATE_FORMAT', 'M d, Y');

// ====================
// ADVANCED SETTINGS
// ====================
define('DEBUG_MODE', false); // Set to true for development, false for production
define('LOG_ERRORS', true);

// Set timezone
date_default_timezone_set(TIMEZONE);

// Error reporting based on debug mode
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>