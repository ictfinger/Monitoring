<?php
session_start();
include 'koneksi.php';

// ✅ Cek apakah pengguna sudah login dan berperan sebagai warga
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'warga') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ✅ Cek apakah user sudah pernah input data
$cek = $conn->prepare("SELECT id FROM warga WHERE user_id = ?");
$cek->bind_param("i", $user_id);
$cek->execute();
$cek_result = $cek->get_result();
$sudah_input = $cek_result->num_rows > 0;
$cek->close();

// Proses form simpan warga
$msg = "";
$msg_type = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($sudah_input) {
        $msg = "⚠️ Anda sudah mengisi data warga. Tidak bisa menginput dua kali.";
        $msg_type = "warning";
    } else {
        $nama = $conn->real_escape_string($_POST['nama']);
        $nik = $conn->real_escape_string($_POST['nik']);
        $alamat = $conn->real_escape_string($_POST['alamat']);
        $tanggungan = intval($_POST['tanggungan']);

        // Validasi NIK harus 16 digit
        if (!ctype_digit($nik) || strlen($nik) != 16) {
            $msg = "❌ NIK harus 16 digit angka.";
            $msg_type = "error";
        } else {
            // Cek apakah data sesuai referensi
            $cek_ref = $conn->prepare("SELECT * FROM data_referensi_warga WHERE nama_lengkap = ? AND nik = ? AND alamat = ?");
            $cek_ref->bind_param("sss", $nama, $nik, $alamat);
            $cek_ref->execute();
            $result_ref = $cek_ref->get_result();

            if ($result_ref->num_rows === 0) {
                $msg = "❌ Data yang Anda masukkan tidak sesuai dengan referensi. Silakan cek kembali.";
                $msg_type = "error";
            } else {
                // Simpan ke database
                $stmt = $conn->prepare("INSERT INTO warga (user_id, nama_lengkap, nik, alamat, jumlah_tanggungan) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("isssi", $user_id, $nama, $nik, $alamat, $tanggungan);

                if ($stmt->execute()) {
                    $msg = "✅ Data warga berhasil disimpan.";
                    $msg_type = "success";
                    $sudah_input = true;
                } else {
                    $msg = "❌ Gagal menyimpan data.";
                    $msg_type = "error";
                }
                $stmt->close();
            }
            $cek_ref->close();
        }
    }

    // Set flash message
    $_SESSION['flash_message'] = "<div class='alert alert-{$msg_type}'>{$msg}</div>";
    header("Location: dashboard_warga.php");
    exit;
}

