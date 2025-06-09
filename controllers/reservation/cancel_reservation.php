<?php
session_start();
include "../connection/config.php";

// Check if user is logged in
if (!isset($_SESSION['customer_id'])) {
    $_SESSION['alert'] = "You must be logged in to cancel a reservation";
    header("Location: ../../index.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get booking ID from POST data
    $booking_id = isset($_POST['booking_id']) ? intval($_POST['booking_id']) : 0;
    
    if ($booking_id <= 0) {
        $_SESSION['alert'] = "Invalid reservation ID";
        header("Location: ../../profile.php#reservations");
        exit;
    }
    
    try {
        // Check if reservation exists and belongs to the customer
        $stmt = $connection->prepare("SELECT booking_status FROM TableBooking 
                                     WHERE booking_id = ? AND customer_id = ?");
        $stmt->bind_param("ii", $booking_id, $customer_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $_SESSION['alert'] = "Reservation not found";
            header("Location: ../../profile.php#reservations");
            exit;
        }
        
        $reservation = $result->fetch_assoc();
        
        if ($reservation['booking_status'] === 'Completed') {
            $_SESSION['alert'] = "Cannot cancel a completed reservation";
            header("Location: ../../profile.php#reservations");
            exit;
        }
        
        if ($reservation['booking_status'] === 'Cancelled') {
            $_SESSION['alert'] = "Reservation is already cancelled";
            header("Location: ../../profile.php#reservations");
            exit;
        }
        
        // Update reservation status to Cancelled
        $stmt = $connection->prepare("UPDATE TableBooking SET booking_status = 'Cancelled' 
                                     WHERE booking_id = ? AND customer_id = ?");
        $stmt->bind_param("ii", $booking_id, $customer_id);
        $stmt->execute();
        
        if ($stmt->affected_rows > 0) {
            $_SESSION['alert'] = "Reservation cancelled successfully";
        } else {
            $_SESSION['alert'] = "Failed to cancel reservation";
        }
        
        header("Location: ../../profile.php#reservations");
        exit;
    } catch (Exception $e) {
        $_SESSION['alert'] = "Error: " . $e->getMessage();
        header("Location: ../../profile.php#reservations");
        exit;
    }
}
?>