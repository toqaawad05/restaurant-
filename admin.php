<?php

include "controllers/connection/config.php";
include "controllers/AdminControllers/delete_handler.php";
include "controllers/AdminControllers/counts.php";
if (!isset($_SESSION['Admin_email']) || $_SESSION['Admin_role_id'] != 1) {
    header('Location: controllers/AdminAuth/signAdminUI.php');
    exit();
}

$alert = "";
if (isset($_SESSION['alert'])) {
    $alert = $_SESSION['alert'];
    unset($_SESSION['alert']);
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include "./components/head.php" ?>
    <title>Restaurant Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="assets/css/darkMode.css" />
    <link rel="stylesheet" href="assets/AdminCss/tables.css">
    <link rel="stylesheet" href="assets/AdminCss/admin.css">
    <link rel="stylesheet" href="./assets/css/loader.css">
</head>
<body>
<div id="loader">
    <video autoplay muted loop playsinline id="loader-video">
        <source src="assets/imgs/home/0.webm" type="video/webm">
    </video>
    <h1 id="g">still loading..</h1>


</div>
    <div class="countiner">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <img src="assets/imgs/nav/logo6.png" alt="Logo">
                <div class="logo-text">
                    <h2>Dev Team</h2>
                    <p>Restaurant</p>
                </div>
            </div>
            <!-- في الشريط الجانبي -->
            <!-- <div class="search-box">
                <input type="text" placeholder= "Sections Search...." id="admin-search">
                <i class="fas fa-search"></i>
                <div class="search-results-dropdown" id="searchResultsDropdown"></div>
            </div> -->
            <div class="menu-links">
                <a href="javascript:void(0);" class="nav-link active" onclick="showSection('dashboard')">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="javascript:void(0);" class="nav-link" onclick="showSection('customers')">
                    <i class="fas fa-users"></i>
                    <span>Customers</span>
                </a>
                <a href="javascript:void(0);" class="nav-link" onclick="showSection('categories')">
                    <i class="fas fa-list-alt"></i>
                    <span>Categories</span>
                </a>
                <a href="javascript:void(0);" class="nav-link" onclick="showSection('products')">
                    <i class="fas fa-box-open"></i>
                    <span>Products</span>
                </a>
                <a href="javascript:void(0);" class="nav-link" onclick="showSection('orders')">
                    <i class="fas fa-receipt"></i>
                    <span>Orders</span>
                </a>
                <a href="javascript:void(0);" class="nav-link" onclick="showSection('tableBookings')">
                    <i class="fas fa-chair"></i>
                    <span>Table Bookings</span>
                </a>
                <a href="javascript:void(0);" class="nav-link" onclick="showSection('discounts')">
                    <i class="fas fa-tag"></i>
                    <span>Discounts</span>
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header with name on left and buttons on right -->
            
            <div class="count">
            <div class="search-box">
                    <input type="text" placeholder= "Sections Search...." id="admin-search">
                    <i class="fas fa-search"></i>
                    <div class="search-results-dropdown" id="searchResultsDropdown"></div>
                </div>
            <div class="header-container">
                <!-- <div class="search-box">
                    <input type="text" placeholder="Search across all sections..." id="admin-search">
                    <i class="fas fa-search"></i>
                </div> -->
                
                <div class="header-left">
                    <h3>Welcome, <?php echo $_SESSION['Admin_name']; ?></h3>
                </div>
                <div class="header-right">
                    <label class="switch">
                        <input id="checkbox" type="checkbox" />
                        <span class="slider">
                        <!-- <span class="material-icons sun-icon">wb_sunny</span>
                        <span class="material-icons moon-icon">mode_night</span> -->
                        <i class="fas fa-sun sun-icon"></i>
                        <i class="fas fa-moon moon-icon"></i>
                        </span>
                    </label>
                    <a href="./controllers/AdminAuth/logout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="log-text">Logout</span>
                    </a>
                </div>
            </div>
            </div>
            
            <?php if (!empty($alert)) : ?>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'success',
                        title: '<?= addslashes($alert) ?>',
                        timer: 2500,
                        showConfirmButton: false
                    });
                });
            </script>
            <?php endif; ?>

            <?php
            $sections = [
                "dashboard"        => "Dashboard Section",
                "customers"        => "Customers Section",
                "categories"       => "Categories Section",
                "products"         => "Products Section",
                "orders"           => "Orders Section",
                "table-bookings"   => "Table Bookings Section",
                "discounts"   => "Discounts Section"
            ];

            foreach ($sections as $file => $title) {
                echo "<!-- $title -->\n";
                include "components/AdminIncludes/{$file}.php";
            }
            ?>
        </div>
    </div>

    <script src="./assets/js/loader.js"></script>
    <script src="assets/AdminJs/admin.js"></script>
    <script src="./assets/js/dark.js"></script>
    <script src="./assets/sweetalert2/sweetalert2.min.js"></script>
    <!-- إضافة ملف البحث المباشر -->
    <script src="assets/AdminJs/Adminsearch.js" defer></script>
</body>
</html>
