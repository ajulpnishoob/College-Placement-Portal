<?php
session_start();
include '../config/connection.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    die("Access denied.");
}

$user_id = $_SESSION['user']['id'];

// Fetch user info from the database
$stmt = $conn->prepare("SELECT * FROM cp_users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light" class="sb-nav-fixed">

<?php include('../shared/navbar_student.php'); ?>
<div id="layoutSidenav">
    <?php include('../shared/sidebar_student.php'); ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">👤 My Profile</h4>
                    </div>
                    <div class="card-body">
                        <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                        <p><strong>Department:</strong> <?= htmlspecialchars($user['department']) ?></p>
                        <p><strong>Batch:</strong> <?= htmlspecialchars($user['batch']) ?></p>
                        <p><strong>CGPA:</strong> <?= htmlspecialchars($user['cgpa']) ?></p>
                        <p><strong>Resume:</strong>
                            <?php if (!empty($user['resume_link'])): ?>
                                <a href="../<?= htmlspecialchars($user['resume_link']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">View Resume</a>
                            <?php else: ?>
                                <span class="text-muted">No resume uploaded</span>
                            <?php endif; ?>
                        </p>
                        <a href="edit_profile.php" class="btn btn-warning">✏️ Edit Profile</a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>
