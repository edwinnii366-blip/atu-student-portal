<?php
/**
 * ATU Student Portal - Configuration File
 * Database and application configuration
 */

// Load environment variables
if (file_exists(__DIR__ . '/../../.env')) {
    $env = parse_ini_file(__DIR__ . '/../../.env');
    foreach ($env as $key => $value) {
        putenv("$key=$value");
    }
}

// Database Configuration
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: 3306);
define('DB_NAME', getenv('DB_NAME') ?: 'atu_student_portal');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASSWORD') ?: '');
define('DB_CHARSET', 'utf8mb4');

// Application Configuration
define('APP_NAME', getenv('APP_NAME') ?: 'ATU Student Portal');
define('APP_URL', getenv('APP_URL') ?: 'http://localhost/atu-student-portal');
define('APP_DEBUG', getenv('APP_DEBUG') === 'true');
define('APP_ENV', getenv('APP_ENV') ?: 'development');
define('APP_KEY', getenv('APP_KEY') ?: 'default-key-change-in-production');

// Security Configuration
define('SESSION_TIMEOUT', getenv('SESS_TIMEOUT') ?: 1800); // 30 minutes
define('MAX_LOGIN_ATTEMPTS', getenv('MAX_LOGIN_ATTEMPTS') ?: 5);
define('LOCKOUT_DURATION', getenv('LOCKOUT_DURATION') ?: 900); // 15 minutes
define('PASSWORD_HASH_COST', 10); // Bcrypt cost factor

// File Upload Configuration
define('MAX_UPLOAD_SIZE', getenv('MAX_UPLOAD_SIZE') ?: 5242880); // 5MB
define('ALLOWED_UPLOAD_TYPES', explode(',', getenv('ALLOWED_UPLOAD_TYPES') ?: 'pdf,doc,docx,xls,xlsx,jpg,jpeg,png,gif'));
define('UPLOAD_DIR', __DIR__ . '/../../storage/uploads/');

// Timezone
define('TIMEZONE', getenv('TIMEZONE') ?: 'Africa/Accra');
date_default_timezone_set(TIMEZONE);

// Logging
define('LOG_CHANNEL', getenv('LOG_CHANNEL') ?: 'file');
define('LOG_LEVEL', getenv('LOG_LEVEL') ?: 'info');
define('LOG_DIR', __DIR__ . '/../../storage/logs/');

// Paths
define('BASE_PATH', __DIR__ . '/../../');
define('APP_PATH', BASE_PATH . 'app/');
define('RESOURCES_PATH', BASE_PATH . 'resources/');
define('VIEWS_PATH', RESOURCES_PATH . 'views/');
define('STORAGE_PATH', BASE_PATH . 'storage/');

// Error reporting
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', LOG_DIR . 'php-errors.log');
}

// Ensure upload directory exists
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

if (!is_dir(LOG_DIR)) {
    mkdir(LOG_DIR, 0755, true);
}
