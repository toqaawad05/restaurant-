<?php
$total_customers = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as total FROM view_customers"))['total'];
$total_categories = mysqli_fetch_assoc(mysqli_query($connection,"SELECT COUNT(*) as total FROM view_category"))['total'];
$total_products = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as total FROM view_products"))['total'];
$total_orders = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as total FROM view_orders "))['total'];
$total_revenue = mysqli_fetch_assoc(mysqli_query($connection, "SELECT SUM(total_amount) as total FROM view_orders WHERE ostatus='Delivered'"))['total'];
?>