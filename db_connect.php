<?php
/**
 * Database Connection File
 * Establishes PDO connection to MySQL database
 * Includes centralized configuration
 */

// Load configuration
require_once __DIR__ . '/config/config.php';

// Use centralized config constants
$db_host = DB_HOST;
$db_port = DB_PORT;
$db_name = DB_NAME;
$db_user = DB_USER;
$db_pass = DB_PASS;
$db_charset = DB_CHARSET;

$conn = null;

try {
    // Create DSN (Data Source Name)
    $dsn = "mysql:host=$db_host;port=$db_port;dbname=$db_name;charset=$db_charset";
    
    // Create PDO connection
    $conn = new PDO($dsn, $db_user, $db_pass);
    
    // Set error mode to exceptions
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set default fetch mode
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Log successful connection (for debugging)
    // error_log("Database connected successfully");
    
} catch(PDOException $e) {
    // Log the error for debugging
    error_log("Database Connection Error: " . $e->getMessage());
    
    // Return JSON error response
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode([
        'error' => 'Database connection failed',
        'message' => 'Unable to connect to the database. Please try again later.'
    ]);
    exit();
}

// Make connection available globally
if (!$conn) {
    error_log("Database connection is null");
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode([
        'error' => 'Database connection failed',
        'message' => 'Connection object is null.'
    ]);
    exit();
}
?>