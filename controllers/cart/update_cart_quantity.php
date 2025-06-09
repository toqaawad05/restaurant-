<?php
include '../connection/config.php';

// التأكد من أن المستخدم مسجل دخوله
session_start();
if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['error' => 'User not logged in']);
    $_SESSION['alert'] = "❌ You must be logged in to add items to cart.";
    exit();
}

// استلام البيانات من POST
$cart_item_id = $_POST['cart_item_id'];
$new_quantity = $_POST['quantity'];

// التأكد من أن الكمية صحيحة
if ($new_quantity < 1) {
    echo json_encode(['error' => 'Invalid quantity']);
    exit();
}

// تنفيذ الاستعلام
$stmt = $connection->prepare("CALL UpdateCartItemQuantity(?, ?, ?)");
$stmt->bind_param("iii", $_SESSION['customer_id'], $cart_item_id, $new_quantity);
$stmt->execute();

// تحقق من نجاح الاستعلام
if ($stmt->affected_rows > 0) {
    // $_SESSION['alert'] = "✅ Product quantity updated!";
    echo json_encode(['success' => 'Product quantity updated!']);
} else {
    echo json_encode(['error' => 'Failed to update quantity']);
}

$stmt->close();
?>
