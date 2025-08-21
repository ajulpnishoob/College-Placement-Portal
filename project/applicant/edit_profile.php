<?php
session_start();
include '../config/connection.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    die("Access denied.");
}

$user_id = $_SESSION['user']['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];
    $batch = $_POST['batch'];
    $cgpa = $_POST['cgpa'];

    // Handle resume upload if new file is provided
    if (!empty($_FILES["resume"]["name"])) {
        $targetDir = "../resumes/";
        $resumeName = time() . "_" . basename($_FILES["resume"]["name"]);
        $targetFile = $targetDir . $resumeName;
        move_uploaded_file($_FILES["resume"]["tmp_name"], $targetFile);
        $resume_link = "resumes/" . $resumeName;

        $stmt = $conn->prepare("UPDATE cp_users SET name=?, email=?, department=?, batch=?, cgpa=?, resume_link=? WHERE id=?");
        $stmt->bind_param("sssidsi", $name, $email, $department, $batch, $cgpa, $resume_link, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE cp_users SET name=?, email=?, department=?, batch=?, cgpa=? WHERE id=?");
        $stmt->bind_param("sssidi", $name, $email, $department, $batch, $cgpa, $user_id);
    }

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Profile updated successfully.</div>";
        $_SESSION['user'] = $conn->query("SELECT * FROM cp_users WHERE id = $user_id")->fetch_assoc(); // Refresh session data
    } else {
        echo "<div class='alert alert-danger'>Error updating profile: " . $conn->error . "</div>";
    }
}

// Fetch current user data
$user = $conn->query("SELECT * FROM cp_users WHERE id = $user_id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light" class="sb-nav-fixed">

<?php include('../shared/navbar_student.php'); ?>
<div id="layoutSidenav">
    <?php include('../shared/sidebar_student.php'); ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-5">
                <h2 class="mb-4">👤 Update Profile</h2>
                <form method="post" enctype="multipart/form-data" class="card p-4 shadow-sm bg-white rounded">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input name="name" value="<?= htmlspecialchars($user['name']) ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input name="email" type="email" value="<?= htmlspecialchars($user['email']) ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Department</label>
                        <input name="department" value="<?= htmlspecialchars($user['department']) ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Batch</label>
                        <input name="batch" type="number" value="<?= htmlspecialchars($user['batch']) ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">CGPA</label>
                        <input name="cgpa" type="number" step="0.01" value="<?= htmlspecialchars($user['cgpa']) ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Resume (PDF only)</label>
                        <input name="resume" type="file" class="form-control">
                        <?php if (!empty($user['resume_link'])): ?>
                            <small>Current: <a href="../<?= $user['resume_link'] ?>" target="_blank">View Resume</a></small>
                        <?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </form>
            </div>
        </main>
    </div>
</div>
</body>
</html>
