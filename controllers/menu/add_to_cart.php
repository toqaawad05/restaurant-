<?php
include '../connection/config.php';

if (!isset($_SESSION['customer_id'])) {
    $_SESSION['alert'] = "❌ You must be logged in to add items to cart.";
    header("Location: ../../menu.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];
$product_id = $_POST['product_id'];
$quantity = 1;

// استدعاء الإجراء لإضافة المنتج
$stmt = $connection->prepare("CALL AddProductToCart(?, ?, ?)");
$stmt->bind_param("iii", $customer_id, $product_id, $quantity);
$stmt->execute();
$stmt->close();

// include './update_cart_counter.php';

$_SESSION['alert'] = "✅ Product added to cart!";
header("Location: ../../menu.php");
exit();
?>
