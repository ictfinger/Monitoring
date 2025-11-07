<?php
// Cek apakah session sudah dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'auth.php';
include 'koneksi.php';

// Hanya admin/petugas yang bisa akses halaman ini
if (!in_array($_SESSION['role'], ['admin', 'petugas'])) {
    header("Location: dashboard.php");
    exit;
}

$message = '';

// Fungsi Simpan Data Penyaluran Otomatis
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['simpan_penyaluran'])) {
    $nik = $_POST['nik'];
    $jenis = $_POST['jenis_bantuan'];
    $tanggal = $_POST['tanggal_penyaluran'];

    // Bersihkan sisa hasil query sebelumnya
    while ($conn->next_result()) {
        $conn->store_result();
    }

    // Cek apakah NIK ada di tabel warga
    $cek_warga = $conn->prepare("SELECT id FROM warga WHERE nik = ?");
    if ($cek_warga === false) {
        die('Prepare failed (warga): ' . htmlspecialchars($conn->error));
    }
    $cek_warga->bind_param("s", $nik);
    $cek_warga->execute();
    $cek_warga->store_result();

    if ($cek_warga->num_rows === 0) {
        $msg = "❌ NIK tidak ditemukan dalam sistem.";
    } else {
        // Cek apakah NIK sudah pernah tercatat di penyaluran
        $cek_penyaluran = $conn->prepare("SELECT * FROM penyaluran WHERE nik = ?");
        if ($cek_penyaluran === false) {
            die('Prepare failed (penyaluran): ' . htmlspecialchars($conn->error));
        }
        $cek_penyaluran->bind_param("s", $nik);
        $cek_penyaluran->execute();
        $cek_penyaluran->store_result();

        if ($cek_penyaluran->num_rows > 0) {
            $msg = "❌ Warga dengan NIK ini sudah pernah menerima bantuan.";
        } else {
            // Semua validasi lolos, masukkan data
            $stmt = $conn->prepare("INSERT INTO penyaluran (nik, jenis_bantuan, tanggal_penyaluran, status) VALUES (?, ?, ?, 'pending')");
            if ($stmt === false) {
                die('Prepare failed (insert): ' . htmlspecialchars($conn->error));
            }
            $stmt->bind_param("sss", $nik, $jenis, $tanggal);
            if ($stmt->execute()) {
                $msg = "✅ Data berhasil ditambahkan.";
            } else {
                $msg = "❌ Gagal menambahkan data.";
            }
            $stmt->close();
        }
        $cek_penyaluran->close();
    }
    $cek_warga->close();
}

// Fungsi Update Data Penyaluran
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_penyaluran'])) {
    $id = intval($_POST['id']);
    $nik = $conn->real_escape_string($_POST['nik_edit']);
    $jenis = $conn->real_escape_string($_POST['jenis_bantuan_edit']);
    $tanggal = $conn->real_escape_string($_POST['tanggal_penyaluran_edit']);
    $status = $conn->real_escape_string($_POST['status']);

    $stmt = $conn->prepare("UPDATE penyaluran SET nik = ?, jenis_bantuan = ?, tanggal_penyaluran = ?, status = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $nik, $jenis, $tanggal, $status, $id);

    if ($stmt->execute()) {
        $msg = "✅ Data berhasil diperbarui.";
    } else {
        $msg = "❌ Gagal memperbarui data.";
    }
    $stmt->close();
}

// Fungsi Hapus Data Penyaluran (hanya admin)
if (isset($_GET['hapus']) && $_SESSION['role'] === 'admin') {
    $id = intval($_GET['hapus']);
    $conn->query("DELETE FROM penyaluran WHERE id = $id");
    $msg = "🗑️ Data berhasil dihapus.";
}

