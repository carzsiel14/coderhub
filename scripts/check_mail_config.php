<?php
// CLI helper to query the local API for mail status
$apiUrl = 'http://localhost/coderhub/api.php/mail_status';
$options = [
    'http' => [
        'method' => 'GET',
        'header' => "Accept: application/json\r\n",
        'timeout' => 10
    ]
];
$context = stream_context_create($options);
$result = @file_get_contents($apiUrl, false, $context);
if ($result === false) {
    echo "Failed to reach $apiUrl\n";
    if (isset($http_response_header)) {
        echo "Response headers:\n" . implode("\n", $http_response_header) . "\n";
    }
    exit(1);
}
$data = json_decode($result, true);
if (!$data) {
    echo "Invalid JSON response:\n$result\n";
    exit(1);
}

echo "Mailer configuration:\n";
echo "- Host: " . ($data['mail_host'] ?? 'n/a') . "\n";
echo "- Port: " . ($data['mail_port'] ?? 'n/a') . "\n";
echo "- Encryption: " . ($data['mail_encryption'] ?? 'n/a') . "\n";
echo "- From: " . ($data['mail_from_address'] ?? 'n/a') . " (" . ($data['mail_from_name'] ?? '') . ")\n";
echo "- SMTP Username (masked): " . ($data['mail_username_masked'] ?? 'n/a') . "\n";
echo "- Admin/Notification Email: " . ($data['admin_email'] ?? 'n/a') . "\n";
echo "- Debug Mode: " . (($data['debug_mode']) ? 'true' : 'false') . "\n";
echo "- Mail configured (username+password present): " . (($data['mail_configured']) ? 'YES' : 'NO') . "\n";

if (!$data['mail_configured']) {
    echo "\nMail is not fully configured. Set MAIL_USERNAME and MAIL_PASSWORD as environment variables for Apache/PHP.\n";
}

?>