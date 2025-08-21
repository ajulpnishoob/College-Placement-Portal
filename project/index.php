<?php
session_start();
include 'config/connection.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $res = $conn->query("SELECT * FROM cp_users WHERE email='$email' AND role='$role'");
    $user = $res->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        if ($role == 'admin') {
            header("Location: placement_cell/dashboard.php");
        } else {
            header("Location: applicant/dashboard.php");
        }
        exit;
    } else {
        $error = "Invalid email, password, or role.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>College Placement Portal - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">

</head>
<body>

<div class="login-card text-center">
    <img src="assets/logo.png" alt="" class="job-portal-logo">
    <h3 class="mb-4">COLLEGE PLACEMENT PORTAL</h3>
    <h5>Login</h5>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post" class="text-start">
         <div class="mb-3">
            <label class="form-label">Select Role</label>
            <select name="role" class="form-select" required>
                <option value="" disabled selected>-- Select Role --</option>
                <option value="student">Student</option>
                <option value="admin">Placement Cell</option>
            </select>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" placeholder="Enter your email" required>
        </div>

        <div class="mb-3 position-relative">
            <label class="form-label">Password</label>
            <input name="password" id="password" type="password" class="form-control" placeholder="Enter your password" required>
            <span class="toggle-password" onclick="togglePassword(this)">👁️</span>
        </div>

       

        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
</div>

<script>
function togglePassword(icon) {
    const passwordField = document.getElementById("password");
    const isPassword = passwordField.type === "password";
    passwordField.type = isPassword ? "text" : "password";

    icon.classList.toggle('rotate');
    icon.textContent = isPassword ? "🙈" : "👁️";
}
</script>

</body>
</html>
