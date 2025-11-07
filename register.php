<?php
session_start();
include 'koneksi.php';

$error = "";
$success = "";

// Hanya proses jika metode request adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil dan bersihkan input
    $nik = trim($_POST['nik']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $alamat = trim($_POST['alamat']);
    $jumlah_tanggungan = filter_input(INPUT_POST, 'jumlah_tanggungan', FILTER_VALIDATE_INT);
    $password_input = $_POST['password'];

    // Validasi NIK: harus 16 digit angka
    if (!preg_match('/^[0-9]{16}$/', $nik)) {
        $error = "❌ NIK harus terdiri dari 16 digit angka.";
    }
    // Validasi nama: tidak boleh kosong
    elseif (empty($nama_lengkap)) {
        $error = "❌ Nama lengkap tidak boleh kosong.";
    }
    // Validasi password: minimal 6 karakter
    elseif (strlen($password_input) < 6) {
        $error = "❌ Password minimal harus 6 karakter.";
    }
    // Validasi jumlah tanggungan
    elseif ($jumlah_tanggungan === false || $jumlah_tanggungan < 0) {
        $error = "❌ Jumlah tanggungan tidak valid.";
    }

    // Jika tidak ada error validasi, lanjutkan
    if (empty($error)) {
        // Cek apakah NIK sudah terdaftar
        $stmt = $conn->prepare("SELECT id FROM warga WHERE nik = ?");
        $stmt->bind_param("s", $nik);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "❌ NIK sudah terdaftar.";
        } else {
            // Hash password
            $hashed_password = password_hash($password_input, PASSWORD_DEFAULT);
            $role = 'warga';
            $username = "warga_" . substr($nik, -4); // Buat username unik

            // Mulai transaksi
            $conn->begin_transaction();

            try {
                // 1. Simpan ke tabel 'users'
                $stmt_user = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
                $stmt_user->bind_param("sss", $username, $hashed_password, $role);
                $stmt_user->execute();
                $user_id = $stmt_user->insert_id;

                // 2. Simpan ke tabel 'warga'
                $stmt_warga = $conn->prepare("INSERT INTO warga (user_id, nik, nama_lengkap, alamat, jumlah_tanggungan) VALUES (?, ?, ?, ?, ?)");
                $stmt_warga->bind_param("isssi", $user_id, $nik, $nama_lengkap, $alamat, $jumlah_tanggungan);
                $stmt_warga->execute();

                // Jika berhasil, commit transaksi
                $conn->commit();

                // Arahkan ke halaman login dengan notifikasi sukses
                header("Location: index.php?registered=true");
                exit();

            } catch (mysqli_sql_exception $exception) {
                // Jika gagal, rollback transaksi
                $conn->rollback();
                $error = "❌ Gagal mendaftar. Silakan coba lagi.";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Registrasi Warga</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-header bg-success text-white text-center">📝 Form Registrasi Warga</div>
        <div class="card-body">

          <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>

          <form method="post" novalidate>
            <div class="mb-3">
              <label for="nik" class="form-label">NIK (16 Digit Angka)</label>
              <input type="text" name="nik" id="nik" class="form-control" required maxlength="16" pattern="\d{16}" value="<?= isset($nik) ? htmlspecialchars($nik) : '' ?>">
            </div>
            <div class="mb-3">
              <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
              <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" required value="<?= isset($nama_lengkap) ? htmlspecialchars($nama_lengkap) : '' ?>">
            </div>
            <div class="mb-3">
              <label for="alamat" class="form-label">Alamat</label>
              <textarea name="alamat" id="alamat" class="form-control" required><?= isset($alamat) ? htmlspecialchars($alamat) : '' ?></textarea>
            </div>
            <div class="mb-3">
              <label for="jumlah_tanggungan" class="form-label">Jumlah Tanggungan</label>
              <input type="number" name="jumlah_tanggungan" id="jumlah_tanggungan" class="form-control" required min="0" value="<?= isset($jumlah_tanggungan) ? htmlspecialchars($jumlah_tanggungan) : '' ?>">
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" name="password" id="password" class="form-control" required minlength="6">
            </div>

            <button type="submit" class="btn btn-success w-100">Daftar</button>
          </form>

        </div>
        <div class="card-footer text-center">
          <small>Sudah punya akun? <a href="index.php">Login di sini</a></small>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
