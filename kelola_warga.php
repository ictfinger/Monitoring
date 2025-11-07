<?php
session_start();
include 'koneksi.php';

$message = "";

// Reset pesan flash jika sudah ditampilkan
if (isset($_SESSION['flash_message'])) {
    $message = $_SESSION['flash_message'];
    unset($_SESSION['flash_message']);
} else {
    $message = '';
}

// Fungsi Simpan Data Warga Baru
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['simpan'])) {
    $nik = $conn->real_escape_string($_POST['nik']);
    $nama = $conn->real_escape_string($_POST['nama_lengkap']);
    $alamat = $conn->real_escape_string($_POST['alamat']);
    $tanggungan = intval($_POST['jumlah_tanggungan']);
    $username = "warga_" . substr($nik, -4);
    $password = md5("123456"); // Default password

    if (!ctype_digit($nik) || strlen($nik) !== 16) {
        $message = "<div class='alert alert-danger'>❌ NIK harus 16 digit angka.</div>";
    } else {
        $cek_nik = $conn->query("SELECT * FROM warga WHERE nik = '$nik'");
        if ($cek_nik->num_rows > 0) {
            $message = "<div class='alert alert-danger'>❌ NIK sudah terdaftar.</div>";
        } else {
            // Simpan ke users
            $stmt_user = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt_user->bind_param("sss", $username, $password, $role = 'warga');
            $stmt_user->execute();
            $user_id = $stmt_user->insert_id;
            $stmt_user->close();

            // Simpan ke warga
            $stmt_warga = $conn->prepare("INSERT INTO warga (user_id, nik, nama_lengkap, alamat, jumlah_tanggungan) VALUES (?, ?, ?, ?, ?)");
            $stmt_warga->bind_param("isssi", $user_id, $nik, $nama, $alamat, $tanggungan);
            if ($stmt_warga->execute()) {
                $message = "<div class='alert alert-success'>✅ Warga berhasil ditambahkan.</div>";
            }
            $stmt_warga->close();
        }
    }
}

// Fungsi Hapus Data Warga
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['hapus']) && $_SESSION['role'] === 'admin') {
    $id = intval($_GET['hapus']);

    // Cari user_id dari tabel warga berdasarkan id
    $warga_data = $conn->query("SELECT user_id FROM warga WHERE id = $id")->fetch_assoc();
    if ($warga_data) {
        $user_id = $warga_data['user_id'];

        // Hapus data dari tabel warga
        $result_warga = $conn->query("DELETE FROM warga WHERE id = $id");

        // Hapus akun terkait dari tabel users
        $result_users = $conn->query("DELETE FROM users WHERE id = $user_id");

        if ($result_warga && $result_users) {
            $_SESSION['flash_message'] = "<div class='alert alert-success'>🗑️ Warga berhasil dihapus.</div>";
        } else {
            $_SESSION['flash_message'] = "<div class='alert alert-danger'>❌ Gagal menghapus data warga.</div>";
        }
    } else {
        $_SESSION['flash_message'] = "<div class='alert alert-danger'>❌ Gagal menghapus data warga.</div>";
    }

    // Redirect kembali ke halaman kelola warga
    header("Location: kelola_warga.php");
    exit;
}

