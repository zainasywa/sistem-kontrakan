<?php
require '../conn/db.php';
session_start();

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=riwayat_pembayaran_".date('Y-m-d').".xls");

$query = "
    SELECT 
        u.nama AS 'Nama Penyewa',
        l.jumlah_bayar AS 'Jumlah Bayar',
        l.catatan AS 'Catatan',
        DATE_FORMAT(l.tanggal, '%d %b %Y %H:%i') AS 'Tanggal'
    FROM log_pembayaran l
    JOIN users u ON l.user_id = u.id
    ORDER BY l.tanggal DESC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Export Excel</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Riwayat Pembayaran</h2>
    <table>
        <thead>
            <tr>
                <th>Nama Penyewa</th>
                <th>Jumlah Bayar</th>
                <th>Catatan</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= htmlspecialchars($row['Nama Penyewa']) ?></td>
                <td>Rp <?= number_format($row['Jumlah Bayar'], 0, ',', '.') ?></td>
                <td><?= htmlspecialchars($row['Catatan'] ?: '-') ?></td>
                <td><?= htmlspecialchars($row['Tanggal']) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>