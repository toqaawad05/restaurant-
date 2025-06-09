<?php
session_start();
header('Content-Type: application/json; charset=UTF-8');

// utility to send JSON and exit
function send_json($data, int $http_status = 200): void {
    http_response_code($http_status);
    // use JSON_THROW_ON_ERROR to catch encoding errors
    try {
        echo json_encode($data, JSON_THROW_ON_ERROR);
    } catch (JsonException $e) {
        // fallback on encoding error
        http_response_code(500);
        echo json_encode([
            'items'    => [],
            'subtotal' => 0,
            'error'    => 'JSON encode error'
        ]);
    }
    exit;
}

// 1) authentication check
$customer_id = $_SESSION['customer_id'] ?? null;
if (!is_int($customer_id) && !ctype_digit((string)$customer_id)) {
    send_json([
        'items'    => [],
        'subtotal' => 0,
        'error'    => 'Unauthorized'
    ], 401);
}

// 2) enable mysqli exceptions for better error handling
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

require_once '../../config/connection.php';

try {
    // special case: connection object missing
    if (!isset($connection) || !($connection instanceof mysqli)) {
        throw new RuntimeException('Database connection not available');
    }

    // 3) fetch cart items
    $stmt = $connection->prepare("
        SELECT cart_item_id, product_name, price, image_url, quantity
        FROM view_cart_items
        WHERE customer_id = ?
    ");
    $stmt->bind_param('i', $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $items = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    // special case: no items
    if (!$items) {
        send_json([
            'items'    => [],
            'subtotal' => 0,
            'message'  => 'Your cart is empty'
        ]);
    }

    // 4) compute subtotal
    $stmt2 = $connection->prepare("
        SELECT COALESCE(SUM(price * quantity),0) AS subtotal
        FROM view_cart_items
        WHERE customer_id = ?
    ");
    $stmt2->bind_param('i', $customer_id);
    $stmt2->execute();
    $row = $stmt2->get_result()->fetch_assoc();
    $stmt2->close();

    $subtotal = isset($row['subtotal']) ? (float)$row['subtotal'] : 0.0;

    // 5) final response
    send_json([
        'items'    => $items,
        'subtotal' => number_format($subtotal, 2, '.', ''),
    ]);

} catch (mysqli_sql_exception $e) {
    // database error
    error_log("DB error in get_cart_preview: " . $e->getMessage());
    send_json([
        'items'    => [],
        'subtotal' => 0,
        'error'    => 'Database query failed'
    ], 500);

} catch (Throwable $e) {
    // any other error
    error_log("Unexpected error in get_cart_preview: " . $e->getMessage());
    send_json([
        'items'    => [],
        'subtotal' => 0,
        'error'    => 'Internal server error'
    ], 500);
}
