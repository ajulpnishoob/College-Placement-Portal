<?php
session_start();

// Allow only logged-in admin users
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../placement_cell/register_user.php");
    exit();
}

include '../config/connection.php';
include '../shared/nav_admin.php'; // Top navbar
?>

