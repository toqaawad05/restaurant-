<?php
// Load environment variables first
require_once __DIR__ . '/../../config/env_loader.php';
require_once __DIR__ . '/../../lib/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

/**
 * Enhanced Email Server Diagnostics Script with Multiple Port Testing
 * This script helps diagnose email issues when deploying to server
 */

function displayResults($title, $results, $isError = false) {
    $isBrowser = !empty($_SERVER['HTTP_HOST']);
    
    if ($isBrowser) {
        $class = $isError ? 'error' : 'success';
        echo "<div class='result-section $class'>";
        echo "<h3>$title</h3>";
        foreach ($results as $result) {
            echo "<p>$result</p>";
        }
        echo "</div>";
    } else {
        echo "\n" . str_repeat('=', 50) . "\n";
        echo $title . "\n";
        echo str_repeat('=', 50) . "\n";
        foreach ($results as $result) {
            echo strip_tags($result) . "\n";
        }
    }
}

function checkEnvironmentVariables() {
    $results = [];
    $required = [
        'SMTP_HOST' => $_ENV['SMTP_HOST'] ?? null,
        'SMTP_USERNAME' => $_ENV['SMTP_USERNAME'] ?? null,
        'SMTP_PASSWORD' => $_ENV['SMTP_PASSWORD'] ?? null,
        'FROM_EMAIL' => $_ENV['FROM_EMAIL'] ?? $_ENV['MAIL_FROM_ADDRESS'] ?? null
    ];
    
    $allGood = true;
    foreach ($required as $key => $value) {
        if (empty($value)) {
            $results[] = "❌ <strong>$key:</strong> Not set or empty";
            $allGood = false;
        } else {
            if ($key === 'SMTP_PASSWORD') {
                $results[] = "✅ <strong>$key:</strong> Set (length: " . strlen($value) . " characters)";
            } else {
                $results[] = "✅ <strong>$key:</strong> " . htmlspecialchars($value);
            }
        }
    }
    
    // Optional variables
    $optional = [
        'SMTP_PORT' => $_ENV['SMTP_PORT'] ?? '587 (default)',
        'SMTP_ENCRYPTION' => $_ENV['SMTP_ENCRYPTION'] ?? 'STARTTLS (default)',
        'FROM_NAME' => $_ENV['FROM_NAME'] ?? $_ENV['MAIL_FROM_NAME'] ?? 'Not set'
    ];
    
    foreach ($optional as $key => $value) {
        $results[] = "ℹ️ <strong>$key:</strong> " . htmlspecialchars($value);
    }
    
    displayResults("1. Environment Variables Check", $results, !$allGood);
    return $allGood;
}

function checkPHPExtensions() {
    $results = [];
    $required = ['openssl', 'curl', 'mbstring'];
    $allGood = true;
    
    foreach ($required as $ext) {
        if (extension_loaded($ext)) {
            $results[] = "✅ <strong>$ext:</strong> Loaded";
        } else {
            $results[] = "❌ <strong>$ext:</strong> NOT loaded (required for SMTP)";
            $allGood = false;
        }
    }
    
    // Check socket functions
    if (function_exists('fsockopen')) {
        $results[] = "✅ <strong>fsockopen:</strong> Available";
    } else {
        $results[] = "❌ <strong>fsockopen:</strong> NOT available (may be blocked by hosting)";
        $allGood = false;
    }
    
    displayResults("2. PHP Extensions Check", $results, !$allGood);
    return $allGood;
}

function testPortConnection($host, $port, $timeout = 5) {
    $socket = @fsockopen($host, $port, $errno, $errstr, $timeout);
    if ($socket) {
        fclose($socket);
        return ['success' => true, 'message' => 'Connection successful'];
    } else {
        return ['success' => false, 'message' => "$errstr (Code: $errno)"];
    }
}

