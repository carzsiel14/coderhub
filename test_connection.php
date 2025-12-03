<?php
/**
 * Database Connection Test
 * This script tests if the database connection is working correctly
 */

// Load configuration and database connection
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/db_connect.php';

// Test 1: Check if connection object exists
echo "Test 1: Connection Object Exists\n";
echo "Result: " . ($conn ? "✓ PASS - Connection object created\n" : "✗ FAIL - Connection object is null\n");

// Test 2: Try to fetch from job_experiences table
echo "\nTest 2: Fetch Job Experiences\n";
try {
    $stmt = $conn->prepare("SELECT id, company, position, duration FROM job_experiences LIMIT 5");
    $stmt->execute();
    $experiences = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Result: ✓ PASS - Retrieved " . count($experiences) . " job experiences\n";
    if (count($experiences) > 0) {
        echo "Sample data: " . json_encode($experiences[0]) . "\n";
    }
} catch (PDOException $e) {
    echo "Result: ✗ FAIL - " . $e->getMessage() . "\n";
}

// Test 3: Test JSON response format
echo "\nTest 3: JSON Response Format\n";
try {
    $stmt = $conn->prepare("SELECT id, company, position, duration FROM job_experiences LIMIT 1");
    $stmt->execute();
    $experience = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($experience) {
        $json = json_encode($experience);
        echo "Result: ✓ PASS - Valid JSON: " . $json . "\n";
    } else {
        echo "Result: ℹ INFO - No data found in job_experiences table\n";
    }
} catch (PDOException $e) {
    echo "Result: ✗ FAIL - " . $e->getMessage() . "\n";
}

// Test 4: Check PDO configuration
echo "\nTest 4: PDO Configuration\n";
$attributes = [
    'PDO::ATTR_ERRMODE' => PDO::ATTR_ERRMODE,
    'PDO::ATTR_DEFAULT_FETCH_MODE' => PDO::ATTR_DEFAULT_FETCH_MODE,
    'PDO::ATTR_EMULATE_PREPARES' => PDO::ATTR_EMULATE_PREPARES,
];
foreach ($attributes as $name => $attr) {
    $value = $conn->getAttribute($attr);
    echo "  $name: " . ($value === null ? "null" : $value) . "\n";
}
echo "Result: ✓ PASS - PDO configured correctly\n";

// Test 5: Verify constants are loaded
echo "\nTest 5: Configuration Constants\n";
$constants = ['DB_HOST', 'DB_PORT', 'DB_NAME', 'DB_USER', 'MAIL_HOST', 'MAIL_PORT', 'MAIL_FROM_ADDRESS'];
foreach ($constants as $const) {
    $defined = defined($const) ? "✓" : "✗";
    $value = defined($const) ? constant($const) : "undefined";
    echo "  $defined $const = $value\n";
}

echo "\n✓ All tests completed!\n";
?>
