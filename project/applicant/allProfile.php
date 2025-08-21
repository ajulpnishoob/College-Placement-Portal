<?php
session_start();
include '../config/connection.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    die("Access denied.");
}

$user = $_SESSION['user'];
$user_id = $user['id'];

// Fetch total number of companies
$totalCompanies = $conn->query("SELECT COUNT(*) AS total FROM cp_jobs")->fetch_assoc()['total'];

// Get eligible companies for this student
$eligibleQuery = "SELECT COUNT(*) AS eligible FROM cp_jobs 
    WHERE FIND_IN_SET('{$user['department']}', eligible_departments) 
    AND FIND_IN_SET('{$user['batch']}', eligible_batches) 
    AND min_cgpa <= {$user['cgpa']}";
$eligible = $conn->query($eligibleQuery)->fetch_assoc()['eligible'];

// Get number of jobs student applied for
$applied = $conn->query("SELECT COUNT(*) AS applied FROM cp_applications WHERE user_id=$user_id")->fetch_assoc()['applied'];

// Non-eligible companies
$nonEligible = $totalCompanies - $eligible;

// Not applied but eligible
$notApplied = max($eligible - $applied, 0);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">

    
</head>
<body>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8 offset-md-2 profile-card">
            <h3 class="mb-3">🎓 Academic Profile</h3>
            <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
            <p><strong>Department:</strong> <?= htmlspecialchars($user['department']) ?></p>
            <p><strong>Batch:</strong> <?= htmlspecialchars($user['batch']) ?></p>
            <p><strong>CGPA:</strong> <?= htmlspecialchars($user['cgpa']) ?></p>
            <p><strong>Resume:</strong> <a href="../<?= $user['resume_link'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">View Resume</a></p>
            <a href="edit_profile.php" class="btn btn-warning mt-3">✏️ Edit Profile</a>
        </div>
    </div>

    <div class="row text-center g-4">
        <div class="col-md-3">
            <div class="stats-card">
                <h5>Total Companies</h5>
                <p class="display-6"><?= $totalCompanies ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h5>Eligible Profiles</h5>
                <p class="display-6"><?= $eligible ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h5>Applied Profiles</h5>
                <p class="display-6"><?= $applied ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h5>Not Applied</h5>
                <p class="display-6"><?= $notApplied ?></p>
            </div>
        </div>
        <div class="col-md-3 mt-4">
            <div class="stats-card">
                <h5>Non-Eligible Profiles</h5>
                <p class="display-6"><?= $nonEligible ?></p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
