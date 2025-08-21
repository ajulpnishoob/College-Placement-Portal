<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

// Store user and role in variables for easier access
$user = $_SESSION['user'];
$role = $_SESSION['user']['role'];

/**
 * Optional role enforcement:
 * You can use this function to restrict access to a specific role.
 *
 * Example usage:
 * require_role('admin'); // Only allows admin users
 */
function require_role($required_role) {
    global $role;
    if ($role !== $required_role) {
        if ($role === 'admin') {
            header("Location: ../admin/dashboard.php");
        } elseif ($role === 'student') {
            header("Location: ../student/dashboard.php");
        } else {
            header("Location: ../login.php");
        }
        exit;
    }
}
?>
