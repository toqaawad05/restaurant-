<?php
require_once '../connection/config.php';

// Enable error reporting for debugging (remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Redirect if not POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['alert'] = "Invalid request method";
    header("Location: ../../forgot-password.php");
    exit;
}

// Get form data
$token = $_POST['token'] ?? '';
$password = trim($_POST['Npassword'] ?? '');
$confirm_password = trim($_POST['confirm_password'] ?? '');

// Validate inputs
if (empty($token) || empty($password) || empty($confirm_password)) {
    $_SESSION['alert'] = "All fields are required";
    header("Location: ../../reset-password.php?token=" . urlencode($token));
    exit;
}

// For debugging only - remove in production
if ($password !== $confirm_password) {
    $_SESSION['alert'] = "Passwords do not match. Password 1 length: " . strlen($password) . ", Password 2 length: " . strlen($confirm_password);
    header("Location: ../../reset-password.php?token=" . urlencode($token));
    exit;
}

// Validate password strength
if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $password)) {
    $_SESSION['alert'] = "Password must be at least 8 characters long and include uppercase letters, lowercase letters, numbers, and special characters";
    header("Location: ../../reset-password.php?token=" . urlencode($token));
    exit;
}

// Get user by token
$token_hash = hash("sha256", $token);

$stmt = $connection->prepare("SELECT *, reset_token_expires_at AS expiry_time FROM Customer WHERE reset_token_hash = ?");
$stmt->bind_param("s", $token_hash);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Debug information
$now = date("Y-m-d H:i:s");
$valid_token = ($user !== null && $user['expiry_time'] > $now);

// For debugging only - remove in production
if ($user !== null) {
    echo "<!-- Debug: Token expires at: " . $user['expiry_time'] . " | Current time: $now -->";
}

// Hash new password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Update password and clear reset token
$stmt = $connection->prepare("UPDATE Customer SET Cpassword = ?, reset_token_hash = NULL, reset_token_expires_at = NULL WHERE customer_id = ?");
$stmt->bind_param("si", $password_hash, $user['customer_id']);

if (!$stmt->execute()) {
    $_SESSION['alert'] = "Error updating password. Please try again.";
    header("Location: ../../reset-password.php?token=" . urlencode($token));
    exit;
}

$_SESSION['alert'] = "Your password has been updated successfully. You can now login with your new password.";
header("Location: ../../index.php");
exit;