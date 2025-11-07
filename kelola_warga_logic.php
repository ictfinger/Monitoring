<?php
session_start();
include 'auth.php';
include 'koneksi.php';

// Cek otorisasi, hanya admin dan petugas yang bisa akses
if (!in_array($_SESSION['role'], ['admin', 'petugas'])) {
    header("Location: index.php");
    exit();
}

$message = "";

// Ambil pesan flash jika ada
if (isset($_SESSION['flash_message'])) {
    $message = $_SESSION['flash_message'];
    unset($_SESSION['flash_message']);
}

// Fungsi Tambah Warga
if (isset($_POST['simpan'])) {
    $nik = trim($_POST['nik']);
    $nama = trim($_POST['nama_lengkap']);
    $alamat = trim($_POST['alamat']);
    $tanggungan = filter_input(INPUT_POST, 'jumlah_tanggungan', FILTER_VALIDATE_INT);

    if (!preg_match('/^[0-9]{16}$/', $nik)) {
        $message = "<div class='alert alert-danger'>❌ NIK harus 16 digit angka.</div>";
    } elseif (empty($nama) || $tanggungan === false || $tanggungan < 0) {
        $message = "<div class='alert alert-danger'>❌ Data tidak valid.</div>";
    } else {
        $stmt_check = $conn->prepare("SELECT id FROM warga WHERE nik = ?");
        $stmt_check->bind_param("s", $nik);
        $stmt_check->execute();
        $stmt_check->store_result();

        if ($stmt_check->num_rows > 0) {
            $message = "<div class='alert alert-danger'>❌ NIK sudah terdaftar.</div>";
        } else {
            $username = "warga_" . substr($nik, -4);
            $hashed_password = password_hash("123456", PASSWORD_DEFAULT); // Default password
            $role = 'warga';

            $conn->begin_transaction();
            try {
                $stmt_user = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
                $stmt_user->bind_param("sss", $username, $hashed_password, $role);
                $stmt_user->execute();
                $user_id = $stmt_user->insert_id;

                $stmt_warga = $conn->prepare("INSERT INTO warga (user_id, nik, nama_lengkap, alamat, jumlah_tanggungan) VALUES (?, ?, ?, ?, ?)");
                $stmt_warga->bind_param("isssi", $user_id, $nik, $nama, $alamat, $tanggungan);
                $stmt_warga->execute();

                $conn->commit();
                $_SESSION['flash_message'] = "<div class='alert alert-success'>✅ Warga berhasil ditambahkan.</div>";
            } catch (mysqli_sql_exception $e) {
                $conn->rollback();
                $_SESSION['flash_message'] = "<div class='alert alert-danger'>❌ Gagal menambahkan warga.</div>";
            }
            header("Location: kelola_warga.php");
            exit();
        }
        $stmt_check->close();
    }
}

// Fungsi Hapus Warga (Hanya Admin)
if (isset($_GET['hapus']) && $_SESSION['role'] === 'admin') {
    $id = filter_input(INPUT_GET, 'hapus', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt_get = $conn->prepare("SELECT user_id FROM warga WHERE id = ?");
        $stmt_get->bind_param("i", $id);
        $stmt_get->execute();
        $result = $stmt_get->get_result();
        $warga = $result->fetch_assoc();

        if ($warga) {
            $user_id = $warga['user_id'];
            $conn->begin_transaction();
            try {
                $conn->prepare("DELETE FROM warga WHERE id = ?")->execute([$id]);
                $conn->prepare("DELETE FROM users WHERE id = ?")->execute([$user_id]);
                $conn->commit();
                $_SESSION['flash_message'] = "<div class='alert alert-success'>🗑️ Warga berhasil dihapus.</div>";
            } catch (mysqli_sql_exception $e) {
                $conn->rollback();
                $_SESSION['flash_message'] = "<div class='alert alert-danger'>❌ Gagal menghapus warga.</div>";
            }
        }
        header("Location: kelola_warga.php");
        exit();
    }
}

// Fungsi Update Warga
if (isset($_POST['update'])) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $nik = trim($_POST['nik']);
    $nama = trim($_POST['nama_lengkap']);
    $alamat = trim($_POST['alamat']);
    $tanggungan = filter_input(INPUT_POST, 'jumlah_tanggungan', FILTER_VALIDATE_INT);
    $password_baru = $_POST['password_baru'];

    if ($id && !empty($nama) && preg_match('/^[0-9]{16}$/', $nik) && $tanggungan !== false) {
        $stmt = $conn->prepare("UPDATE warga SET nik = ?, nama_lengkap = ?, alamat = ?, jumlah_tanggungan = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $nik, $nama, $alamat, $tanggungan, $id);
        $stmt->execute();

        if (!empty($password_baru)) {
            $stmt_get = $conn->prepare("SELECT user_id FROM warga WHERE id = ?");
            $stmt_get->bind_param("i", $id);
            $stmt_get->execute();
            $user_id = $stmt_get->get_result()->fetch_assoc()['user_id'];

            $hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);
            $stmt_pass = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt_pass->bind_param("si", $hashed_password, $user_id);
            $stmt_pass->execute();
        }
        $_SESSION['flash_message'] = "<div class='alert alert-success'>✅ Data warga berhasil diperbarui.</div>";
    } else {
        $_SESSION['flash_message'] = "<div class='alert alert-danger'>❌ Data tidak valid.</div>";
    }
    header("Location: kelola_warga.php");
    exit();
}

// Ambil semua data warga
$warga_list = [];
$result = $conn->query("SELECT * FROM warga ORDER BY nama_lengkap ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $warga_list[] = $row;
    }
}
