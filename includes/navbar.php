<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="dashboard_admin.php">
      <img src="LOGO.jpeg" alt="Logo" width="40" height="40" class="me-2 rounded-circle">
      <span class="fs-5 fw-bold"><?= $navbar_title ?? 'Dashboard' ?></span>
    </a>
    <div class="d-flex align-items-center">
      <span class="text-white me-3">👤 <?= htmlspecialchars($_SESSION['username']); ?></span>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>