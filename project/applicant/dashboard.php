<?php

session_start();

// Prevent page caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

include '../config/connection.php';
include '../shared/navbar_student.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    die("Access denied!!! Please LOGIN Again");
}

$user = $_SESSION['user'];
$user_id = $user['id'];

// Job Stats
$totalJobs = $conn->query("SELECT COUNT(*) AS total FROM cp_jobs")->fetch_assoc()['total'];
$eligibleJobs = $conn->query("SELECT COUNT(*) AS eligible FROM cp_jobs WHERE FIND_IN_SET('{$user['department']}', eligible_departments) AND FIND_IN_SET('{$user['batch']}', eligible_batches) AND min_cgpa <= {$user['cgpa']}")->fetch_assoc()['eligible'];
$appliedJobs = $conn->query("SELECT COUNT(*) AS applied FROM cp_applications WHERE user_id = $user_id")->fetch_assoc()['applied'];
$nonEligibleJobs = $conn->query("SELECT COUNT(*) AS non_eligible FROM cp_jobs WHERE NOT (FIND_IN_SET('{$user['department']}', eligible_departments) AND FIND_IN_SET('{$user['batch']}', eligible_batches) AND min_cgpa <= {$user['cgpa']})")->fetch_assoc()['non_eligible'];
$notApplied = $eligibleJobs - $appliedJobs;

// Applications List
$cp_applications = $conn->query("SELECT j.title, j.company, a.status FROM cp_applications a JOIN cp_jobs j ON a.job_id = j.id WHERE a.user_id = $user_id");

// Jobs for card display
$jobs = $conn->query("SELECT * FROM cp_jobs WHERE deadline >= CURDATE()");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">


    
</head>
<body>

    <!-- Sidebar -->
    <div class="sb-sidenav d-flex flex-column p-3">
        <h4 class="text-white mb-4">Student Portal</h4>
        <a href="../applicant/dashboard.php" class="nav-link mb-3 active">
            <i class="bi bi-house-door"></i> 📊 Dashboard
        </a>
        <h5 class="text-white mt-4">Profile Management</h5>
        <a href="../applicant/view_profile.php" class="nav-link mb-3">
            <i class="bi bi-person"></i> View Profile
        </a>
        <a href="../applicant/edit_profile.php" class="nav-link mb-3">
            <i class="bi bi-pencil-square"></i> Edit Profile
        </a>
        <h5 class="text-white mt-4">Job Opportunities</h5>
        <a href="../applicant/new_job.php" class="nav-link mb-3">
            <i class="bi bi-briefcase"></i> Job Listings
        </a>
        <a href="../logout.php" class="nav-link mt-auto text-danger">
            <i class="bi bi-door-closed"></i> 🚪 Logout
        </a>
    </div>

    <!-- Main Content Area with margin to accommodate sidebar -->
    <div class="container-fluid" style="margin-left: 260px;">
        <h2 class="mb-4">👋 Welcome, <?= htmlspecialchars($user['name']) ?>!</h2>

        <!-- Profile Info + Job Stats -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="stat-card">
                            <h6>Total Companies</h6>
                            <h4><?= $totalJobs ?></h4>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card">
                            <h6>Eligible Jobs</h6>
                            <h4><?= $eligibleJobs ?></h4>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card">
                            <h6>Applied Jobs</h6>
                            <h4><?= $appliedJobs ?></h4>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card">
                            <h6>Not Applied</h6>
                            <h4><?= max($notApplied, 0) ?></h4>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="stat-card">
                            <h6>Non-Eligible Jobs</h6>
                            <h4><?= $nonEligibleJobs ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Job Applications Section -->
    <div class="container mt-5">
        <h3 class="mb-4">Your Job Applications Status</h3>
        <div class="d-flex justify-content-end">
            <div class="table-responsive" style="max-width: 1200px;">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($application = $cp_applications->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($application['title']) ?></td>
                                <td><?= htmlspecialchars($application['company']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $application['status'] == 'accepted' ? 'success' : ($application['status'] == 'rejected' ? 'danger' : 'warning') ?>">
                                        <?= ucfirst($application['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer class="text-center">
        <p>© 2025 Student Portal</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