// Fungsi Update Data Warga
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $nik = $conn->real_escape_string($_POST['nik']);
    $nama = $conn->real_escape_string($_POST['nama_lengkap']);
    $alamat = $conn->real_escape_string($_POST['alamat']);
    $tanggungan = intval($_POST['jumlah_tanggungan']);

    // Update data warga
    $stmt = $conn->prepare("UPDATE warga SET nik = ?, nama_lengkap = ?, alamat = ?, jumlah_tanggungan = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $nik, $nama, $alamat, $tanggungan, $id);
    $stmt->execute();
    $stmt->close();

    // Update password jika diisi
    if (!empty($_POST['password_baru'])) {
        $password_baru = md5($_POST['password_baru']); // Enkripsi dengan MD5
        // Dapatkan user_id dari tabel warga
        $warga_data = $conn->query("SELECT user_id FROM warga WHERE id = $id")->fetch_assoc();
        if ($warga_data) {
            $user_id = $warga_data['user_id'];
            // Update password di tabel users
            $conn->query("UPDATE users SET password = '$password_baru' WHERE id = $user_id");
        }
    }

    $message = "<div class='alert alert-success'>✅ Data warga berhasil diperbarui.</div>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Warga</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="LOGO.jpeg" alt="Logo" width="40" height="40" class="me-2 rounded-circle">
      <h3 class="text-2xl font-bold">Dashboard Kelola Warga - Desa Petani</h3>
    </a>
    <div class="d-flex align-items-center">
      <span class="text-white me-3">👤 <?= $_SESSION['username']; ?></span>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>


<div class="container mt-5">
  <h2 class="mb-4">👥 Kelola Data Warga</h2>

  <!-- Tombol Kembali Dinamis -->
  <?php if ($_SESSION['role'] === 'admin'): ?>
    <a href="dashboard_admin.php" class="btn btn-outline-success btn-sm mb-3">&larr; Kembali ke Dashboard Admin</a>
  <?php elseif ($_SESSION['role'] === 'petugas'): ?>
    <a href="dashboard_petugas.php" class="btn btn-outline-success btn-sm mb-3">&larr; Kembali ke Dashboard Petugas</a>
  <?php endif; ?>

  <?php echo isset($message) ? $message : ''; ?>

  <!-- Form Tambah Warga -->
  <form method="post" class="card p-4 shadow-sm mb-5 bg-white">
    <h5 class="mb-3">➕ Tambah Warga Baru</h5>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama_lengkap" class="form-control" required>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">NIK</label>
        <input type="text" name="nik" class="form-control" maxlength="16" required>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Alamat</label>
        <input type="text" name="alamat" class="form-control" required>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Jumlah Tanggungan</label>
        <input type="number" name="jumlah_tanggungan" min="0" class="form-control" required>
      </div>
    </div>
    <button type="submit" name="simpan" class="btn btn-success w-100">Simpan Warga</button>
  </form>

  <!-- Tabel Data Warga -->
  <div class="card shadow-sm">
    <div class="card-header bg-success text-white">📊 Data Warga Terdaftar</div>
    <div class="card-body">
      <table class="table table-bordered table-hover">
        <thead class="table-light">
          <tr>
            <th>Nama</th>
            <th>NIK</th>
            <th>Alamat</th>
            <th>Tanggungan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $data = $conn->query("SELECT * FROM warga ORDER BY nama_lengkap ASC");
          if ($data === false) {
              echo "<tr><td colspan='5'>⚠️ Gagal memuat data.</td></tr>";
          } elseif ($data->num_rows == 0) {
              echo "<tr><td colspan='5' class='text-center'>Belum ada data warga.</td></tr>";
          } else {
              while ($row = $data->fetch_assoc()):
          ?>
            <tr>
              <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
              <td><?= htmlspecialchars($row['nik']) ?></td>
              <td><?= htmlspecialchars($row['alamat']) ?></td>
              <td><?= $row['jumlah_tanggungan'] ?></td>
              <td>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">✏️ Edit</button>
                
                <!-- Tombol hapus hanya ditampilkan jika role admin -->
                <?php if ($_SESSION['role'] === 'admin'): ?>
                  <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus?')" class="btn btn-danger btn-sm mt-2">🗑️ Hapus</a>
                <?php endif; ?>
              </td>
            </tr>

            <!-- Modal Edit -->
            <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
              <div class="modal-dialog">
                <form method="post">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title">Edit Data Warga</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <input type="hidden" name="id" value="<?= $row['id'] ?>">
                      <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($row['nama_lengkap']) ?>" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">NIK</label>
                        <input type="text" name="nik" class="form-control" value="<?= htmlspecialchars($row['nik']) ?>" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control" value="<?= htmlspecialchars($row['alamat']) ?>" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Jumlah Tanggungan</label>
                        <input type="number" name="jumlah_tanggungan" class="form-control" value="<?= $row['jumlah_tanggungan'] ?>" min="0" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Password Baru (Opsional)</label>
                        <input type="password" name="password_baru" class="form-control" placeholder="Kosongkan jika tidak ingin ubah">
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="submit" name="update" class="btn btn-success">Simpan Perubahan</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          <?php endwhile; } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>