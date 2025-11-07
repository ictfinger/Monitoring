<?php
session_start();
include 'auth.php';
include 'koneksi.php';

// Hanya admin yang bisa mengakses halaman ini
if ($_SESSION['role'] !== 'admin') {
    header("Location: dashboard_admin.php");
    exit();
}

$message = "";

// Fungsi Tambah Petugas
if (isset($_POST['tambah_petugas'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $message = "<div class='alert alert-danger'>❌ Username dan password harus diisi.</div>";
    } elseif (strlen($password) < 6) {
        $message = "<div class='alert alert-danger'>❌ Password minimal harus 6 karakter.</div>";
    } else {
        // Cek apakah username sudah ada
        $stmt_check = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt_check->bind_param("s", $username);
        $stmt_check->execute();
        $stmt_check->store_result();

        if ($stmt_check->num_rows > 0) {
            $message = "<div class='alert alert-danger'>❌ Username sudah terdaftar.</div>";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = "petugas";

            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hashed_password, $role);

            if ($stmt->execute()) {
                $message = "<div class='alert alert-success'>✅ Petugas berhasil ditambahkan.</div>";
            } else {
                $message = "<div class='alert alert-danger'>❌ Gagal menambahkan petugas.</div>";
            }
            $stmt->close();
        }
        $stmt_check->close();
    }
}

// Fungsi Hapus Petugas
if (isset($_GET['hapus'])) {
    $id = filter_input(INPUT_GET, 'hapus', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'petugas'");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>🗑️ Petugas berhasil dihapus.</div>";
        } else {
            $message = "<div class='alert alert-danger'>❌ Gagal menghapus petugas.</div>";
        }
        $stmt->close();
    }
}

// Fungsi Update Petugas
if (isset($_POST['update_petugas'])) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $username = trim($_POST['username']);
    $password_baru = $_POST['password_baru'];

    if ($id && !empty($username)) {
        // Update username
        $stmt = $conn->prepare("UPDATE users SET username = ? WHERE id = ?");
        $stmt->bind_param("si", $username, $id);
        $stmt->execute();
        $stmt->close();

        // Jika password baru diisi, update password
        if (!empty($password_baru)) {
            if (strlen($password_baru) < 6) {
                $message = "<div class='alert alert-warning'>⚠️ Password baru minimal 6 karakter. Password tidak diubah.</div>";
            } else {
                $hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);
                $stmt_pass = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt_pass->bind_param("si", $hashed_password, $id);
                $stmt_pass->execute();
                $stmt_pass->close();
                $message = "<div class='alert alert-success'>✅ Data petugas berhasil diperbarui.</div>";
            }
        } else {
            $message = "<div class='alert alert-success'>✅ Username berhasil diperbarui.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>❌ Data tidak valid.</div>";
    }
}

// Ambil data petugas untuk ditampilkan
$petugas_list = [];
$stmt_get = $conn->prepare("SELECT id, username FROM users WHERE role = 'petugas' ORDER BY username ASC");
$stmt_get->execute();
$result = $stmt_get->get_result();
while ($row = $result->fetch_assoc()) {
    $petugas_list[] = $row;
}
$stmt_get->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Kelola Petugas - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
    .table th, .table td { vertical-align: middle; }
    .table-hover tbody tr:hover { background-color: rgba(0, 123, 255, 0.05); }
  </style>
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="dashboard_admin.php">
      <img src="LOGO.jpeg" alt="Logo" width="40" height="40" class="me-2 rounded-circle">
      <span class="fs-5 fw-bold">Kelola Petugas</span>
    </a>
    <div class="d-flex align-items-center">
      <span class="text-white me-3">👤 <?= htmlspecialchars($_SESSION['username']); ?></span>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="m-0">👮 Kelola Petugas</h2>
    <a href="dashboard_admin.php" class="btn btn-outline-success">&larr; Kembali</a>
  </div>

  <?= $message ?>

  <!-- Form Tambah Petugas -->
  <div class="card p-4 shadow-sm mb-5 bg-white">
    <h5 class="mb-3 fw-bold">➕ Tambah Petugas Baru</h5>
    <form method="post">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Password (Min. 6 karakter)</label>
          <input type="password" name="password" class="form-control" required>
        </div>
      </div>
      <button type="submit" name="tambah_petugas" class="btn btn-success w-100 mt-3">Simpan</button>
    </form>
  </div>

  <!-- Tabel Daftar Petugas -->
  <div class="card shadow-sm">
    <div class="card-header bg-info text-white">📋 Daftar Petugas</div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="text-center" style="width: 5%;">#</th>
              <th>Username</th>
              <th class="text-center" style="width: 20%;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($petugas_list)): ?>
              <?php foreach ($petugas_list as $index => $petugas): ?>
                <tr>
                  <td class="text-center"><?= $index + 1 ?></td>
                  <td><?= htmlspecialchars($petugas['username']) ?></td>
                  <td class="text-center">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $petugas['id'] ?>">✏️ Edit</button>
                    <a href="?hapus=<?= $petugas['id'] ?>" onclick="return confirm('Yakin ingin menghapus petugas ini?')" class="btn btn-danger btn-sm">🗑️ Hapus</a>
                  </td>
                </tr>

                <!-- Modal Edit -->
                <div class="modal fade" id="editModal<?= $petugas['id'] ?>" tabindex="-1">
                  <div class="modal-dialog">
                    <form method="post">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title">Edit Petugas</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                          <input type="hidden" name="id" value="<?= $petugas['id'] ?>">
                          <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($petugas['username']) ?>" required>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">Password Baru (Opsional)</label>
                            <input type="password" name="password_baru" class="form-control" placeholder="Kosongkan jika tidak diubah">
                          </div>
                        </div>
                        <div class="modal-footer">
                           <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                          <button type="submit" name="update_petugas" class="btn btn-success">Simpan</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="3" class="text-center py-4">Belum ada petugas terdaftar.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<footer class="bg-success text-white text-center py-3 mt-5">
  &copy; 2025 Sistem Informasi Bantuan Desa
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
