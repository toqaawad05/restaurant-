<?php
include "controllers/connection/config.php";
if (!isset($_SESSION['customer_id'])) {
    $_SESSION['alert'] = "❌ You must be logged in to add items to checkout.";
    header("Location: index.php");
    exit();
}



// Get customer information
$customer_id = $_SESSION['customer_id'];
$customer_query = "SELECT * FROM view_customers WHERE customer_id = ?";
$stmt = $connection->prepare($customer_query);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$customer = $stmt->get_result()->fetch_assoc();


// Get cart items
$cart_query = "SELECT * FROM view_cart_items WHERE customer_id = ?";
$stmt = $connection->prepare($cart_query);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$cart_result = $stmt->get_result();
$cart_items = $cart_result->fetch_all(MYSQLI_ASSOC);

// Calculate totals
$subtotal = 0;
$total_items = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
    $total_items += $item['quantity'];
}

// Delivery fee logic
$delivery_fee = ($subtotal > 100) ? 0 : 15;
$tax = $subtotal * 0.14;

// Store total items in session
$_SESSION['total_items'] = count($cart_items);

if (count($cart_items)==0) {
    $_SESSION['alert'] = "❌ Cart is empty.";
    header("Location: menu.php");
    exit();
}

?>

<!doctype html>
<html lang="en">
<head>
    <?php include "./components/head.php" ?>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <link rel="stylesheet" href="assets/css/checkout.css" />
    <title>Checkout</title>
</head>
<body>
<!-- Loader and Navigation -->
<div id="loader">
    <video autoplay loop muted playsinline id="loader-video">
        <source src="assets/imgs/home/0.webm" type="video/webm">
    </video>
    <h1 id="g">still loading..</h1>
</div>
<?php if (!empty($alert)) : ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'success',
                title: '<?= addslashes($alert) ?>',
                showConfirmButton: true
            });
            
        });
    </script>
<?php endif; ?>
<nav id="CalledNav"><?php include "components/nav.php" ?></nav>

<!-- Success Message Overlay -->
<div class="overlay" id="successOverlay"></div>
<div class="success-message" id="successMessage">
    <h1>Order Created Successfully!</h1>
    <p>Thank you to order it will be delivered soon!</p>
    <div>Order Number:</div>
    <div class="order-number" id="orderNumber"></div>
    <a href="order.php" class="btn">Go to My Orders</a>
</div>

