<?php
session_start();  // Mulai session dulu

require '../includes/db.php';

// Pastikan PDO melempar exception
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Validasi CSRF
if ($_SERVER['REQUEST_METHOD'] !== 'POST'
    || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')
) {
    header('Location: dashboard.php');
    exit;
}

$user_id             = $_POST['user_id'] ?? null;
$nama                = trim($_POST['nama'] ?? '');
$nomor_kamar         = trim($_POST['nomor_kamar'] ?? '');
$harga_bulanan       = (int) ($_POST['harga_bulanan'] ?? 0);
$tanggal_masuk       = $_POST['tanggal_masuk'] ?? '';
$tanggal_jatuh_tempo = $_POST['tanggal_jatuh_tempo'] ?? '';

try {
    // Validasi input
    if (!$user_id || !$nama || !$nomor_kamar || !$harga_bulanan || !$tanggal_masuk || !$tanggal_jatuh_tempo) {
        throw new Exception('Semua field wajib diisi.');
    }
    foreach (['tanggal_masuk' => $tanggal_masuk, 'tanggal_jatuh_tempo' => $tanggal_jatuh_tempo] as $field => $value) {
        $dt = DateTime::createFromFormat('Y-m-d', $value);
        if (!$dt || $dt->format('Y-m-d') !== $value) {
            throw new Exception("Format $field tidak valid.");
        }
    }

    $pdo->beginTransaction();

    // 1) Update nama di users
    $stmt = $pdo->prepare("UPDATE users SET nama = ? WHERE id = ?");
    $stmt->execute([$nama, $user_id]);

    // 2) Upsert riwayat_sewa
    $stmt = $pdo->prepare("SELECT 1 FROM riwayat_sewa WHERE user_id = ?");
    $stmt->execute([$user_id]);
    if ($stmt->fetchColumn()) {
        $upd = $pdo->prepare("UPDATE riwayat_sewa
                              SET tanggal_masuk = ?, nomor_kamar = ?, harga_bulanan = ?
                              WHERE user_id = ?");
        $upd->execute([$tanggal_masuk, $nomor_kamar, $harga_bulanan, $user_id]);
    } else {
        $ins = $pdo->prepare("INSERT INTO riwayat_sewa
                             (user_id, tanggal_masuk, nomor_kamar, harga_bulanan)
                             VALUES (?, ?, ?, ?)");
        $ins->execute([$user_id, $tanggal_masuk, $nomor_kamar, $harga_bulanan]);
    }

    // 3) Upsert periode_sewa terakhir
    $stmt = $pdo->prepare("SELECT id FROM periode_sewa
                           WHERE user_id = ?
                           ORDER BY periode_ke DESC
                           LIMIT 1");
    $stmt->execute([$user_id]);
    $lastId = $stmt->fetchColumn();
    if ($lastId) {
        $upd2 = $pdo->prepare("UPDATE periode_sewa
                               SET tanggal_jatuh_tempo = ?
                               WHERE id = ?");
        $upd2->execute([$tanggal_jatuh_tempo, $lastId]);
    } else {
        $ins2 = $pdo->prepare("INSERT INTO periode_sewa
                              (user_id, periode_ke, tanggal_mulai, tanggal_akhir, tanggal_jatuh_tempo, status)
                              VALUES (?, 1, ?, ?, ?, 'aktif')");
        $ins2->execute([
            $user_id,
            $tanggal_masuk,
            $tanggal_jatuh_tempo,
            $tanggal_jatuh_tempo
        ]);
    }

    $pdo->commit();

    // Redirect kembali ke dashboard
    header('Location: dashboard.php');
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    echo '<p style="color:red;">Gagal mengupdate penyewa: '
         . htmlspecialchars($e->getMessage())
         . '</p>';
}