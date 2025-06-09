<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include "../connection/config.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Invalid request method";
    exit;
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    echo "Missing email or password";
    exit;
}

$email = filter_var($email, FILTER_SANITIZE_EMAIL);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email format";
    exit;
}

// استدعاء البروسيجر
$query = "CALL sign_in_employee(?, @p_user_type, @p_user_id, @p_first_name, @p_last_name, @p_role_id, @p_role_name, @p_message, @p_stored_password)";
$stmt = $connection->prepare($query);

if (!$stmt) {
    echo "Error preparing stored procedure: " . $connection->error;
    exit;
}

$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->close();

// استرداد البيانات من البروسيجر
$result = $connection->query("SELECT @p_user_type AS user_type, @p_user_id AS user_id, 
                              @p_first_name AS first_name, @p_last_name AS last_name, 
                              @p_role_id AS role_id, @p_role_name AS role_name, 
                              @p_message AS message, @p_stored_password AS Epassword");

if ($result && $result->num_rows === 1) {
    $row = $result->fetch_assoc();

    if ($row['message'] === 'Sign-in successful as Employee.') {
        // التحقق من كلمة المرور باستخدام bcrypt
        if (isset($row['Epassword']) && password_verify($password, $row['Epassword'])) {
            session_regenerate_id(true);
            $_SESSION['Admin_id'] = $row['user_id'];
            $_SESSION['Admin_name'] = $row['first_name'] . ' ' . $row['last_name'];
            $_SESSION['Admin_email'] = $email;
            $_SESSION['Admin_role_id'] = $row['role_id'];
            $_SESSION['Admin_role_name'] = $row['role_name'];
            echo "success";
        } else {
            echo "Password or email is incorrect";
            // للتأكد من أن كلمة المرور تُحفظ بشكل صحيح، يمكنك إضافة هذا للتتبع:
            error_log("Password verification failed for email: " . $email);
            error_log("Stored hash: " . $row['Epassword']);
        }
    } else {
        echo $row['message'];
    }
} else {
    echo "Invalid credentials";
}

$connection->close();
?>