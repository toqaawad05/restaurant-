<?php
session_start();
include "../../controllers/connection/config.php";

// Check if admin is logged in
if (!isset($_SESSION['Admin_email']) || $_SESSION['Admin_role_id'] != 1) {
    header('Location: ../../controllers/AdminAuth/signAdminUI.php');
    exit();
}

// تأكد من أن البيانات أُرسلت
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['booking_status'])) {
    
    $booking_id = intval($_POST['booking_id']);
    $booking_status = mysqli_real_escape_string($connection, $_POST['booking_status']);

    // تحقق من أن القيمة من ضمن القيم المسموح بها
    $allowed_statuses = ['Reserved', 'Cancelled', 'Completed'];
    if (!in_array($booking_status, $allowed_statuses)) {
        $_SESSION['alert'] = "❌ Invalid status selected.";
        header("Location: ../../admin.php");
        exit();
    }

    // تحديث حالة الحجز
    $stmt = $connection->prepare("UPDATE TableBooking SET booking_status = ? WHERE booking_id = ?");
    $stmt->bind_param("si", $booking_status, $booking_id);
    
    if ($stmt->execute()) {
        $_SESSION['alert'] = "✅ Booking #$booking_id updated successfully.";
    } else {
        $_SESSION['alert'] = "❌ Failed to update booking. Please try again.";
    }

    
    header("Location: ../../admin.php#tableBookings");
    exit();
} else {
    $_SESSION['alert'] = "❌ Invalid request.";
    header("Location: ../../admin.php");
    exit();
}
