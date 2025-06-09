<?php
include_once "../connection/config.php";

// Set header to return JSON response
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['customer_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'You must be logged in to access customer information'
    ]);
    exit();
}

// Get customer ID from query string or session
$customer_id = isset($_GET['customer_id']) ? (int)$_GET['customer_id'] : $_SESSION['customer_id'];

// Verify the customer ID matches the session
if ($customer_id != $_SESSION['customer_id']) {
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized access'
    ]);
    exit();
}

// Query to get customer information
$query = "SELECT * FROM view_customers WHERE customer_id = ?";

$stmt = $connection->prepare($query);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $customer = $result->fetch_assoc();
    echo json_encode($customer);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Customer not found'
    ]);
}

$stmt->close();
$connection->close();
?>