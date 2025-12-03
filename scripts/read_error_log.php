<?php
$logfile = 'C:\\xampp\\apache\\logs\\error.log';
if (!file_exists($logfile)) {
    echo "Error log not found at $logfile\n";
    exit(1);
}
$lines = file($logfile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$last = array_slice($lines, -300);
echo implode("\n", $last) . "\n";
?>