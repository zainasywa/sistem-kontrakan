<?php
// admin/back/refresh_periode.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../../conn/db.php';
require __DIR__ . '/../../auth/auth_admin.php';

mysqli_begin_transaction($conn);

try {
    // 1) Refresh Denda = selalu recalc, negative diff → 0
    $sql1 = "
        UPDATE periode_sewa
        SET denda = GREATEST(0, DATEDIFF(CURDATE(), DATE(tanggal_jatuh_tempo))) * 10000
        WHERE status = 'belum lunas'
          AND user_id > 0
    ";
    if (!mysqli_query($conn, $sql1)) {
        throw new Exception('Denda: '.mysqli_error($conn));
    }

    // 2) Refresh Tagihan = harga_bulanan terbaru + denda
    $sql2 = "
        UPDATE periode_sewa p
        JOIN (
            SELECT rs.user_id, rs.harga_bulanan
            FROM riwayat_sewa rs
            JOIN (
                SELECT user_id, MAX(id) AS max_id
                FROM riwayat_sewa
                GROUP BY user_id
            ) latest ON rs.user_id = latest.user_id AND rs.id = latest.max_id
        ) r ON p.user_id = r.user_id
        SET p.tagihan = r.harga_bulanan + p.denda
        WHERE p.status = 'belum lunas'
          AND p.user_id > 0
    ";
    if (!mysqli_query($conn, $sql2)) {
        throw new Exception('Tagihan: '.mysqli_error($conn));
    }

    // 3) Refresh Sisa Tagihan = tagihan - total_bayar
    $sql3 = "
      UPDATE periode_sewa
      SET sisa_tagihan = tagihan - total_bayar
      WHERE user_id > 0
    ";
    if (!mysqli_query($conn, $sql3)) {
        throw new Exception('Sisa: '.mysqli_error($conn));
    }

    mysqli_commit($conn);

} catch (Exception $e) {
    mysqli_rollback($conn);
    error_log('Gagal refresh periode: ' . $e->getMessage());
}