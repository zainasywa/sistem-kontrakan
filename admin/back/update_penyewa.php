<?php
session_start();
require __DIR__ . '/../../conn/db.php';
require __DIR__ . '/../../auth/auth_admin.php';
require_once __DIR__ . '/../../includes/csrf.php';

check_csrf($_POST['csrf_token']);

$user_id = intval($_POST['user_id']);
$nama = $_POST['nama'];
$nomor_kamar = $_POST['nomor_kamar'];
$harga = $_POST['harga_bulanan'];
$tanggal_masuk = $_POST['tanggal_masuk'];
$tanggal_jatuh_tempo = $_POST['tanggal_jatuh_tempo'];

mysqli_begin_transaction($conn);

try {
    // Update users
    $stmt = mysqli_prepare($conn, "UPDATE users SET nama=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'si', $nama, $user_id);
    if (!mysqli_stmt_execute($stmt)) throw new Exception(mysqli_error($conn));

    // Update riwayat_sewa
    $stmt = mysqli_prepare($conn, "UPDATE riwayat_sewa SET nomor_kamar=?, harga_bulanan=?, tanggal_masuk=? WHERE user_id=?");
    mysqli_stmt_bind_param($stmt, 'sisi', $nomor_kamar, $harga, $tanggal_masuk, $user_id);
    if (!mysqli_stmt_execute($stmt)) throw new Exception(mysqli_error($conn));

    // Update periode_sewa terakhir
    $stmt = mysqli_prepare($conn, "
      UPDATE periode_sewa p
      JOIN (
        SELECT user_id, MAX(periode_ke) AS max_periode
        FROM periode_sewa
        WHERE user_id = ?
      ) mp ON p.user_id = mp.user_id AND p.periode_ke = mp.max_periode
      SET p.tanggal_jatuh_tempo = ?
    ");
    mysqli_stmt_bind_param($stmt, 'is', $user_id, $tanggal_jatuh_tempo);
    if (!mysqli_stmt_execute($stmt)) throw new Exception(mysqli_error($conn));

    mysqli_commit($conn);
    header("Location: ../index.php");
    exit;
} catch (Exception $e) {
    mysqli_rollback($conn);
    die("Gagal update penyewa: " . $e->getMessage());
}
?>