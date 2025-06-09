<?php
include "../connection/config.php";

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

$response = ['success' => false, 'message' => '', 'action' => ''];

try {
    if (!isset($_SESSION['customer_id'])) {
        throw new Exception('Login required');
    }

    $product_id = $_POST['product_id'] ?? null;
    $customer_id = $_SESSION['customer_id'];

    if (!$product_id || !is_numeric($product_id)) {
        throw new Exception('Invalid product ID');
    }

    // استدعاء الإجراء المخزن
    $stmt = $connection->prepare("CALL AddFavorites(?, ?)");
    $stmt->bind_param("ii", $customer_id, $product_id);
    $stmt->execute();

    // الحصول على نتيجة الإجراء
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $connection->next_result();

    if ($result['status'] === 'Added successfully') {
        $response = ['success' => true, 'action' => 'added'];
    } elseif ($result['status'] === 'Removed successfully') {
        $response = ['success' => true, 'action' => 'removed'];
    } else {
        throw new Exception('Unexpected response from database');
    }
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
    error_log("Error in add_favorites.php: " . $e->getMessage());
} finally {
    $connection->close();
    header('Content-Type: application/json');
    echo json_encode($response);
}
?>