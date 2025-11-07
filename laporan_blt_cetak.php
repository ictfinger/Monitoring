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
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
      font-size: 14px;
    }

    h2, h4 {
      text-align: center;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      text-align: center;
      vertical-align: middle;
      padding: 8px;
      word-wrap: break-word;
      font-size: 12px;
    }

    thead {
      display: table-header-group;
    }

    tfoot {
      display: table-footer-group;
    }

    tr {
      page-break-inside: avoid;
      page-break-after: auto;
    }

    @media print {
      body {
        background-color: white !important;
        color: black !important;
        margin: 0;
        padding: 0;
      }

      .container {
        max-width: 100%;
        padding: 10px;
      }

      table {
        page-break-inside: auto;
      }

      .signature {
        page-break-inside: avoid;
        margin-top: 100px;
        text-align: right;
        padding-right: 100px;
      }

      .no-print {
        display: none !important;
      }

      .table th, .table td {
        font-size: 12px;
        padding: 6px;
      }
    }

    .signature {
      margin-top: 100px;
      text-align: right;
      padding-right: 100px;
    }

    .fw-bold {
      font-weight: bold;
    }

    .text-center {
      text-align: center;
    }

    .underline {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="container my-5">
  <h2 class="mb-3">LAPORAN DATA PENERIMA MANFAAT BLT</h2>
  <h4 class="mb-3">DESA PETANI</h4>
  <h5 class="mb-4">TAHUN ANGGARAN <?= htmlspecialchars($tahun); ?></h5>

  <?php if ($bulan): ?>
    <p class="text-center"><?= $bulan_list[$bulan]; ?> <?= htmlspecialchars($tahun); ?></p>
  <?php endif; ?>

  <table class="table table-bordered table-sm align-middle">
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
        <tr><td colspan="7" class="py-3">❌ Belum ada data penerima BLT sesuai filter.</td></tr>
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
  <div class="mt-5 signature">
    <p>Pj. Kepala Desa Petani</p>
    <br><br><br>
    <p class="fw-bold">(JUPRIZAL)</p>
    <p>NIP. 19820214 200901 1 004</p>
  </div>
</div>

<script>
  // Otomatis trigger cetak setelah halaman dimuat
  window.onload = function() {
    window.print();
  };
</script>

</body>
</html>