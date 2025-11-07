<?php
session_start();
include 'auth.php';
include 'koneksi.php';

// Hanya admin yang bisa akses halaman ini
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Ambil data statistik
$jumlah_warga = $conn->query("SELECT COUNT(*) FROM warga")->fetch_array()[0];
$jumlah_disetujui = $conn->query("SELECT COUNT(*) FROM penyaluran WHERE status = 'disetujui'")->fetch_array()[0];
$jumlah_ditolak = $conn->query("SELECT COUNT(*) FROM penyaluran WHERE status = 'ditolak'")->fetch_array()[0];
$jumlah_pending = $conn->query("SELECT COUNT(*) FROM penyaluran WHERE status = 'pending'")->fetch_array()[0];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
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
<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="LOGO.jpeg" alt="Logo" width="40" height="40" class="me-2 rounded-circle">
     <h3 class="text-2xl font-bold">Dashboard Admin - Desa Petani</h3>
    </a>
    <div class="d-flex align-items-center">
      <span class="text-white me-3">👤 <?= $_SESSION['username']; ?></span>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container my-4">

  <!-- Statistik Ringkasan -->
  <div class="row g-3 mb-4">
    <div class="col-md-3">
      <div class="card text-white bg-primary text-center p-3 shadow-sm h-100">
        <h6>Total Warga</h6>
        <h4><?= $jumlah_warga ?></h4>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-success text-center p-3 shadow-sm h-100">
        <h6>Data Disetujui</h6>
        <h4><?= $jumlah_disetujui ?></h4>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-danger text-center p-3 shadow-sm h-100">
        <h6>Ditolak</h6>
        <h4><?= $jumlah_ditolak ?></h4>
      </div>
    </div>
    <div class="col-md-3">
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
      <div class="d-flex gap-2 flex-wrap">
        <a href="kelola_warga.php" class="btn btn-primary btn-sm">👥 Kelola Warga</a>
        <a href="kelola_petugas.php" class="btn btn-success btn-sm">👮 Kelola Petugas</a>
        <a href="laporan.php" class="btn btn-warning btn-sm">📊 Laporan</a>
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
              <th>Nama</th>
              <th>Alamat</th>
              <th>Tanggungan</th>
              <th>Jenis Bantuan</th>
              <th>Tanggal</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            // Query: ambil data penyaluran beserta nama warga
            $penyaluran = $conn->query("
              SELECT p.*, w.nama_lengkap, w.alamat, w.jumlah_tanggungan 
              FROM penyaluran p 
              LEFT JOIN warga w ON p.nik = w.nik 
              ORDER BY p.id DESC
            ");
            $no = 1;
            while ($row = $penyaluran->fetch_assoc()):
                $status = $row['status'];
                if ($status === 'disetujui') {
                    $badge = 'bg-success';
                } elseif ($status === 'ditolak') {
                    $badge = 'bg-danger';
                } else {
                    $badge = 'bg-secondary';
                }
            ?>
              <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nik']) ?></td>
                <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                <td><?= htmlspecialchars($row['alamat']) ?></td>
                <td class="text-center"><?= htmlspecialchars($row['jumlah_tanggungan']) ?></td>
                <td><?= htmlspecialchars($row['jenis_bantuan']) ?></td>
                <td><?= htmlspecialchars($row['tanggal_penyaluran']) ?></td>
                <td class="text-center">
                  <span class="badge <?= $badge ?>"><?= ucfirst($status) ?></span>
                </td>
              </tr>
            <?php endwhile; ?>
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
                <td class="text-center"><?= htmlspecialchars($row['jumlah_tanggungan']) ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- LINK DASHBOARD WARGA -->
  <div class="text-center mb-4">
    <a href="list_warga.php" class="btn btn-outline-primary">🔍 Lihat Dashboard Warga</a>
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