<?php
session_start();
include '../config/connection.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Access denied.");
}

if (!isset($_GET['job_id']) || !is_numeric($_GET['job_id'])) {
    die("Invalid job ID.");
}

$job_id = (int)$_GET['job_id'];

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="applicants_job_' . $job_id . '.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['Name', 'Email', 'Status', 'Resume Link']);

$stmt = $conn->prepare("SELECT u.name, u.email, a.status, u.resume_link
                        FROM cp_applications a
                        JOIN cp_users u ON a.user_id = u.id
                        WHERE a.job_id = ?");
$stmt->bind_param("i", $job_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['name'],
        $row['email'],
        $row['status'],
        $_SERVER['HTTP_HOST'] . '/' . $row['resume_link']
    ]);
}

fclose($output);
exit;