function checkMultipleSMTPPorts() {
    $results = [];
    $host = $_ENV['SMTP_HOST'] ?? '';
    
    if (empty($host)) {
        $results[] = "❌ Cannot test - SMTP_HOST not configured";
        displayResults("3. SMTP Port Testing", $results, true);
        return false;
    }
    
    // Define common SMTP ports with their typical usage
    $ports = [
        25 => ['name' => 'SMTP (Plain)', 'encryption' => 'none', 'description' => 'Standard SMTP, often blocked'],
        465 => ['name' => 'SMTPS (SSL)', 'encryption' => 'ssl', 'description' => 'SMTP over SSL/TLS'],
        587 => ['name' => 'SMTP (STARTTLS)', 'encryption' => 'tls', 'description' => 'SMTP with STARTTLS'],
        2525 => ['name' => 'SMTP Alternative', 'encryption' => 'tls', 'description' => 'Alternative port for STARTTLS'],
        2587 => ['name' => 'SMTP Alternative', 'encryption' => 'tls', 'description' => 'Alternative STARTTLS port']
    ];
    
    $results[] = "🔍 Testing multiple SMTP ports for <strong>$host</strong>";
    $results[] = "";
    
    $workingPorts = [];
    $timeout = 10;
    
    foreach ($ports as $port => $info) {
        $results[] = "Testing port <strong>$port</strong> ({$info['name']}) - {$info['description']}";
        
        $test = testPortConnection($host, $port, $timeout);
        if ($test['success']) {
            $results[] = "✅ Port $port: <strong>OPEN</strong> - Connection successful";
            $workingPorts[] = ['port' => $port, 'info' => $info];
        } else {
            $results[] = "❌ Port $port: <strong>BLOCKED</strong> - {$test['message']}";
        }
        $results[] = ""; // Add spacing
    }
    
    if (!empty($workingPorts)) {
        $results[] = "<strong>🎉 Working ports found:</strong>";
        foreach ($workingPorts as $portInfo) {
            $port = $portInfo['port'];
            $info = $portInfo['info'];
            $results[] = "• Port <strong>$port</strong> ({$info['name']}) - Use encryption: {$info['encryption']}";
        }
        
        // Test SMTP authentication on working ports
        $results[] = "";
        $results[] = "<strong>🔐 Testing SMTP authentication on working ports:</strong>";
        
        foreach ($workingPorts as $portInfo) {
            $port = $portInfo['port'];
            $info = $portInfo['info'];
            
            $authResult = testSMTPAuth($host, $port, $info['encryption']);
            if ($authResult['success']) {
                $results[] = "✅ Port $port: Authentication <strong>SUCCESSFUL</strong>";
            } else {
                $results[] = "❌ Port $port: Authentication failed - {$authResult['message']}";
            }
        }
        
        displayResults("3. SMTP Port Testing", $results, false);
        return true;
    } else {
        $results[] = "<strong>❌ No working ports found!</strong>";
        $results[] = "";
        $results[] = "<strong>Possible solutions:</strong>";
        $results[] = "1. Contact your hosting provider - they may be blocking all SMTP ports";
        $results[] = "2. Use your hosting provider's mail server instead";
        $results[] = "3. Consider using a different SMTP service (Gmail, SendGrid, etc.)";
        $results[] = "4. Check if your server has a firewall blocking outbound connections";
        
        displayResults("3. SMTP Port Testing", $results, true);
        return false;
    }
}

function testSMTPAuth($host, $port, $encryption) {
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $host;
        $mail->Port = $port;
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['SMTP_USERNAME'] ?? '';
        $mail->Password = $_ENV['SMTP_PASSWORD'] ?? '';
        $mail->Timeout = 10;
        
        // Set encryption based on port
        switch ($encryption) {
            case 'ssl':
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                break;
            case 'tls':
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                break;
            default:
                $mail->SMTPSecure = false;
        }
        
        // Test SMTP connection
        if ($mail->smtpConnect()) {
            $mail->smtpClose();
            return ['success' => true, 'message' => 'Authentication successful'];
        } else {
            return ['success' => false, 'message' => 'Authentication failed'];
        }
    } catch (Exception $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

function checkServerInfo() {
    $results = [];
    
    $results[] = "🖥️ <strong>Server Software:</strong> " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown');
    $results[] = "🐘 <strong>PHP Version:</strong> " . PHP_VERSION;
    $results[] = "📁 <strong>Document Root:</strong> " . ($_SERVER['DOCUMENT_ROOT'] ?? 'Unknown');
    $results[] = "🌐 <strong>Server IP:</strong> " . ($_SERVER['SERVER_ADDR'] ?? gethostbyname(gethostname()));
    $results[] = "📍 <strong>Script Path:</strong> " . __FILE__;
    
    // Check if running on localhost
    $isLocal = in_array($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '', 
                       ['localhost', '127.0.0.1', '::1']) || 
               strpos($_SERVER['HTTP_HOST'] ?? '', 'localhost') !== false;
    
    if ($isLocal) {
        $results[] = "🏠 <strong>Environment:</strong> Local development";
    } else {
        $results[] = "☁️ <strong>Environment:</strong> Production server";
    }
    
    displayResults("4. Server Information", $results, false);
}

function checkCommonIssues() {
    $results = [];
    $issues = [];
    
    // Check .env file existence
    $envPath = __DIR__ . '/../../config/.env';
    if (!file_exists($envPath)) {
        $issues[] = "❌ .env file not found at: $envPath";
    } else {
        $results[] = "✅ .env file found";
    }
    
    // Check file permissions
    if (!is_readable($envPath)) {
        $issues[] = "❌ .env file is not readable (check permissions)";
    }
    
    // Check autoload
    $autoloadPath = __DIR__ . '/../../lib/autoload.php';
    if (!file_exists($autoloadPath)) {
        $issues[] = "❌ Autoload file not found at: $autoloadPath";
    } else {
        $results[] = "✅ Autoload file found";
    }
    
    // Check if PHPMailer is available
    if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
        $issues[] = "❌ PHPMailer class not found - check composer installation";
    } else {
        $results[] = "✅ PHPMailer class available";
    }
    
    // Check common hosting restrictions
    if (function_exists('ini_get')) {
        $allowUrlFopen = ini_get('allow_url_fopen');
        if (!$allowUrlFopen) {
            $issues[] = "⚠️ allow_url_fopen is disabled (may affect some features)";
        }
        
        $mailFunction = ini_get('disable_functions');
        if (strpos($mailFunction, 'mail') !== false) {
            $issues[] = "⚠️ PHP mail() function is disabled";
        }
    }
    
    if (empty($issues)) {
        $results[] = "✅ No common issues detected";
    } else {
        $results = array_merge($results, $issues);
    }
    
    displayResults("5. Common Issues Check", $results, !empty($issues));
}

