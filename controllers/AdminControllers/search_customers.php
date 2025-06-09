<?php
include "../../controllers/connection/config.php";
session_start();

// Check if admin is logged in
if (!isset($_SESSION['Admin_email']) || $_SESSION['Admin_role_id'] != 1) {
    header('HTTP/1.1 403 Forbidden');
    echo json_encode(['error' => 'Unauthorized access']);
    exit();
}

// Get search term
$searchTerm = isset($_GET['term']) ? $_GET['term'] : '';

if (empty($searchTerm) || strlen($searchTerm) < 2) {
    echo json_encode([]);
    exit();
}

// Prepare search query
$searchTerm = '%' . mysqli_real_escape_string($connection, $searchTerm) . '%';
$query = "SELECT customer_id, customer_name, email, phone 
            FROM view_customers 
            WHERE customer_name LIKE ? OR email LIKE ? OR phone LIKE ?
            LIMIT 10";

$stmt = $connection->prepare($query);
$stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

$customers = [];
while ($row = $result->fetch_assoc()) {
    $customers[] = $row;
}

// Return results as JSON
header('Content-Type: application/json');
echo json_encode($customers);
?>