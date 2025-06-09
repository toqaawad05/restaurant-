<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../connection/config.php';


$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
          strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        echo "Please fill all fields.";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit;
    }

    // استدعاء الإجراء المخزن
    $stmt = $connection->prepare("CALL LoginCustomer(?)");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    // الحصول على النتائج
    $result = $stmt->get_result();
    if ($result && $row = $result->fetch_assoc()) {
        $customer_id = $row['customer_id'];
        $first_name = $row['first_name'];
        $hashed_password = $row['Cpassword'];

        if (password_verify($password, $hashed_password)) {
            $_SESSION['customer_id'] = $customer_id;
            $_SESSION['customer_name'] = $first_name;
            $_SESSION['alert'] = "Signed in successfully ✅.";
            try {
                $stmt = $connection->prepare("SELECT * FROM view_customers WHERE customer_id = ?");
                $stmt->bind_param("i", $customer_id);
                
                if ($stmt->execute()) {
                    $result = $stmt->get_result();
                    if ($user = $result->fetch_assoc()) {
                        $first_name = $user['first_name'];
                        $last_name = $user['last_name'];
                        $email = $user['email'];
                        $phone = $user['phone'] ?? '';
                        $user_profile_picture = $user['profile_picture'] ?? 'assets/imgs/profile/default.jpg';
                        $_SESSION['profile_picture'] = $user_profile_picture;
                    }
                } else {
                    throw new Exception("Database error: " . $stmt->error);
                }
            } catch (Exception $e) {
                $alert = $e->getMessage();
            }
            echo 'success';
            exit;
        }
    }

    echo "Incorrect email or password.";
    exit;
} else {
    echo "Invalid request.";
    exit;
}
?>
