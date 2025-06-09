<?php

$customer_id = $_SESSION['customer_id'] ?? 0;

$stmt = $connection->prepare("SELECT * FROM view_cart_items WHERE customer_id = ?");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();
$items = $result->fetch_all(MYSQLI_ASSOC);

// Add default image URL
foreach ($items as &$item) {
    $item['image_url'] = !empty($item['image']) ? $item['image'] : 'assets/imgs/products/default.jpg';
}

$subTotal = array_reduce($items, function ($carry, $item) {
    return $carry + ($item['price'] * $item['quantity']);
}, 0);

echo json_encode([
    'items' => $items,
    'subtotal' => (float)$subTotal
]);
?>