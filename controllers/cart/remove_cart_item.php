<?php
include '../connection/config.php';

// التأكد من أن المستخدم مسجل دخوله
if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['error' => 'User not logged in']);
    exit();
}

// استلام ID المنتج من POST
$cart_item_id = $_POST['cart_item_id'];

// تنفيذ الاستعلام لحذف العنصر من السلة
$stmt = $connection->prepare("CALL RemoveCartItem(?, ?)");
$stmt->bind_param("ii", $_SESSION['customer_id'], $cart_item_id);
$stmt->execute();

// التحقق من نجاح الاستعلام
if ($stmt->affected_rows > 0) {
    echo json_encode(['success' => 'Item removed from cart successfully']);
} else {
    echo json_encode(['error' => 'Failed to remove item']);
}

include './update_cart_counter.php';

$stmt->close();
?>
