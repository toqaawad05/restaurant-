<?php
// check_favorite.php

// تضمين ملف الاتصال بقاعدة البيانات
require_once "../connection/config.php";

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

// التحقق مما إذا كان المستخدم مسجل الدخول
if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['isFavorite' => false]);
    exit;
}

// الحصول على معرف المنتج من الطلب
$product_id = $_GET['product_id'] ?? null;
$customer_id = $_SESSION['customer_id'];

// التحقق من صحة معرف المنتج
if (!$product_id || !is_numeric($product_id)) {
    echo json_encode(['isFavorite' => false]);
    exit;
}

try {
    // استخدام الإجراء المخزن للحصول على المفضلة
    $stmt = $connection->prepare("CALL GetCustomerFavorites(?)");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $isFavorite = false;
    // التحقق من وجود المنتج في النتائج
    while ($row = $result->fetch_assoc()) {
        if ($row['product_id'] == $product_id) {
            $isFavorite = true;
            break;
        }
    }
    
    // إرجاع النتيجة كـ JSON
    echo json_encode(['isFavorite' => $isFavorite]);
    
    $stmt->close();
} catch (Exception $e) {
    // التعامل مع الأخطاء
    error_log("Error in check_favorite.php: " . $e->getMessage());
    echo json_encode(['isFavorite' => false]);
}

// إغلاق اتصال قاعدة البيانات
$connection->close();
?>