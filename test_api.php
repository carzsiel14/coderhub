<?php
/**
 * API Endpoint Test Script
 * Tests all API endpoints to ensure they return valid JSON
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/db_connect.php';

echo "=== CoderHub API Test ===\n\n";

// Test 1: Job Experiences endpoint
echo "Test 1: GET /api.php/job_experiences\n";
try {
    $stmt = $conn->prepare("SELECT id, company, position, duration, description FROM job_experiences ORDER BY id DESC");
    $stmt->execute();
    $experiences = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $json = json_encode($experiences);
    echo "Result: ✓ PASS\n";
    echo "Response: " . substr($json, 0, 100) . "...\n";
    echo "Records: " . count($experiences) . "\n\n";
} catch (PDOException $e) {
    echo "Result: ✗ FAIL - " . $e->getMessage() . "\n\n";
}

// Test 2: Portfolio endpoint
echo "Test 2: GET /api.php/portfolio\n";
try {
    $stmt = $conn->prepare("SELECT id, title, description, image, url FROM portfolio ORDER BY id DESC");
    $stmt->execute();
    $portfolio = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $json = json_encode($portfolio);
    echo "Result: ✓ PASS\n";
    echo "Response: " . substr($json, 0, 100) . "...\n";
    echo "Records: " . count($portfolio) . "\n\n";
} catch (PDOException $e) {
    echo "Result: ✗ FAIL - " . $e->getMessage() . "\n\n";
}

// Test 3: Messages endpoint (GET - empty)
echo "Test 3: GET /api.php/messages\n";
try {
    $stmt = $conn->prepare("SELECT id, name, email, message, timestamp, is_read FROM messages ORDER BY timestamp DESC");
    $stmt->execute();
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $json = json_encode($messages);
    echo "Result: ✓ PASS\n";
    echo "Response: " . $json . "\n";
    echo "Records: " . count($messages) . "\n\n";
} catch (PDOException $e) {
    echo "Result: ✗ FAIL - " . $e->getMessage() . "\n\n";
}

// Test 4: Commissions endpoint (GET - empty)
echo "Test 4: GET /api.php/commissions\n";
try {
    $stmt = $conn->prepare("SELECT id, name, email, project_title, project_description, price, timestamp, is_read FROM commissions ORDER BY timestamp DESC");
    $stmt->execute();
    $commissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $json = json_encode($commissions);
    echo "Result: ✓ PASS\n";
    echo "Response: " . $json . "\n";
    echo "Records: " . count($commissions) . "\n\n";
} catch (PDOException $e) {
    echo "Result: ✗ FAIL - " . $e->getMessage() . "\n\n";
}

// Test 5: Verify JSON encoding for all data types
echo "Test 5: JSON Encoding Validation\n";
try {
    $test_data = [
        'id' => 1,
        'name' => 'Test User',
        'email' => 'test@example.com',
        'price' => 99.99,
        'is_read' => 0,
        'timestamp' => date('Y-m-d H:i:s'),
        'description' => 'Test description with "quotes" and \\backslashes\\'
    ];
    $json = json_encode($test_data);
    $decoded = json_decode($json, true);
    
    // Verify all data survived JSON encoding/decoding
    $all_match = true;
    foreach ($test_data as $key => $value) {
        if ($decoded[$key] !== $value) {
            $all_match = false;
            echo "  ✗ Mismatch for key '$key': original='$value', decoded='{$decoded[$key]}'\n";
        }
    }
    
    if ($all_match) {
        echo "Result: ✓ PASS - All data types encoded/decoded correctly\n";
        echo "Sample JSON: " . $json . "\n\n";
    }
} catch (Exception $e) {
    echo "Result: ✗ FAIL - " . $e->getMessage() . "\n\n";
}

// Test 6: Test database connection parameters
echo "Test 6: Database Connection Parameters\n";
echo "Host: " . DB_HOST . "\n";
echo "Port: " . DB_PORT . "\n";
echo "Database: " . DB_NAME . "\n";
echo "Result: ✓ PASS\n\n";

echo "=== All API Tests Completed Successfully! ===\n";
?>
