<?php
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
";
$result_monthly = mysqli_query($conn, $query_monthly);

$query_harian = "
    SELECT 
        DATE(tanggal) AS tanggal_harian,
        SUM(jumlah_bayar) AS total_harian,
        COUNT(*) AS jumlah_transaksi
    FROM log_pembayaran
    GROUP BY DATE(tanggal)
    ORDER BY tanggal_harian DESC
";
$result_harian = mysqli_query($conn, $query_harian);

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

// Query untuk grafik pemasukan bulanan
$query_chart = "
    SELECT 
        DATE_FORMAT(p.tanggal_bayar, '%Y-%m') AS bulan,
        SUM(p.jumlah_bayar) AS pemasukan
    FROM pembayaran p
    JOIN users u ON p.user_id = u.id
    WHERE u.status != 'nonaktif' 
    GROUP BY DATE_FORMAT(p.tanggal_bayar, '%Y-%m')
    ORDER BY bulan DESC
";
$result_recent = mysqli_query($conn, $query_recent);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        base: '#FFF5EE',
                        gold: '#d4af37',
                        'gold-soft': '#f5e6c5',
                        'gray-soft': '#bcbcbc',
                        'dark-charcoal': '#2b2b2b',
                    },
                    }
                }
            }
</script>
</head>
<body class="bg-base">
    <div class="container mx-auto px-4 py-8">
<!-- Header -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 animate-slideup">
    <h1 class="text-3xl md:text-4xl font-extrabold text-gold">Laporan Keuangan</h1>
    
    <div class="flex gap-3">
        <a href="export_report.php" 
           class="px-4 py-2 bg-green-600 rounded-2xl shadow-lg text-white font-semibold hover:bg-green-700 transition-all flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" />
            </svg>
            Export Excel
        </a>
        <a href="print_report.php" 
           class="px-4 py-2 bg-blue-600 rounded-2xl shadow-lg text-white font-semibold hover:bg-blue-700 transition-all flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Cetak Laporan
        </a>
        <a href="index.php"
           class="px-4 py-2 bg-dark-charcoal rounded-2xl shadow-lg text-gold font-semibold hover:bg-gray-soft transition-all">
            Kembali
        </a>
    </div>
</div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500">Total Pemasukan</p>
                        <p class="text-3xl font-bold text-green-600">Rp <?= number_format($total['total_pemasukan'], 0, ',', '.') ?></p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500">Penyewa Aktif</p>
                        <?php
                        $query_penyewa = "SELECT COUNT(*) AS total FROM users WHERE role = 'penyewa'";
                        $result_penyewa = mysqli_query($conn, $query_penyewa);
                        $penyewa = mysqli_fetch_assoc($result_penyewa);
                        ?>
                        <p class="text-3xl font-bold text-blue-600"><?= $penyewa['total'] ?></p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500">Pembayaran Bulan Ini</p>
                        <?php
                        $query_this_month = "SELECT SUM(jumlah_bayar) AS total FROM log_pembayaran WHERE MONTH(tanggal) = MONTH(CURRENT_DATE()) AND YEAR(tanggal) = YEAR(CURRENT_DATE())";
                        $result_this_month = mysqli_query($conn, $query_this_month);
                        $this_month = mysqli_fetch_assoc($result_this_month);
                        ?>
                        <p class="text-3xl font-bold text-purple-600">Rp <?= number_format($this_month['total'], 0, ',', '.') ?></p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts and Tables -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Monthly Income Chart -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold mb-4">Pemasukan Bulanan</h2>
                <canvas id="monthlyChart"></canvas>
            </div>

            <!-- Recent Payments -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold mb-4">Pembayaran Terakhir</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penyewa</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php while($row = mysqli_fetch_assoc($result_recent)): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap"><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($row['nama']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">Rp <?= number_format($row['jumlah_bayar'], 0, ',', '.') ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Monthly Income Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        const monthlyChart = new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: [
                    <?php 
                    mysqli_data_seek($result_monthly, 0);
                    while($row = mysqli_fetch_assoc($result_monthly)): 
                        $date = DateTime::createFromFormat('Y-m', $row['bulan']);
                        echo "'".$date->format('M Y')."',";
                    endwhile; 
                    ?>
                ],
                datasets: [{
                    label: 'Pemasukan',
                    data: [
                        <?php 
                        mysqli_data_seek($result_monthly, 0);
                        while($row = mysqli_fetch_assoc($result_monthly)): 
                            echo $row['pemasukan_bulanan'].",";
                        endwhile; 
                        ?>
                    ],
                    backgroundColor: 'rgba(79, 70, 229, 0.7)',
                    borderColor: 'rgba(79, 70, 229, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            }
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.raw.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>