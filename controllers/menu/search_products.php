<?php
// Start output buffering
ob_start();

// Prevent PHP errors from being displayed in the output
ini_set('display_errors', 0);
error_reporting(0);

// Set JSON content type header first
header('Content-Type: application/json');

try {
    include "../../controllers/connection/config.php";

    // Get search query
    $search_query = isset($_GET['query']) ? $_GET['query'] : '';
    
    if (empty($search_query)) {
        echo json_encode([]);
        exit();
    }

    // Initialize results array
    $products = [];
    
    // استخدام الإجراء المخزن SearchProducts
    $query = "CALL SearchProducts(?)";  // استخدام الإجراء كما هو
    $stmt = $connection->prepare($query);
    $stmt->bind_param("s", $search_query);
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        // تحويل اسم العمود من category إلى category_name للتوافق مع الكود الحالي
        if (isset($row['category'])) {
            $row['category_name'] = $row['category'];
            unset($row['category']);
        }
        
        // إضافة حقول مفقودة للتوافق مع الكود الحالي
        if (!isset($row['Pdescription'])) {
            $row['Pdescription'] = '';
        }
        if (!isset($row['Last_price'])) {
            $row['Last_price'] = null;
        }
        if (!isset($row['image_url'])) {
            $row['image_url'] = 'assets/imgs/menu/default.jpg'; // صورة افتراضية
        }
        if (!isset($row['category_id'])) {
            $row['category_id'] = 0;
        }
        
        $products[] = $row;
    }

    // Return JSON response
    echo json_encode($products);
} catch (Exception $e) {
    // Return error as JSON instead of letting PHP show an error
    echo json_encode(['error' => 'حدث خطأ أثناء البحث: ' . $e->getMessage()]);
}

// End output buffering and send
ob_end_flush();
?>