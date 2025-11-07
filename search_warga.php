<?php
include 'koneksi.php';

$response = ['found' => false, 'already_received' => false];

if (isset($_POST['nik'])) {
    $nik = $_POST['nik'];

    // Cari di tabel warga
    $stmt = $conn->prepare("SELECT nama_lengkap, alamat FROM warga WHERE nik = ?");
    $stmt->bind_param("s", $nik);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $response['found'] = true;
        $response['nama'] = $row['nama_lengkap'];
        $response['alamat'] = $row['alamat'];
    }

    // Cek apakah sudah dapat bantuan
    $cek_penyaluran = $conn->prepare("SELECT * FROM penyaluran WHERE nik = ?");
    $cek_penyaluran->bind_param("s", $nik);
    $cek_penyaluran->execute();
    $hasil = $cek_penyaluran->get_result();

    if ($hasil->num_rows > 0) {
        $response['already_received'] = true;
    }

    $stmt->close();
    $cek_penyaluran->close();
}

echo json_encode($response);
?>