<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

include '../connection/config.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed. Only POST requests are accepted.'
    ]);
    exit();
}

try {
    // Check if user is logged in
    if (!isset($_SESSION['customer_id'])) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'You must be logged in to add items to cart.',
            'error_code' => 'UNAUTHORIZED'
        ]);
        exit();
    }

    // Get input data
    $raw_input = file_get_contents('php://input');
    parse_str($raw_input, $input);
    
    // Also check for form data if parse_str didn't work
    if (!$input) {
        $input = $_POST;
    }

    // Validate required fields
    if (!isset($input['product_id']) || empty($input['product_id'])) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Product ID is required.',
            'error_code' => 'MISSING_PRODUCT_ID'
        ]);
        exit();
    }

    $customer_id = $_SESSION['customer_id'];
    $product_id = (int)$input['product_id'];
    $quantity = isset($input['quantity']) ? (int)$input['quantity'] : 1;

    // Validate quantity
    if ($quantity <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Quantity must be greater than 0.',
            'error_code' => 'INVALID_QUANTITY'
        ]);
        exit();
    }

    // Check if product exists (optional validation)
    $check_stmt = $connection->prepare("SELECT product_id FROM view_products WHERE product_id = ?");
    $check_stmt->bind_param("i", $product_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows === 0) {
        $check_stmt->close();
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Product not found.',
            'error_code' => 'PRODUCT_NOT_FOUND'
        ]);
        exit();
    }
    $check_stmt->close();

    // Add product to cart using stored procedure
    $stmt = $connection->prepare("CALL AddProductToCart(?, ?, ?)");
    $stmt->bind_param("iii", $customer_id, $product_id, $quantity);
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to execute stored procedure");
    }
    
    $stmt->close();

    // SUCCESS RESPONSE - This was missing!
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Product added to cart successfully.',
        'data' => [
            'product_id' => $product_id,
            'quantity' => $quantity,
            'customer_id' => $customer_id
        ]
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while adding product to cart.',
        'error' => $e->getMessage(),
        'error_code' => 'SERVER_ERROR'
    ]);
}
?>