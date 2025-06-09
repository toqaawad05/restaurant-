<?php
include "./controllers/connection/config.php";
if (!isset($_SESSION['customer_id'])) {
    $_SESSION['alert'] = "❌ You must be logged in to add items to cart.";
    header("Location: index.php");
    exit();
}

// $alert = "";
// if (isset($_SESSION['alert'])) {
//     $alert = $_SESSION['alert'];
//     unset($_SESSION['alert']);
// }

$customer_id = $_SESSION['customer_id'];

$view_cart_query = "SELECT * FROM view_cart_items WHERE customer_id = ?";
$view_cart_pre = $connection->prepare($view_cart_query);
$view_cart_pre->bind_param("i", $customer_id);
$view_cart_pre->execute();
$view_cart_result = $view_cart_pre->get_result();

// Initialize the total items counter
// تخزين جميع صفوف النتائج في مصفوفة
$cart_items = [];
$total_items = 0;
$total_price = 0;

// Calculate total items and price, and store total_items in session
while ($row = $view_cart_result->fetch_assoc()) {
    $cart_items[] = $row;
    $total_items += $row['quantity'];
    $total_price += $row['price'] * $row['quantity'];
}

// Store total_items in session
$_SESSION['total_items'] = $view_cart_result->num_rows ;
$delivery_fee = ($total_price > 100) ? 0 : 15; // شحن مجاني فوق 100$

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <?php include "./components/head.php" ?>
    <title>Shopping cart</title>
    <link rel="stylesheet" href="assets/css/cart.css">
</head>
<body>
<div id="loader">
    <video autoplay loop muted playsinline id="loader-video">
    <source src="assets/imgs/home/0.webm" type="video/webm">
    </video>
    <h1 id="g">still loading..</h1>

    <!--   <img src="cooking.gif" alt="gif" id="gif-img">
    <audio id="loader-sound" autoplay>
        <source src="cooking-sound.mp3" type="audio/mp3">
    </audio> -->
</div>
<nav id="CalledNav">
    <?php include "components/nav.php" ?>
</nav>

    <main class="container">
        <div class="cart-container">
            <div class="cart-items">
                <div class="cart-header">
                    <h2>Products in your shopping cart</h2>
                    <span class="items-count">
                        <?= $view_cart_result->num_rows ?>
                    </span>
                </div>

                <div class="items-list">
                    <?php if (($view_cart_result->num_rows) == 0) { ?>
                        <div class="empty-cart">
                            <i class="fas fa-shopping-cart"></i>
                            <p>Your cart is empty</p>
                            <button class="shop-btn">Shop Now</button>
                            <script>
                                shopbtn = document.querySelector('.shop-btn');
                                shopbtn.addEventListener('click' , function() {
                                    window.location.href = 'menu.php';
                                })
                                </script>
                        </div>
                    <?php } else {

                    foreach ($cart_items as $row): ?>
                        <div class="cart-item" data-item-id="<?= $row['cart_item_id'] ?>">
                            <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['product_name']) ?>" class="item-image">
                            <div class="item-details">
                                <h3 class="item-title"><?= htmlspecialchars($row['product_name']) ?></h3>
                                <p class="item-price"><?= number_format($row['price'], 2) ?> $</p>
                                <div class="item-actions">
                                    <div class="quantity-control">
                                        <button class="quantity-btn minus" data-id="<?= $row['cart_item_id'] ?>">-</button>
                                        <input type="number" value="<?= $row['quantity'] ?>" min="1" class="quantity-input" data-id="<?= $row['cart_item_id'] ?>">
                                        <button class="quantity-btn plus" data-id="<?= $row['cart_item_id'] ?>">+</button>
                                    </div>
                                    <button class="remove-item" data-id="<?= $row['cart_item_id'] ?>">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach;} ?>
                </div>
            </div>

            <div class="cart-summary">
                <h2>Cart Summary</h2>
                <div class="summary-details">
                    <!-- عدد المنتجات -->
                    <div class="summary-row">
                        <span>Number of products</span>
                        <span class="total-items"><?= count($cart_items) ?></span>
                    </div>

                    <!-- المجموع الكلي بدون خصم -->
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span class="subtotal"><?= number_format($total_price, 2) ?> $</span>
                    </div>

                    <!-- الخصم -->
                    <div class="summary-row">
                        <span>Discount</span>
                        <span class="discount">0.00 $</span>
                    </div>

                    <!-- الضرائب -->
                    <div class="summary-row">
                        <span>Tax (14%)</span>
                        <span class="tax">0.00 $</span>
                    </div>

                    <!-- رسوم التوصيل -->
                    <div class="summary-row">
                        <span>Delivery Fee</span>
                        <span class="delivery-fee"><?= number_format($delivery_fee, 2) ?> $</span>
                    </div>

                    <!-- المجموع النهائي -->
                    <div class="summary-row total">
                        <span>Final Total</span>
                        <span class="final-price"><?= number_format($total_price + $delivery_fee, 2) ?> $</span>
                    </div>
                </div>

                <div class="coupon-section">
                    <!-- حقل إدخال الكوبون -->
                    <input type="text" placeholder="Discount code" class="coupon-input">

                    <!-- زر تطبيق الكوبون -->
                    <button class="apply-coupon">Apply</button>
                    <div class="wern" id="discount-warning" style="display: none; color: red; font-weight: bold;"></div>

                    <!-- عرض الكوبون بعد تطبيقه -->
                    <div class="applied-coupon" style="display: none;">
                        <p class="discount-message">Discount applied successfully!</p>
                        <div class="code-with-x"> <!-- حاوية جديدة -->
                            <span class="applied-code"></span>
                            <button class="remove-coupon">✖</button>
                        </div>
                    </div>
                </div>

                <!-- زر الدفع -->
                <button class="checkout-btn" id="checkout-btn" onclick="GoCheckout()">Checkout</button>
            </div>
        </div>
    </main>



    <?php include "components/foot.php" ?>

    
    <script src="./assets/js/loader.js"></script>
    <script>
        function GoCheckout() {
            window.location.href = "checkout.php";
        }
    </script>
    <script src="assets/js/nav.js"></script>
    <script src="assets/js/dark.js"></script>
    <script src="assets/js/cart.js"></script>
    <script src="./assets/sweetalert2/sweetalert2.min.js"></script>
</body>
</html>