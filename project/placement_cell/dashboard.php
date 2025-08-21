<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Access denied!!! Please LOGIN Again.");
}

include '../config/connection.php';


// Fetch counts from the database
$jobCount = $studentCount = $applicationCount = 0;

// Total Jobs Posted
$jobQuery = $conn->query("SELECT COUNT(*) AS total FROM cp_jobs");
if ($jobQuery && $jobRow = $jobQuery->fetch_assoc()) {
    $jobCount = $jobRow['total'];
}

// Total Students
$studentQuery = $conn->query("SELECT COUNT(*) AS total FROM cp_users WHERE role = 'student'");
if ($studentQuery && $studentRow = $studentQuery->fetch_assoc()) {
    $studentCount = $studentRow['total'];
}

// Applications Received
$appQuery = $conn->query("SELECT COUNT(*) AS total FROM cp_applications");
if ($appQuery && $appRow = $appQuery->fetch_assoc()) {
    $applicationCount = $appRow['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">

</head>
<body>

<!-- Top Navbar -->
<nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="/project/placement_cell/dashboard.php">Admin Panel</a>
        <div class="text-white">Welcome <?= htmlspecialchars($_SESSION['user']['name']) ?></div>
        <a href="../logout.php" class="btn btn-outline-light">Logout</a>
    </div>
</nav>

<div id="layoutSidenav">
    <?php include('../shared/sidebar.php'); ?>

    <!-- Main Content -->
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h2 class="mt-4">📊 Admin Dashboard</h2>
                <p>Welcome to the admin dashboard!</p>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="card text-white bg-primary">
                            <div class="card-body">
                                <h5 class="card-title">Total Jobs Posted</h5>
                                <p class="card-text fs-4"><?= $jobCount ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card text-white bg-success">
                            <div class="card-body">
                                <h5 class="card-title">Total Students</h5>
                                <p class="card-text fs-4"><?= $studentCount ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card text-white bg-info">
                            <div class="card-body">
                                <h5 class="card-title">Applications Received</h5>
                                <p class="card-text fs-4"><?= $applicationCount ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="text-center">
            <div class="container">
                <p class="mb-0">© <?= date("Y") ?> Admin Panel</p>
            </div>
        </footer>
    </div>
</div>

</body>
</html>
