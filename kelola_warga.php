<?php
include 'kelola_warga_logic.php';

$page_title = 'Kelola Warga';
$navbar_title = 'Kelola Warga - Desa Petani';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="m-0">👥 Kelola Data Warga</h2>
    <?php if ($_SESSION['role'] === 'admin'): ?>
      <a href="dashboard_admin.php" class="btn btn-outline-success">&larr; Kembali</a>
    <?php else: ?>
      <a href="dashboard_petugas.php" class="btn btn-outline-success">&larr; Kembali</a>
    <?php endif; ?>
  </div>

  <?= $message ?>

  <!-- Form Tambah Warga -->
  <div class="card p-4 shadow-sm mb-5 bg-white">
    <h5 class="mb-3 fw-bold">➕ Tambah Warga Baru</h5>
    <form method="post">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" name="nama_lengkap" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">NIK (16 Digit)</label>
          <input type="text" name="nik" class="form-control" maxlength="16" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Alamat</label>
          <input type="text" name="alamat" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Jumlah Tanggungan</label>
          <input type="number" name="jumlah_tanggungan" min="0" class="form-control" required>
        </div>
      </div>
      <button type="submit" name="simpan" class="btn btn-success w-100 mt-3">Simpan Warga</button>
    </form>
  </div>

  <!-- Tabel Data Warga -->
  <div class="card shadow-sm">
    <div class="card-header bg-success text-white">📊 Data Warga Terdaftar</div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Nama</th>
              <th>NIK</th>
              <th>Alamat</th>
              <th class="text-center">Tanggungan</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($warga_list)): ?>
              <tr><td colspan="5" class="text-center py-4">Belum ada data warga.</td></tr>
            <?php else: ?>
              <?php foreach ($warga_list as $warga): ?>
                <tr>
                  <td><?= htmlspecialchars($warga['nama_lengkap']) ?></td>
                  <td><?= htmlspecialchars($warga['nik']) ?></td>
                  <td><?= htmlspecialchars($warga['alamat']) ?></td>
                  <td class="text-center"><?= $warga['jumlah_tanggungan'] ?></td>
                  <td class="text-center">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $warga['id'] ?>">✏️ Edit</button>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                      <a href="?hapus=<?= $warga['id'] ?>" onclick="return confirm('Yakin ingin menghapus?')" class="btn btn-danger btn-sm">🗑️ Hapus</a>
                    <?php endif; ?>
                  </td>
                </tr>

                <!-- Modal Edit -->
                <div class="modal fade" id="editModal<?= $warga['id'] ?>" tabindex="-1">
                  <div class="modal-dialog">
                    <form method="post">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title">Edit Data Warga</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                          <input type="hidden" name="id" value="<?= $warga['id'] ?>">
                          <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($warga['nama_lengkap']) ?>" required>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">NIK</label>
                            <input type="text" name="nik" class="form-control" value="<?= htmlspecialchars($warga['nik']) ?>" required>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <input type="text" name="alamat" class="form-control" value="<?= htmlspecialchars($warga['alamat']) ?>" required>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">Jumlah Tanggungan</label>
                            <input type="number" name="jumlah_tanggungan" class="form-control" value="<?= $warga['jumlah_tanggungan'] ?>" min="0" required>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">Password Baru (Opsional)</label>
                            <input type="password" name="password_baru" class="form-control" placeholder="Kosongkan jika tidak diubah">
                          </div>
                        </div>
                        <div class="modal-footer">
                           <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                          <button type="submit" name="update" class="btn btn-success">Simpan</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
