<?php
/**
 * Database Configuration File
 * 
 * WHY: Centralizes all database connection settings for easy maintenance
 * WHEN: Used by Database Connection class for establishing DB connections
 * HOW: Define constants that will be used throughout the application
 * 
 * INTERVIEW TIP: Explain the importance of separating configuration from code
 * - Makes environment-specific changes easy (dev, staging, production)
 * - Prevents hardcoding credentials in multiple files
 * - Easy to .gitignore for security
 */

// Database Connection Parameters
// WHY: Using constants instead of variables prevents accidental modification
define('DB_HOST', 'localhost');
define('DB_NAME', 'task_management');
define('DB_USER', 'root');
define('DB_PASS', '');  // Change this in production!
define('DB_CHARSET', 'utf8mb4');  // WHY: utf8mb4 supports full Unicode including emojis

// PDO Options
// WHY: These options make PDO more secure and developer-friendly
// WHEN: Applied during PDO instantiation
define('DB_OPTIONS', [
    // INTERVIEW Q: Why use ERRMODE_EXCEPTION?
    // A: Throws exceptions instead of silent failures, making debugging easier
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    
    // WHY: Returns associative arrays by default (cleaner than numeric indexes)
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    
    // INTERVIEW Q: What is emulated prepares and why disable it?
    // A: When false, uses real prepared statements at DB level (more secure)
    // Prevents SQL injection even if data types are mismatched
    PDO::ATTR_EMULATE_PREPARES => false,
    
    // WHY: Prevents PDO from adding "SET NAMES" which could bypass prepared statements
    PDO::ATTR_STRINGIFY_FETCHES => false,
    
    // WHY: Persistent connections reuse existing connections (performance boost)
    // WHEN: Be careful - can cause issues with transactions in shared hosting
    PDO::ATTR_PERSISTENT => false,  // Set to true in production if needed
]);

// Connection Timeout
// WHY: Prevents hanging connections that consume resources
define('DB_TIMEOUT', 5);  // seconds

// Database-related constants
define('DB_TABLE_PREFIX', 'tm_');  // WHY: Avoids table name conflicts

// Connection Retry Settings
// WHY: Handle temporary database unavailability gracefully
define('DB_MAX_RETRIES', 3);
define('DB_RETRY_DELAY', 1);  // seconds

// INTERVIEW TIP: Explain why we don't use .env files here
// In production, you might use:
// - Environment variables ($_ENV)
// - .env files with vlucas/phpdotenv
// - Server configuration (Apache SetEnv)
// This keeps sensitive data out of version control
