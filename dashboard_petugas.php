<?php
session_start();
include 'auth.php';
include 'koneksi.php';

// Hanya petugas yang bisa akses halaman ini
if ($_SESSION['role'] !== 'petugas') {
    header("Location: index.php");
    exit;
}

// Ambil data statistik
$jumlah_disetujui = $conn->query("SELECT COUNT(*) FROM penyaluran WHERE status = 'disetujui'")->fetch_array()[0];
$jumlah_pending = $conn->query("SELECT COUNT(*) FROM penyaluran WHERE status = 'pending'")->fetch_array()[0];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Petugas</title>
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
      font-weight: 500;
      padding: 0.5em 0.75em;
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
      <h3 class="text-2xl font-bold">Dashboard Petugas - Desa Petani</h3>
    </a>
    <div class="d-flex align-items-center">
      <span class="text-white me-3">👤 <?= $_SESSION['username']; ?></span>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container my-5">

  <!-- Statistik Ringkasan -->
  <div class="row g-3 mb-4">
    <div class="col-md-6">
      <div class="card text-white bg-success text-center p-3 shadow-sm h-100">
        <h6>Data Disetujui</h6>
        <h4><?= $jumlah_disetujui ?></h4>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card text-white bg-warning text-center p-3 shadow-sm h-100">
        <h6>Pending</h6>
        <h4><?= $jumlah_pending ?></h4>
      </div>
    </div>
  </div>

  <!-- DATA PENYALURAN -->
  <div class="card mb-4 shadow-sm">
    <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
      <span>📦 Data Penyaluran</span>
      <div class="d-flex gap-2">
        <a href="kelola_warga.php" class="btn btn-primary btn-sm">👥 Kelola Warga</a>
        <a href="penyaluran.php" class="btn btn-warning btn-sm">+ Tambah Penyaluran</a>
        <button onclick="printSection('penyaluran-data')" class="btn btn-light btn-sm">🖨️ Cetak</button>
      </div>
    </div>
    <div class="card-body p-0">
      <div id="penyaluran-data" class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="text-center">#</th>
              <th>NIK</th>
              <th>Nama Lengkap</th>
              <th>Jenis Bantuan</th>
              <th>Tanggal</th>
              <th>Status</th>
              
            </tr>
          </thead>
          <tbody>
            <?php
            // Query: ambil data penyaluran beserta nama warga
            $sqlData = "SELECT p.*, w.nama_lengkap 
                        FROM penyaluran p
                        LEFT JOIN warga w ON p.nik = w.nik
                        ORDER BY p.tanggal_penyaluran DESC
                        LIMIT 10";
            $resultData = $conn->query($sqlData);
            $no = 1;

            if ($resultData && $resultData->num_rows > 0) {
                while ($row = $resultData->fetch_assoc()):
                    $status = $row['status'];
                    if ($status === 'disetujui') {
                        $badge_class = 'bg-success';
                    } elseif ($status === 'ditolak') {
                        $badge_class = 'bg-danger';
                    } else {
                        $badge_class = 'bg-secondary';
                    }
            ?>
              <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nik']) ?></td>
                <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                <td><?= htmlspecialchars($row['jenis_bantuan']) ?></td>
                <td><?= htmlspecialchars($row['tanggal_penyaluran']) ?></td>
                <td class="text-center">
                  <span class="badge <?= $badge_class ?>"><?= ucfirst($status) ?></span>
                </td>
                <!--<td class="text-center">
                  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">✏️ Edit</button>
                  <?php if ($row['status'] === 'pending'): ?>
                    <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus?')" class="btn btn-danger btn-sm mt-2">🗑️ Hapus</a>
                  <?php endif; ?>
                </td>-->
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
                        <div class="mb-3">
                          <label class="form-label">Status</label>
                          <select name="status" class="form-select" disabled>
                            <option value="pending" <?= $row['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="disetujui" <?= $row['status'] === 'disetujui' ? 'selected' : '' ?>>Disetujui</option>
                            <option value="ditolak" <?= $row['status'] === 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                          </select>
                          <small class="text-muted">Status hanya bisa diubah oleh admin</small>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" name="update_penyaluran" class="btn btn-success">Simpan Perubahan</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            <?php endwhile; } else { ?>
              <tr><td colspan="7" class="text-center py-4">Belum ada data penyaluran.</td></tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- DATA WARGA -->
  <div class="card mb-4 shadow-sm">
    <div class="card-header bg-info text-white">👥 Data Warga</div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Nama</th>
              <th>NIK</th>
              <th>Alamat</th>
              <th>Tanggungan</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $warga = $conn->query("SELECT * FROM warga ORDER BY id DESC");
            $no = 1;
            while ($row = $warga->fetch_assoc()):
            ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                <td><?= htmlspecialchars($row['nik']) ?></td>
                <td><?= htmlspecialchars($row['alamat']) ?></td>
                <td class="text-center"><?= $row['jumlah_tanggungan'] ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Tombol Kembali Dinamis -->
  <div class="text-end mb-4">
    <a href="dashboard_admin.php" class="btn btn-outline-success btn-sm">&larr; Kembali ke Dashboard Admin</a>
  </div>

</div>

<footer class="bg-success text-white text-center py-3 mt-5">
  &copy; 2025 Sistem Informasi Bantuan Desa
</footer>

<!-- Bootstrap JS -->
<script src=" https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script Print -->
<script>
function printSection(sectionId) {
  const original = document.body.innerHTML;
  const content = document.getElementById(sectionId).innerHTML;
  document.body.innerHTML = content;
  window.print();
  document.body.innerHTML = original;
}
</script>
</body>
</html>