// Fungsi Setujui / Tolak Bantuan (hanya admin)
if (isset($_GET['aksi']) && isset($_GET['id']) && $_SESSION['role'] === 'admin') {
    $id = intval($_GET['id']);
    $aksi = $_GET['aksi']; // nilai: 'disetujui' atau 'ditolak'

    if (in_array($aksi, ['disetujui', 'ditolak'])) {
        $stmt = $conn->prepare("UPDATE penyaluran SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $aksi, $id);

        if ($stmt->execute()) {
            $msg = "✅ Status berhasil diubah menjadi <strong>$aksi</strong>.";
        } else {
            $msg = "❌ Gagal mengubah status.";
        }
        $stmt->close();
    }
}

// Set flash message
if (!empty($msg)) {
    $_SESSION['flash_message'] = "<div class='alert alert-info text-center'>{$msg}</div>";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Ambil pesan flash
if (isset($_SESSION['flash_message'])) {
    $message = $_SESSION['flash_message'];
    unset($_SESSION['flash_message']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Input Penyaluran Bantuan - Desa Petani</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
      <img src="LOGO.jpeg" alt="Logo" width="40" height="40" class="me-2 rounded-circle">
      <h3 class="text-2xl font-bold">Dashboard Penyaluran - Desa Petani</h3>
    </a>
    <div class="d-flex align-items-center">
      <span class="text-white me-3">👤 <?= $_SESSION['username']; ?> (<?= $_SESSION['role']; ?>)</span>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container my-5">
  <h2 class="mb-4">📝 Form Input Penyaluran Bantuan</h2>

  <!-- Tombol Kembali Dinamis -->
  <?php if ($_SESSION['role'] === 'admin'): ?>
    <a href="dashboard_admin.php" class="btn btn-outline-success btn-sm mb-3">&larr; Kembali ke Dashboard Admin</a>
  <?php elseif ($_SESSION['role'] === 'petugas'): ?>
    <a href="dashboard_petugas.php" class="btn btn-outline-success btn-sm mb-3">&larr; Kembali ke Dashboard Petugas</a>
  <?php endif; ?>

  <?php echo isset($message) ? $message : ''; ?>

  <!-- Form Input -->
  <form method="post" class="row g-3 mb-5 card p-4 shadow-sm bg-white">
    <div class="col-md-6">
      <!-- <label for="nik" class="form-label">Masukkan NIK Penerima</label> -->
      <input type="text" name="nik" id="nik" class="form-control" placeholder="Masukkan NIK (16 digit)" maxlength="16" required>
    </div>
    <input type="hidden" name="jenis_bantuan" value="Beras dan BLTDD">
    <input type="hidden" name="tanggal_penyaluran" value="<?= date('Y-m-d') ?>">
    <div class="col-12 text-end">
      <button type="submit" name="simpan_penyaluran" class="btn btn-success">Submit Penyaluran Bantuan</button>
    </div>
  </form>

  <!-- Tabel Riwayat Penyaluran -->
  <div class="card shadow-sm">
    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
      <span>📋 Data Penyaluran Terakhir</span>
      <button onclick="printSection('print-area')" class="btn btn-light btn-sm">🖨️ Cetak</button>
    </div>
    <div class="card-body p-0" id="print-area">
      <table class="table table-striped table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>NO</th>
            <th>NIK</th>
            <th>Nama Lengkap</th>
            <th>Jenis Bantuan</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php
        $sqlData = "SELECT p.*, w.nama_lengkap 
                    FROM penyaluran p
                    LEFT JOIN warga w ON p.nik = w.nik
                    ORDER BY p.tanggal_penyaluran DESC
                    LIMIT 10";
        $resultData = $conn->query($sqlData);
        $no = 1;

        if ($resultData->num_rows > 0) {
            while ($row = $resultData->fetch_assoc()):
        ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nik']) ?></td>
            <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
            <td><?= htmlspecialchars($row['jenis_bantuan']) ?></td>
            <td><?= htmlspecialchars($row['tanggal_penyaluran']) ?></td>
            <!-- Kolom Status -->
            <td>
              <?php
                $status = $row['status'];
                if ($status === 'disetujui') {
                    $badge_class = 'bg-success';
                } elseif ($status === 'ditolak') {
                    $badge_class = 'bg-danger';
                } else {
                    $badge_class = 'bg-secondary';
                }
                echo "<span class='badge $badge_class'>" . ucfirst($status) . "</span>";
              ?>
            </td>
            <!-- Aksi -->
            <td>
              <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">✏️ Edit</button>

              <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus?')" class="btn btn-danger btn-sm mt-2">🗑️ Hapus</a>
              <?php endif; ?>

              <?php if ($_SESSION['role'] === 'admin' && $row['status'] === 'pending'): ?>
                <a href="?aksi=disetujui&id=<?= $row['id'] ?>" onclick="return confirm('Setujui bantuan ini?')" class="btn btn-success btn-sm mt-2">✔️ Setujui</a>
                <a href="?aksi=ditolak&id=<?= $row['id'] ?>" onclick="return confirm('Tolak bantuan ini?')" class="btn btn-warning btn-sm mt-2">✖️ Tolak</a>
              <?php endif; ?>
            </td>
          </tr>

          <!-- Modal Edit -->
          <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
              <form method="post">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Edit Penyaluran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <div class="mb-3">
                      <label class="form-label">NIK</label>
                      <input type="text" name="nik_edit" class="form-control" value="<?= htmlspecialchars($row['nik']) ?>" required>
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Jenis Bantuan</label>
                      <input type="text" name="jenis_bantuan_edit" class="form-control" value="<?= htmlspecialchars($row['jenis_bantuan']) ?>" required>
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Tanggal Penyaluran</label>
                      <input type="date" name="tanggal_penyaluran_edit" class="form-control" value="<?= htmlspecialchars($row['tanggal_penyaluran']) ?>" required>
                    </div>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                    <div class="mb-3">
                      <label class="form-label">Status</label>
                      <select name="status" class="form-select">
                        <option value="pending" <?= $row['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="disetujui" <?= $row['status'] === 'disetujui' ? 'selected' : '' ?>>Disetujui</option>
                        <option value="ditolak" <?= $row['status'] === 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                      </select>
                    </div>
                    <?php endif; ?>
                  </div>
                  <div class="modal-footer">
                    <button type="submit" name="update_penyaluran" class="btn btn-success">Simpan Perubahan</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        <?php endwhile; } else { ?>
          <tr><td colspan="7" class="text-center">Belum ada data penyaluran.</td></tr>
        <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<footer class="bg-success text-white text-center py-3 mt-5">
  &copy; 2025 Sistem Informasi Bantuan Desa Petani
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script Print -->
<script>
function printSection(id) {
  const original = document.body.innerHTML;
  const content = document.getElementById(id).innerHTML;
  document.body.innerHTML = content;
  window.print();
  document.body.innerHTML = original;
}
</script>
</body>
</html>