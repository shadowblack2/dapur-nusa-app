<?php
echo "PHP Error Log Location: " . ini_get('error_log') . "\n";
echo "Log Errors: " . (ini_get('log_errors') ? 'ON' : 'OFF') . "\n";
echo "Display Errors: " . (ini_get('display_errors') ? 'ON' : 'OFF') . "\n";
echo "Error Reporting Level: " . error_reporting() . "\n";

// Test error logging
error_log("=== TEST ERROR LOG MESSAGE ===");
echo "Test message sent to error log\n";

// Show last few lines of error log if accessible
$error_log_path = ini_get('error_log');
if ($error_log_path && file_exists($error_log_path)) {
    echo "\nLast 10 lines of error log:\n";
    echo "================================\n";
    $lines = file($error_log_path);
    $last_lines = array_slice($lines, -10);
    foreach ($last_lines as $line) {
        echo $line;
    }
}
?>
