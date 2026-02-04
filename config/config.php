<?php
/**
 * Main Application Configuration
 * 
 * WHY: Central location for all application-wide settings
 * WHEN: Loaded at application bootstrap (index.php)
 * HOW: Uses constants for immutability and global access
 * 
 * INTERVIEW TIP: Discuss configuration management strategies:
 * - Constants vs Config arrays vs Config classes
 * - Environment-specific configurations
 * - Security implications of configuration files
 */

// Application Information
define('APP_NAME', 'Task Management System');
define('APP_VERSION', '1.0.0');
define('APP_ENV', 'development');  // development, staging, production

// Base Paths
// WHY: Absolute paths prevent issues with include paths
define('BASE_PATH', dirname(__DIR__));
define('SRC_PATH', BASE_PATH . '/src');
define('CONFIG_PATH', BASE_PATH . '/config');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('TEMPLATE_PATH', BASE_PATH . '/templates');
define('LOG_PATH', BASE_PATH . '/logs');
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');

// Base URL Configuration
// INTERVIEW Q: Why is base URL configuration important?
// A: Ensures proper URL generation in different environments
define('BASE_URL', 'http://localhost/php-interview-project/public');

// Error Reporting
// WHY: Different error handling for development vs production
// WHEN: Development - show all errors; Production - log only
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', LOG_PATH . '/php_errors.log');
}

// Timezone
// WHY: Prevents timezone-related bugs and warnings
// INTERVIEW TIP: Mention the importance of consistent timezone across servers
date_default_timezone_set('UTC');

// Session Configuration
// INTERVIEW Q: Why configure session settings in php.ini or here?
// A: Security hardening - prevent session fixation and hijacking
define('SESSION_NAME', 'TMS_SESSION');
define('SESSION_LIFETIME', 3600);  // 1 hour in seconds
define('SESSION_COOKIE_SECURE', false);  // Set true with HTTPS
define('SESSION_COOKIE_HTTPONLY', true);  // WHY: Prevents JavaScript access (XSS protection)
define('SESSION_COOKIE_SAMESITE', 'Strict');  // WHY: CSRF protection

// Security Settings
define('CSRF_TOKEN_NAME', 'csrf_token');
define('CSRF_TOKEN_LIFETIME', 3600);

// Password Policy
// WHY: Enforce strong passwords (common interview question)
define('PASSWORD_MIN_LENGTH', 8);
define('PASSWORD_REQUIRE_UPPERCASE', true);
define('PASSWORD_REQUIRE_LOWERCASE', true);
define('PASSWORD_REQUIRE_NUMBERS', true);
define('PASSWORD_REQUIRE_SPECIAL', true);

// Password Hashing
// INTERVIEW Q: Why use PASSWORD_BCRYPT over md5 or sha1?
// A: Bcrypt is designed for passwords - slow, has built-in salt, future-proof
define('PASSWORD_HASH_ALGO', PASSWORD_BCRYPT);
define('PASSWORD_HASH_COST', 12);  // Higher = more secure but slower

// File Upload Settings
// INTERVIEW Q: Why limit file uploads?
// A: Security (prevent DoS) and resource management
define('MAX_FILE_SIZE', 5 * 1024 * 1024);  // 5MB in bytes
define('ALLOWED_FILE_TYPES', [
    'image/jpeg', 'image/png', 'image/gif',
    'application/pdf', 'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
]);
define('ALLOWED_FILE_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx']);

// Pagination
define('ITEMS_PER_PAGE', 10);
define('MAX_PAGINATION_LINKS', 5);

// Rate Limiting (Login Attempts)
// WHY: Prevent brute force attacks
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900);  // 15 minutes in seconds

// Logging
define('LOG_LEVEL', 'DEBUG');  // DEBUG, INFO, WARNING, ERROR
define('LOG_FILE_MAX_SIZE', 10 * 1024 * 1024);  // 10MB

// Email Configuration (for future use)
define('SMTP_HOST', 'smtp.example.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('SMTP_FROM_EMAIL', 'noreply@taskmanagement.com');
define('SMTP_FROM_NAME', APP_NAME);

// API Configuration
define('API_VERSION', 'v1');
define('API_RATE_LIMIT', 100);  // Requests per hour per IP
define('JWT_SECRET', 'your-secret-key-change-in-production');  // IMPORTANT: Change this!
define('JWT_EXPIRATION', 3600);  // 1 hour

// Cache Configuration
define('CACHE_ENABLED', false);
define('CACHE_LIFETIME', 3600);

// Maintenance Mode
define('MAINTENANCE_MODE', false);
define('MAINTENANCE_MESSAGE', 'We are currently performing scheduled maintenance. Please check back soon.');

// Allowed HTML Tags for User Content
// WHY: Whitelist approach for XSS prevention
define('ALLOWED_HTML_TAGS', '<p><br><strong><em><u><a><ul><ol><li>');

// Regular Expressions for Validation
// INTERVIEW TIP: Explain regex patterns used in validation
define('REGEX_EMAIL', '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/');
define('REGEX_USERNAME', '/^[a-zA-Z0-9_-]{3,20}$/');
define('REGEX_PHONE', '/^\+?[1-9]\d{1,14}$/');  // E.164 format

// HTTP Status Codes (for API responses)
// WHY: Using constants makes code more readable and maintainable
define('HTTP_OK', 200);
define('HTTP_CREATED', 201);
define('HTTP_BAD_REQUEST', 400);
define('HTTP_UNAUTHORIZED', 401);
define('HTTP_FORBIDDEN', 403);
define('HTTP_NOT_FOUND', 404);
define('HTTP_METHOD_NOT_ALLOWED', 405);
define('HTTP_UNPROCESSABLE_ENTITY', 422);
define('HTTP_INTERNAL_SERVER_ERROR', 500);

// Application Features Flags
// WHY: Feature flags allow gradual rollout and A/B testing
define('FEATURE_API_ENABLED', true);
define('FEATURE_FILE_UPLOAD', true);
define('FEATURE_EMAIL_NOTIFICATIONS', false);
define('FEATURE_TWO_FACTOR_AUTH', false);

// Debug Settings
// WHY: Detailed debugging in development, minimal in production
define('DEBUG_MODE', APP_ENV === 'development');
define('DEBUG_SHOW_QUERIES', DEBUG_MODE);
define('DEBUG_LOG_QUERIES', true);

// INTERVIEW TIP: Explain the importance of configuration management
/**
 * Key Points to Discuss:
 * 
 * 1. Why use constants over variables?
 *    - Immutable: Cannot be changed accidentally
 *    - Global scope: Accessible anywhere
 *    - No $ prefix needed
 * 
 * 2. Environment-specific configs:
 *    - Different settings for dev/staging/prod
 *    - Can use .env files with libraries like phpdotenv
 * 
 * 3. Security considerations:
 *    - Never commit sensitive data to version control
 *    - Use environment variables in production
 *    - Separate public/private configuration
 * 
 * 4. Configuration as Code:
 *    - Version controlled
 *    - Documented
 *    - Reviewable
 * 
 * 5. Alternative approaches:
 *    - Config arrays (more flexible)
 *    - Config classes (OOP approach)
 *    - JSON/YAML files (easier to parse)
 */
