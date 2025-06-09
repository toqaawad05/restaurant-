<?php
session_start();
include "../../controllers/connection/config.php";

// Check if admin is logged in
if (!isset($_SESSION['Admin_email']) || $_SESSION['Admin_role_id'] != 1) {
    header('Location: ../../controllers/AdminAuth/signAdminUI.php');
    exit();
}

// Check if the form was submitted using POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $order_id = mysqli_real_escape_string($connection, $_POST['order_id']);
    $Ostatus = mysqli_real_escape_string($connection, $_POST['Ostatus']);

    // Update the order status
    $updateQuery = "UPDATE view_orders  SET Ostatus = '$Ostatus' WHERE order_id = '$order_id'";

    if (mysqli_query($connection, $updateQuery)) {
        // Set a success message in the session
        $_SESSION['alert'] = "✅ Order #$order_id updated successfully.";

        // Redirect back to the admin page
        header("Location: ../../admin.php#orders");
        exit;
    } else {
        // In case of error, show the error message
        echo "Error: " . mysqli_error($connection);
    }
}
?>
