<?php
// konfigurasi koneksi database
$host = "localhost";    // biasanya localhost
$user = "root";         // username database (sesuaikan dengan servermu)
$password = "";         // password database (kosongkan jika tidak ada)
$database = "monitoring";  // nama database

// buat koneksi
$conn = new mysqli($host, $user, $password, $database);

// cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// set charset ke utf8 biar support karakter indonesia
$conn->set_charset("utf8");