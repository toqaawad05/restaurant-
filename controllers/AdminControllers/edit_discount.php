<?php
include "../connection/config.php";

if (!isset($_SESSION['Admin_email']) || $_SESSION['Admin_role_id'] != 1) {
    header('Location: controllers/AdminAuth/signAdminUI.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Get form data
        $discount_id = (int)$_POST['discount_id'];
        $discount_code = trim($_POST['discount_code']);
        $discount_type = $_POST['discount_type'];
        $discount_value = !empty($_POST['discount_value']) ? (float)$_POST['discount_value'] : null;
        $discount_percentage = !empty($_POST['discount_percentage']) ? (float)$_POST['discount_percentage'] : null;
        $start_date = $_POST['Dstart_date'];
        $end_date = $_POST['Dend_date'];
        $minimum_order_amount = !empty($_POST['minimum_order_amount']) ? (float)$_POST['minimum_order_amount'] : null;
        $maximum_discount = !empty($_POST['maximum_discount']) ? (float)$_POST['maximum_discount'] : null;
        $description = trim($_POST['Ddescription']);
        $usage_limit = !empty($_POST['usage_limit']) ? (int)$_POST['usage_limit'] : 1;
        $usage_per_user = !empty($_POST['usage_per_user']) ? (int)$_POST['usage_per_user'] : 1;
        $status = trim($_POST['Dstatus']);
        $role_id = !empty($_POST['role_id']) ? (int)$_POST['role_id'] : 0;

        // Validate required fields
        if (empty($discount_id)) {
            throw new Exception("Discount ID is required");
        }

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

        // Validate status value
        if (!in_array(strtolower($status), ['active', 'inactive'])) {
            throw new Exception("Invalid status value. Must be 'active' or 'inactive'");
        }

        // Force lowercase for consistency - this is important!
        $status = strtolower($status);

        // Validate discount type specific fields
        if ($discount_type == 'percentage' && (empty($discount_percentage) || $discount_percentage <= 0)) {
            throw new Exception("Valid percentage value is required for percentage discounts");
        }

        if ($discount_type == 'fixed' && (empty($discount_value) || $discount_value <= 0)) {
            throw new Exception("Valid discount amount is required for fixed discounts");
        }

        // Check if discount exists before updating
        $check_stmt = mysqli_prepare($connection, "SELECT discount_id FROM Discount WHERE discount_id = ?");
        mysqli_stmt_bind_param($check_stmt, "i", $discount_id);
        mysqli_stmt_execute($check_stmt);
        $check_result = mysqli_stmt_get_result($check_stmt);
        
        if (mysqli_num_rows($check_result) == 0) {
            throw new Exception("Discount not found");
        }
        mysqli_stmt_close($check_stmt);

        // Prepare the stored procedure call
        $stmt = mysqli_prepare($connection, "CALL EditDiscount(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        if (!$stmt) {
            throw new Exception("Database error: " . mysqli_error($connection));
        }

        // Convert status to match stored procedure expectation
        // The stored procedure expects ENUM('active', 'inactive') as string
        $status_clean = strtolower(trim($status));
        
        // FIXED: Corrected parameter binding - 14 parameters need 14 type specifiers
        mysqli_stmt_bind_param($stmt, "issddssddsiisi", 
            $discount_id,           // i - integer
            $discount_code,         // s - string
            $discount_type,         // s - string (ENUM)
            $discount_value,        // d - double/decimal (can be null)
            $discount_percentage,   // d - double/decimal (can be null)
            $start_date,            // s - string (datetime)
            $end_date,              // s - string (datetime)
            $minimum_order_amount,  // d - double/decimal (can be null)
            $maximum_discount,      // d - double/decimal (can be null)
            $description,           // s - string (TEXT)
            $usage_limit,           // i - integer
            $usage_per_user,        // i - integer
            $status_clean,          // s - string (ENUM) - clean version
            $role_id                // i - integer
        );

        // Execute the stored procedure
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Error updating discount: " . mysqli_stmt_error($stmt));
        }

        // Get the result
        $result = mysqli_stmt_get_result($stmt);
        $success_message = "Discount updated successfully!";
        $affected_rows = 0;
        
        if ($result) {
            $row = mysqli_fetch_assoc($result);
            if ($row) {
                $success_message = $row['message'] ?? $success_message;
                $affected_rows = $row['affected_rows'] ?? 0;
            }
        }

        mysqli_stmt_close($stmt);

        // Verification step: Check if the update actually happened
        $verify_stmt = mysqli_prepare($connection, "SELECT discount_code, discount_percentage, Dstatus, Ddescription FROM Discount WHERE discount_id = ?");
        mysqli_stmt_bind_param($verify_stmt, "i", $discount_id);
        mysqli_stmt_execute($verify_stmt);
        $verify_result = mysqli_stmt_get_result($verify_stmt);
        
        if ($verify_row = mysqli_fetch_assoc($verify_result)) {
            
            // Check if our intended changes are actually there
            $changes_applied = true;
            $change_details = [];
            
            if ($verify_row['discount_code'] !== $discount_code) {
                $changes_applied = false;
                $change_details[] = "discount_code: expected '$discount_code', got '{$verify_row['discount_code']}'";
            }
            
            if (trim($verify_row['Dstatus']) !== $status_clean) {
                $changes_applied = false;
                $change_details[] = "status: expected '$status_clean', got '" . trim($verify_row['Dstatus']) . "'";
            }
            
            if ($discount_percentage && abs($verify_row['discount_percentage'] - $discount_percentage) > 0.01) {
                $changes_applied = false;
                $change_details[] = "percentage: expected $discount_percentage, got {$verify_row['discount_percentage']}";
            }
            
            if (!$changes_applied) {
                throw new Exception("Update failed - changes were not applied to database: " . implode(", ", $change_details));
            } else {
                $success_message = "Discount updated successfully!";
            }
        }
        mysqli_stmt_close($verify_stmt);

        $_SESSION['alert'] = $success_message;

    } catch (Exception $e) {
        $_SESSION['error_message'] = $e->getMessage();
    } catch (mysqli_sql_exception $e) {
        // Handle MySQL specific errors
        if ($e->getCode() == 1062) { // Duplicate entry
            $_SESSION['error_message'] = "Discount code already exists. Please choose a different code.";
        } else {
            $_SESSION['error_message'] = "Database error: " . $e->getMessage();
        }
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