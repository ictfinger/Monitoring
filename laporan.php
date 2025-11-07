<?php
session_start();
include 'auth.php';
include 'koneksi.php';

// Hanya admin yang bisa akses halaman ini
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Ambil bulan dan tahun dari GET
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : '';
$tahun = isset($_GET['tahun']) ? trim($_GET['tahun']) : date('Y');

// Validasi input bulan
$valid_bulan = ['', '01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];
if (!in_array($bulan, $valid_bulan)) {
    $bulan = '';
}

// Validasi input tahun
if (!is_numeric($tahun) || strlen($tahun) != 4 || intval($tahun) < 2000 || intval($tahun) > 2100) {
    $tahun = date('Y');
}

// Query data berdasarkan bulan dan tahun
$sql = "
    SELECT p.id, p.nik, w.nama_lengkap, w.alamat, w.jumlah_tanggungan, p.jenis_bantuan, p.tanggal_penyaluran
    FROM penyaluran p
    LEFT JOIN warga w ON p.nik = w.nik
    WHERE p.status != 'ditolak'
";

if ($bulan && $tahun) {
    $sql .= " AND MONTH(p.tanggal_penyaluran) = '" . $conn->real_escape_string($bulan) . "'";
    $sql .= " AND YEAR(p.tanggal_penyaluran) = '" . $conn->real_escape_string($tahun) . "'";
} elseif ($tahun) {
    $sql .= " AND YEAR(p.tanggal_penyaluran) = '" . $conn->real_escape_string($tahun) . "'";
}

$sql .= " ORDER BY p.tanggal_penyaluran DESC";

$result = $conn->query($sql);
$total_rows = $result->num_rows;

// Daftar nama bulan
$bulan_list = [
    '01' => 'Januari',
    '02' => 'Februari',
    '03' => 'Maret',
    '04' => 'April',
    '05' => 'Mei',
    '06' => 'Juni',
    '07' => 'Juli',
    '08' => 'Agustus',
    '09' => 'September',
    '10' => 'Oktober',
    '11' => 'November',
    '12' => 'Desember'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Penerima BLT - Desa Petani</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
    .table th,
    .table td {
      vertical-align: middle;
      text-align: center;
    }
    .text-center {
      text-align: center;
    }
    .fw-bold {
      font-weight: bold;
    }
    .underline {
      text-decoration: underline;
    }
    .signature {
      margin-top: 100px;
      text-align: right;
      padding-right: 100px;
    }

    @media print {
      nav, .no-print {
        display: none !important;
      }
      body {
        background-color: white;
        color: black;
      }
      table {
        page-break-inside: auto;
      }
      tr {
        page-break-inside: avoid;
        page-break-after: auto;
      }
      thead {
        display: table-header-group;
      }
      tfoot {
        display: table-footer-group;
      }
      .signature {
        page-break-inside: avoid;
        margin-top: 80px;
        padding-right: 80px;
      }
    }
  </style>
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm no-print">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="LOGO.jpeg" alt="Logo" width="40" height="40" class="me-2 rounded-circle">
      Sistem Bantuan Desa Petani
    </a>
    <div class="d-flex align-items-center">
      <span class="text-white me-3"><?= htmlspecialchars($_SESSION['username']); ?> (<?= htmlspecialchars($_SESSION['role']); ?>)</span>
      <a href="dashboard_admin.php" class="btn btn-light btn-sm me-2">⬅️ Kembali</a>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container my-5">
  <h2 class="text-center mb-4">📊 LAPORAN DATA PENERIMA MANFAAT BLT DESA PETANI</h2>
  <h4 class="text-center mb-4">TAHUN ANGGARAN <?= htmlspecialchars($tahun); ?></h4>

  <?php if ($bulan): ?>
    <p class="text-center text-muted"><?= $bulan_list[$bulan]; ?> <?= htmlspecialchars($tahun); ?></p>
  <?php endif; ?>

  <!-- Form Filter Bulan & Tahun -->
  <form method="get" class="card p-4 shadow-sm mb-4 bg-white no-print">
    <h5 class="mb-3">📅 Filter Laporan</h5>
    <div class="row g-3 align-items-end">
      <div class="col-md-4">
        <label class="form-label">Pilih Bulan</label>
        <select name="bulan" class="form-select">
          <option value="">-- Semua Bulan --</option>
          <?php foreach ($bulan_list as $key => $val): ?>
            <option value="<?= $key ?>" <?= $bulan == $key ? 'selected' : '' ?>><?= $val ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Pilih Tahun</label>
        <input type="number" name="tahun" class="form-control" placeholder="Contoh: 2025" value="<?= htmlspecialchars($tahun); ?>">
      </div>
      <div class="col-md-4">
        <button type="submit" class="btn btn-success w-100">🔍 Tampilkan Laporan</button>
      </div>
    </div>
    <div class="mt-3">
      <a href="<?= $_SERVER['PHP_SELF']; ?>" class="btn btn-secondary btn-sm">🔄 Reset Filter</a>
    </div>
  </form>

  <!-- Tombol Print -->
<div class="text-end mb-3 no-print">
    <a href="laporan_blt_cetak.php?bulan=<?= htmlspecialchars($bulan) ?>&tahun=<?= htmlspecialchars($tahun) ?>" target="_blank" class="btn btn-primary">🖨️ Cetak Laporan</a>
</div>
  
  
  

  <!-- Tabel Laporan -->
  <div class="card shadow-sm">
    <div class="card-body p-4">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>No.</th>
            <th>NIK</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Jumlah Tanggungan</th>
            <th>Jenis Bantuan</th>
            <th>Tanggal Penyaluran</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($total_rows > 0): ?>
            <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nik']) ?></td>
                <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                <td><?= htmlspecialchars($row['alamat']) ?></td>
                <td><?= htmlspecialchars($row['jumlah_tanggungan']) ?></td>
                <td><?= htmlspecialchars($row['jenis_bantuan']) ?></td>
                <td><?= date('d F Y', strtotime($row['tanggal_penyaluran'])) ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="7" class="text-center py-4">❌ Belum ada data penerima BLT sesuai filter.</td></tr>
          <?php endif; ?>
        </tbody>
        <tfoot>
          <?php if ($total_rows > 0): ?>
            <tr class="table-secondary">
              <td colspan="7" class="text-end"><strong>Total Penerima: <?= $total_rows ?></strong></td>
            </tr>
          <?php endif; ?>
        </tfoot>
      </table>

      <!-- Footer Tanda Tangan -->
      <div class="mt-5 d-flex justify-content-between">
        <div>
          <p>Ditetapkan di Petani,</p>
          <p>Pada Tanggal: ______________</p>
        </div>
        <div class="signature">
          <p>Pj. Kepala Desa Petani</p>
          <br><br><br>
          <p class="fw-bold">(JUPRIZAL)</p>
          <p>NIP. 19820214 200901 1 004</p>
        </div>
      </div>
    </div>
  </div>
</div>

<footer class="bg-success text-white text-center py-3 mt-5 no-print">
  &copy; <?= date('Y') ?> Sistem Informasi Bantuan Desa Petani
</footer>

<script src=" https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>