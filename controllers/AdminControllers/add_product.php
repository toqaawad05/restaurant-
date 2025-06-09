<?php
include "../../controllers/connection/config.php";
session_start();
// Check if admin is logged in
if (!isset($_SESSION['Admin_email']) || $_SESSION['Admin_role_id'] != 1) {
    header('Location: ../../controllers/AdminAuth/signAdminUI.php');
    exit();
}


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../admin.php");
    exit;
}

// تجهيز البيانات
$name = trim($_POST['Pname']);
$price = floatval($_POST['price']);
$category = intval($_POST['category_id']);
$description = trim($_POST['Pdescription']);
$image = null;

// جلب اسم التصنيف
$cat_stmt = mysqli_prepare($connection, "SELECT Caname FROM view_category WHERE category_id = ?");
mysqli_stmt_bind_param($cat_stmt, "i", $category);
mysqli_stmt_execute($cat_stmt);
$cat_result = mysqli_stmt_get_result($cat_stmt);
$cat_row = mysqli_fetch_assoc($cat_result);
$categoryName = strtolower(preg_replace("/[^a-zA-Z0-9]/", "_", $cat_row['Caname']));
mysqli_stmt_close($cat_stmt);

// مجلد رفع الصور (مسار فعلي)
$uploadDir = dirname(__DIR__, 2) . '/assets/imgs/category/' . $categoryName . '/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// رفع الصورة
if (!empty($_FILES['image']['name'])) {
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $fileExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

    if (in_array($fileExtension, $allowedExtensions)) {
        $imageName = uniqid('img_', true) . '.' . $fileExtension;
        $uploadPath = $uploadDir . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
            // حفظ مسار الصورة النسبي (للعرض في الموقع)
            $image = 'assets/imgs/category/' . $categoryName . '/' . $imageName;
        } else {
            $_SESSION['alert'] = '❌ Failed to upload the image.';
            header('Location: ../../admin.php');
            exit;
        }
    } else {
        $_SESSION['alert'] = '❌ Invalid image format. Allowed: jpg, jpeg, png, gif, webp.';
        header('Location: ../../admin.php');
        exit;
    }
}

// إدخال المنتج في قاعدة البيانات باستخدام الإجراء المخزن
$stmt = mysqli_prepare($connection, "CALL AddProduct(?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, 'ssdsi', $name, $description, $price, $image, $category);
$success = mysqli_stmt_execute($stmt);

// فحص النجاح أو الفشل
if ($success) {
    $_SESSION['alert'] = '✅ Product added successfully';
} else {
    $_SESSION['alert'] = '❌ Error: ' . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
header('Location: ../../admin.php');
exit;
?>
