<?php
/**
 * Simple .env file loader for XAMPP
 * Place this file in: C:\xampp\htdocs\restaurant\config\env_loader.php
 */

function loadEnv($filePath) {
    if (!file_exists($filePath)) {
        throw new Exception('.env file not found at: ' . $filePath);
    }
    
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    foreach ($lines as $line) {
        // Skip comments
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        // Parse key=value pairs
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            // Remove quotes if present
            if ((substr($value, 0, 1) === '"' && substr($value, -1) === '"') ||
                (substr($value, 0, 1) === "'" && substr($value, -1) === "'")) {
                $value = substr($value, 1, -1);
            }
            
            // Set environment variable
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
}

// Load .env file from restaurant root directory
try {
    $envPath = dirname(__DIR__) . '/.env'; // Goes up one level from config to restaurant root
    loadEnv($envPath);
} catch (Exception $e) {
    error_log('Environment loading error: ' . $e->getMessage());
    throw new Exception('Failed to load environment configuration');
}
?>