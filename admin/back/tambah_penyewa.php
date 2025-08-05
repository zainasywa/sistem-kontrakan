<?php
session_start();
require __DIR__ . '/../../conn/db.php';
require __DIR__ . '/../../auth/auth_admin.php';
require_once __DIR__ . '/../../includes/csrf.php';

check_csrf($_POST['csrf_token']);

$nama = $_POST['nama'];
$nomor_kamar = $_POST['nomor_kamar'];
$harga = $_POST['harga_bulanan'];
$tanggal_masuk = $_POST['tanggal_masuk'];
$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

mysqli_begin_transaction($conn);

try {
    // Insert users
    $stmt = mysqli_prepare($conn, "INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'penyewa')");
    mysqli_stmt_bind_param($stmt, 'sss', $nama, $username, $password);
    if (!mysqli_stmt_execute($stmt)) throw new Exception(mysqli_error($conn));
    $user_id = mysqli_insert_id($conn);

    // Insert riwayat_sewa
    $stmt = mysqli_prepare($conn, "INSERT INTO riwayat_sewa (user_id, nomor_kamar, harga_bulanan, tanggal_masuk) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'isis', $user_id, $nomor_kamar, $harga, $tanggal_masuk);
    if (!mysqli_stmt_execute($stmt)) throw new Exception(mysqli_error($conn));

    mysqli_commit($conn);
    header("Location: ../index.php");
    exit;
} catch (Exception $e) {
    mysqli_rollback($conn);
    die("Gagal tambah penyewa: " . $e->getMessage());
}
?>