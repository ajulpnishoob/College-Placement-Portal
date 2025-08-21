<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    die("Access denied.");
}

include '../config/connection.php';

$user = $_SESSION['user'];

// Fetch jobs that haven't passed the deadline and where the student hasn't applied yet
$sql = "
    SELECT * FROM cp_jobs j 
    WHERE j.deadline >= CURDATE() 
    AND NOT EXISTS (
        SELECT 1 FROM cp_applications a 
        WHERE a.user_id = {$user['id']} 
        AND a.job_id = j.id
    )
";
$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard - Job Listings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../shared/styles.css" rel="stylesheet"> <!-- Optional custom CSS -->
    <link rel="stylesheet" href="../css/style.css">

</head>
<body class="sb-nav-fixed">

<?php include('../shared/navbar_student.php'); ?>

<div id="layoutSidenav">
    <?php include('../shared/sidebar_student.php'); ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-5">
                <h2 class="mb-4">🎓 Welcome, <?= htmlspecialchars($user['name']) ?>!</h2>
                <h4 class="mb-4">📋 Available Job Opportunities</h4>

                <?php if ($res->num_rows > 0): ?>
                    <?php while ($job = $res->fetch_assoc()):
                        $eligibleDepts = explode(',', $job['eligible_departments']);
                        $eligibleBatches = explode(',', $job['eligible_batches']);

                        $isEligible = in_array($user['department'], $eligibleDepts) &&
                                    in_array($user['batch'], $eligibleBatches) &&
                                    $user['cgpa'] >= $job['min_cgpa'];
                    ?>
                        <div class="job-card">
                            <h5><?= htmlspecialchars($job['title']) ?> at <?= htmlspecialchars($job['company']) ?></h5>
                            <p><?= nl2br(htmlspecialchars($job['description'])) ?></p>
                            <ul class="list-unstyled">
                                <li><strong>Salary:</strong> <?= htmlspecialchars($job['salary']) ?></li>
                                <li><strong>Deadline:</strong> <?= htmlspecialchars($job['deadline']) ?></li>
                                <li><strong>Eligibility:</strong> <?= $job['eligible_departments'] ?> | <?= $job['eligible_batches'] ?> | Min CGPA: <?= $job['min_cgpa'] ?></li>
                            </ul>
                            <?php if ($isEligible): ?>
                                <a href="apply.php?job_id=<?= $job['id'] ?>" class="btn btn-success">Apply</a>
                            <?php else: ?>
                                <button class="btn btn-secondary disabled-btn">Not Eligible</button>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No new jobs available or you've already applied for all of them.</p>
                <?php endif; ?>
            </div>
        </main>

        <?php include('../shared/footer.php'); ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
