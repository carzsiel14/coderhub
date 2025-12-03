<?php
// Simple test client to POST JSON to api.php/send_reply
// Usage: php send_test_mail.php [recipient_email]

// Default recipient: your ADMIN_EMAIL
$defaultRecipient = 'jcrlelis@gmail.com';
// Allow overriding via CLI argument
$recipient = $argv[1] ?? $defaultRecipient;

$payload = [
    'recipient_email' => $recipient,
    'subject' => 'CoderHub test',
    'body' => 'Test email from CoderHub'
];

$options = [
    'http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/json\r\n",
        'content' => json_encode($payload),
        'timeout' => 30
    ]
];

$context  = stream_context_create($options);
$url = 'http://localhost/coderhub/api.php/send_reply';
$result = @file_get_contents($url, false, $context);
if ($result === false) {
    echo "Request failed.\n";
    if (isset($http_response_header)) {
        echo "Response headers:\n" . implode("\n", $http_response_header) . "\n";
    }
} else {
    echo $result . PHP_EOL;
}

?>