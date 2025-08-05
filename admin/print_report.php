<?php
// admin/print_report.php
session_start();
require '../conn/db.php';
require '../auth/auth_admin.php';

// Get total income
$query_total = "SELECT SUM(jumlah_bayar) AS total_pemasukan FROM log_pembayaran";
$result_total = mysqli_query($conn, $query_total);
$total = mysqli_fetch_assoc($result_total);

// Get monthly income
$query_monthly = "
    SELECT 
        DATE_FORMAT(tanggal, '%Y-%m') AS bulan,
        SUM(jumlah_bayar) AS pemasukan_bulanan
    FROM log_pembayaran
    GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
    ORDER BY bulan DESC
    LIMIT 6
";
$result_monthly = mysqli_query($conn, $query_monthly);

// Get recent payments
$query_recent = "
    SELECT 
        l.tanggal,
        l.jumlah_bayar,
        l.catatan,
        u.nama
    FROM log_pembayaran l
    JOIN users u ON l.user_id = u.id
    ORDER BY l.tanggal DESC
    LIMIT 10
";
$result_recent = mysqli_query($conn, $query_recent);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Laporan Keuangan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        h1, h2 {
            text-align: center;
        }
        h1 {
            margin-bottom: 5px;
        }
        .info {
            text-align: center;
            margin-bottom: 20px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .summary {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .summary-box {
            border: 1px solid #ddd;
            padding: 15px;
            width: 32%;
            text-align: center;
        }
        .summary-value {
            font-size: 24px;
            font-weight: bold;
            margin-top: 5px;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <h1>LAPORAN KEUANGAN</h1>
    <div class="info">
        Dicetak pada: <?= date('d F Y H:i') ?>
    </div>

    <div class="summary">
        <div class="summary-box">
            <div>Total Pemasukan</div>
            <div class="summary-value">Rp <?= number_format($total['total_pemasukan'], 0, ',', '.') ?></div>
        </div>
        <div class="summary-box">
            <div>Penyewa Aktif</div>
            <?php
            $query_penyewa = "SELECT COUNT(*) AS total FROM users WHERE role = 'penyewa'";
            $result_penyewa = mysqli_query($conn, $query_penyewa);
            $penyewa = mysqli_fetch_assoc($result_penyewa);
            ?>
            <div class="summary-value"><?= $penyewa['total'] ?></div>
        </div>
        <div class="summary-box">
            <div>Pembayaran Bulan Ini</div>
            <?php
            $query_this_month = "SELECT SUM(jumlah_bayar) AS total FROM log_pembayaran WHERE MONTH(tanggal) = MONTH(CURRENT_DATE()) AND YEAR(tanggal) = YEAR(CURRENT_DATE())";
            $result_this_month = mysqli_query($conn, $query_this_month);
            $this_month = mysqli_fetch_assoc($result_this_month);
            ?>
            <div class="summary-value">Rp <?= number_format($this_month['total'], 0, ',', '.') ?></div>
        </div>
    </div>

    <h2>Pemasukan 6 Bulan Terakhir</h2>
    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Pemasukan</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result_monthly)): 
                $date = DateTime::createFromFormat('Y-m', $row['bulan']);
            ?>
            <tr>
                <td><?= $date->format('F Y') ?></td>
                <td>Rp <?= number_format($row['pemasukan_bulanan'], 0, ',', '.') ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <h2>10 Pembayaran Terakhir</h2>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Penyewa</th>
                <th>Jumlah</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result_recent)): ?>
            <tr>
                <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td>Rp <?= number_format($row['jumlah_bayar'], 0, ',', '.') ?></td>
                <td><?= htmlspecialchars($row['catatan'] ?: '-') ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <script>
        window.print();
    </script>
</body>
</html>