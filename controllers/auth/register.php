<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

require_once '../connection/config.php';
require_once '../email/email_service.php';

header('Content-Type: application/json');

$response = [
    'status' => 'error',
    'message' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $phone = trim($_POST['phone'] ?? '') ?: '010';

    // Basic validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $response['message'] = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = "Invalid email format.";
    } elseif ($password !== $confirm_password) {
        $response['message'] = "Passwords do not match.";
    } else {
        // Password complexity validation
        $rules = [
            'length' => strlen($password) >= 8,
            'lowercase' => preg_match('/[a-z]/', $password),
            'uppercase' => preg_match('/[A-Z]/', $password),
            'number' => preg_match('/\d/', $password),
            'special' => preg_match('/[^A-Za-z0-9]/', $password)
        ];

        $failed_rules = [];

        if (!$rules['length']) {
            $failed_rules[] = 'Be at least 8 characters long';
        }
        if (!$rules['lowercase']) {
            $failed_rules[] = 'Contain at least one lowercase letter';
        }
        if (!$rules['uppercase']) {
            $failed_rules[] = 'Contain at least one uppercase letter';
        }
        if (!$rules['number']) {
            $failed_rules[] = 'Include at least one number';
        }
        if (!$rules['special']) {
            $failed_rules[] = 'Include at least one special character';
        }

        if (!empty($failed_rules)) {
            $response['message'] = "Password must meet all requirements:\n" . implode("\n• ", $failed_rules);
        } else {
            // Check if email already exists
            $stmt = $connection->prepare("SELECT customer_id FROM view_customers WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $response['message'] = "Email is already taken.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT); // Use default for better security

                // Call stored procedure
                $stmt = $connection->prepare("CALL RegisterCustomer(?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $first_name, $last_name, $email, $phone, $hashed_password);

                if ($stmt->execute()) {
                    $result = $stmt->get_result();
                    $row = $result->fetch_assoc();
                    $customer_id = $row['customer_id'];

                    // Set session
                    $_SESSION['customer_id'] = $customer_id;
                    $_SESSION['customer_name'] = $first_name;
                    $_SESSION['alert'] = "Registered successfully ✅";

                    $emailService = new EmailService();
                    $welcome_result = $emailService->sendWelcomeEmail($email, $first_name);

                    $response['status'] = 'success';
                    $response['message'] = "Registered successfully ✅";
                } else {
                    $response['message'] = "Database error (procedure): " . $stmt->error;
                }
            }
        }
    }

    $stmt->close();
    $connection->close();
} else {
    $response['message'] = "Invalid request method.";
}

echo json_encode($response);
?>