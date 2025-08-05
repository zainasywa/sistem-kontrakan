<?php
session_start();
require __DIR__ . '/../../conn/db.php';
require __DIR__ . '/../../auth/auth_admin.php';
require_once __DIR__ . '/../../includes/csrf.php';

check_csrf($_POST['csrf_token']);

$user_id = intval($_POST['user_id']);
mysqli_begin_transaction($conn);

try {
    foreach (['log_pembayaran', 'periode_sewa', 'riwayat_sewa'] as $table) {
        $stmt = mysqli_prepare($conn, "DELETE FROM $table WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $user_id);
        if (!mysqli_stmt_execute($stmt)) throw new Exception(mysqli_error($conn));
    }

    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    if (!mysqli_stmt_execute($stmt)) throw new Exception(mysqli_error($conn));

    mysqli_commit($conn);
    header("Location: ../index.php");
    exit;
} catch (Exception $e) {
    mysqli_rollback($conn);
    die("Gagal hapus penyewa: " . $e->getMessage());
}
?>