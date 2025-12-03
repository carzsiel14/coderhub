<?php
require 'config/config.php';
require 'db_connect.php';

$stmt = $conn->prepare('SELECT * FROM messages');
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "Total messages: " . count($data) . "\n";
echo json_encode($data, JSON_PRETTY_PRINT);
?>
