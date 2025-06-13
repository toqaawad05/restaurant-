<?php
session_start();
include "./controllers/connection/config.php";

if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['error' => 'User not logged in']);
    $_SESSION['alert'] = "❌ You must be logged in to add items to cart";
    exit();
}

$customer_id = $_SESSION['customer_id'];
$action = $_POST['action'];
$item_id = $_POST['item_id'];
$quantity = $_POST['quantity'] ?? 1;

switch ($action) {
    case 'increment':
        $stmt = $connection->prepare("CALL sp_increment_cart_item(?, ?)");
        $stmt->bind_param("ii", $product_id, $customer_id);
        break;
        
    case 'decrement':
        $stmt = $connection->prepare("CALL sp_decrement_cart_item(?, ?)");
        $stmt->bind_param("ii", $product_id, $customer_id);
        break;
        
    case 'delete':
        $stmt = $connection->prepare("CALL sp_delete_cart_item(?, ?)");
        $stmt->bind_param("ii", $product_id, $customer_id);
        break;
        
    case 'update':
        $stmt = $connection->prepare("CALL sp_update_cart_item(?, ?, ?)");
        $stmt->bind_param("iii", $quantity, $product_id, $customer_id);
        break;
        
    default:
        echo json_encode(['error' => 'Invalid action']);
        exit();
}

if ($stmt->execute()) {
    // استرداد البيانات المحدثة باستخدام الـ view
    $query = "SELECT * FROM view_cart_items WHERE customer_id = ?";
    $stmt2 = $connection->prepare($query);
    $stmt2->bind_param("i", $customer_id);
    $stmt2->execute();
    $result = $stmt2->get_result();
    
    $items = [];
    $totalPrice = 0;
    
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
        $totalPrice += $row['total_price']; // استخدام القيمة المحسوبة من الـ view
    }
    
    $totalItems = count($items);
    
    echo json_encode([
        'success' => true, 
        'items' => $items, 
        'totalItems' => $totalItems, 
        'totalPrice' => $totalPrice
    ]);
} else {
    echo json_encode(['error' => 'Failed to update cart']);
}
?>