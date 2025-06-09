<?php
include "../connection/config.php";

header('Content-Type: application/json');

if (!isset($_GET['product_id'])) {
    echo json_encode(['success' => false, 'message' => 'معرف المنتج مطلوب']);
    exit();
}

$product_id = intval($_GET['product_id']);

// استعلام لجلب التعليقات مع معلومات المستخدم
$query = "SELECT * FROM view_reviews WHERE product_id = ?";

$stmt = $connection->prepare($query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

$reviews = [];
while ($row = $result->fetch_assoc()) {
    $reviews[] = [
        'review_id' => $row['review_id'],
        'user_id' => $row['user_id'],
        'user_name' => $row['user_name'],
        'user_image' => $row['user_image'] ? $row['user_image'] : 'assets/imgs/profile/default.jpg',
        'rating' => $row['rating'],
        'comment' => $row['comment'],
        'date' => $row['date']
    ];
}

echo json_encode(['success' => true, 'reviews' => $reviews]);
?>