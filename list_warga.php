<?php
include 'auth.php';    // Pastikan user sudah login
include 'koneksi.php'; // Koneksi database

// Ambil semua data warga
$sql = "SELECT * FROM warga ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard Warga - Sistem Informasi Bantuan Desa Petani</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <script>
    function printTable() {
      const printContent = document.getElementById("print-area").innerHTML;
      const originalContent = document.body.innerHTML;
      document.body.innerHTML = printContent;
      window.print();
      document.body.innerHTML = originalContent;
    }
  </script>
</head>
<body class="bg-gray-100 font-sans min-h-screen">

  <header class="bg-green-700 text-white p-4 shadow flex justify-between items-center">
    <div class="flex items-center space-x-4">
      <img src="LOGO.jpeg" alt="Logo Desa" class="w-10 h-10 rounded-full bg-white p-1">
      <h1 class="text-2xl font-bold">Dashboard Warga - Desa Petani</h1>
    </div>

    


    <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">Logout</a>
  </header>

  <main class="p-6 max-w-6xl mx-auto">

    <section class="bg-white p-6 rounded shadow" id="print-area">
      <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold">Data Warga Terdaftar</h2>
        <button onclick="printTable()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Print</button>
        
      </div>
    
      <table class="w-full table-auto border border-gray-300">
        <thead class="bg-gray-200">
          <tr>
            <th class="p-2 border">No</th>
            <th class="p-2 border">Nama Lengkap</th>
            <th class="p-2 border">NIK</th>
            <th class="p-2 border">Alamat</th>
            <th class="p-2 border">Jumlah Tanggungan</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0): ?>
            <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td class="p-2 border text-center"><?= $no++ ?></td>
                <td class="p-2 border"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                <td class="p-2 border"><?= htmlspecialchars($row['nik']) ?></td>
                <td class="p-2 border"><?= htmlspecialchars($row['alamat']) ?></td>
                <td class="p-2 border text-center"><?= (int)$row['jumlah_tanggungan'] ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" class="p-2 text-center">Belum ada data warga.</td>
            </tr>
          <?php endif; ?>

          
<!-- Tombol Kembali Dinamis -->
<?php if ($_SESSION['role'] === 'admin'): ?>
  <a href="dashboard_admin.php" class="btn btn-outline-success btn-sm mb-3">&larr; Kembali ke Dashboard Admin</a>
<?php elseif ($_SESSION['role'] === 'petugas'): ?>
  <a href="dashboard_petugas.php" class="btn btn-outline-success btn-sm mb-3">&larr; Kembali ke Dashboard Petugas</a>
<?php endif; ?>
<?php echo isset($message) ? $message : ''; ?>

        </tbody>
      </table>
    </section>

  </main>

</body>
</html>