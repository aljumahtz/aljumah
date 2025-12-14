<?php
/**
 * Database Configuration File
 * Aljumahtz School Website
 * Works on ANY device/network
 */

// Load environment configuration first
require_once 'environment.php';

// Database Connection Settings (supports dynamic configuration)
define('DB_HOST', $db_config['host']);
define('DB_USER', $db_config['user']);
define('DB_PASSWORD', $db_config['password']);
define('DB_NAME', $db_config['database']);
define('DB_CHARSET', $db_config['charset']);

// Try to establish database connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error . " | Host: " . DB_HOST);
    }
    
    // Set charset to utf8mb4
    if (!$conn->set_charset(DB_CHARSET)) {
        die("Error loading character set utf8mb4: " . $conn->error);
    }
    
} catch (Exception $e) {
    die("Database connection error: " . $e->getMessage());
}

// Optional: Using PDO for prepared statements (more secure)
// Uncomment below if you prefer PDO
/*
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,
        DB_USER,
        DB_PASSWORD,
        array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
    );
} catch (PDOException $e) {
    die("PDO Connection failed: " . $e->getMessage());
}
*/
?>
