<?php
session_start();
require '../conn/db.php';
require '../auth/auth_penyewa.php';

// Ambil data penyewa
$user_id = $_SESSION['user_id'];
$sql = "
    SELECT 
      u.nama, 
      rs.nomor_kamar, 
      rs.harga_bulanan,
      ps.tanggal_jatuh_tempo, 
      ps.tagihan AS total_tagihan,
      ps.total_bayar, 
      ps.denda, 
      ps.sisa_tagihan
    FROM users u
    LEFT JOIN (
      SELECT *
      FROM riwayat_sewa
      WHERE user_id = ?
      ORDER BY id DESC
      LIMIT 1
    ) rs ON u.id = rs.user_id
    LEFT JOIN (
      SELECT *
      FROM periode_sewa
      WHERE (user_id, periode_ke) IN (
        SELECT user_id, MAX(periode_ke)
        FROM periode_sewa
        WHERE user_id = ?
        GROUP BY user_id
      )
    ) ps ON u.id = ps.user_id
    WHERE u.id = ?
    LIMIT 1
";
$stmt = $conn->prepare($sql);
$stmt->bind_param('iii', $user_id, $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    die('Data tidak ditemukan.');
}

// Hitung status
$sisa = (float)$data['sisa_tagihan'];
$status = $sisa <= 0 ? 'LUNAS' : 'BELUM LUNAS';

// Ambil riwayat pembayaran
$stmt = $conn->prepare(
    "SELECT tanggal AS tanggal_pembayaran, jumlah_bayar, catatan
     FROM log_pembayaran
     WHERE user_id = ?
     ORDER BY tanggal DESC"
);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$history = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Bukti Pembayaran - <?= htmlspecialchars($data['nama']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; }
        h1 { text-align: center; margin-bottom: 20px; }
        .info { text-align: center; margin-bottom: 30px; color: #666; }
        .card { margin-bottom: 20px; }
        .status-lunas { color: green; font-weight: bold; }
        .status-belum { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Bukti Pembayaran Penyewa</h1>
    <div class="info">
        Dicetak pada: <?= date('d F Y H:i:s') ?>
    </div>

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Informasi Penyewa</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Nama:</strong> <?= htmlspecialchars($data['nama']) ?></p>
                    <p><strong>Nomor Kamar:</strong> <?= htmlspecialchars($data['nomor_kamar']) ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Harga/Bulan:</strong> Rp <?= number_format($data['harga_bulanan'],0,',','.') ?></p>
                    <p><strong>Jatuh Tempo:</strong> <?= date('d M Y', strtotime($data['tanggal_jatuh_tempo'])) ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Status Pembayaran</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <p><strong>Status:</strong> 
                        <span class="<?= $status === 'LUNAS' ? 'status-lunas' : 'status-belum' ?>">
                            <?= $status ?>
                        </span>
                    </p>
                </div>
                <div class="col-md-4">
                    <p><strong>Total Dibayar:</strong> Rp <?= number_format($data['total_bayar'],0,',','.') ?></p>
                </div>
                <div class="col-md-4">
                    <p><strong>Sisa Tagihan:</strong> Rp <?= number_format($sisa,0,',','.') ?></p>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($history)): ?>
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Riwayat Pembayaran</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Catatan</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $h): ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($h['tanggal_pembayaran'])) ?></td>
                        <td><?= htmlspecialchars($h['catatan'] ?: '-') ?></td>
                        <td>Rp <?= number_format($h['jumlah_bayar'],0,',','.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <script>
        window.print();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>