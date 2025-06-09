<?php
session_start();
include '../connection/config.php';

// Check if user is logged in
if (!isset($_SESSION['customer_id'])) {
    $response = [
        'success' => false,
        'message' => 'You must be logged in to view reservations'
    ];
    echo json_encode($response);
    exit;
}

$customer_id = $_SESSION['customer_id'];

try {
    // Call the stored procedure to get user reservations
    $stmt = $connection->prepare("CALL GetUserReservations(?)");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $reservations = [];
    while ($row = $result->fetch_assoc()) {
        $reservations[] = $row;
    }
    
    $response = [
        'success' => true,
        'reservations' => $reservations
    ];
    
    echo json_encode($response);
} catch (Exception $e) {
    $response = [
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ];
    echo json_encode($response);
}
?>