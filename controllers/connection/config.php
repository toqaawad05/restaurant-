<?php
    $server = "localhost";
    $user = "root";
    $password = "";
    $db = "RestaurantDB2";

    $connection = new mysqli($server,$user,$password,$db);

    if (!$connection) {
        echo "The Error: " . $connection->errno;
        exit;
    }

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
?>