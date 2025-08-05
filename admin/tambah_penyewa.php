<?php
require '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nomor_kamar = $_POST['nomor_kamar'];
    $harga_bulanan = (int) $_POST['harga_bulanan'];
    $tanggal_masuk = $_POST['tanggal_masuk'];

    try {
        $pdo->beginTransaction();

        // Simpan ke tabel users
        $stmtUser = $pdo->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'penyewa')");
        $stmtUser->execute([$nama, $username, $password]);

        $user_id = $pdo->lastInsertId();

        // Simpan ke riwayat_sewa
        $stmtSewa = $pdo->prepare("INSERT INTO riwayat_sewa (user_id, nomor_kamar, harga_bulanan, tanggal_masuk) VALUES (?, ?, ?, ?)");
        $stmtSewa->execute([$user_id, $nomor_kamar, $harga_bulanan, $tanggal_masuk]);

        $pdo->commit();

        header("Location: dashboard.php");
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        echo "Gagal menambah penyewa: " . $e->getMessage();
    }
}
?>