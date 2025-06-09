<?php
session_start();
include "../../controllers/connection/config.php";

// Check if admin is logged in
if (!isset($_SESSION['Admin_email']) || $_SESSION['Admin_role_id'] != 1) {
    header('Location: ../../controllers/AdminAuth/signAdminUI.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = intval($_POST['category_id']);
    $Caname = mysqli_real_escape_string($connection, $_POST['Caname']);
    $Cicon = mysqli_real_escape_string($connection, $_POST['Cicon'] ?? ''); // Get icon if provided

    // If icon is provided, update both name and icon
    if (!empty($Cicon)) {
        $updateQuery = "UPDATE Category SET Caname = '$Caname', Cicon = '$Cicon' WHERE category_id = $category_id";
    } else {
        // Otherwise just update the name
        $updateQuery = "UPDATE Category SET Caname = '$Caname' WHERE category_id = $category_id";
    }
    
    if (mysqli_query($connection, $updateQuery)) {
        $_SESSION['alert'] = "✅ Category updated successfully.";
        header("Location: ../../admin.php#categories");
        exit;
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}
