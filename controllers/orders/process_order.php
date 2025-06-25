<?php
include "../connection/config.php";
include "../email/email_service.php"; // Include the email service

// Set proper content type header
header('Content-Type: application/json; charset=utf-8');

// التحقق من تسجيل الدخول
if (!isset($_SESSION['customer_id'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Must be logged in to make an order']);
    exit();
}

// التحقق من طريقة الطلب
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit();
}

// استلام البيانات
$customer_id = $_SESSION['customer_id'];

// تحسين التعامل مع طريقة الدفع
$payment_method = $_POST['payment_method'] ?? 'cash';
if (!in_array($payment_method, ['card', 'cash'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid payment method']);
    exit();
}

// معالجة كود الخصم
$discount_code = $_POST['discount_code'] ?? null;
if ($discount_code !== null) {
    $discount_code = trim($discount_code);
    if (empty($discount_code)) {
        $discount_code = null; // تجاهل الكود الفارغ
    }
}

// Function to get order details for email
function getOrderDetailsForEmail($connection, $order_id) {
    try {
        // Get order information using the view_orders view
        $order_query = "SELECT * FROM view_orders WHERE order_id = ?";
        
        $stmt = $connection->prepare($order_query);
        if (!$stmt) {
            throw new Exception("Failed to prepare order query: " . $connection->error);
        }
        
        $stmt->bind_param("i", $order_id);
        if (!$stmt->execute()) {
            $stmt->close();
            throw new Exception("Failed to execute order query: " . $stmt->error);
        }
        
        $order_result = $stmt->get_result();
        $order_info = $order_result->fetch_assoc();
        $stmt->close();
        
        if (!$order_info) {
            return null;
        }
        
        // Get order items using the view_order_details view
        $items_query = "SELECT * FROM view_order_details WHERE order_id = ?";
        
        $stmt = $connection->prepare($items_query);
        if (!$stmt) {
            throw new Exception("Failed to prepare items query: " . $connection->error);
        }
        
        $stmt->bind_param("i", $order_id);
        if (!$stmt->execute()) {
            $stmt->close();
            throw new Exception("Failed to execute items query: " . $stmt->error);
        }
        
        $items_result = $stmt->get_result();
        
        $items = [];
        $items_subtotal = 0;
        while ($item = $items_result->fetch_assoc()) {
            $item_data = [
                'name' => $item['Pname'] ?? 'Unknown Item',
                'quantity' => (int)($item['quantity'] ?? 0),
                'price' => (float)($item['price'] ?? 0),
                'total' => (float)($item['item_total'] ?? 0),
                'image_url' => $item['image_url'] ?? ''
            ];
            $items[] = $item_data;
            $items_subtotal += $item_data['total'];
        }
        $stmt->close();
        
        // Extract values from the view_orders
        $delivery_fee = (float)($order_info['delivery_fee'] ?? 0);
        $tax_amount = (float)($order_info['tax_amount'] ?? 0);
        $discount_amount = (float)($order_info['discount_amount'] ?? 0);
        $subtotal_before_discount = (float)($order_info['subtotal_before_discount'] ?? 0);
        $final_total = (float)($order_info['total_amount'] ?? 0);
        
        // Prepare order details array for email
        $order_details = [
            'order_id' => (int)$order_id,
            'date' => date('Y-m-d H:i:s', strtotime($order_info['order_date'])),
            'estimated_delivery' => date('H:i', strtotime($order_info['order_date'] . ' + 30 minutes')),
            'items' => $items,
            'items_subtotal' => $items_subtotal,
            'delivery_fee' => $delivery_fee,
            'tax_amount' => $tax_amount,
            'subtotal_before_discount' => $subtotal_before_discount,
            'discount_amount' => $discount_amount,
            'total_amount' => $final_total,
            'payment_method' => $order_info['payment_method'] ?? 'cash',
            'status' => $order_info['Ostatus'] ?? 'pending'
        ];
        
        // Add discount information if available from view_orders
        if (!empty($order_info['discount_code'])) {
            $order_details['discount_code'] = $order_info['discount_code'];
            $order_details['discount_type'] = $order_info['discount_type'];
            $order_details['discount_description'] = $order_info['discount_description'] ?? '';
            
            if ($order_info['discount_type'] === 'percentage') {
                $order_details['discount_percentage'] = (float)($order_info['discount_percentage'] ?? 0);
            } else {
                $order_details['discount_value'] = (float)($order_info['discount_value'] ?? 0);
            }
        }
        
        // Extract first name safely
        $customer_name = trim($order_info['customer_name'] ?? 'Customer');
        $name_parts = explode(' ', $customer_name);
        $first_name = $name_parts[0];
        
        return [
            'customer_email' => trim($order_info['email'] ?? ''),
            'customer_name' => $first_name,
            'order_details' => $order_details
        ];
        
    } catch (Exception $e) {
        error_log("Error getting order details for email: " . $e->getMessage());
        return null;
    }
}

// Function to validate email address
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// استدعاء الإجراء المخزن CreateOrder
try {
    // Check if connection exists and is valid
    if (!isset($connection) || !$connection) {
        throw new Exception("Database connection not available");
    }
    
    // Start transaction for better error handling
    $connection->autocommit(false);
    
    // تحضير استدعاء الإجراء المخزن
    $stmt = $connection->prepare("CALL CreateOrder(?, ?, ?, @order_id)");
    if (!$stmt) {
        throw new Exception("Failed to prepare statement: " . $connection->error);
    }
    
    $stmt->bind_param("iss", $customer_id, $payment_method, $discount_code);
    
    // تنفيذ الإجراء
    if (!$stmt->execute()) {
        $stmt->close();
        throw new Exception("Failed to execute procedure: " . $stmt->error);
    }
    $stmt->close();
    
    // استرجاع معرف الطلب
    $result = $connection->query("SELECT @order_id as order_id");
    if (!$result) {
        throw new Exception("Failed to get order ID: " . $connection->error);
    }
    
    $row = $result->fetch_assoc();
    $result->close();
    
    $order_id = $row['order_id'] ?? null;
    
    if (!$order_id || $order_id <= 0) {
        throw new Exception("Invalid order ID returned from procedure. Order may not have been created.");
    }
    
    // Commit transaction
    $connection->commit();
    
    // Send order confirmation email
    $email_sent = false;
    $email_error = null;
    
    try {
        // Get order details for email
        $email_data = getOrderDetailsForEmail($connection, $order_id);
        
        if ($email_data && !empty($email_data['customer_email']) && isValidEmail($email_data['customer_email'])) {
            // Create email service instance
            if (class_exists('EmailService')) {
                $emailService = new EmailService();
                
                // Send order confirmation email
                $email_result = $emailService->sendOrderConfirmationEmail(
                    $email_data['customer_email'],
                    $email_data['customer_name'],
                    $order_id,
                    $email_data['order_details']
                );
                
                $email_sent = $email_result['success'] ?? false;
                if (!$email_sent) {
                    $email_error = $email_result['message'] ?? 'Unknown email error';
                    error_log("Failed to send order confirmation email: " . $email_error);
                }
            } else {
                $email_error = "EmailService class not found";
                error_log($email_error);
            }
        } else {
            $email_error = "Could not retrieve valid order details or customer email for notification";
            error_log($email_error . " - Email data: " . json_encode($email_data));
        }
    } catch (Exception $e) {
        $email_error = "Email service error: " . $e->getMessage();
        error_log($email_error);
    }
    
    // Clear cart after successful order
    if (isset($_SESSION['total_items'])) {
        $_SESSION['total_items'] = 0;
    }
    
    // Clear any cart-related session data
    if (isset($_SESSION['cart'])) {
        unset($_SESSION['cart']);
    }
    
    // إرجاع استجابة نجاح with email status
    $response = [
        'status' => 'success',
        'message' => 'Order created successfully',
        'order_id' => (int)$order_id,
        'email_sent' => $email_sent
    ];
    
    // Add email error to response if there was an issue (for debugging purposes)
    if (!$email_sent && $email_error) {
        $response['email_error'] = $email_error;
        $response['debug_info'] = 'Check server logs for detailed email error information';
    }
    
    http_response_code(200);
    echo json_encode($response);
    
} catch (Exception $e) {
    // Rollback transaction on error
    if (isset($connection) && $connection) {
        $connection->rollback();
    }
    
    // Log the error for debugging
    error_log("Order creation error: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    
    // إرجاع رسالة الخطأ
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'error_code' => 'ORDER_CREATION_FAILED'
    ]);
} finally {
    // Restore autocommit
    if (isset($connection) && $connection) {
        $connection->autocommit(true);
    }
}

// إغلاق الاتصال بقاعدة البيانات
if (isset($connection) && $connection) {
    $connection->close();
}
?>