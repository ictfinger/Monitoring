<?php
session_start();
include 'auth.php';
include 'koneksi.php';

// Hanya admin yang bisa akses halaman ini
if ($_SESSION['role'] !== 'admin') {
    header("Location: dashboard_admin.php");
    exit();
}

$message = "";

// Fungsi Tambah Petugas
if (isset($_POST['tambah_petugas'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $password = md5($_POST['password']); // Default password
    
    if (empty($username) || empty($_POST['password'])) {
        $message = "<div class='alert alert-danger'>❌ Username dan password harus diisi.</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $role = "petugas";
        $stmt->bind_param("sss", $username, $password, $role);
        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>✅ Petugas berhasil ditambahkan.</div>";
        } else {
            $message = "<div class='alert alert-danger'>❌ Gagal menambahkan petugas.</div>";
        }
        $stmt->close();
    }
}

// Fungsi Hapus Petugas
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "<div class='alert alert-success'>🗑️ Petugas berhasil dihapus.</div>";
    } else {
        $message = "<div class='alert alert-danger'>❌ Gagal menghapus petugas.</div>";
    }
    $stmt->close();
}

// Fungsi Update Petugas
if (isset($_POST['update_petugas'])) {
    $id = intval($_POST['id']);
    $username = $conn->real_escape_string($_POST['username']);
    $password_baru = $_POST['password_baru'];

    // Update username
    $stmt = $conn->prepare("UPDATE users SET username = ? WHERE id = ?");
    $stmt->bind_param("si", $username, $id);
    $stmt->execute();
    $stmt->close();

    // Jika password baru diisi, update password
    if (!empty($password_baru)) {
        $password_baru_hash = md5($password_baru); // Gunakan md5 sesuai kode sebelumnya
        $stmt_pass = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt_pass->bind_param("si", $password_baru_hash, $id);
        $stmt_pass->execute();
        $stmt_pass->close();
    }

    $message = "<div class='alert alert-success'>✅ Data petugas berhasil diperbarui.</div>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Kelola Petugas - Admin</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
    .table th,
    .table td {
      vertical-align: middle;
    }
    .badge {
      padding: 0.5em 0.75em;
      font-size: 0.9rem;
      border-radius: 0.375rem;
    }
    .table-hover tbody tr:hover {
      background-color: rgba(0, 123, 255, 0.05);
    }
  </style>
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="LOGO.jpeg" alt="Logo" width="40" height="40" class="me-2 rounded-circle">
      <h3 class="text-2xl font-bold">Dashboard Kelola Petugas - Desa Petani</h3>
    </a>
    <div class="d-flex align-items-center">
      <span class="text-white me-3">👤 <?= $_SESSION['username']; ?></span>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container my-5">

  <h2 class="mb-4">👮 Kelola Petugas</h2>

  <!-- Tombol Kembali Dinamis -->
  <a href="dashboard_admin.php" class="btn btn-outline-success btn-sm mb-3">&larr; Kembali ke Dashboard Admin</a>

  <!-- Pesan Status -->
  <?= $message ?>

  <!-- Form Tambah Petugas -->
  <form method="post" class="card p-4 shadow-sm mb-5 bg-white">
    <h5 class="mb-3 fw-bold">➕ Tambah Petugas Baru</h5>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
      </div>
    </div>
    <button type="submit" name="tambah_petugas" class="btn btn-success w-100 mt-3">Simpan Petugas</button>
  </form>

  <!-- Tabel Daftar Petugas -->
  <div class="card shadow-sm">
    <div class="card-header bg-info text-white">📋 Daftar Petugas</div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>Username</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            $data = $conn->query("SELECT * FROM users WHERE role = 'petugas' ORDER BY username ASC");
            if ($data && $data->num_rows > 0):
                while ($row = $data->fetch_assoc()):
            ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td class="text-center">
                  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">✏️ Edit</button>
                  <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus?')" class="btn btn-danger btn-sm mt-2">🗑️ Hapus</a>
                </td>
              </tr>

              <!-- Modal Edit -->
              <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
                <div class="modal-dialog">
                  <form method="post">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Edit Petugas</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <div class="mb-3">
                          <label class="form-label">Username</label>
                          <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($row['username']) ?>" required>
                        </div>
                        <div class="mb-3">
                          <label class="form-label">Password Baru (Opsional)</label>
                          <input type="password" name="password_baru" class="form-control" placeholder="Kosongkan jika tidak ingin ubah">
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" name="update_petugas" class="btn btn-success">Simpan Perubahan</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            <?php endwhile; else: ?>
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

<!-- Bootstrap JS -->
<script src=" https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>