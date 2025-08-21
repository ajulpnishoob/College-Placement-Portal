<nav class="navbar navbar-expand navbar-dark bg-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand" href="/project/admin/dashboard.php"></a>
    <div class="d-flex align-items-center ms-auto text-white">
      <span class="me-3">Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
      <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>
