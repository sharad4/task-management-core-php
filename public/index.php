<?php
/**
 * Front Controller Entry Point
 */
ob_start();
define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/config/config.php';
require_once BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/config/autoload.php';

session_start();

// Simple routing
$uri = $_SERVER['REQUEST_URI'] ?? '/';
if (strpos($uri, 'login') !== false) {
    require 'login.php';
} elseif (strpos($uri, 'dashboard') !== false) {
    require 'dashboard.php';
} else {
    echo "<h1>PHP Interview Project</h1>";
    echo "<p><a href='login.php'>Login</a> | <a href='dashboard.php'>Dashboard</a></p>";
}

ob_end_flush();
