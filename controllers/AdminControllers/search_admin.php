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
    session_start();

    // Check if admin is logged in
    if (!isset($_SESSION['Admin_email']) || $_SESSION['Admin_role_id'] != 1) {
        echo json_encode(['error' => 'Unauthorized access']);
        exit();
    }

    // Get search term
    $searchTerm = isset($_GET['term']) ? $_GET['term'] : '';

    if (empty($searchTerm) || strlen($searchTerm) < 1) { // Changed from 2 to 1
        echo json_encode([]);
        exit();
    }

    // Special handling for # searches (for order_id and booking_id)
    $isIdSearch = false;
    $idSearchValue = '';
    
    if (substr($searchTerm, 0, 1) === '#' && strlen($searchTerm) > 1) {
        $isIdSearch = true;
        $idSearchValue = substr($searchTerm, 1); // Remove the # character
        // Don't add % for ID searches to ensure exact matches
        $idSearchValue = mysqli_real_escape_string($connection, $idSearchValue);
    }
    
    // Prepare search term for SQL (for regular searches)
    $searchTerm = '%' . mysqli_real_escape_string($connection, $searchTerm) . '%';

    // Initialize results array
    $results = [];

    // Search in products
    $query = "SELECT 
                'products' AS section,
                product_id AS id,
                Pname AS name,
                CONCAT('Product: ', Pname) AS display_text,
                'Product' AS type,
                Pdescription AS description,
                price AS price,
                image_url AS image,
                category_id AS category_id
              FROM Product 
              WHERE Pname LIKE ? OR Pdescription LIKE ?
              LIMIT 5";

    $stmt = $connection->prepare($query);
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }

    // Search in categories
    $query = "SELECT 
                'categories' AS section,
                category_id AS id,
                Caname AS name,
                CONCAT('Category: ', Caname) AS display_text,
                'Category' AS type,
                Cicon AS icon
              FROM Category 
              WHERE Caname LIKE ?
              LIMIT 5";

    $stmt = $connection->prepare($query);
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }

    // Search in customers
    $query = "SELECT 
                'customers' AS section,
                customer_id AS id,
                CONCAT(first_name, ' ', last_name) AS name,
                CONCAT('Customer: ', first_name, ' ', last_name, ' (', email, ')') AS display_text,
                'Customer' AS type,
                email AS email,
                phone AS phone,
                profile_picture AS profile_picture,
                address_city AS city,
                address_country AS country
              FROM Customer 
              WHERE first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR phone LIKE ? OR customer_id LIKE ?
              LIMIT 5";

    $stmt = $connection->prepare($query);
    $stmt->bind_param("sssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }

    // Search in orders
    if ($isIdSearch) {
        // Exact ID search for orders
        $query = "SELECT 
                    'orders' AS section,
                    o.order_id AS id,
                    CONCAT('#', o.order_id) AS name,
                    CONCAT('Order #', o.order_id, ' - ', o.Ostatus) AS display_text,
                    'Order' AS type,
                    o.Ostatus AS status,
                    o.order_date AS order_date,
                    o.total_amount AS total_amount,
                    c.first_name AS customer_first_name,
                    c.last_name AS customer_last_name,
                    c.email AS customer_email
                  FROM orders o
                  JOIN Customer c ON o.customer_id = c.customer_id
                  WHERE o.order_id = ?
                  LIMIT 5";

        $stmt = $connection->prepare($query);
        $stmt->bind_param("s", $idSearchValue);
    } else {
        // Regular search for orders
        $query = "SELECT 
                    'orders' AS section,
                    o.order_id AS id,
                    CONCAT('#', o.order_id) AS name,
                    CONCAT('Order #', o.order_id, ' - ', o.Ostatus) AS display_text,
                    'Order' AS type,
                    o.Ostatus AS status,
                    o.order_date AS order_date,
                    o.total_amount AS total_amount,
                    c.first_name AS customer_first_name,
                    c.last_name AS customer_last_name,
                    c.email AS customer_email
                  FROM orders o
                  JOIN Customer c ON o.customer_id = c.customer_id
                  WHERE o.order_id LIKE ? OR o.Ostatus LIKE ?
                  LIMIT 5";

        $stmt = $connection->prepare($query);
        $stmt->bind_param("ss", $searchTerm, $searchTerm);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }

    // Search in table bookings
    if ($isIdSearch) {
        // Exact ID search for bookings
        $query = "SELECT 
                    'tableBookings' AS section,
                    tb.booking_id AS id,
                    CONCAT('#', tb.booking_id) AS name,
                    CONCAT('Booking #', tb.booking_id, ' - ', tb.booking_status) AS display_text,
                    'Booking' AS type,
                    tb.booking_status AS status,
                    tb.booking_date AS booking_date,
                    tb.booking_time AS booking_time,
                    tb.table_number AS table_number,
                    tb.number_of_guests AS number_of_guests,
                    c.first_name AS customer_first_name,
                    c.last_name AS customer_last_name,
                    c.email AS customer_email
                  FROM TableBooking tb
                  JOIN Customer c ON tb.customer_id = c.customer_id
                  WHERE tb.booking_id = ?
                  LIMIT 5";

        $stmt = $connection->prepare($query);
        $stmt->bind_param("s", $idSearchValue);
    } else {
        // Regular search for bookings
        $query = "SELECT 
                    'tableBookings' AS section,
                    tb.booking_id AS id,
                    CONCAT('#', tb.booking_id) AS name,
                    CONCAT('Booking #', tb.booking_id, ' - ', tb.booking_status) AS display_text,
                    'Booking' AS type,
                    tb.booking_status AS status,
                    tb.booking_date AS booking_date,
                    tb.booking_time AS booking_time,
                    tb.table_number AS table_number,
                    tb.number_of_guests AS number_of_guests,
                    c.first_name AS customer_first_name,
                    c.last_name AS customer_last_name,
                    c.email AS customer_email
                  FROM TableBooking tb
                  JOIN Customer c ON tb.customer_id = c.customer_id
                  WHERE tb.booking_id LIKE ? OR tb.booking_status LIKE ?
                  LIMIT 5";

        $stmt = $connection->prepare($query);
        $stmt->bind_param("ss", $searchTerm, $searchTerm);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }

    // Return results as JSON
    echo json_encode($results);
} catch (Exception $e) {
    // Return error as JSON instead of letting PHP show an error
    echo json_encode(['error' => 'An error occurred during search: ' . $e->getMessage()]);
}

// End output buffering and send
ob_end_flush();
?>