<?php
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Access denied.");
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
<body class="sb-nav-fixed">

<!-- Top Navbar -->
<nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="/project/placement_cell/dashboard.php">Admin Panel</a>
        <div class="text-white">Welcome  <?= htmlspecialchars($_SESSION['user']['name']) ?></div>
        <a href="../logout.php" class="btn btn-outline-light">Logout</a>
        
    </div>
</nav>

<div id="layoutSidenav">
    <!-- Sidebar -->
    <div class="sb-sidenav d-flex flex-column p-3">
        <h4 class="text-white mb-4">Core</h4>
        <a class="nav-link" href="/project/placement_cell/dashboard.php">📊 Dashboard</a>
        <h5 class="text-white mt-4">Management</h5>
        <a class="nav-link" href="/project/placement_cell/register.php">🧑‍🎓 Register Admin/Student</a>
        <a class="nav-link" href="/project/placement_cell/job_posting.php">📝 Post new job</a>
        <a class="nav-link" href="/project/placement_cell/view_posted_jobs.php">📂 View Posted Jobs</a>
        <a class="nav-link mt-auto" href="/project/logout.php">🚪 Logout</a>
    </div>

   
</div>

</body>
</html>
