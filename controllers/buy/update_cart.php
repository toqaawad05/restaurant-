<?php
session_start();
include "./controllers/connection/config.php";

if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['error' => 'User not logged in']);
    $_SESSION['alert'] = "❌ You must be logged in to add items to cart.";
    exit();
}

$customer_id = $_SESSION['customer_id'];
$action = $_POST['action'];
$item_id = $_POST['item_id'];
$quantity = $_POST['quantity'] ?? 1;

switch ($action) {
    case 'increment':
        $stmt = $connection->prepare("UPDATE CartItem SET quantity = quantity + 1 WHERE cart_item_id = ? AND cart_id = (SELECT cart_id FROM Cart WHERE customer_id = ?)");
        $stmt->bind_param("ii", $item_id, $customer_id);
        break;
    case 'decrement':
        $stmt = $connection->prepare("UPDATE CartItem SET quantity = GREATEST(quantity - 1, 1) WHERE cart_item_id = ? AND cart_id = (SELECT cart_id FROM Cart WHERE customer_id = ?)");
        $stmt->bind_param("ii", $item_id, $customer_id);
        break;
    case 'delete':
        $stmt = $connection->prepare("DELETE FROM CartItem WHERE cart_item_id = ? AND cart_id = (SELECT cart_id FROM Cart WHERE customer_id = ?)");
        $stmt->bind_param("ii", $item_id, $customer_id);
        break;
    case 'update':
        $stmt = $connection->prepare("UPDATE CartItem SET quantity = ? WHERE cart_item_id = ? AND cart_id = (SELECT cart_id FROM Cart WHERE customer_id = ?)");
        $stmt->bind_param("iii", $quantity, $item_id, $customer_id);
        break;
    default:
        echo json_encode(['error' => 'Invalid action']);
        exit();
}

if ($stmt->execute()) {
    // استرداد البيانات المحدثة
    $query = "SELECT ci.cart_item_id, p.image_url, p.Pname AS product_name, ci.quantity, p.price 
              FROM CartItem ci 
              JOIN Product p ON ci.product_id = p.product_id 
              WHERE ci.cart_id = (SELECT cart_id FROM Cart WHERE customer_id = ?)";
    $stmt2 = $connection->prepare($query);
    $stmt2->bind_param("i", $customer_id);
    $stmt2->execute();
    $result = $stmt2->get_result();
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    $totalItems = count($items);
    $totalPrice = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
    echo json_encode(['success' => true, 'items' => $items, 'totalItems' => $totalItems, 'totalPrice' => $totalPrice]);
} else {
    echo json_encode(['error' => 'Failed to update cart']);
}
?>