<main class="checkout">
    <!-- LEFT PANEL -->
    <section class="panel">
        <!-- Contact Info -->
        <article class="card contact-section" data-block>
            <header>
                <div class="contact-header">
                    <span class="icon">&#128100;</span>
                    <div>
                        <h3>CONTACT INFO ✔</h3>
                        <p><?= htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']) ?></p>
                    </div>
                </div>
                <button class="link" data-toggle>Change</button>
            </header>
            <div class="body" data-open>
                <form id="contactForm" method="POST">
                    <input type="number" name="customer_id" style="display: none;" value="<?= htmlspecialchars($customer['customer_id']) ?>">
                    <input type="hidden" name="action" value="update_contact">
                    <div class="form-group">
                        <label for="phone">Your phone number</label>
                        <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($customer['phone']) ?>" class="full-width" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email address</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($customer['email']) ?>" class="full-width" required>
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" id="newsletter" name="newsletter" checked>
                        <label for="newsletter">Email me news and offers</label>
                    </div>
                    <div class="contact-actions">
                        <button class="btn primary" type="submit">Save and next to Shipping</button>
                        <button class="btn flat" type="button">Cancel</button>
                    </div>
                </form>
            </div>
        </article>

        <!-- SHIPPING ADDRESS -->
        <article class="card shipping-section" data-block>
            <header>
                <div class="contact-header">
                    <span class="icon">&#128233;</span>
                    <div>
                        <h3>SHIPPING ADDRESS ✔</h3>
                        <p><?= htmlspecialchars($customer['full_address']) ?></p>
                    </div>
                </div>
                <button class="link" data-toggle>Change</button>
            </header>
            <div class="body">
                <form id="addrForm">
                <input type="hidden" name="action" value="update_address">
                <!-- … your other address inputs … -->
                <input type="hidden" name="customer_id" value="<?= htmlspecialchars($_SESSION['customer_id']) ?>">
                    <div class="grid">
                        <div class="form-group">
                            <label>Street Address</label>
                            <input type="text" name="address" value="<?= htmlspecialchars($customer['address_street']) ?>" class="full-width" required>
                        </div>
                        <div class="form-group">
                            <label>Apt, Suite *</label>
                            <input type="text" name="apt" value="<?= htmlspecialchars($customer['address_apt_suite']) ?>" class="full-width">
                        </div>
                    </div>
                    <div class="grid">
                        <div class="form-group">
                            <label>City</label>
                            <input type="text" name="city" value="<?= htmlspecialchars($customer['address_city']) ?>" class="full-width" required>
                        </div>
                        <div class="form-group">
                            <label>Country</label>
                            <select class="full-width" name="country" required>
                                <option value="">Select Country</option>
                                <?php
                                $countries = ['Egypt', 'Saudi Arabia', 'UAE', 'Kuwait', 'Qatar'];
                                foreach ($countries as $country_option) {
                                    $selected = ($country_option === $customer['address_country']) ? 'selected' : '';
                                    echo "<option value=\"$country_option\" $selected>$country_option</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="grid">
                        <div class="form-group">
                            <label>State/Province</label>
                            <input type="text" name="state" value="<?= htmlspecialchars($customer['address_state_province']) ?>" class="full-width" required>
                        </div>
                        <div class="form-group">
                            <label>Postal Code</label>
                            <input type="text" name="postal_code" value="<?= htmlspecialchars($customer['address_postal_code']) ?>" class="full-width" required>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button class="btn primary" type="submit">Save and next to Payment</button>
                        <a href="#" class="btn flat">Cancel</a>
                    </div>
                </form>
            </div>
        </article>

        <!-- Payment Method Section -->
        <article class="card payment-section">
            <header>
                <div class="contact-header">
                    <span class="icon">&#128179;</span>
                    <div>
                        <h3>PAYMENT METHOD ✔</h3>
                        <p>Select your payment method</p>
                    </div>
                </div>
                <button class="link" data-toggle>Change</button>
            </header>
            <div class="body" data-open>
                <form id="paymentForm" method="POST">
                    <input type="hidden" name="action" value="place_order">
                    <div class="payment-methods">
                        <!-- Credit Card Option -->
                        <label class="payment-option" data-method="card">
                            <div class="radio-container">
                                <input type="radio" name="payment_method" value="card" required>
                                <span class="radio-icon"></span>
                                <span>Credit / Debit Card</span>
                            </div>
                        </label>
                        <!-- <div class="card-details" id="cardDetails">
                            <div class="form-control">
                                <label for="cardNumber">Card number</label>
                                <input type="text" id="cardNumber" name="card_number" placeholder="•••• •••• •••• ••••" pattern="[0-9]{16}" required>
                            </div>
                            <div class="form-control">
                                <label for="cardName">Name on Card</label>
                                <input type="text" id="cardName" name="card_name" placeholder="Full name as on card" required>
                            </div>
                            <div class="grid">
                                <div class="form-control">
                                    <label for="cardExpiry">Expiration date (MM/YY)</label>
                                    <input type="text" id="cardExpiry" name="expiry" placeholder="MM/YY" pattern="(0[1-9]|1[0-2])\/([0-9]{2})" required>
                                </div>
                                <div class="form-control">
                                    <label for="cardCVC">CVC</label>
                                    <input type="text" id="cardCVC" name="cvc" placeholder="CVC" pattern="[0-9]{3,4}" required>
                                </div>
                            </div>
                        </div> -->
                        <!-- Cash Option -->
                        <label class="payment-option selected" data-method="cash">
                            <div class="radio-container">
                                <input type="radio" name="payment_method" value="cash" checked required>
                                <span class="radio-icon"></span>
                                <span>Cash on Delivery</span>
                            </div>
                        </label>
                        <div class="checkout-actions">
                            <button class="btn confirm" type="button" id="confirmOrderBtn">Confirm order</button>
                        </div>
                    </div>
                </form>
            </div>
        </article>
    </section>

    <!-- RIGHT PANEL: Order Summary -->
    <aside class="summary card">
        <div class="summary-content">
            <h3>Order summary</h3>
            <ul class="items">
                <?php foreach ($cart_items as $item): ?>
                <li>
                    <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['product_name']) ?>">
                    <div class="item-details">
                        <strong><?= htmlspecialchars($item['product_name']) ?></strong>
                        <div class="qty"><span><?= $item['quantity'] ?></span></div>
                    </div>
                    <div class="price-box">$<?= number_format($item['price'] * $item['quantity'], 2) ?></div>
                </li>
                <?php endforeach; ?>
            </ul>
            <div class="discount-form">
                <input type="text" name="discount_code" placeholder="Discount code" class="coupon-input">
                <button type="button" class="btn small">Apply</button>
                <div class="wern" id="discount-warning" style="display: none; color: red; font-weight: bold;"></div>
                <div class="applied-coupon" style="display: none;">
                    <p class="discount-message">Discount applied successfully!</p>
                    <div class="code-with-x">
                        <span class="applied-code"></span>
                        <button class="remove-coupon">✖</button>
                    </div>
                </div>
            </div>
            <div class="summary-details">
                <div class="summary-row">
                    <span>Number of products</span>
                    <span id="total-items"><?= count($cart_items) ?></span>
                </div>
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="subtotal">$<?= number_format($subtotal, 2) ?></span>
                </div>
                <div class="summary-row">
                    <span>Discount</span>
                    <span id="discount">$0.00</span>
                </div>
                <div class="summary-row">
                    <span>Tax (14%)</span>
                    <span id="tax">$<?= number_format($tax, 2) ?></span>
                </div>
                <div class="summary-row">
                    <span>Delivery Fee</span>
                    <span id="delivery-fee">$<?= number_format($delivery_fee, 2) ?></span>
                </div>
                <div class="summary-row total">
                    <span>Final Total</span>
                    <span id="total">$<?= number_format($subtotal + $tax + $delivery_fee - (isset($_SESSION['discount_value']) ? $_SESSION['discount_value'] : 0), 2) ?></span>
                </div>
            </div>
            <div class="checkout-actions">
                <button class="btn confirm" type="submit" form="paymentForm" id="confirmOrder">Confirm Order</button>
                <!-- <a href="cart.php" class="btn confirm" id="BackCart"> </a> -->
                <button class="btn confirm" type="submit" form="paymentForm" id="BackCart">Back to Cart</button>
            </div>
        </div>
    </aside>
</main>


</script>
<?php include "./components/foot.php"; ?>
<script src="./assets/js/dark.js"></script>
<script src="./assets/js/loader.js"></script>
<script defer src="assets/js/nav.js"></script>
<script src="assets/js/checkout.js"></script>
<script src="./assets/sweetalert2/sweetalert2.min.js"></script>
</body>
</html>