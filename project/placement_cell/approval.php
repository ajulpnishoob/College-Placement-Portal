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
                <h2 class="mb-4 text-center">Admin Approval Requests</h2>

                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve_id'])) {
                    $approveId = $_POST['approve_id'];
                    $stmt = $conn->prepare("UPDATE cp_users SET is_approved = 1 WHERE id = ?");
                    $stmt->bind_param("i", $approveId);
                    if ($stmt->execute()) {
                        echo "<div class='alert alert-success text-center'>Admin approved successfully.</div>";
                    }
                }
                ?>

                <div class="card p-4 shadow-sm rounded-4">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Requested Permissions</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $conn->prepare("SELECT id, name, email, permissions FROM cp_users WHERE role = 'admin' AND is_approved = 0");
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>
                                        <td>" . htmlspecialchars($row['name']) . "</td>
                                        <td>" . htmlspecialchars($row['email']) . "</td>
                                        <td>" . htmlspecialchars($row['permissions'] ?: '-') . "</td>
                                        <td>
                                            <form method='post'>
                                                <input type='hidden' name='approve_id' value='{$row['id']}'>
                                                <button type='submit' class='btn btn-success btn-sm'>Approve</button>
                                            </form>
                                        </td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center'>No pending admin approvals.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        <?php include '../shared/footer.php'; ?>
    </div>
</div>
