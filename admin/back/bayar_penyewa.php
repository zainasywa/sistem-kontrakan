<?php
session_start();
require __DIR__ . '/../../conn/db.php';
require __DIR__ . '/../../auth/auth_admin.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../index.php');
}
check_csrf($_POST['csrf_token'] ?? '');

$user_id      = intval($_POST['user_id'] ?? 0);
$jumlah_bayar = floatval($_POST['jumlah_bayar'] ?? 0);
$catatan      = trim($_POST['catatan'] ?? '');

if ($user_id <= 0 || $jumlah_bayar <= 0) {
    die("Data tidak valid.");
}

mysqli_begin_transaction($conn);

try {
    // Ambil data riwayat_sewa terakhir (untuk harga & tanggal_masuk)
    $stmt = mysqli_prepare($conn,
        "SELECT id, harga_bulanan, tanggal_masuk
         FROM riwayat_sewa
         WHERE user_id = ?
         ORDER BY id DESC
         LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $sewa = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if (!$sewa) {
        throw new Exception("Data penyewa tidak ditemukan.");
    }

    // Cek periode_sewa terakhir
    $stmt = mysqli_prepare($conn,
        "SELECT * FROM periode_sewa
         WHERE user_id = ?
         ORDER BY periode_ke DESC
         LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $periode = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    // Jika belum ada periode, buat periode pertama
    if (!$periode) {
        // periode_ke = 1
        $periode_ke     = 1;
        $tgl_mulai      = $sewa['tanggal_masuk'];
        $dt             = new DateTime($tgl_mulai);
        $dt->modify('+1 month');
        $tgl_akhir      = $dt->format('Y-m-d');
        $tgl_jatuh      = $tgl_akhir;
        $tagihan_awal   = $sewa['harga_bulanan'];
        $denda_awal     = 0;
        $total_bayar_awal = 0;
        $status_awal    = 'belum lunas';

        $stmt = mysqli_prepare($conn,
            "INSERT INTO periode_sewa
             (user_id, periode_ke, tanggal_mulai, tanggal_akhir, tagihan, denda, total_bayar, status, tanggal_jatuh_tempo, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())"
        );
        mysqli_stmt_bind_param(
            $stmt, 'iissdiiss',
            $user_id,
            $periode_ke,
            $tgl_mulai,
            $tgl_akhir,
            $tagihan_awal,
            $denda_awal,
            $total_bayar_awal,
            $status_awal,
            $tgl_jatuh
        );
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // Ambil kembali periode yang baru dibuat
        $periode = [
            'id'          => mysqli_insert_id($conn),
            'tagihan'     => $tagihan_awal,
            'denda'       => $denda_awal,
            'total_bayar' => $total_bayar_awal,
        ];
    }

    //  Hitung total_bayar baru & status
    $new_total_bayar = $periode['total_bayar'] + $jumlah_bayar;
    $due_amount      = $periode['tagihan'] + $periode['denda'];

    if ($new_total_bayar >= $due_amount) {
        $new_status = 'lunas';
        $new_denda  = 0;
    } else {
        $new_status = 'belum lunas';
        $new_denda  = $periode['denda'];
    }

    // Update periode_sewa
    $stmt = mysqli_prepare($conn,
        "UPDATE periode_sewa
         SET total_bayar = ?, denda = ?, status = ?, updated_at = NOW()
         WHERE id = ?"
    );
    mysqli_stmt_bind_param(
        $stmt,
        'iisi',
        $new_total_bayar,
        $new_denda,
        $new_status,
        $periode['id']
    );
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Insert ke log_pembayaran
    $stmt = mysqli_prepare($conn,
        "INSERT INTO log_pembayaran (user_id, jumlah_bayar, catatan, tanggal)
         VALUES (?, ?, ?, NOW())"
    );
    mysqli_stmt_bind_param($stmt, 'ids', $user_id, $jumlah_bayar, $catatan);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    mysqli_commit($conn);
    redirect('../index.php');

} catch (Exception $e) {
    mysqli_rollback($conn);
    die("Gagal memproses pembayaran: " . $e->getMessage());
}