<?php
$host = 'localhost';
$connection   = 'placementdb';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $connection);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>