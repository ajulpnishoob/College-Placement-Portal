<?php
session_start();
include '../config/connection.php';

// Restrict access to admins only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Access denied.");
}

// Fetch jobs with applicant count
$sql = "SELECT j.*, COUNT(a.id) AS applicant_count
        FROM cp_jobs j
        LEFT JOIN cp_applications a ON j.id = a.job_id
        GROUP BY j.id
        ORDER BY j.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Posted Jobs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="sb-nav-fixed">

<?php include '../shared/nav_admin.php'; ?>

<div id="layoutSidenav">
    <?php include '../shared/sidebar.php'; ?> <!-- Sidebar -->

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4 mt-4">
                <h2 class="mb-4 text-center">📋 Posted Jobs</h2>

                <?php while ($job = $result->fetch_assoc()): ?>
                    <div class="card mb-4 shadow-sm rounded-4 p-3">
                        <h5><?= htmlspecialchars($job['title']) ?> at <?= htmlspecialchars($job['company']) ?></h5>
                        <p><?= nl2br(htmlspecialchars($job['description'])) ?></p>
                        <ul>
                            <li><strong>Salary:</strong> <?= $job['salary'] ?></li>
                            <li><strong>Departments:</strong> <?= $job['eligible_departments'] ?></li>
                            <li><strong>Batches:</strong> <?= $job['eligible_batches'] ?></li>
                            <li><strong>Minimum CGPA:</strong> <?= $job['min_cgpa'] ?></li>
                            <li><strong>Deadline:</strong> <?= $job['deadline'] ?></li>
                            <li><strong>Applicants:</strong> <?= $job['applicant_count'] ?></li>
                        </ul>

                        <div class="d-flex gap-2 mt-3">
                            <a href="view_applications.php?job_id=<?= $job['id'] ?>" class="btn btn-sm btn-primary px-3 py-2">View Applicants</a>
                            <a href="edit_job.php?job_id=<?= $job['id'] ?>" class="btn btn-sm btn-warning px-3 py-2">Edit Job</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </main>

        <?php include '../shared/footer.php'; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
