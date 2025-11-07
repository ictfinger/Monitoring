<?php
session_start();
include 'auth.php';
include 'koneksi.php';

// Hanya admin yang bisa akses halaman ini
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Ambil data statistik
$jumlah_warga = $conn->query("SELECT COUNT(*) FROM warga")->fetch_array()[0];
$jumlah_disetujui = $conn->query("SELECT COUNT(*) FROM penyaluran WHERE status = 'disetujui'")->fetch_array()[0];
$jumlah_ditolak = $conn->query("SELECT COUNT(*) FROM penyaluran WHERE status = 'ditolak'")->fetch_array()[0];
$jumlah_pending = $conn->query("SELECT COUNT(*) FROM penyaluran WHERE status = 'pending'")->fetch_array()[0];

// Ambil data penyaluran
$penyaluran_list = [];
$penyaluran_query = "SELECT p.*, w.nama_lengkap, w.alamat, w.jumlah_tanggungan
                     FROM penyaluran p
                     LEFT JOIN warga w ON p.nik = w.nik
                     ORDER BY p.id DESC";
$penyaluran_result = $conn->query($penyaluran_query);
while ($row = $penyaluran_result->fetch_assoc()) {
    $penyaluran_list[] = $row;
}

// Ambil data warga
$warga_list = [];
$warga_query = "SELECT * FROM warga ORDER BY id DESC";
$warga_result = $conn->query($warga_query);
while ($row = $warga_result->fetch_assoc()) {
    $warga_list[] = $row;
}
