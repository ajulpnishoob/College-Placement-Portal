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
            <h4 class="text-white mb-4">Student Portal</h4>

            <!-- Dashboard Section -->
            <a href="../applicant/dashboard.php" class="nav-link mb-3">
                <i class="bi bi-house-door"></i> 📊 Dashboard
            </a>

            <!-- Profile Section -->
            <h5 class="text-white mt-4">Profile Management</h5>
            <a href="../applicant/view_profile.php" class="nav-link mb-3">
                <i class="bi bi-person"></i> View Profile
            </a>
            <a href="../applicant/edit_profile.php" class="nav-link mb-3">
                <i class="bi bi-pencil-square"></i> Edit Profile
            </a>

            <!-- Jobs Section -->
            <h5 class="text-white mt-4">Job Opportunities</h5>
         
            <a href="../applicant/new_job.php" class="nav-link mb-3">
                <i class="bi bi-briefcase"></i> Job Listings
            </a>

            <!-- Logout Section -->
            <a href="../logout.php" class="nav-link mt-auto text-danger">
                <i class="bi bi-door-closed"></i> 🚪 Logout
            </a>
        </div>
    </div>
</body>
