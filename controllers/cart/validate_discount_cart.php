<?php
// Start session and output buffering
ob_start();
session_start();

// Enable error reporting for debugging
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Set JSON content type header
header('Content-Type: application/json');

// Initialize response structure
$response = [
    'success' => false,
    'message' => '',
    'data' => null
];

try {
    // Include database configuration
    include "../connection/config.php";

    // Validate request method and session
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['customer_id'])) {
        throw new Exception('Invalid request method or session');
    }

    // Get and validate input parameters
    $customer_id = $_SESSION['customer_id'];
    $discount_code = trim($_POST['code'] ?? '');
    $cart_total = filter_input(INPUT_POST, 'cart_total', FILTER_VALIDATE_FLOAT);

    if (!$discount_code || $cart_total === false || $cart_total < 0) {
        throw new Exception('Invalid or missing parameters');
    }

    // Call stored procedure with p_apply_discount = FALSE
    // This means we're only checking/previewing the discount, not applying it
    $stmt = $connection->prepare("CALL ApplyDiscount(?, ?, ?, FALSE)");
    if (!$stmt) {
        throw new Exception("Failed to prepare statement: " . $connection->error);
    }

    // Bind parameters
    $stmt->bind_param("isd", 
        $customer_id,
        $discount_code,
        $cart_total
    );

    // Execute the stored procedure
    if (!$stmt->execute()) {
        throw new Exception("Execution failed: " . $stmt->error);
    }

    // Get result
    $result = $stmt->get_result();
    
    // Process result
    if ($result && $row = $result->fetch_assoc()) {
        // Success case
        
        if ($row['message'] === 'Discount applied successfully') {
            $response['success'] = true;
            // In your PHP script, update this part:
            $response['data'] = [
                'discount_id' => $row['discount_id'],
                'discount_amount' => $row['discount_amount'],
                'discount_type' => $row['discount_type'],
                'discount_percentage' => $row['discount_percentage'] ?? null,
                'discount_value' => $row['discount_value'] ?? null,
                'minimum_order_value' => $row['minimum_order'],
                'maximum_discount' => $row['maximum_discount']  // Make sure this matches
            ];
        } else {
            // Validation error from procedure
            $response['message'] = $row['message'];
        }
    } else {
        // No result returned
        $response['message'] = 'No discount information returned';
    }

    // Free results and close statement
    while ($connection->more_results()) {
        $connection->next_result();
        if ($temp_result = $connection->use_result()) {
            $temp_result->free();
        }
    }
    $stmt->close();

} catch (Exception $e) {
    // Log error and set response
    error_log("ApplyDiscount Error: " . $e->getMessage());
    $response['message'] = 'An error occurred while applying the discount';
}

// Clean buffer and send JSON response
if (ob_get_length()) ob_end_clean();
echo json_encode($response);
exit();
?>