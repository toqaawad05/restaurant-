<?php

// Process Order Deletion
if (isset($_GET['delete_order']) && !empty($_GET['delete_order'])) {
    $order_id = mysqli_real_escape_string($connection, $_GET['delete_order']);
    
    // First, check if order exists
    $check_query = mysqli_query($connection, "SELECT order_id FROM orders WHERE order_id = '$order_id'");
    if (mysqli_num_rows($check_query) > 0) {
        // Delete order items first (assuming you have an order_items table)
        mysqli_query($connection, "DELETE FROM OrderDetail WHERE order_id = '$order_id'");
        
        // Then delete the order
        $result = mysqli_query($connection, "DELETE FROM orders WHERE order_id = '$order_id'");
        
        if ($result) {
            $_SESSION['alert'] = "✅ Order deleted successfully.";
        } else {
            $_SESSION['alert'] = "❌ Failed to delete order: " . mysqli_error($connection);
        }
    } else {
        $_SESSION['alert'] = "⚠️ Order not found.";
    }
    header("Location: admin.php#orders");
    exit();
}

// Process Product Deletion
if (isset($_GET['delete_product']) && !empty($_GET['delete_product'])) {
    $product_id = mysqli_real_escape_string($connection, $_GET['delete_product']);
    
    // Check if product exists
    $check_query = mysqli_query($connection, "SELECT product_id, image_url FROM Product WHERE product_id = '$product_id'");
    if ($product = mysqli_fetch_assoc($check_query)) {
        // Delete the image file if it exists
        if (!empty($product['image_url']) && file_exists('../' . $product['image_url'])) {
            unlink('../' . $product['image_url']);
        }
        
        // Delete the product
        $result = mysqli_query($connection, "DELETE FROM Product WHERE product_id = '$product_id'");
        
        if ($result) {
            $_SESSION['alert'] = "✅ Product deleted successfully.";
        } else {
            $_SESSION['alert'] = "❌ Failed to delete product: " . mysqli_error($connection);
        }
    } else {
        $_SESSION['alert'] = "⚠️ Product not found.";
    }
    header("Location: admin.php#products");
    exit();
}

// Process Table Booking Deletion
if (isset($_GET['delete_booking']) && !empty($_GET['delete_booking'])) {
    $booking_id = mysqli_real_escape_string($connection, $_GET['delete_booking']);
    
    // Check if booking exists
    $check_query = mysqli_query($connection, "SELECT booking_id FROM TableBooking WHERE booking_id = '$booking_id'");
    if (mysqli_num_rows($check_query) > 0) {
        $result = mysqli_query($connection, "DELETE FROM TableBooking WHERE booking_id = '$booking_id'");
        
        if ($result) {
            $_SESSION['alert'] = "✅ Booking deleted successfully.";
        } else {
            $_SESSION['alert'] = "❌ Failed to delete booking: " . mysqli_error($connection);
        }
    } else {
        $_SESSION['alert'] = "⚠️ Booking not found.";
    }
    header("Location: admin.php#tableBookings");
    exit();
}

// Process Category Deletion
if (isset($_GET['delete_Category']) && !empty($_GET['delete_Category'])) {
    $category_id = mysqli_real_escape_string($connection, $_GET['delete_Category']);
    
    // Check if category exists
    $check_query = mysqli_query($connection, "SELECT category_id FROM Category WHERE category_id = '$category_id'");
    if (mysqli_num_rows($check_query) > 0) {
        // Check if category is used in products
        $product_check = mysqli_query($connection, "SELECT COUNT(*) as count FROM Product WHERE category_id = '$category_id'");
        $product_count = mysqli_fetch_assoc($product_check)['count'];
        
        if ($product_count > 0) {
            $_SESSION['alert'] = "⚠️ Cannot delete category: It is used by " . $product_count . " product(s). Remove all products in this category first.";
            header("Location: admin.php#categories");
            exit();
        }
        
        $result = mysqli_query($connection, "DELETE FROM Category WHERE category_id = '$category_id'");
        
        if ($result) {
            $_SESSION['alert'] = "✅ Category deleted successfully.";
        } else {
            $_SESSION['alert'] = "❌ Failed to delete category: " . mysqli_error($connection);
        }
    } else {
        $_SESSION['alert'] = "⚠️ Category not found.";
    }
    header("Location: admin.php#categories");
    exit();
}

