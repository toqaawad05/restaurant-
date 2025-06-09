<?php 
include "../connection/config.php";

// ✅ استعلام لحساب عدد المنتجات المختلفة (distinct products)
$count_stmt = $connection->prepare("SELECT COUNT(*) AS total_items FROM view_cart_items WHERE customer_id = ?");
$count_stmt->bind_param("i", $customer_id);
$count_stmt->execute();
$result = $count_stmt->get_result();
// جلب القيمة من العمود total_items (الذي هو نتيجة COUNT(*))
$row = $result->fetch_assoc();
$_SESSION['total_items'] = $row['total_items'] ?? 0;
?>