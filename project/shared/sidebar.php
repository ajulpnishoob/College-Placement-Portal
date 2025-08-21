

<head>
    <!-- Include Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Include Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">

   
</head>

<body>
    <div id="layoutSidenav">
        <!-- Sidebar -->
        <div class="sb-sidenav d-flex flex-column p-3">
            <h4 class="text-white mb-4">Admin Portal</h4>

            <!-- Dashboard Section -->
            <a href="../placement_cell/dashboard.php" class="nav-link mb-3">
                <i class="bi bi-house-door"></i> 📊 Dashboard
            </a>

            <!-- Profile Section -->
            <h5 class="text-white mt-4">Profile Management</h5>
            <a href="../placement_cell/register.php" class="nav-link mb-3">
                <i class="bi bi-person"></i> Create Profile
            </a>

             <a href="../placement_cell/view_user.php" class="nav-link mb-3">
                <i class="bi bi-person"></i> View Profile
            </a>

            <a href="../placement_cell/job_posting.php" class="nav-link mb-3">
                <i class="bi bi-pencil-square"></i> Post new Job
            </a>
         
            <a href="../placement_cell/view_posted_jobs.php" class="nav-link mb-3">
                <i class="bi bi-briefcase"></i> View posted jobs
            </a>


            <a href="../placement_cell/approval.php" class="nav-link mb-3">
                <i class="bi bi-briefcase"></i> Pending Approvals
            </a>

            <!-- Logout Section -->
            <a href="../logout.php" class="nav-link mt-auto text-danger">
                <i class="bi bi-door-closed"></i> 🚪 Logout
            </a>
        </div>
    </div>
</body>
