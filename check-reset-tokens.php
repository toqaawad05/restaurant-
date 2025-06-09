<?php
require_once 'controllers/connection/config.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Password Reset System Check</h2>";

// Check if table exists
$table_check = $connection->query("SHOW TABLES LIKE 'password_resets'");
if ($table_check->num_rows === 0) {
    die("Error: password_resets table does not exist!");
}

// Show table structure
echo "<h3>Table Structure:</h3>";
$structure = $connection->query("DESCRIBE password_resets");
echo "<pre>";
while ($row = $structure->fetch_assoc()) {
    print_r($row);
}
echo "</pre>";

// Show recent tokens
echo "<h3>Recent Reset Tokens:</h3>";
$tokens = $connection->query("SELECT * FROM password_resets ORDER BY created_at DESC LIMIT 5");
echo "<pre>";
while ($row = $tokens->fetch_assoc()) {
    print_r($row);
}
echo "</pre>";

// Check for any expired tokens
echo "<h3>Expired Tokens:</h3>";
$expired = $connection->query("SELECT * FROM password_resets WHERE expires_at < NOW() ORDER BY created_at DESC LIMIT 5");
echo "<pre>";
while ($row = $expired->fetch_assoc()) {
    print_r($row);
}
echo "</pre>";

// Check for used tokens
echo "<h3>Used Tokens:</h3>";
$used = $connection->query("SELECT * FROM password_resets WHERE used = 1 ORDER BY created_at DESC LIMIT 5");
echo "<pre>";
while ($row = $used->fetch_assoc()) {
    print_r($row);
}
echo "</pre>"; 