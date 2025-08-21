<?php
session_start();
include '../config/connection.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Access denied.");
}

if (!isset($_GET['job_id'])) {
    die("Job ID not specified.");
}

$job_id = $_GET['job_id'];
$job = $conn->query("SELECT * FROM cp_jobs WHERE id = $job_id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $company = $_POST['company'];
    $description = $_POST['description'];
    $salary = $_POST['salary'];
    $departments = implode(',', $_POST['departments']);
    $batches = implode(',', $_POST['batches']);
    $min_cgpa = $_POST['min_cgpa'];
    $deadline = $_POST['deadline'];

    $stmt = $conn->prepare("UPDATE cp_jobs SET title=?, company=?, description=?, salary=?, eligible_departments=?, eligible_batches=?, min_cgpa=?, deadline=? WHERE id=?");
    $stmt->bind_param("ssssssdsi", $title, $company, $description, $salary, $departments, $batches, $min_cgpa, $deadline, $job_id);
    $stmt->execute();

    echo "<script>alert('Job updated successfully.'); window.location.href='view_posted_jobs.php';</script>";
    exit;
}

$selectedDepts = explode(',', $job['eligible_departments']);
$selectedBatches = explode(',', $job['eligible_batches']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Job</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">

</head>
<body>
<?php include '../shared/nav_admin.php'; ?>

<div id="layoutSidenav">
    <div id="layoutSidenav_content">
        <main>
            <div class="container">
                <h3 class="mb-4">✏️ Edit Job - ID #<?= $job_id ?></h3>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Job Title</label>
                        <input name="title" class="form-control" value="<?= htmlspecialchars($job['title']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Company Name</label>
                        <input name="company" class="form-control" value="<?= htmlspecialchars($job['company']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Job Description</label>
                        <textarea name="description" class="form-control" required><?= htmlspecialchars($job['description']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Salary</label>
                        <input name="salary" class="form-control" value="<?= htmlspecialchars($job['salary']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Eligible Departments</label>
                        <select name="departments[]" class="form-select" multiple required>
                            <?php foreach (['CSE', 'ECE', 'EEE', 'ME'] as $dept): ?>
                                <option value="<?= $dept ?>" <?= in_array($dept, $selectedDepts) ? 'selected' : '' ?>><?= $dept ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Eligible Batches</label>
                        <select name="batches[]" class="form-select" multiple required>
                            <?php foreach (['2024', '2025', '2026'] as $batch): ?>
                                <option value="<?= $batch ?>" <?= in_array($batch, $selectedBatches) ? 'selected' : '' ?>><?= $batch ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Minimum CGPA</label>
                        <input type="number" step="0.01" name="min_cgpa" class="form-control" value="<?= $job['min_cgpa'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deadline</label>
                        <input type="date" name="deadline" class="form-control" value="<?= $job['deadline'] ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">💾 Update Job</button>
                    <a href="view_posted_jobs.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </main>
        <?php include '../shared/footer.php'; ?>
    </div>
</div>

</body>
</html>
