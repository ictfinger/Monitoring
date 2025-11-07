<?php
include 'dashboard_admin_logic.php';

$page_title = 'Dashboard Admin';
$navbar_title = 'Dashboard Admin - Desa Petani';
include 'includes/header.php';
include 'includes/navbar.php';
?>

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
            <?php foreach ($penyaluran_list as $index => $row): ?>
              <tr>
                <td class="text-center"><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($row['nik']) ?></td>
                <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                <td><?= htmlspecialchars($row['alamat']) ?></td>
                <td class="text-center"><?= htmlspecialchars($row['jumlah_tanggungan']) ?></td>
                <td><?= htmlspecialchars($row['jenis_bantuan']) ?></td>
                <td><?= htmlspecialchars($row['tanggal_penyaluran']) ?></td>
                <td class="text-center">
                  <?php
                  $status = $row['status'];
                  $badge = 'bg-secondary';
                  if ($status === 'disetujui') $badge = 'bg-success';
                  elseif ($status === 'ditolak') $badge = 'bg-danger';
                  ?>
                  <span class="badge <?= $badge ?>"><?= ucfirst($status) ?></span>
                </td>
              </tr>
            <?php endforeach; ?>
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
            <?php foreach ($warga_list as $index => $row): ?>
              <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                <td><?= htmlspecialchars($row['nik']) ?></td>
                <td><?= htmlspecialchars($row['alamat']) ?></td>
                <td class="text-center"><?= htmlspecialchars($row['jumlah_tanggungan']) ?></td>
              </tr>
            <?php endforeach; ?>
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

<script>
function printSection(sectionId) {
  const original = document.body.innerHTML;
  const content = document.getElementById(sectionId).innerHTML;
  document.body.innerHTML = content;
  window.print();
  document.body.innerHTML = original;
}
</script>

<?php include 'includes/footer.php'; ?>
