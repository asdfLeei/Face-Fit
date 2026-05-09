<?php
/**
 * Database Configuration
 * Dataforge - Data Cleaning and Analytics System
 */

// Suppress error display for API responses
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/error.log');

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'dataforge_db');

// Create connection
$conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn || $conn->connect_error) {
    $connError = ($conn && $conn->connect_error) ? $conn->connect_error : 'Connection object not created';
    error_log('Database connection failed: ' . $connError);
    // Set flag - calling code will check this
    define('DB_CONN_FAILED', true);
} else {
    define('DB_CONN_FAILED', false);
    // Set charset to utf8
    $conn->set_charset("utf8mb4");
}
