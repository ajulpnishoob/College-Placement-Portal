<?php
session_start();
include '../config/connection.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    die("Access denied.");
}

$user = $_SESSION['user'];
$user_id = $user['id'];
$job_id = $_GET['job_id'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Job Application Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">

<?php
$res = $conn->query("SELECT * FROM cp_applications WHERE user_id=$user_id AND job_id=$job_id");
if ($res->num_rows > 0): ?>
    <div class="alert alert-info" role="alert">
        ✅ <strong>You have already applied</strong> to this job. No further action is required.
    </div>
<?php else:
    $stmt = $conn->prepare("INSERT INTO cp_applications (user_id, job_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $job_id);
    if ($stmt->execute()):
        $job = $conn->query("SELECT * FROM cp_jobs WHERE id=$job_id")->fetch_assoc();
        $to = $user['email'];
        $subject = "Job Application Confirmation";
        $message = "Hi {$user['name']},\n\nYou have successfully applied to the job: {$job['title']} at {$job['company']}.";
        $headers = "From: noreply@college.edu";
        mail($to, $subject, $message, $headers);
?>
    <div class="alert alert-success" role="alert">
        ✅ <strong>Application submitted successfully!</strong> A confirmation email has been sent to <em><?= htmlspecialchars($user['email']) ?></em>.
    </div>
<?php else: ?>
    <div class="alert alert-danger" role="alert">
        ❌ <strong>Error:</strong> <?= $conn->error ?>
    </div>
<?php endif; ?>
<?php endif; ?>

<a href="dashboard.php" class="btn btn-primary mt-3">🔙 Back to Dashboard</a>
</div>
</body>
</html>
