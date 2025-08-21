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
                <h2 class="text-center mb-4">View Users</h2>

                <!-- Filters -->
                <form method="get" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" onchange="this.form.submit()">
                            <option value="">All</option>
                            <option value="student" <?= isset($_GET['role']) && $_GET['role'] === 'student' ? 'selected' : '' ?>>Student</option>
                            <option value="admin" <?= isset($_GET['role']) && $_GET['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>

                    <?php if (isset($_GET['role']) && $_GET['role'] === 'student'): ?>
                    <div class="col-md-3">
                        <label class="form-label">Department</label>
                        <select name="department" class="form-select" onchange="this.form.submit()">
                            <option value="">All Departments</option>
                            <?php
                            $deptQuery = $conn->query("SELECT DISTINCT department FROM cp_users WHERE role='student'");
                            while ($row = $deptQuery->fetch_assoc()) {
                                $selected = (isset($_GET['department']) && $_GET['department'] === $row['department']) ? 'selected' : '';
                                echo "<option value='{$row['department']}' $selected>{$row['department']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <?php endif; ?>
                </form>

                <!-- User Table -->
                <div class="card p-3 shadow-sm rounded-4">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <?php if (isset($_GET['role']) && $_GET['role'] === 'student'): ?>
                                        <th>Department</th>
                                        <th>Batch</th>
                                        <th>CGPA</th>
                                    <?php endif; ?>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT * FROM cp_users WHERE 1=1";
                                if (!empty($_GET['role'])) {
                                    $role = $_GET['role'];
                                    $query .= " AND role='$role'";
                                }
                                if (!empty($_GET['department'])) {
                                    $dept = $_GET['department'];
                                    $query .= " AND department='$dept'";
                                }

                                $result = $conn->query($query);
                                $count = 1;

                                while ($row = $result->fetch_assoc()):
                                ?>
                                <tr>
                                    <td><?= $count++ ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= ucfirst($row['role']) ?></td>
                                    <?php if ($row['role'] === 'student'): ?>
                                        <td><?= htmlspecialchars($row['department']) ?></td>
                                        <td><?= htmlspecialchars($row['batch']) ?></td>
                                        <td><?= htmlspecialchars($row['cgpa']) ?></td>
                                    <?php elseif (isset($_GET['role']) && $_GET['role'] === 'student'): ?>
                                        <td colspan="3">—</td>
                                    <?php endif; ?>
                                    <td>
                                        <a href="edit_user.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="delete_user.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this user?')">Delete</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        <?php if ($result->num_rows == 0): ?>
                            <p class="text-center text-muted">No users found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
        <?php include '../shared/footer.php'; ?>
    </div>
</div>
