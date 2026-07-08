<?php
/**
 * Database Configuration
 * 
 * This file contains all database connection settings
 */

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'gym_management');
define('DB_PORT', getenv('DB_PORT') ?: 3306);

// Create connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, DB_PORT);
    
    // Check connection
    if ($conn->connect_error) {
        die('Connection Failed: ' . $conn->connect_error);
    }
    
    // Set charset to utf8
    $conn->set_charset('utf8mb4');
    
} catch (Exception $e) {
    error_log('Database connection error: ' . $e->getMessage());
    die('Database connection failed');
}

?>