function provideSMTPRecommendations() {
    $results = [];
    
    $results[] = "<strong>📋 SMTP Configuration Recommendations:</strong>";
    $results[] = "";
    $results[] = "<strong>For Zoho Mail:</strong>";
    $results[] = "• Primary: smtp.zoho.com:587 (STARTTLS)";
    $results[] = "• Alternative: smtp.zoho.com:465 (SSL)";
    $results[] = "• Backup: smtp.zoho.com:2525 (STARTTLS)";
    $results[] = "";
    $results[] = "<strong>For Gmail:</strong>";
    $results[] = "• Primary: smtp.gmail.com:587 (STARTTLS)";
    $results[] = "• Alternative: smtp.gmail.com:465 (SSL)";
    $results[] = "";
    $results[] = "<strong>For Outlook/Hotmail:</strong>";
    $results[] = "• Primary: smtp-mail.outlook.com:587 (STARTTLS)";
    $results[] = "";
    $results[] = "<strong>If all ports are blocked:</strong>";
    $results[] = "• Contact your hosting provider";
    $results[] = "• Use hosting provider's mail server";
    $results[] = "• Consider transactional email services (SendGrid, Mailgun, SES)";
    
    displayResults("6. SMTP Recommendations", $results, false);
}

function runFullDiagnostics() {
    $isBrowser = !empty($_SERVER['HTTP_HOST']);
    
    if ($isBrowser) {
        echo '<!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Enhanced Email Diagnostics</title>
            <style>
                body { font-family: Arial, sans-serif; max-width: 1200px; margin: 0 auto; padding: 20px; background-color: #f5f5f5; }
                .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .result-section { margin: 20px 0; padding: 15px; border-radius: 5px; border-left: 5px solid; }
                .success { background-color: #d4edda; border-color: #28a745; color: #155724; }
                .error { background-color: #f8d7da; border-color: #dc3545; color: #721c24; }
                .header { text-align: center; color: #333; margin-bottom: 30px; }
                .back-btn { display: inline-block; background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-top: 20px; }
                pre { background: #f8f9fa; padding: 10px; border-radius: 5px; overflow-x: auto; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>🔧 Enhanced Email Diagnostics Report</h1>
                    <p>Comprehensive analysis with multiple port testing</p>
                </div>';
    } else {
        echo "ENHANCED EMAIL DIAGNOSTICS REPORT\n";
        echo str_repeat('=', 60) . "\n";
    }
    
    checkServerInfo();
    $envOk = checkEnvironmentVariables();
    $extOk = checkPHPExtensions();
    $smtpOk = checkMultipleSMTPPorts(); // Enhanced port testing
    checkCommonIssues();
    provideSMTPRecommendations();
    
    // Summary
    $results = [];
    if ($envOk && $extOk && $smtpOk) {
        $results[] = "🎉 <strong>Configuration looks good!</strong> Working SMTP ports found.";
        $results[] = "Update your .env file with a working port from the test results above.";
        $results[] = "Then try running the test email script.";
        displayResults("✅ SUMMARY", $results, false);
    } else {
        $results[] = "⚠️ <strong>Issues detected!</strong> Please review the problems above.";
        if (!$envOk) $results[] = "• Fix environment variables";
        if (!$extOk) $results[] = "• Contact hosting provider about PHP extensions";
        if (!$smtpOk) $results[] = "• No working SMTP ports found - see recommendations above";
        displayResults("❌ SUMMARY", $results, true);
    }
    
    if ($isBrowser) {
        echo '<a href="test_email.php" class="back-btn">📧 Test Email Script</a>
              </div>
            </body>
            </html>';
    }
}

// Run diagnostics
runFullDiagnostics();
?>