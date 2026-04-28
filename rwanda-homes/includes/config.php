<?php
/**
 * Rwanda Homes - Configuration File
 * This file contains all database and application configuration
 */

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'rwanda_homes');

// Site configuration
define('SITE_NAME', 'Rwanda Homes');
define('SITE_URL', 'http://localhost/young%20v/rwanda-homes/');
define('SITE_EMAIL', 'info@rwandahomes.com');

// File upload configuration
define('UPLOAD_DIR', __DIR__ . '/../uploads/properties/');
define('UPLOAD_URL', SITE_URL . 'uploads/properties/');
define('MAX_FILE_SIZE', 5000000); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif']);

// Session configuration
define('SESSION_LIFETIME', 3600); // 1 hour
ini_set('session.gc_maxlifetime', SESSION_LIFETIME);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set timezone
date_default_timezone_set('Africa/Kigali');

// Include database connection
require_once __DIR__ . '/Database.php';

// Include utility functions
require_once __DIR__ . '/functions.php';
?>
