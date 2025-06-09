<?php

include "../connection/config.php"; // Verify this path is correct
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');

// Check login
if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}


// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid method']);
    exit();
}

$action = $_POST['action'] ?? '';
$customer_id = $_SESSION['customer_id'];

if (!$action || !$customer_id || $customer_id != $_SESSION['customer_id']) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Handle actions
if ($action === 'update_contact') {
    // Validate phone/email
    $phone = filter_input(INPUT_POST, 'phone');
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    if (!$phone || !$email) {
        echo json_encode(['success' => false, 'message' => 'Missing fields']);
        exit();
    }

    // Update contact info
    $stmt = $connection->prepare("UPDATE Customer SET phone = ?, email = ? WHERE customer_id = ?");
    $stmt->bind_param("ssi", $phone, $email, $customer_id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Updated']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Update error: ' . $connection->error]);
    }

} elseif ($action === 'update_address') {
    // Validate input
    $address = isset($_POST['address']) ? $_POST['address'] : '';
    $apt = isset($_POST['apt']) ? $_POST['apt'] : '';
    $city = isset($_POST['city']) ? $_POST['city'] : '';
    $state = isset($_POST['state']) ? $_POST['state'] : '';
    $postal_code = isset($_POST['postal_code']) ? $_POST['postal_code'] : '';
    $country = isset($_POST['country']) ? $_POST['country'] : '';
    
    if (empty($address) || empty($city) || empty($state) || empty($postal_code) || empty($country)) {
        echo json_encode([
            'success' => false,
            'message' => 'Address, city, state, postal code and country are required'
        ]);
        exit();
    }
    
    // Update customer address
    $query = "UPDATE Customer SET 
              address_street = ?, 
              address_apt_suite = ?, 
              address_city = ?, 
              address_state_province = ?, 
              address_postal_code = ?, 
              address_country = ? 
              WHERE customer_id = ?";
    
    $stmt = $connection->prepare($query);
    $stmt->bind_param("ssssssi", $address, $apt, $city, $state, $postal_code, $country, $customer_id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Shipping address updated successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Error updating shipping address: ' . $connection->error
        ]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Unknown action']);
}
?>