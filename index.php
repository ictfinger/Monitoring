<?php
session_start();
include 'koneksi.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $identifier = $conn->real_escape_string($_POST['identifier']);
    $password = md5($_POST['password']); // Masih pakai MD5 sesuai permintaan

    // Langkah 1: Cek apakah input adalah NIK (harus 16 digit angka)
    if (ctype_digit($identifier) && strlen($identifier) === 16) {
        // Cari di tabel warga berdasarkan NIK
        $query = "SELECT w.user_id, u.username, u.role, w.nik 
                  FROM warga w
                  JOIN users u ON w.user_id = u.id
                  WHERE w.nik = ?";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $identifier);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verifikasi password
            $check_user = $conn->query("SELECT * FROM users WHERE id = {$user['user_id']} AND password = '$password'");
            if ($check_user->num_rows === 1) {
                $userData = $check_user->fetch_assoc();

                // Simpan data sesi
                $_SESSION['user_id'] = $userData['id'];
                $_SESSION['username'] = $userData['username'];
                $_SESSION['role'] = $userData['role'];

                // Ambil tambahan data warga
                $warga_data = $conn->query("SELECT * FROM warga WHERE nik = '{$user['nik']}'")->fetch_assoc();
                if ($warga_data) {
                    $_SESSION['nik'] = $warga_data['nik'];
                    $_SESSION['nama_lengkap'] = $warga_data['nama_lengkap'];
                    $_SESSION['alamat'] = $warga_data['alamat'];
                    $_SESSION['jumlah_tanggungan'] = $warga_data['jumlah_tanggungan'];
                }

                header("Location: warga.php");
                exit();
            } else {
                $error = "❌ Password salah.";
            }
        }
    }

    // Langkah 2: Jika bukan NIK atau gagal, cek ke tabel users sebagai admin/petugas
    $stmt = $conn->prepare("SELECT id, username, role FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $identifier, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Simpan dasar sesi
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Redirect berdasarkan role
        if ($user['role'] === 'admin') {
            header("Location: dashboard_admin.php");
        } elseif ($user['role'] === 'petugas') {
            header("Location: dashboard_petugas.php");
        }

        exit();
    } else {
        $error = "❌ NIK/Username atau password salah.";
    }

    $stmt->close();
}
?>








<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Sistem Bantuan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow">
        <div class="card-header bg-success text-white text-center">🔐 Login Pengguna</div>
        <div class="card-body">

          <?php if (isset($_GET['registered'])) : ?>
            <div class="alert alert-success text-center">✅ Registrasi berhasil, silakan login.</div>
          <?php endif; ?>

          <?php if (!empty($error)) : ?>
            <div class="alert alert-danger text-center"><?= $error ?></div>
          <?php endif; ?>

          <form method="post">
            <div class="mb-3">
              <label for="identifier" class="form-label">NIK / Username</label>
              <input type="text" name="identifier" id="identifier" class="form-control" required value="<?php echo isset($identifier) ? htmlspecialchars($identifier) : ''; ?>">
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Login</button>
          </form>

        </div>
        <!--<div class="card-footer text-center">
          <small>Belum punya akun ya? <a href="register.php">Daftar di sini</a></small>
        </div> -->
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>