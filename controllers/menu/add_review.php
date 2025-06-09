<?php
include "../connection/config.php";
header('Content-Type: application/json');

// التحقق من تسجيل دخول المستخدم
if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['success' => false, 'message' => 'must sign in to add a review']);
    exit();
}

// التحقق من وجود البيانات المطلوبة
if (!isset($_POST['product_id']) || !isset($_POST['rating']) || !isset($_POST['comment'])) {
    echo json_encode(['success' => false, 'message' => 'Data is missing']);
    exit();
}

$user_id = $_SESSION['customer_id'];
$product_id = intval($_POST['product_id']);
$rating = intval($_POST['rating']);
$comment = $_POST['comment'];

// التحقق من صحة التقييم
if ($rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'message' => 'Must be between 1 and 5']);
    exit();
}

// التحقق مما إذا كان المستخدم قد قام بالتعليق على هذا المنتج من قبل
$check_query = "SELECT review_id FROM reviews WHERE user_id = ? AND product_id = ?";
$check_stmt = $connection->prepare($check_query);
$check_stmt->bind_param("ii", $user_id, $product_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    // تحديث التعليق الموجود باستخدام الإجراء المخزن
    $review_id = $check_result->fetch_assoc()['review_id'];
    
    $update_stmt = $connection->prepare("CALL UpdateReview(?, ?, ?)");
    $update_stmt->bind_param("iis", $review_id, $rating, $comment);
    $update_stmt->execute();
    $update_result = $update_stmt->get_result();
    
    if ($update_result) {
        $row = $update_result->fetch_assoc();
        if ($row['rows_affected'] > 0) {
            echo json_encode(['success' => true, 'message' => 'Review updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update review']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Error executing update procedure: ' . $connection->error]);
    }
} else {
    // إضافة تعليق جديد باستخدام الإجراء المخزن
    $insert_stmt = $connection->prepare("CALL AddReview(?, ?, ?, ?)");
    $insert_stmt->bind_param("iiis", $user_id, $product_id, $rating, $comment);
    $insert_stmt->execute();
    $insert_result = $insert_stmt->get_result();
    
    if ($insert_result) {
        $row = $insert_result->fetch_assoc();
        if (isset($row['review_id']) && $row['review_id'] > 0) {
            echo json_encode(['success' => true, 'message' => 'Review added successfully', 'review_id' => $row['review_id']]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add review']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Error executing insert procedure: ' . $connection->error]);
    }
}

// Close all statements
if (isset($check_stmt)) $check_stmt->close();
if (isset($update_stmt)) $update_stmt->close();
if (isset($insert_stmt)) $insert_stmt->close();
?>