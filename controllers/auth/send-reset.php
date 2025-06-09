<?php
require_once '../connection/config.php';
require_once '../email/email_service.php'; // Include our email service

// Enable error reporting for debugging (remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Redirect if not POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['message'] = "Invalid request method";
    header("Location: ../../forgot-password.php");
    exit;
}

// Get email from form
//$email = trim($_POST['email'] ?? '');

$mail = trim($_POST['email'] ?? '');
$email = filter_var($mail, FILTER_VALIDATE_EMAIL);

if (empty($email)) {
    $_SESSION['message'] = "Please enter your email address";
    header("Location: ../../forgot-password.php");
    exit;
}

// Check if email exists in the database
$stmt = $connection->prepare("SELECT customer_id, first_name FROM Customer WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Don't reveal that the email doesn't exist (security best practice)
    $_SESSION['message'] = "Email not registered";
    header("Location: ../../forgot-password.php");
    exit;
}

$user = $result->fetch_assoc();
$customer_id = $user['customer_id'];
$first_name = $user['first_name'];

// Generate a secure random token
$token = bin2hex(random_bytes(16)); // 32 characters
$token_hash = hash('sha256', $token); // 64 characters

// Set expiry time (30 minutes from now)
$expiry = date("Y-m-d H:i:s", time() + 60 * 30);

// Update the customer record with the token
$stmt = $connection->prepare("UPDATE Customer SET reset_token_hash = ?, reset_token_expires_at = ? WHERE email = ?");
$stmt->bind_param("sss", $token_hash, $expiry, $email);
$stmt->execute();

if ($stmt->affected_rows === 0) {
    $_SESSION['message'] = "Error generating reset link. Please try again.";
    header("Location: ../../forgot-password.php");
    exit;
}

// Send password reset email using our service
$email_result = sendPasswordResetEmail($email, $first_name, $token);

if ($email_result['success']) {
    $_SESSION['message'] = "Password reset link has been sent to your email";
} else {
    $_SESSION['message'] = $email_result['message'];
}

header("Location: ../../forgot-password.php");
exit;
?>