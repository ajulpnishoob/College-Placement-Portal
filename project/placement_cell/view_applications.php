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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $status = $_POST['status'];
    $app_id = $_POST['application_id'];
    $stmt = $conn->prepare("UPDATE cp_applications SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $app_id);
    $stmt->execute();
}

$res = $conn->query("SELECT a.id as app_id, u.name, u.email, u.resume_link, a.status 
                     FROM cp_applications a 
                     JOIN cp_users u ON a.user_id = u.id 
                     WHERE a.job_id = $job_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Applications for Job #<?= $job_id ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">

</head>
<body>

<?php include '../shared/nav_admin.php'; ?>

<div id="layoutSidenav">
    <?php include '../shared/sidebar.php'; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4 mt-4">
                <h2 class="mb-3">📄 Applications for Job ID: <?= $job_id ?></h2>

                <a href="download_applicants.php?job_id=<?= $job_id ?>" class="btn btn-outline-secondary mb-3">
                    ⬇️ Download CSV
                </a>

                <?php while ($row = $res->fetch_assoc()): ?>
                    <div class="app-card">
                        <h5><?= htmlspecialchars($row['name']) ?></h5>
                        <p><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></p>
                        <p>
                            <strong>Resume:</strong>
                            <a href="../<?= $row['resume_link'] ?>" target="_blank" class="btn btn-sm btn-primary resume-btn">View Resume</a>
                        </p>
                        <form method="post" class="row g-2 align-items-center">
                            <div class="col-md-3">
                                <select name="status" class="form-select">
                                    <option value="applied" <?= $row['status']=='applied' ? 'selected' : '' ?>>Applied</option>
                                    <option value="shortlisted" <?= $row['status']=='shortlisted' ? 'selected' : '' ?>>Shortlisted</option>
                                    <option value="rejected" <?= $row['status']=='rejected' ? 'selected' : '' ?>>Rejected</option>
                                </select>
                            </div>
                            <input type="hidden" name="application_id" value="<?= $row['app_id'] ?>">
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-success w-100">Update</button>
                            </div>
                        </form>
                    </div>
                <?php endwhile; ?>
            </div>
        </main>

        <?php include '../shared/footer.php'; ?>
    </div>
</div>

</body>
</html>