// Ambil data warga terkini
$stmt_data = $conn->prepare("
    SELECT w.id, w.nama_lengkap, w.nik, w.alamat, w.jumlah_tanggungan, p.status
    FROM warga w
    LEFT JOIN penyaluran p ON w.nik = p.nik
    WHERE w.user_id = ?
    ORDER BY w.id DESC
    LIMIT 1
");
$stmt_data->bind_param("i", $user_id);
$stmt_data->execute();
$data_result = $stmt_data->get_result();

$row = $data_result->fetch_assoc();
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Warga</title>
  <!-- Tailwind CSS -->
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
  </style>
</head>
<body class="bg-gray-100 min-h-screen text-gray-800">

<!-- NAVBAR -->
<header class="bg-green-700 text-white shadow-md">
  <div class="container mx-auto px-6 py-4 flex justify-between items-center">
    <div class="flex items-center space-x-3">
      <img src="LOGO.jpeg" alt="Logo Desa" class="w-10 h-10 rounded-full border border-white">
      <h1 class="text-xl md:text-2xl font-bold">Sistem Bantuan Desa Petani</h1>
    </div>
    <div class="flex items-center space-x-4">
      <span class="text-sm"><?= $_SESSION['username']; ?> (Warga)</span>
      <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white text-sm px-4 py-2 rounded">Logout</a>
    </div>
  </div>
</header>

<!-- MAIN CONTENT -->
<main class="container mx-auto px-4 py-6 max-w-4xl">
  <h2 class="text-2xl font-semibold mb-6">👤 Dashboard Warga - <?= $_SESSION['username'] ?></h2>

  <!--Tombol Kembali Dinamis -->
  <!--<div class="mb-4">
    <a href="dashboard_admin.php" class="inline-block bg-green-600 hover:bg-green-700 text-white px-4 py-1 rounded">&larr; Kembali ke Dashboard Admin</a>
  </div> -->

  <!-- Pesan Status -->
  <?php if (isset($_SESSION['flash_message'])): ?>
    <div class="mb-6 p-4 rounded <?= strpos($_SESSION['flash_message'], 'success') ? 'bg-green-100 text-green-700' : (strpos($_SESSION['flash_message'], 'warning') ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') ?>">
      <?= $_SESSION['flash_message'] ?>
    </div>
    <?php unset($_SESSION['flash_message']); ?>
  <?php endif; ?>

  <!-- Form Input Data Warga -->
  <?php if (!$sudah_input): ?>
    <section class="mb-8">
      <div class="bg-white p-6 rounded shadow">
        <h3 class="text-lg font-semibold mb-4">📝 Isi Data Penerima Bantuan</h3>
        <form method="post" class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <input type="text" name="nama" placeholder="Nama Lengkap" required class="border p-2 rounded focus:ring-2 focus:ring-green-400">
          <input type="text" name="nik" placeholder="NIK (16 digit)" required minlength="16" maxlength="16" class="border p-2 rounded focus:ring-2 focus:ring-green-400">
          <input type="text" name="alamat" placeholder="Alamat" required class="border p-2 rounded focus:ring-2 focus:ring-green-400">
          <input type="number" name="tanggungan" placeholder="Jumlah Tanggungan" required min="0" class="border p-2 rounded focus:ring-2 focus:ring-green-400">
          <button type="submit" class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded md:col-span-2">Simpan Warga</button>
        </form>
      </div>
    </section>
  <?php else: ?>
    <div class="bg-yellow-100 text-yellow-700 p-4 rounded mb-6">
      ⚠️ Anda sudah mengisi data warga. Tidak bisa menambahkan lagi.
    </div>
  <?php endif; ?>

  <!-- Tabel Riwayat Penyaluran -->
  <section class="bg-white p-6 rounded shadow" id="print-area">
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-lg font-semibold">📋 Riwayat Penyaluran Bantuan</h3>
      <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">🖨️ Cetak</button>
    </div>

    <?php if ($row): ?>
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-100">
          <tr>
            <th class="p-2 border text-left">No.</th>
            <th class="p-2 border text-left">Nama</th>
            <th class="p-2 border text-left">NIK</th>
            <th class="p-2 border text-left">Alamat</th>
            <th class="p-2 border text-center">Tanggungan</th>
            <th class="p-2 border text-center">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr class="<?= $row['status'] === 'disetujui' ? 'bg-green-50' : ($row['status'] === 'ditolak' ? 'bg-red-50' : '') ?>">
            <td class="p-2 border"><?= 1 ?></td>
            <td class="p-2 border"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
            <td class="p-2 border"><?= htmlspecialchars($row['nik']) ?></td>
            <td class="p-2 border"><?= htmlspecialchars($row['alamat']) ?></td>
            <td class="p-2 border text-center"><?= $row['jumlah_tanggungan'] ?></td>
            <td class="p-2 border text-center">
              <?php
              switch ($row['status']) {
                  case 'disetujui':
                      echo "<span class='inline-block px-3 py-1 text-white bg-green-500 rounded'>Disetujui</span>";
                      break;
                  case 'ditolak':
                      echo "<span class='inline-block px-3 py-1 text-white bg-red-500 rounded'>Ditolak</span>";
                      break;
                  default:
                      echo "<span class='inline-block px-3 py-1 text-white bg-yellow-500 rounded'>Pending</span>";
              }
              ?>
            </td>
          </tr>
        </tbody>
      </table>
    <?php else: ?>
      <p class="text-center text-gray-500 py-4">Belum ada riwayat bantuan.</p>
    <?php endif; ?>
  </section>
</main>

<!-- Footer -->
<footer class="mt-8 text-center text-gray-500 text-sm pb-4">
  &copy; 2025 Sistem Informasi Bantuan Desa Petani
</footer>

</body>
</html>