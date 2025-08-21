<?php
session_start();
include '../config/connection.php';
include '../shared/nav_admin.php';

if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger text-center'>User ID not provided.</div>";
    exit;
}

$id = intval($_GET['id']);
$user = $conn->query("SELECT * FROM cp_users WHERE id = $id")->fetch_assoc();

if (!$user) {
    echo "<div class='alert alert-danger text-center'>User not found.</div>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $department = $_POST['department'] ?? null;
    $batch = $_POST['batch'] ?? null;
    $cgpa = $_POST['cgpa'] ?? null;
    $permissions = isset($_POST['permissions']) ? implode(',', $_POST['permissions']) : null;

    // Update password only if filled
    $passwordUpdate = "";
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $passwordUpdate = ", password='$password'";
    }

    $stmt = $conn->prepare("UPDATE cp_users SET name=?, email=?, role=?, department=?, batch=?, cgpa=?, permissions=? $passwordUpdate WHERE id=?");

    if ($passwordUpdate) {
        $stmt = $conn->prepare("UPDATE cp_users SET name=?, email=?, role=?, department=?, batch=?, cgpa=?, permissions=?, password=? WHERE id=?");
        $stmt->bind_param("sssssdssi", $name, $email, $role, $department, $batch, $cgpa, $permissions, $password, $id);
    } else {
        $stmt = $conn->prepare("UPDATE cp_users SET name=?, email=?, role=?, department=?, batch=?, cgpa=?, permissions=? WHERE id=?");
        $stmt->bind_param("sssssdsi", $name, $email, $role, $department, $batch, $cgpa, $permissions, $id);
    }

    if ($stmt->execute()) {
        echo "<div class='alert alert-success text-center'>User updated successfully.</div>";
        $user = $conn->query("SELECT * FROM cp_users WHERE id = $id")->fetch_assoc(); // refresh user data
    } else {
        echo "<div class='alert alert-danger text-center'>Error: " . $conn->error . "</div>";
    }
}
?>

<div id="layoutSidenav">
    <?php include '../shared/sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4 mt-4">
                <h2 class="mb-4 text-center">Edit User</h2>

                <div class="card mb-4 shadow-sm p-4 rounded-4">
                    <form method="post">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Name</label>
                                <input name="name" class="form-control" required value="<?= htmlspecialchars($user['name']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input name="email" type="email" class="form-control" required value="<?= htmlspecialchars($user['email']) ?>">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">New Password <small>(leave blank to keep unchanged)</small></label>
                                <input name="password" type="password" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Role</label>
                                <select name="role" id="roleSelect" class="form-select" required onchange="toggleFields()">
                                    <option value="">Select Role</option>
                                    <option value="student" <?= $user['role'] == 'student' ? 'selected' : '' ?>>Student</option>
                                    <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                </select>
                            </div>
                        </div>

                        <!-- Student Fields -->
                        <div id="studentFields" style="display: <?= $user['role'] == 'student' ? 'block' : 'none' ?>;">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Department</label>
                                    <input name="department" class="form-control" value="<?= htmlspecialchars($user['department']) ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Batch</label>
                                    <input name="batch" type="text" class="form-control" value="<?= htmlspecialchars($user['batch']) ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">CGPA</label>
                                    <input name="cgpa" type="number" step="0.01" class="form-control" value="<?= htmlspecialchars($user['cgpa']) ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Admin Permission Fields -->
                        <div id="adminFields" class="mb-3" style="display: <?= $user['role'] == 'admin' ? 'block' : 'none' ?>;">
                            <label class="form-label">Admin Permissions</label>
                            <?php
                                $existingPermissions = explode(',', $user['permissions'] ?? '');
                                $permList = ['create', 'edit', 'delete'];
                                foreach ($permList as $perm) {
                                    $checked = in_array($perm, $existingPermissions) ? 'checked' : '';
                                    echo "<div class='form-check'>
                                            <input class='form-check-input' type='checkbox' name='permissions[]' value='$perm' $checked>
                                            <label class='form-check-label'>".ucfirst($perm)."</label>
                                          </div>";
                                }
                            ?>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Update User</button>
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
}
</script>
