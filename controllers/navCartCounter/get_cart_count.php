<?php
include '../connection/config.php';

if (isset($_SESSION['customer_id'])) {
    $customer_id = $_SESSION['customer_id'];
    $query = "SELECT COUNT(DISTINCT product_name) 
    AS total_items FROM view_cart_items 
    WHERE customer_id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc(); // جلب النتائج الفعلية
    echo json_encode(['count' => $data['total_items'] ?? 0]); // استخدام total_items بدلاً من num_rows
} else {
    echo json_encode(['count' => 0]);
}
?>
