<?php
/**
 * PSR-4 Compliant Autoloader
 * 
 * WHY: Automatically loads classes without manual require/include statements
 * WHEN: Registered once at application bootstrap
 * HOW: Uses spl_autoload_register with namespace-to-directory mapping
 * 
 * INTERVIEW Q: What is PSR-4 and why use it?
 * A: PSR-4 is a PHP Standard Recommendation for autoloading classes
 *    Benefits:
 *    - No need for require/include statements
 *    - Organized file structure
 *    - Namespace matches directory structure
 *    - Industry standard (used by Composer)
 * 
 * INTERVIEW Q: Difference between PSR-0 and PSR-4?
 * A: PSR-4 is more modern, doesn't require underscores in class names
 *    to represent directory separators
 */

/**
 * Register the autoloader
 * 
 * HOW it works:
 * 1. When PHP encounters a class it doesn't know: App\Models\User
 * 2. The autoloader function is called with the full class name
 * 3. It converts namespace to file path: src/Models/User.php
 * 4. Requires the file if it exists
 */
spl_autoload_register(function ($className) {
    // INTERVIEW TIP: Explain each step of the autoloading process
    
    // Define the base namespace and directory
    // WHY: This creates the mapping between namespace and directory
    $baseNamespace = 'App\\';
    $baseDirectory = SRC_PATH . '/';
    
    // Check if the class uses our namespace
    // WHY: Only attempt to load classes in our namespace
    $namespaceLength = strlen($baseNamespace);
    if (strncmp($baseNamespace, $className, $namespaceLength) !== 0) {
        // Not our namespace, let other autoloaders handle it
        return;
    }
    
    // Get the relative class name
    // HOW: Remove base namespace to get the class path
    $relativeClass = substr($className, $namespaceLength);
    
    // Convert namespace separators to directory separators
    // Convert backslashes to forward slashes
    // INTERVIEW Q: Why replace backslashes with DIRECTORY_SEPARATOR?
    // A: Makes code cross-platform (Windows uses \, Unix uses /)
    $file = $baseDirectory . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';
    
    // If the file exists, require it
    if (file_exists($file)) {
        require $file;
    } else {
        // INTERVIEW TIP: In production, you might want to log this
        // For development, it helps with debugging
        if (DEBUG_MODE) {
            trigger_error("Autoloader: Cannot load class '$className'. File not found: $file", E_USER_WARNING);
        }
    }
});

/**
 * INTERVIEW POINTS TO DISCUSS:
 * 
 * 1. What is spl_autoload_register()?
 *    - Registers a function to be called when a class is not found
 *    - Can register multiple autoloaders (they're called in order)
 *    - Part of SPL (Standard PHP Library)
 * 
 * 2. Why use autoloading instead of require_once?
 *    - Cleaner code
 *    - Lazy loading (only loads when needed)
 *    - Easier to maintain
 *    - No circular dependency issues
 * 
 * 3. Alternative autoloading methods:
 *    - __autoload() (deprecated in PHP 7.2)
 *    - Composer's autoloader (preferred for production)
 *    - Class maps (faster but needs to be regenerated)
 * 
 * 4. Performance considerations:
 *    - Autoloading adds minimal overhead
 *    - Use opcache in production
 *    - Composer's optimized autoloader for production
 * 
 * 5. Composer's autoloader (psr-4 section in composer.json):
 *    {
 *        "autoload": {
 *            "psr-4": {
 *                "App\\": "src/"
 *            }
 *        }
 *    }
 *    Then run: composer dump-autoload
 */

/**
 * Helper function to manually load a class (if needed)
 * WHY: Useful for testing or when autoloader fails
 * 
 * @param string $className Fully qualified class name
 * @return bool Whether the class was loaded
 */
function loadClass(string $className): bool
{
    $baseNamespace = 'App\\';
    $baseDirectory = SRC_PATH . '/';
    
    if (strncmp($baseNamespace, $className, strlen($baseNamespace)) !== 0) {
        return false;
    }
    
    $relativeClass = substr($className, strlen($baseNamespace));
    $file = $baseDirectory . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';
    
    if (file_exists($file)) {
        require_once $file;
        return class_exists($className, false);
    }
    
    return false;
}

/**
 * Get all autoloaded classes (for debugging)
 * WHEN: Use in development to see which classes are loaded
 */
function getLoadedClasses(): array
{
    return get_declared_classes();
}

/**
 * INTERVIEW Q: How would you optimize autoloading in production?
 * A: Several strategies:
 * 
 * 1. Use Composer's optimized autoloader:
 *    composer dump-autoload --optimize (or -o)
 *    Creates a class map for faster lookups
 * 
 * 2. Enable OPcache:
 *    Caches compiled PHP bytecode
 *    Dramatically improves performance
 * 
 * 3. Use APCu for class map caching:
 *    Stores the class map in shared memory
 * 
 * 4. Minimize the number of classes:
 *    Lazy load when possible
 *    Combine small classes if appropriate
 * 
 * 5. Use preloading (PHP 7.4+):
 *    Loads classes into memory at server start
 *    Zero overhead during request
 */
