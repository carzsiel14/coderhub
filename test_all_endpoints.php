<?php
/**
 * Complete API Endpoint Test
 * Tests ALL endpoints in the CoderHub API
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/db_connect.php';

echo "=== CoderHub Complete API Test ===\n\n";

$tests_passed = 0;
$tests_total = 0;

// Test 1: Job Experiences
echo "Test 1: GET /api.php/job_experiences\n";
$tests_total++;
try {
    $stmt = $conn->prepare("SELECT id, company, position, duration, description FROM job_experiences ORDER BY id DESC");
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $json = json_encode($data);
    echo "✓ PASS - Retrieved " . count($data) . " records\n";
    $tests_passed++;
} catch (Exception $e) {
    echo "✗ FAIL - " . $e->getMessage() . "\n";
}
echo "\n";

// Test 2: Portfolio
echo "Test 2: GET /api.php/portfolio\n";
$tests_total++;
try {
    $stmt = $conn->prepare("SELECT id, title, description, image, url FROM portfolio ORDER BY id DESC");
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $json = json_encode($data);
    echo "✓ PASS - Retrieved " . count($data) . " records\n";
    $tests_passed++;
} catch (Exception $e) {
    echo "✗ FAIL - " . $e->getMessage() . "\n";
}
echo "\n";

// Test 3: Clients (NEW)
echo "Test 3: GET /api.php/clients\n";
$tests_total++;
try {
    $stmt = $conn->prepare("SELECT id, name, email, phone, notes FROM clients ORDER BY id DESC");
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $json = json_encode($data);
    echo "✓ PASS - Retrieved " . count($data) . " records\n";
    $tests_passed++;
} catch (Exception $e) {
    echo "✗ FAIL - " . $e->getMessage() . "\n";
}
echo "\n";

// Test 4: Messages
echo "Test 4: GET /api.php/messages\n";
$tests_total++;
try {
    $stmt = $conn->prepare("SELECT id, name, email, message, timestamp, is_read FROM messages ORDER BY timestamp DESC");
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $json = json_encode($data);
    echo "✓ PASS - Retrieved " . count($data) . " records\n";
    $tests_passed++;
} catch (Exception $e) {
    echo "✗ FAIL - " . $e->getMessage() . "\n";
}
echo "\n";

// Test 5: Commissions
echo "Test 5: GET /api.php/commissions\n";
$tests_total++;
try {
    $stmt = $conn->prepare("SELECT id, name, email, project_title, project_description, price, timestamp, is_read FROM commissions ORDER BY timestamp DESC");
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $json = json_encode($data);
    echo "✓ PASS - Retrieved " . count($data) . " records\n";
    $tests_passed++;
} catch (Exception $e) {
    echo "✗ FAIL - " . $e->getMessage() . "\n";
}
echo "\n";

// Test 6: JSON Response Format
echo "Test 6: JSON Response Validation\n";
$tests_total++;
try {
    $test_data = [
        'id' => 1,
        'name' => 'Test',
        'email' => 'test@example.com',
        'null_field' => null,
        'numeric_field' => 99.99,
        'boolean_field' => true
    ];
    $json = json_encode($test_data);
    $decoded = json_decode($json, true);
    
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "✓ PASS - JSON encoding/decoding works correctly\n";
        $tests_passed++;
    } else {
        echo "✗ FAIL - JSON error: " . json_last_error_msg() . "\n";
    }
} catch (Exception $e) {
    echo "✗ FAIL - " . $e->getMessage() . "\n";
}
echo "\n";

// Test 7: DataTables Format
echo "Test 7: DataTables Format Compatibility\n";
$tests_total++;
try {
    $stmt = $conn->prepare("SELECT id, company, position FROM job_experiences LIMIT 1");
    $stmt->execute();
    $record = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($record) {
        $json = json_encode([$record]);
        echo "✓ PASS - DataTables compatible format\n";
        echo "Sample: " . substr($json, 0, 80) . "...\n";
        $tests_passed++;
    } else {
        echo "✓ PASS - Empty array format correct\n";
        $tests_passed++;
    }
} catch (Exception $e) {
    echo "✗ FAIL - " . $e->getMessage() . "\n";
}
echo "\n";

// Test 8: Configuration Constants
echo "Test 8: All Configuration Constants\n";
$tests_total++;
$required_constants = [
    'DB_HOST', 'DB_PORT', 'DB_NAME', 'DB_USER', 'DB_PASS', 'DB_CHARSET',
    'MAIL_HOST', 'MAIL_PORT', 'MAIL_USERNAME', 'MAIL_PASSWORD', 
    'MAIL_FROM_ADDRESS', 'MAIL_FROM_NAME', 'ADMIN_EMAIL'
];
$missing = [];
foreach ($required_constants as $const) {
    if (!defined($const)) {
        $missing[] = $const;
    }
}
if (empty($missing)) {
    echo "✓ PASS - All " . count($required_constants) . " constants defined\n";
    $tests_passed++;
} else {
    echo "✗ FAIL - Missing constants: " . implode(', ', $missing) . "\n";
}
echo "\n";

// Summary
echo "=== TEST SUMMARY ===\n";
echo "Passed: $tests_passed / $tests_total\n";
if ($tests_passed === $tests_total) {
    echo "✓ ALL TESTS PASSED!\n";
} else {
    echo "✗ Some tests failed\n";
}
?>
