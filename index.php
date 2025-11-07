<?php
session_start();
include 'koneksi.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $identifier = $_POST['identifier'];
    $password_input = $_POST['password'];

    // Cek apakah identifier adalah NIK (16 digit angka)
    if (ctype_digit($identifier) && strlen($identifier) === 16) {
        // Cari warga berdasarkan NIK
        $stmt = $conn->prepare("SELECT u.id, u.username, u.password, u.role FROM users u JOIN warga w ON u.id = w.user_id WHERE w.nik = ?");
        $stmt->bind_param("s", $identifier);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            // Verifikasi password menggunakan password_verify
            if (password_verify($password_input, $user['password'])) {
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                // Ambil data warga tambahan
                $warga_stmt = $conn->prepare("SELECT * FROM warga WHERE user_id = ?");
                $warga_stmt->bind_param("i", $user['id']);
                $warga_stmt->execute();
                $warga_data = $warga_stmt->get_result()->fetch_assoc();

                if($warga_data) {
                    $_SESSION['nik'] = $warga_data['nik'];
                    $_SESSION['nama_lengkap'] = $warga_data['nama_lengkap'];
                }

                header("Location: warga.php");
                exit();
            }
        }
    }

    // Jika bukan NIK atau login sebagai warga gagal, coba sebagai admin/petugas
    // Cari sebagai admin/petugas berdasarkan username
    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $identifier);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password_input, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: dashboard_admin.php");
            } elseif ($user['role'] === 'petugas') {
                header("Location: dashboard_petugas.php");
            }
            exit();
        }
    }

    // Jika semua pengecekan gagal
    $error = "❌ NIK/Username atau password salah.";
    if (isset($stmt)) {
        $stmt->close();
    }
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