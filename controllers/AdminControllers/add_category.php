<?php

include "../../controllers/connection/config.php";
session_start();

// Check if admin is logged in
if (!isset($_SESSION['Admin_email']) || $_SESSION['Admin_role_id'] != 1) {
    header('Location: ../../controllers/AdminAuth/signAdminUI.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $Caname = mysqli_real_escape_string($connection, $_POST['Caname']);
    $Cicon = mysqli_real_escape_string($connection, $_POST['Cicon'] ?? 'fas fa-utensils'); // Default icon if not provided

    $insertQuery = "INSERT INTO Category (Caname, Cicon) VALUES ('$Caname', '$Cicon')";
    if (mysqli_query($connection, $insertQuery)) {
        $_SESSION['alert'] = "✅ Category added successfully.";
        header("Location: ../../admin.php#categories");
        exit;
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}
