<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include '../connection/config.php'; // Ensures session is started safely

if (!isset($_SESSION['customer_id'])) {
    $_SESSION['alert'] = "Login required.";
    header("Location: ../../login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];
$alert = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $party_size = $_POST['party_size'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';

    if (empty($party_size) || empty($date) || empty($time)) {
        $alert = "All fields are required.";
    } else {
        $guest_count = (int)$party_size;
        $time = date("H:i:s", strtotime($time));

        try {
            $connection->begin_transaction();

            $stmt = $connection->prepare("CALL GetAvailableTables(?, ?)");
            $stmt->bind_param("ss", $date, $time);
            $stmt->execute();
            $result = $stmt->get_result();

            // Clear any extra result sets
            $stmt->next_result();

            if ($row = $result->fetch_assoc()) {
                $table_number = $row['table_number'];

                // Book the table
                $stmt = $connection->prepare("CALL BookTable(?, ?, ?, ?, ?)");
                $stmt->bind_param("iisss", $customer_id, $table_number, $date, $time, $guest_count);
                if ($stmt->execute()) {
                    $connection->commit();
                    $alert = "Table $table_number booked successfully!";
                } else {
                    throw new Exception("Booking failed: " . $stmt->error);
                }
            } else {
                throw new Exception("No tables available for the selected time.");
            }
        } catch (Exception $e) {
            $connection->rollback();
            $alert = "Error: " . $e->getMessage();
        }
    }

    $_SESSION['alert'] = $alert;
    header("Location: ../../index.php");
    exit;
}
?>