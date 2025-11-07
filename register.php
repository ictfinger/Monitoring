<?php
session_start();
include 'koneksi.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $conn->real_escape_string($_POST['role']);

    if ($role === 'warga') {
        // Validasi NIK (harus 16 digit angka)
        $nik = $conn->real_escape_string($_POST['nik']);
        if (!ctype_digit($nik) || strlen($nik) !== 16) {
            $error = "❌ NIK harus berupa 16 digit angka.";
        }

        $nama_lengkap = $conn->real_escape_string($_POST['nama_lengkap']);
        $alamat = $conn->real_escape_string($_POST['alamat']);
        $jumlah_tanggungan = intval($_POST['jumlah_tanggungan']);
        $password = md5($_POST['password']); // ⚠️ Ganti nanti dengan password_hash()
        $username = "warga_" . substr($nik, -4); // buat username otomatis dari NIK

        // Cek apakah NIK sudah terdaftar
        $cek_nik = $conn->query("SELECT * FROM warga WHERE nik = '$nik'");
        if ($cek_nik->num_rows > 0) {
            $error = "❌ NIK sudah terdaftar.";
        }

    } else {
        // Untuk admin/petugas, gunakan username
        $username = $conn->real_escape_string($_POST['username']);
        $password = md5($_POST['password']); // ⚠️ Ganti nanti dengan password_hash()
        $role = in_array($role, ['admin', 'petugas']) ? $role : 'petugas';
        
        // Cek apakah username sudah ada
        $cek_user = $conn->query("SELECT * FROM users WHERE username = '$username'");
        if ($cek_user->num_rows > 0) {
            $error = "❌ Username sudah terdaftar.";
        }
    }

    if (empty($error)) {
        // Simpan ke tabel users
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $password, $role);
        $stmt->execute();
        $user_id = $stmt->insert_id;
        $stmt->close();

        // Jika role adalah warga, simpan ke tabel warga
        if ($role === 'warga') {
            $stmt_warga = $conn->prepare("INSERT INTO warga (user_id, nik, nama_lengkap, alamat, jumlah_tanggungan) VALUES (?, ?, ?, ?, ?)");
            $stmt_warga->bind_param("isssi", $user_id, $nik, $nama_lengkap, $alamat, $jumlah_tanggungan);
            $stmt_warga->execute();
            $stmt_warga->close();
        }

        $success = "✅ Registrasi berhasil. Silakan login.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Registrasi Pengguna</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-header bg-success text-white text-center">📝 Form Registrasi</div>
        <div class="card-body">

          <?php if (!empty($success)): ?>
            <div class="alert alert-success text-center"><?= $success ?></div>
          <?php endif; ?>

          <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center"><?= $error ?></div>
          <?php endif; ?>

          <form method="post">
            <div class="mb-3">
              <label for="role" class="form-label">Daftar Sebagai</label>
              <select name="role" id="role" class="form-control" required>
                <option value="">-- Pilih Role --</option>
                <!--<option value="admin">Admin</option>
                <option value="petugas">Petugas</option> -->
                <option value="warga">Warga</option>
              </select>
            </div>

            <!-- Bagian untuk Warga -->
            <div id="wargaFields" style="display:none;">
              <div class="mb-3">
                <label for="nik" class="form-label">NIK (16 Digit Angka)</label>
                <input type="text" name="nik" id="nik" class="form-control" maxlength="16">
              </div>
              <div class="mb-3">
                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control">
              </div>
              <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea name="alamat" id="alamat" class="form-control"></textarea>
              </div>
              <div class="mb-3">
                <label for="jumlah_tanggungan" class="form-label">Jumlah Tanggungan</label>
                <input type="number" name="jumlah_tanggungan" id="jumlah_tanggungan" class="form-control" min="0">
              </div>
            </div>

            <!-- Bagian untuk Admin / Petugas -->
            <div id="nonWargaFields" style="display:block;">
              <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" id="username" class="form-control">
              </div>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" name="password" id="password" class="form-control" required>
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

<script>
  document.getElementById('role').addEventListener('change', function () {
    const wargaFields = document.getElementById('wargaFields');
    const nonWargaFields = document.getElementById('nonWargaFields');

    if (this.value === 'warga') {
      wargaFields.style.display = 'block';
      nonWargaFields.style.display = 'none';
    } else {
      wargaFields.style.display = 'none';
      nonWargaFields.style.display = 'block';
    }
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>