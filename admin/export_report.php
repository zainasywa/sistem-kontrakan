<?php
// admin/export_report.php
session_start();
require '../conn/db.php';
require '../auth/auth_admin.php';

// Set headers for Excel download
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_keuangan_".date('Y-m-d').".xls");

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
        }
        table {
            border-collapse: collapse;
            width: 100%;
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
            margin-bottom: 30px;
        }
        .summary-title {
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 10px;
        }
        .summary-value {
            font-size: 16px;
        }
    </style>
</head>
<body>

<div class="summary">
    <div class="summary-title">LAPORAN KEUANGAN</div>
    <div>Dicetak pada: <?= date('d F Y H:i') ?></div>
</div>

<div class="summary">
    <div class="summary-title">Ringkasan</div>
    <table>
        <tr>
            <th>Total Pemasukan</th>
            <td>Rp <?= number_format($total['total_pemasukan'], 0, ',', '.') ?></td>
        </tr>
        <tr>
            <th>Penyewa Aktif</th>
            <?php
            $query_penyewa = "SELECT COUNT(*) AS total FROM users WHERE role = 'penyewa'";
            $result_penyewa = mysqli_query($conn, $query_penyewa);
            $penyewa = mysqli_fetch_assoc($result_penyewa);
            ?>
            <td><?= $penyewa['total'] ?></td>
        </tr>
        <tr>
            <th>Pembayaran Bulan Ini</th>
            <?php
            $query_this_month = "SELECT SUM(jumlah_bayar) AS total FROM log_pembayaran WHERE MONTH(tanggal) = MONTH(CURRENT_DATE()) AND YEAR(tanggal) = YEAR(CURRENT_DATE())";
            $result_this_month = mysqli_query($conn, $query_this_month);
            $this_month = mysqli_fetch_assoc($result_this_month);
            ?>
            <td>Rp <?= number_format($this_month['total'], 0, ',', '.') ?></td>
        </tr>
    </table>
</div>

<div class="summary">
    <div class="summary-title">Pemasukan 6 Bulan Terakhir</div>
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
</div>

<div class="summary">
    <div class="summary-title">10 Pembayaran Terakhir</div>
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
</div>

</body>
</html>