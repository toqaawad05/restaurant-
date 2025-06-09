<?php
session_start();
include '../connection/config.php';

// Check if user is logged in
if (!isset($_SESSION['customer_id'])) {
    $_SESSION['alert'] = "You must be logged in to change your password";
    header("Location: ../../index.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current-password'] ?? '';
    $new_password = $_POST['new-password'] ?? '';
    $confirm_password = $_POST['confirm-password'] ?? '';
    
    // Validate input
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $alert = "All password fields are required";
    } elseif ($new_password !== $confirm_password) {
        $alert = "New passwords do not match";
    } elseif (strlen($new_password) < 8) {
        $alert = "New password must be at least 8 characters";
    } else {
        try {
            // الحصول على كلمة المرور باستخدام الإجراء المخزن
            $stmt = $connection->prepare("CALL GetCustomerPassword(?)");
            $stmt->bind_param("i", $customer_id);
            $stmt->execute();
            $stmt->bind_result($hashed_password);
            $stmt->fetch();
            $stmt->close();
            
            // Verify current password
            if (!password_verify($current_password, $hashed_password)) {
                $alert = "Current password is incorrect";
            } else {
                // Hash new password using bcrypt
                $options = [
                    'cost' => 12, // يمكنك تعديل هذا الرقم حسب احتياجاتك
                ];
                $new_hashed_password = password_hash($new_password, PASSWORD_BCRYPT, $options);
                
                // Update password using stored procedure
                $stmt = $connection->prepare("CALL ChangePassword(?, ?)");
                $stmt->bind_param("is", $customer_id, $new_hashed_password);
                
                if ($stmt->execute()) {
                    $alert = "Password changed successfully";
                } else {
                    throw new Exception("Failed to change password: " . $stmt->error);
                }
            }
        } catch (Exception $e) {
            $alert = $e->getMessage();
        }
    }
    
    // Set alert and redirect back to profile
    $_SESSION['alert'] = $alert;
    header("Location: ../../profile.php");
    exit;
}
?>
