<?php
session_start();

if (!isset($_SESSION['id_pengguna']) || empty($_SESSION['last_checkout'])) {
    echo "Data checkout tidak ditemukan atau belum login!";
    exit;
}

$items = $_SESSION['last_checkout']; // Ambil dari checkout.php
$total = 0;
$tanggal = date('d F Y H:i:s');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice Pembelian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; }
        h1 { text-align: center; margin-bottom: 10px; color: #e91e63; }
        .info { text-align: center; margin-bottom: 20px; color: #666; }
        table { width: 100%; margin-bottom: 20px; }
        th { background-color: #fce4ec; }
        .total {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            color: #e91e63;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>

    <h1>Invoice Pembelian</h1>
    <div class="info">
        Dicetak pada: <?= $tanggal ?><br>
        Terima kasih telah berbelanja di <strong>Make Up Store</strong>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): 
                $subtotal = $item['harga'] * $item['jumlah'];
                $total += $subtotal;
            ?>
            <tr>
                <td><?= htmlspecialchars($item['nama']); ?></td>
                <td><?= $item['jumlah']; ?></td>
                <td>Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="total">
        Total: Rp <?= number_format($total, 0, ',', '.'); ?>
    </div>

    <div class="footer">
        <p>*** Simpan invoice ini sebagai bukti pembelian ***</p>
    </div>

    <script>
        // Langsung buka dialog print
        window.print();

        // Setelah print selesai, kembali ke halaman utama
        window.onafterprint = function() {
            window.location.href = "../index.php";
        };
    </script>
</body>
</html>
