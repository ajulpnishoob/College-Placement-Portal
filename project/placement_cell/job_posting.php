<?php
session_start();
include '../config/connection.php';

// Restrict access to admins only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Access denied.");
}

$success = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $company = $_POST['company'];
    $description = $_POST['description'];
    $salary = $_POST['salary'];
    $departments = implode(',', $_POST['departments']);
    $batches = implode(',', $_POST['batches']);
    $min_cgpa = $_POST['min_cgpa'];
    $deadline = $_POST['deadline'];

    $stmt = $conn->prepare("INSERT INTO cp_jobs (title, company, description, salary, eligible_departments, eligible_batches, min_cgpa, deadline)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssds", $title, $company, $description, $salary, $departments, $batches, $min_cgpa, $deadline);

    if ($stmt->execute()) {
        $success = "✅ Job posted successfully.";
    } else {
        $success = "❌ Error posting job: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post a Job</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="sb-nav-fixed">

<?php include '../shared/nav_admin.php'; ?>

<div id="layoutSidenav">
    <?php include '../shared/sidebar.php'; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4 mt-4">
                <h2 class="mb-4 text-center">📌 Post a New Job</h2>

                <?php if ($success): ?>
                    <div class="alert alert-info"><?= $success ?></div>
                <?php endif; ?>

                <div class="card p-4 shadow-sm rounded-4 mb-4">
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Job Title</label>
                            <input name="title" class="form-control" placeholder="Job Title" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Company Name</label>
                            <input name="company" class="form-control" placeholder="Company Name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Job Description</label>
                            <textarea name="description" class="form-control" placeholder="Job Description" rows="4" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Salary</label>
                            <input name="salary" class="form-control" placeholder="Salary (e.g., 6 LPA)">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Eligible Departments</label>
                            <select name="departments[]" class="form-select" multiple required>
                                <option value="CSE">CSE</option>
                                <option value="ECE">ECE</option>
                                <option value="EEE">EEE</option>
                                <option value="ME">ME</option>
                            </select>
                            <div class="form-text">Hold Ctrl (Windows) / Cmd (Mac) to select multiple</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Eligible Batches</label>
                            <select name="batches[]" class="form-select" multiple required>
                                <option value="2024">2024</option>
                                <option value="2025">2025</option>
                                <option value="2026">2026</option>
                            </select>
                            <div class="form-text">Hold Ctrl (Windows) / Cmd (Mac) to select multiple</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Minimum CGPA</label>
                            <input name="min_cgpa" type="number" step="0.01" class="form-control" placeholder="Minimum CGPA" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Application Deadline</label>
                            <input name="deadline" type="date" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100">✅ Post Job</button>
                    </form>
                </div>
            </div>
        </main>

        <?php include '../shared/footer.php'; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