// Process Customer Deletion
if (isset($_GET['delete_customer']) && !empty($_GET['delete_customer'])) {
    $customer_id = mysqli_real_escape_string($connection, $_GET['delete_customer']);
    
    // Check if customer exists
    $check_query = mysqli_query($connection, "SELECT customer_id FROM Customer WHERE customer_id = '$customer_id'");
    if (mysqli_num_rows($check_query) > 0) {
        // Check if customer has orders
        $order_check = mysqli_query($connection, "SELECT COUNT(*) as count FROM orders WHERE customer_id = '$customer_id'");
        $order_count = mysqli_fetch_assoc($order_check)['count'];
        
        // Check if customer has bookings
        $booking_check = mysqli_query($connection, "SELECT COUNT(*) as count FROM TableBooking WHERE customer_id = '$customer_id'");
        $booking_count = mysqli_fetch_assoc($booking_check)['count'];
        
        if ($order_count > 0 || $booking_count > 0) {
            $message = "⚠️ Cannot delete customer: ";
            if ($order_count > 0) {
                $message .= "Customer has " . $order_count . " order(s). ";
            }
            if ($booking_count > 0) {
                $message .= "Customer has " . $booking_count . " booking(s). ";
            }
            $message .= "Delete these records first.";
            
            $_SESSION['alert'] = $message;
            header("Location: admin.php#customers");
            exit();
        }
        
        $result = mysqli_query($connection, "DELETE FROM Customer WHERE customer_id = '$customer_id'");
        
        if ($result) {
            $_SESSION['alert'] = "✅ Customer deleted successfully.";
        } else {
            $_SESSION['alert'] = "❌ Failed to delete customer: " . mysqli_error($connection);
        }
    } else {
        $_SESSION['alert'] = "⚠️ Customer not found.";
    }
    header("Location: admin.php#customers");
    exit();
}

// Process Discount Deletion
if (isset($_GET['delete_discount']) && !empty($_GET['delete_discount'])) {
    try {
        $discount_id = (int)$_GET['delete_discount'];

        // Validate discount ID
        if ($discount_id <= 0) {
            throw new Exception("Invalid discount ID");
        }

        // Check if discount exists before deleting
        $check_stmt = mysqli_prepare($connection, "SELECT discount_id, discount_code FROM discount_management_view WHERE discount_id = ?");
        if (!$check_stmt) {
            throw new Exception("Database error: " . mysqli_error($connection));
        }

        mysqli_stmt_bind_param($check_stmt, "i", $discount_id);
        mysqli_stmt_execute($check_stmt);
        $check_result = mysqli_stmt_get_result($check_stmt);
        
        if (mysqli_num_rows($check_result) == 0) {
            throw new Exception("Discount not found");
        }

        $discount_info = mysqli_fetch_assoc($check_result);
        $discount_code = $discount_info['discount_code'];
        mysqli_stmt_close($check_stmt);

        // Prepare the stored procedure call
        $stmt = mysqli_prepare($connection, "CALL DeleteDiscount(?)");
        
        if (!$stmt) {
            throw new Exception("Database error: " . mysqli_error($connection));
        }

        // Bind parameters
        mysqli_stmt_bind_param($stmt, "i", $discount_id);

        // Execute the stored procedure
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Error deleting discount: " . mysqli_stmt_error($stmt));
        }

        // Get the result
        $result = mysqli_stmt_get_result($stmt);
        if ($result) {
            $row = mysqli_fetch_assoc($result);
            if ($row) {
                $message = $row['message'] ?? "Discount processed successfully!";
                $usage_count = $row['usage_count'] ?? 0;
                
                if ($usage_count > 0) {
                    $_SESSION['alert'] = "Discount '{$discount_code}' was deactivated (had {$usage_count} usage records)";
                } else {
                    $_SESSION['alert'] = "Discount '{$discount_code}' was deleted successfully!";
                }
            } else {
                $_SESSION['alert'] = "Discount '{$discount_code}' was processed successfully!";
            }
        } else {
            $_SESSION['alert'] = "Discount '{$discount_code}' was processed successfully!";
        }

        mysqli_stmt_close($stmt);

    } catch (Exception $e) {
        $_SESSION['error_message'] = $e->getMessage();
        error_log("Delete Discount Error: " . $e->getMessage());
    } catch (mysqli_sql_exception $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
        error_log("MySQL Error in Delete Discount: " . $e->getMessage());
    }

    // Redirect back to admin page with discounts section
    header("Location: admin.php#discounts");
    exit();
}

?>