<?php
include "controllers/connection/config.php";

// Check if user is logged in
if (!isset($_SESSION['customer_id'])) {
    // Redirect to login page if not logged in
    header("Location: index.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Orders</title>
    <link rel="stylesheet" href="assets/css/order.css">
    <?php include "./components/head.php" ?>
    <link rel="stylesheet" href="./assets/css/order.css">
</head>
<body>
    <div id="loader">
        <video autoplay muted loop playsinline id="loader-video">
        <source src="assets/imgs/home/0.webm" type="video/webm">
        </video>
        <h1 id="g">still loading..</h1>
    </div>

    <nav id="CalledNav">
        <?php include "components/nav.php" ?>
    </nav>
    <?php
    // Initialize variables
    $totalOrders = 0;
    $deliverCount = 0;
    $pendingCount = 0;
    $canceledCount = 0;
    $totalSpent = 0;
    
    // Get customer address information
    $custStmt = $connection->prepare("
        SELECT * 
        FROM view_customers
        WHERE customer_id = ?
    ");
    $custStmt->bind_param("i", $customer_id);
    $custStmt->execute();
    $customerInfo = $custStmt->get_result()->fetch_assoc();
    $custStmt->close();
    
    // Get all orders for this customer
    $stmt = $connection->prepare("
        SELECT * 
        FROM view_orders
        WHERE customer_id = ? 
        ORDER BY order_date DESC
    ");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $orders = $stmt->get_result();
    
    // Count total orders and orders by status
    $allOrders = [];
    while ($row = $orders->fetch_assoc()) {
        $allOrders[] = $row;
        $totalOrders++;
        // $totalSpent += $row['total_amount'];
        
        switch ($row['Ostatus']) {
            case 'Delivered':
                $deliverCount++;
                break;
            case 'Pending':
                $pendingCount++;
                break;
            case 'Cancelled':
                $canceledCount++;
                break;
        }
    }
    ?>

    <div class="container">
        <h1>My Orders</h1>

        <!-- Tabs -->
        <div class="tabs">
            <div class="tab active" data-tab-status="all" onclick="filterOrders('all')">
                All Orders <span class="count">(<?php echo $totalOrders; ?>)</span>
            </div>
            <div class="tab" data-tab-status="pending" onclick="filterOrders('pending')">
                Pending <span class="count">(<?php echo $pendingCount; ?>)</span>
            </div>
            <div class="tab" data-tab-status="deliver" onclick="filterOrders('deliver')">
                Delivered <span class="count">(<?php echo $deliverCount; ?>)</span>
            </div>
            <div class="tab" data-tab-status="canceled" onclick="filterOrders('canceled')">
                Canceled <span class="count">(<?php echo $canceledCount; ?>)</span>
            </div>
        </div>

        <!-- Orders List -->
        <div class="orders-list" id="orders-container">
        <?php
        if ($totalOrders > 0) {
            foreach ($allOrders as $order) {
                // Determine status class
                // Determine status class
                $statusClass = '';
                $dataStatus = '';
                switch($order['Ostatus']) {
                    case 'Delivered':
                        $statusClass = 'status-deliver';
                        $dataStatus = 'deliver';
                        break;
                    case 'Pending':  // تغيير من 'Processing' إلى 'Pending'
                        $statusClass = 'status-pending';
                        $dataStatus = 'pending';  // تغيير من 'process' إلى 'pending'
                        break;
                    case 'Cancelled':  // تغيير من 'Canceled' إلى 'Cancelled'
                        $statusClass = 'status-canceled';
                        $dataStatus = 'canceled';
                        break;
                    default:
                        $statusClass = '';
                        $dataStatus = 'other';
                }
                
                
                // Format dates
                $orderDate = new DateTime($order['order_date']);
                $formattedOrderDate = $orderDate->format('F j, Y');
                
                $dateText = '';
                if ($order['Ostatus'] == 'Delivered') {
                    $deliveryDate = new DateTime($order['delivery_date'] ?? $order['order_date']);
                    $dateText = "Delivered on: " . $deliveryDate->format('F j, Y');
                } else if ($order['Ostatus'] == 'Cancelled') {
                    $dateText = "Canceled on: " . $formattedOrderDate;
                } else {
                    $dateText = "Expected delivery: To be determined";
                    if (isset($order['delivery_date'])) {
                        $dateText = "Expected delivery: " . (new DateTime($order['delivery_date']))->format('F j, Y');
                    }
                }
                
                // Get delivery address or use customer address if not specified
                $displayAddress = !empty($order['delivery_address']) ? 
                    htmlspecialchars($order['delivery_address']) : 
                    htmlspecialchars($customerInfo['full_address'] ?? 'No delivery address specified');
                
                // Fetch order items
                $itemStmt = $connection->prepare("
                    SELECT *
                    FROM view_order_details
                    WHERE order_id = ?
                ");
                $itemStmt->bind_param("i", $order['order_id']);
                $itemStmt->execute();
                $items = $itemStmt->get_result();
                $itemsArray = [];
                while ($item = $items->fetch_assoc()) {
                    $itemsArray[] = $item;
                }
                $itemStmt->close();
                ?>
                <div class="order-card" data-status="<?php echo $dataStatus; ?>">
                    <div class="order-header">
                        <div class="order-id">Order ID: #<?php echo $order['order_id']; ?></div>
                        <div class="order-status <?php echo $statusClass; ?>"><?php echo $order['Ostatus']; ?></div>
                    </div>
                    <div class="order-content">
                        <div class="arrival-date"><?php echo $dateText; ?></div>
                        <div class="locations"><?php echo $displayAddress; ?></div>
                        
                        <div class="order-items">
                            <?php foreach ($itemsArray as $item): ?>
                                <div class="item">
                                    <img src="<?php echo htmlspecialchars($item['image_url'] ?? 'assets/imgs/placeholder.png'); ?>" alt="<?php echo htmlspecialchars($item['Pname']); ?>" class="item-img">
                                    <div class="item-name"><?php echo htmlspecialchars($item['Pname']); ?></div>
                                    <div class="item-price">$<?php echo number_format($item['price'], 2); ?></div>
                                    <div class="item-size">Qty: <?php echo $item['quantity']; ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="order-footer">
                        <div class="footer-left">
                            <?php if ($order['Ostatus'] == 'Pending'): ?>
                                <button class="track-btn" onclick="trackOrder(<?php echo $order['order_id']; ?>)">Track Order</button>
                            <?php elseif ($order['Ostatus'] == 'Cancelled'): ?>
                                <button class="track-btn">Canceled</button>
                            <?php else: ?>
                                <button class="track-btn">Order Details</button>
                            <?php endif; ?>
                            <div class="total-price">Total: $<?php echo number_format($order['total_amount'], 2); ?></div>
                        </div>
                        <button class="details-btn" onclick="toggleOrderDetails(<?php echo $order['order_id']; ?>)">View Details</button>
                    </div>
                    
                    <!-- Expandable Order Details Section -->
                    <div id="expanded-details-<?php echo $order['order_id']; ?>" class="order-details-expanded">
                        <div class="expanded-details-title">Order Details</div>
                        
                        <div class="address-details">
                            <h4>Delivery Address:</h4>
                            <p><?php echo $displayAddress; ?></p>
                            <?php if (!empty($customerInfo['phone'])): ?>
                            <p>Contact: <?php echo htmlspecialchars($customerInfo['phone']); ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <div class="expanded-details-title">Items:</div>
                        <?php foreach ($itemsArray as $item): ?>
                            <div class="item-details">
                                <img src="<?php echo htmlspecialchars($item['image_url'] ?? 'assets/imgs/placeholder.png'); ?>" alt="<?php echo htmlspecialchars($item['Pname']); ?>" style="width: 80px; height: 80px; margin-right: 20px; border-radius: 5px;">
                                <div style="flex-grow: 1;">
                                    <div style="font-weight: bold; font-size: 16px; margin-bottom: 5px;"><?php echo htmlspecialchars($item['Pname']); ?></div>
                                    <div style="display: flex; justify-content: space-between; margin-top: 10px;">
                                        <div>
                                            <div>Unit Price: <span style="color: #e63946;">$<?php echo number_format($item['price'], 2); ?></span></div>
                                            <div>Quantity: <?php echo $item['quantity']; ?></div>
                                        </div>
                                        <div style="font-weight: bold; font-size: 16px; color: #e63946;">
                                            $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <div style="margin-top: 20px; border-top: 1px solid #ddd; padding-top: 15px; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div><strong>Order Date:</strong> <?php echo $formattedOrderDate; ?></div>
                                <div><strong>Order Status:</strong> <span class="<?php echo $statusClass; ?>" style="padding: 3px 8px; border-radius: 4px;"><?php echo $order['Ostatus']; ?></span></div>
                            </div>
                            <div style="font-size: 20px; font-weight: bold;">
                                Total: <span style="color: #e63946;">$<?php echo number_format($order['total_amount'], 2); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            ?>
            <div class="no-orders">
                <p>You don't have any orders yet.</p>
                <a href="menu.php" class="details-btn" style="display: inline-block; margin-top: 15px;">Browse Menu</a>
            </div>
            <?php
        }
        ?>
        </div>
    </div>

    

    <!-- Footer -->
    <?php include "components/foot.php" ?>

    <!-- JavaScript -->
    <script src="./assets/js/loader.js"></script>
    <script src="./assets/js/orders.js"></script>
    <script src="./assets/js/nav.js"></script>
    <script src="./assets/js/dark.js"></script>
    <script src="./assets/sweetalert2/sweetalert2.min.js"></script>
</body>
</html>