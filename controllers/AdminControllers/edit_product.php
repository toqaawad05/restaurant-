<?php
session_start();
include "../../controllers/connection/config.php";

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
$product_id = intval($_POST['product_id']);
$name = trim($_POST['Pname']);
$price = floatval($_POST['price']);
$category = intval($_POST['category_id']);
$description = trim($_POST['Pdescription']);
$current_image = trim($_POST['current_image']); // الصورة الحالية

// التحقق من وجود تغييرات
$check_stmt = mysqli_prepare($connection, "SELECT Pname, Pdescription, price, image_url, category_id FROM Product WHERE product_id = ?");
mysqli_stmt_bind_param($check_stmt, "i", $product_id);
mysqli_stmt_execute($check_stmt);
$check_result = mysqli_stmt_get_result($check_stmt);
$current_data = mysqli_fetch_assoc($check_result);
mysqli_stmt_close($check_stmt);

// التحقق من وجود تغييرات في البيانات
$has_changes = false;
if ($current_data['Pname'] !== $name ||
    $current_data['Pdescription'] !== $description ||
    $current_data['price'] != $price ||
    $current_data['category_id'] != $category) {
    $has_changes = true;
}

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

// تهيئة متغير الصورة بالصورة الحالية
$image = $current_data['image_url'];

// رفع الصورة الجديدة إذا تم اختيارها
if (!empty($_FILES['image']['name'])) {
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $fileExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

    if (in_array($fileExtension, $allowedExtensions)) {
        $imageName = uniqid('img_', true) . '.' . $fileExtension;
        $uploadPath = $uploadDir . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
            // حذف الصورة القديمة إذا كانت موجودة
            if ($current_data['image_url'] && file_exists(dirname(__DIR__, 2) . '/' . $current_data['image_url'])) {
                unlink(dirname(__DIR__, 2) . '/' . $current_data['image_url']);
            }
            // حفظ مسار الصورة النسبي (للعرض في الموقع)
            $image = 'assets/imgs/category/' . $categoryName . '/' . $imageName;
            $has_changes = true;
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

// التحقق من تغيير مسار الصورة يدوياً
if ($current_data['image_url'] !== $image) {
    $has_changes = true;
}

// إذا لم تكن هناك تغييرات، إرجاع رسالة
if (!$has_changes) {
    $_SESSION['alert'] = 'ℹ️ No changes were made to the product.';
    header('Location: ../../admin.php');
    exit;
}

// تحديث المنتج في قاعدة البيانات باستخدام الإجراء المخزن
$stmt = mysqli_prepare($connection, "CALL EditProduct(?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, 'issdsi', $product_id, $name, $description, $price, $image, $category);
$success = mysqli_stmt_execute($stmt);

// فحص النجاح أو الفشل
if ($success) {
    $updateQuery = "UPDATE Product SET Pname = '$name', Pdescription = '$description', price = $price, image_url = '$image', category_id = $category WHERE product_id = $product_id";
    if (mysqli_query($connection, $updateQuery)) {
        $_SESSION['alert'] = "✅ Product updated successfully.";
        header("Location: ../../admin.php#products");
        exit;
    } else {
        echo "Error: " . mysqli_error($connection);
    }
} else {
    $_SESSION['alert'] = '❌ Error: ' . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
header('Location: ../../admin.php');
exit;
?>
