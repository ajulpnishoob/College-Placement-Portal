<?php 
session_start();
include '../config/connection.php';
include '../shared/nav_admin.php';
?>

<div id="layoutSidenav">
    <?php include '../shared/sidebar.php'; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4 mt-4">
                <h2 class="mb-4 text-center">Register New Student/Admin</h2>

                <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $name = $_POST['name'];
                    $email = $_POST['email'];
                    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                    $role = $_POST['role'];

                    $department = $_POST['department'] ?? null;
                    $batch = $_POST['batch'] ?? null;
                    $cgpa = $_POST['cgpa'] ?? null;
                    $permissions_requested = isset($_POST['permissions']) ? implode(',', $_POST['permissions']) : null;
                    $resume_link = null;
                    $status = ($role === 'admin') ? 'pending' : 'approved'; // Admins need approval
                    $permissions = null; // Will be assigned after main admin approval

                    // Check for existing email
                    $check = $conn->prepare("SELECT id FROM cp_users WHERE email = ?");
                    $check->bind_param("s", $email);
                    $check->execute();
                    $check->store_result();

                    if ($check->num_rows > 0) {
                        echo "<div class='alert alert-warning text-center'>Email already registered.</div>";
                    } else {
                        // Handle resume upload for students
                        if ($role === "student" && isset($_FILES["resume"])) {
                            $targetDir = "../resumes/";
                            if (!is_dir($targetDir)) {
                                mkdir($targetDir, 0777, true);
                            }

                            $resumeName = basename($_FILES["resume"]["name"]);
                            $uniqueName = time() . "_" . $resumeName;
                            $targetFile = $targetDir . $uniqueName;

                            if (move_uploaded_file($_FILES["resume"]["tmp_name"], $targetFile)) {
                                $resume_link = $targetFile;
                            } else {
                                echo "<div class='alert alert-danger text-center'>Failed to upload resume.</div>";
                            }
                        }

                        $stmt = $conn->prepare("INSERT INTO cp_users (name, email, password, role, department, batch, cgpa, resume_link, status, permissions_requested) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                        $stmt->bind_param("sssssdssss", $name, $email, $password, $role, $department, $batch, $cgpa, $resume_link, $status, $permissions_requested);

                        if ($stmt->execute()) {
                            echo "<div class='alert alert-success text-center'>Registration submitted. ";
                            echo ($role === "admin") ? "Pending main admin approval." : "Welcome student!";
                            echo "</div>";
                        } else {
                            echo "<div class='alert alert-danger text-center'>Error: " . $conn->error . "</div>";
                        }
                    }
                }
                ?>

                <div class="card mb-4 shadow-sm p-4 rounded-4">
                    <form method="post" enctype="multipart/form-data">
                        <!-- Common Fields -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Name</label>
                                <input name="name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input name="email" type="email" class="form-control" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Password</label>
                                <input name="password" type="password" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Role</label>
                                <select name="role" id="roleSelect" class="form-select" required onchange="toggleFields()">
                                    <option value="">Select Role</option>
                                    <option value="student">Student</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                        </div>

                        <p id="adminNote" class="text-danger mt-2" style="display: none;">
                          Note: Admin registration requires main admin approval before permissions are activated.
                        </p>

                        <!-- Student Fields -->
                        <div id="studentFields" style="display: none;">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Department</label>
                                    <input name="department" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Batch</label>
                                    <input name="batch" type="text" class="form-control" placeholder="e.g. 2024">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">CGPA</label>
                                    <input name="cgpa" type="number" step="0.01" class="form-control">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Upload Resume</label>
                                <input type="file" name="resume" class="form-control">
                            </div>
                        </div>

                        <!-- Admin Permission Fields -->
                        <div id="adminFields" class="mb-3" style="display: none;">
                            <label class="form-label">Requested Admin Permissions</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]" value="create">
                                <label class="form-check-label">Create</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]" value="edit">
                                <label class="form-check-label">Edit</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]" value="delete">
                                <label class="form-check-label">Delete</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Register</button>
                    </form>
                </div>
            </div>
        </main>

        <?php include '../shared/footer.php'; ?>
    </div>
</div>

<script>
function toggleFields() {
    const role = document.getElementById("roleSelect").value;
    document.getElementById("adminFields").style.display = (role === "admin") ? "block" : "none";
    document.getElementById("studentFields").style.display = (role === "student") ? "block" : "none";
    document.getElementById("adminNote").style.display = (role === "admin") ? "block" : "none";

    const resumeInput = document.querySelector("input[name='resume']");
    if (resumeInput) {
        resumeInput.required = (role === "student");
    }
}
</script>
