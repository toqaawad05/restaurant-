<?php
session_start();
include '../connection/config.php';

// Check login
if (!isset($_SESSION['customer_id'])) {
    $_SESSION['alert'] = "You must be logged in to update your profile";
    header("Location: ../../profile.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];
$alert = "";
$updated_sections = [];

// Get current user data from DB
try {
    $stmt = $connection->prepare("SELECT * FROM view_customers WHERE customer_id = ?");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($user = $result->fetch_assoc()) {
        $current_first_name = $user['first_name'];
        $current_last_name = $user['last_name'];
        $current_email = $user['email'];
        $current_phone = $user['phone'] ?? '';
        $current_profile_picture = $user['profile_picture'];
    } else {
        throw new Exception("User not found");
    }
} catch (Exception $e) {
    $_SESSION['alert'] = "Database error: " . $e->getMessage();
    header("Location: ../../profile.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';

    // Validate required fields
    if (empty($first_name) || empty($last_name) || empty($email)) {
        $alert = "First name, last name, and email are required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $alert = "Invalid email format";
    } else {
        // ✅ Check if personal info has changed
        if (
            $first_name !== $current_first_name ||
            $last_name !== $current_last_name ||
            $email !== $current_email ||
            $phone !== $current_phone        ) {
            try {
                // Update personal info
                $stmt = $connection->prepare("CALL UpdatePersonalInfo(?, ?, ?, ?, ?)");
                $stmt->bind_param("issss", $customer_id, $first_name, $last_name, $email, $phone);
                if ($stmt->execute()) {
                    $updated_sections[] = "Personal information";
                    $_SESSION['customer_name'] = $first_name;
                } else {
                    throw new Exception("Failed to update personal info: " . $stmt->error);
                }
            } catch (Exception $e) {
                $alert = $e->getMessage();
            }
        }
    }

    // 🖼️ Handle image upload if present
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        // Use first name for folder
        $customer_name = htmlspecialchars($_POST['first_name'] ?? 'user');
        $safe_name = str_replace(' ', '_', $customer_name);
        $folder_name = "{$safe_name}_{$customer_id}";
        $base_dir = __DIR__ . "/../../assets/imgs/profile/";
        $upload_dir = $base_dir . $folder_name . '/';
        $relative_dir = "assets/imgs/profile/{$folder_name}/";

        if (!is_dir($upload_dir)) {
            if (!mkdir($upload_dir, 0777, true)) {
                $alert = "Failed to create upload directory";
            }
        }

        $image_name = uniqid() . '_' . basename($_FILES['avatar']['name']);
        $target_file = $upload_dir . $image_name;
        $relative_path = $relative_dir . $image_name;

        // Validate file type/size
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($imageFileType, $allowed_types)) {
            $alert = "Only JPG, JPEG, PNG, and GIF files are allowed.";
        } elseif ($_FILES['avatar']['size'] > 5000000) {
            $alert = "File size must be under 5MB.";
        } else {
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $target_file)) {
                try {
                    // Only update image path if it's changed
                    if ($relative_path !== $current_profile_picture) {
                        $stmt = $connection->prepare("CALL UpdateProfilePicture(?, ?)");
                        $stmt->bind_param("is", $customer_id, $relative_path);
                        if ($stmt->execute()) {
                            $_SESSION['profile_picture'] = $relative_path;
                            $updated_sections[] = "Profile picture";
                        } else {
                            throw new Exception("Failed to update profile picture: " . $stmt->error);
                        }
                    }
                } catch (Exception $e) {
                    $alert = "Error: " . $e->getMessage();
                }
            } else {
                $alert = "Error uploading file. Check permissions or file size.";
            }
        }
    }

    // Build final message
    if (!empty($updated_sections)) {
        $alert = implode(" and ", $updated_sections) . " updated successfully";
    } else {
        $alert = "No changes detected";
    }

    // Set alert and redirect
    $_SESSION['alert'] = $alert;
    header("Location: ../../profile.php");
    exit;
}
?>