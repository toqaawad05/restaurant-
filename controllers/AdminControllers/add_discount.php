<?php
include "../connection/config.php";

if (!isset($_SESSION['Admin_email']) || $_SESSION['Admin_role_id'] != 1) {
    header('Location: controllers/AdminAuth/signAdminUI.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Get form data
        $discount_code = trim($_POST['discount_code']);
        $discount_type = $_POST['discount_type'];
        $discount_value = !empty($_POST['discount_value']) ? (float)$_POST['discount_value'] : null;
        $discount_percentage = !empty($_POST['discount_percentage']) ? (float)$_POST['discount_percentage'] : null;
        $start_date = $_POST['Dstart_date'];
        $end_date = $_POST['Dend_date'];
        $minimum_order_amount = !empty($_POST['minimum_order_amount']) ? (float)$_POST['minimum_order_amount'] : 0.00;
        $maximum_discount = !empty($_POST['maximum_discount']) ? (float)$_POST['maximum_discount'] : null;
        $description = trim($_POST['Ddescription']);
        $usage_limit = !empty($_POST['usage_limit']) ? (int)$_POST['usage_limit'] : 1;
        $usage_per_user = !empty($_POST['usage_per_user']) ? (int)$_POST['usage_per_user'] : 1;
        $status = $_POST['Dstatus'];
        $role_id = !empty($_POST['role_id']) ? (int)$_POST['role_id'] : null;

        // Validate required fields
        if (empty($discount_code)) {
            throw new Exception("Discount code is required");
        }

        if (empty($discount_type)) {
            throw new Exception("Discount type is required");
        }

        if (empty($start_date) || empty($end_date)) {
            throw new Exception("Start date and end date are required");
        }

        if (empty($status)) {
            throw new Exception("Status is required");
        }

        // Validate discount type specific fields
        if ($discount_type == 'percentage' && (empty($discount_percentage) || $discount_percentage <= 0)) {
            throw new Exception("Valid percentage value is required for percentage discounts");
        }

        if ($discount_type == 'fixed' && (empty($discount_value) || $discount_value <= 0)) {
            throw new Exception("Valid discount amount is required for fixed discounts");
        }

        // Prepare the stored procedure call
        $stmt = mysqli_prepare($connection, "CALL AddDiscount(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        if (!$stmt) {
            throw new Exception("Database error: " . mysqli_error($connection));
        }

        // Bind parameters - Corrected type string to match stored procedure exactly (13 parameters)
        // Based on AddDiscount procedure parameters:
        // VARCHAR(50), ENUM, DECIMAL(10,2), DECIMAL(5,2), DATETIME, DATETIME, DECIMAL(10,2), DECIMAL(10,2), TEXT, INT, INT, ENUM, INT
        mysqli_stmt_bind_param($stmt, "ssddssddsiisi", 
            $discount_code,        // s - VARCHAR(50)
            $discount_type,        // s - ENUM('percentage', 'fixed')
            $discount_value,       // d - DECIMAL(10,2) - can be null
            $discount_percentage,  // d - DECIMAL(5,2) - can be null
            $start_date,          // s - DATETIME
            $end_date,            // s - DATETIME
            $minimum_order_amount, // d - DECIMAL(10,2)
            $maximum_discount,     // d - DECIMAL(10,2) - can be null
            $description,          // s - TEXT
            $usage_limit,          // i - INT
            $usage_per_user,       // i - INT
            $status,              // s - ENUM('active', 'inactive')
            $role_id              // i - INT - can be null
        );

        // Execute the stored procedure
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Error adding discount: " . mysqli_stmt_error($stmt));
        }

        // Get the result
        $result = mysqli_stmt_get_result($stmt);
        if ($result) {
            $row = mysqli_fetch_assoc($result);
            if ($row) {
                $_SESSION['alert'] = $row['message'] ?? "Discount added successfully!";
            } else {
                $_SESSION['alert'] = "Discount added successfully!";
            }
        } else {
            $_SESSION['alert'] = "Discount added successfully!";
        }

        mysqli_stmt_close($stmt);

    } catch (Exception $e) {
        $_SESSION['error_message'] = $e->getMessage();
        error_log("Add Discount Error: " . $e->getMessage());
    } catch (mysqli_sql_exception $e) {
        // Handle MySQL specific errors
        if ($e->getCode() == 1062) { // Duplicate entry
            $_SESSION['error_message'] = "Discount code already exists. Please choose a different code.";
        } else {
            $_SESSION['error_message'] = "Database error: " . $e->getMessage();
        }
        error_log("MySQL Error in Add Discount: " . $e->getMessage());
    }

    // Redirect back to admin page
    header("Location: ../../admin.php#discounts");
    exit();
} else {
    // If not POST request, redirect to admin page
    header("Location: ../../admin.php#discounts");
    exit();
}
?>