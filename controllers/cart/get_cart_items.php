<?php
require_once '../connection/config.php';

header('Content-Type: application/json');

try {
    // Check if customer is logged in
    if (!isset($_SESSION['customer_id'])) {
        http_response_code(401); // Changed from 404 to 401 (Unauthorized)
        echo json_encode([
            'success' => false,
            'error_code' => 401,
            'message' => 'Customer not found or not logged in',
            'items' => [],
            'subtotal' => '0.00',
            'total_items' => 0
        ]);
        exit;
    }

    $customer_id = $_SESSION['customer_id'];

    // Check if database connection exists
    if (!isset($connection) || !$connection) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error_code' => 500,
            'message' => 'Database connection failed',
            'items' => [],
            'subtotal' => '0.00',
            'total_items' => 0
        ]);
        exit;
    }

    // Prepare and execute query
    $stmt = $connection->prepare("SELECT * FROM view_cart_items WHERE customer_id = ?");
    
    if (!$stmt) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error_code' => 500,
            'message' => 'Failed to prepare database query: ' . $connection->error,
            'items' => [],
            'subtotal' => '0.00',
            'total_items' => 0
        ]);
        exit;
    }

    $stmt->bind_param("i", $customer_id);
    
    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error_code' => 500,
            'message' => 'Failed to execute database query: ' . $stmt->error,
            'items' => [],
            'subtotal' => '0.00',
            'total_items' => 0
        ]);
        exit;
    }

    $result = $stmt->get_result();
    $items = $result->fetch_all(MYSQLI_ASSOC);

    // Process items - Updated to match your view column names
    $processedItems = [];
    foreach ($items as $item) {
        $processedItems[] = [
            'product_id' => $item['product_id'] ?? '',
            'product_name' => $item['product_name'] ?? '',
            'price' => number_format((float)($item['price'] ?? 0), 2),
            'quantity' => (int)($item['quantity'] ?? 0),
            // Changed from 'image' to 'image_url' to match your view
            'image_url' => !empty($item['image_url']) ? $item['image_url'] : 'assets/imgs/products/default.jpg',
            'description' => $item['Pdescription'] ?? '', // Using actual column name from view
            'total_price' => number_format((float)($item['total_price'] ?? 0), 2),
            'added_at' => $item['added_at'] ?? ''
        ];
    }

    // Calculate subtotal using the pre-calculated total_price from view
    $subTotal = array_reduce($items, function ($carry, $item) {
        return $carry + (float)($item['total_price'] ?? 0);
    }, 0);

    // Calculate total items
    $totalItems = array_reduce($items, function ($carry, $item) {
        return $carry + (int)($item['quantity'] ?? 0);
    }, 0);

    // Close statement
    $stmt->close();

    // Success response (200 OK)
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'items' => $processedItems,
        'subtotal' => number_format($subTotal, 2),
        'total_items' => $totalItems,
        'customer_id' => $customer_id // Added for debugging
    ]);

} catch (Exception $e) {
    // Handle any unexpected errors
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error_code' => 500,
        'message' => 'An unexpected error occurred: ' . $e->getMessage(),
        'items' => [],
        'subtotal' => '0.00',
        'total_items' => 0
    ]);
}
?>
