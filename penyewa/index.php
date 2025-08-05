<?php
// admin/index.php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// include koneksi & helper
require '../conn/db.php';
require '../auth/auth_penyewa.php';

// 2. Ambil data periode terakhir untuk user
$user_id = $_SESSION['user_id'];
$sql = "
    SELECT 
      u.nama, 
      rs.nomor_kamar, 
      rs.harga_bulanan,
      ps.tanggal_jatuh_tempo, 
      ps.tagihan      AS total_tagihan,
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
    echo '<p class="text-center text-red-600">Data tidak ditemukan.</p>';
    exit;
}

// 3. Hitung status & waktu
$sisa      = (float)$data['sisa_tagihan'];
$status    = $sisa <= 0 ? 'LUNAS' : 'Belum Lunas';
$today     = new DateTime();
$due       = new DateTime($data['tanggal_jatuh_tempo'] ?? 'now');
$isLate    = $today > $due;
$diffDays  = $today->diff($due)->days;
$timeText  = $isLate
    ? "$diffDays hari terlambat"
    : "$diffDays hari tersisa";

// 4. Persiapkan badge status
if ($status === 'LUNAS') {
    $statusColor   = 'green';
    $statusIcon    = 'M5 13l4 4L19 7';
    $statusMessage = 'Pembayaran telah lunas.';
} else {
    $statusColor   = $isLate ? 'red' : 'yellow';
    $statusIcon    = $isLate
        ? 'M6 18L18 6M6 6l12 12'
        : 'M13 16h-1v-4h-1m1-4h.01';
    $statusMessage = $isLate
        ? "Terlambat $diffDays hari"
        : "Tersisa $diffDays hari";
}

// 5. Progress pembayaran
$totalTagihan       = (float)$data['total_tagihan'];
$totalBayar         = (float)$data['total_bayar'];
$progressPercentage = $totalTagihan > 0
    ? min(100, round(($totalBayar / $totalTagihan) * 100))
    : 0;

// 6. Ambil pembayaran terakhir & history
// terakhir
$stmt = $conn->prepare(
    "SELECT tanggal AS tanggal_pembayaran, jumlah_bayar, catatan
     FROM log_pembayaran
     WHERE user_id = ?
     ORDER BY tanggal DESC
     LIMIT 1"
);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$lastPay = $stmt->get_result()->fetch_assoc();
$stmt->close();

// semua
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
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Penyewa</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg,rgb(253, 250, 230) 0%,rgb(253, 250, 230) 100%);
      color: #2b2b2b;
      font-family: 'Poppins', sans-serif;
      animation: fadeIn 1s ease-in-out;
    }
    .animate-slideup {
      animation: slideUp 0.8s ease-out;
    }
    .text-gold {
      color: #d4af37;
    }
    .bg-gradient-gold {
      background: linear-gradient(135deg, #d4af37 0%, #f5e6c5 100%);
    }
    .bg-gradient-primary {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .bg-gradient-success {
      background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
    }
    .bg-gradient-warning {
      background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);
    }
    .bg-gradient-danger {
      background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
    }
    .card-hover {
      transition: all 0.3s ease;
    }
    .card-hover:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    @keyframes fadeIn {
      0% { opacity: 0; }
      100% { opacity: 1; }
    }
    @keyframes slideUp {
      0% { transform: translateY(30px); opacity: 0; }
      100% { transform: translateY(0); opacity: 1; }
    }
    .glow {
      box-shadow: 0 0 15px rgba(212, 175, 55, 0.3);
    }
    .glow-success {
      box-shadow: 0 0 15px rgba(72, 187, 120, 0.3);
    }
    .glow-warning {
      box-shadow: 0 0 15px rgba(237, 137, 54, 0.3);
    }
    .glow-danger {
      box-shadow: 0 0 15px rgba(245, 101, 101, 0.3);
    }
    .progress-bar {
      height: 10px;
      border-radius: 5px;
      background-color: #e2e8f0;
      overflow: hidden;
    }
    .progress-fill {
      height: 100%;
      border-radius: 5px;
      transition: width 0.6s ease;
    }
  </style>
</head>
<body class="min-h-screen px-4 py-8">
  <div class="max-w-6xl mx-auto bg-white/90 backdrop-blur-lg p-8 rounded-3xl shadow-xl animate-slideup border border-white/20 glow">

  <!-- Header with gradient background -->
<div class="bg-gradient-primary rounded-2xl p-6 mb-8 text-white">
  <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
    <div class="flex items-center gap-4">
      <div class="bg-white/20 p-3 rounded-full">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l9-6 9 6v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
        </svg>
      </div>
      <div>
        <h1 class="text-2xl md:text-3xl font-bold">Halo, <?= htmlspecialchars($data['nama']) ?></h1>
        <p class="text-white/80">Selamat datang di dashboard penyewa</p>
      </div>
    </div>
    
    <!-- Tombol cetak dipindah ke dalam header div tapi di sebelah kanan -->
    <div class="mt-4 sm:mt-0">
      <button onclick="window.open('print_user.php','_blank')" 
        class="flex items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
        </svg>
        Cetak
      </button>
    </div>
  </div>
</div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
      <div class="bg-white rounded-xl p-5 shadow-md card-hover border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-500 font-medium">Nomor Kamar</p>
            <p class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($data['nomor_kamar']) ?></p>
          </div>
          <div class="bg-blue-100 p-3 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5m-4 0h4" />
            </svg>
          </div>
        </div>
      </div>
      
      <div class="bg-white rounded-xl p-5 shadow-md card-hover border-l-4 border-purple-500">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-500 font-medium">Harga / Bulan</p>
            <p class="text-2xl font-bold text-gray-800">Rp <?= number_format($data['harga_bulanan'],0,',','.') ?></p>
          </div>
          <div class="bg-purple-100 p-3 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
            </svg>
          </div>
        </div>
      </div>
      
      <div class="bg-white rounded-xl p-5 shadow-md card-hover border-l-4 border-yellow-500">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-500 font-medium">Jatuh Tempo</p>
            <p class="text-2xl font-bold text-gray-800"><?= date('d M Y', strtotime($data['tanggal_jatuh_tempo'])) ?></p>
          </div>
          <div class="bg-yellow-100 p-3 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2z" />
            </svg>
          </div>
        </div>
      </div>
      
      <div class="bg-white rounded-xl p-5 shadow-md card-hover border-l-4 border-<?= $statusColor ?>-500">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-500 font-medium">Status</p>
            <p class="text-2xl font-bold text-<?= $statusColor ?>-600"><?= $status ?></p>
          </div>
          <div class="bg-<?= $statusColor ?>-100 p-3 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-<?= $statusColor ?>-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $statusIcon ?>" />
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Payment Status Section -->
    <div class="mt-8 space-y-6">
      <?php if ($status === 'LUNAS'): ?>
        <div class="bg-gradient-success text-white p-6 rounded-2xl shadow-lg glow-success flex items-center gap-4">
          <div class="bg-white/20 p-3 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
          </div>
          <div>
            <h3 class="text-xl font-bold">Pembayaran LUNAS</h3>
            <p class="text-white/90">Terima kasih telah membayar tepat waktu!</p>
          </div>
        </div>
      <?php else: ?>
        <div class="space-y-6">
          <!-- Payment Status Alert -->
          <div class="bg-gradient-<?= $statusColor ?> text-white p-6 rounded-2xl shadow-lg glow-<?= $statusColor ?> flex items-center gap-4">
            <div class="bg-white/20 p-3 rounded-full">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $statusIcon ?>" />
              </svg>
            </div>
            <div>
              <h3 class="text-xl font-bold">Pembayaran BELUM LUNAS</h3>
              <p class="text-lg"><?= $statusMessage ?></p>
            </div>
          </div>
          
          <!-- Payment Progress -->
          <div class="bg-white rounded-xl p-6 shadow-md card-hover">
            <div class="mb-4 flex justify-between items-center">
              <h3 class="font-bold text-gray-700">Progress Pembayaran</h3>
              <span class="text-sm font-semibold text-<?= $statusColor ?>-600"><?= number_format($progressPercentage, 0) ?>%</span>
            </div>
            <div class="progress-bar mb-2">
              <div class="progress-fill bg-<?= $statusColor ?>-500" style="width: <?= $progressPercentage ?>%"></div>
            </div>
            <div class="flex justify-between text-sm text-gray-600">
              <span>Rp <?= number_format($totalBayar,0,',','.') ?> Terbayar</span>
              <span>Rp <?= number_format($totalTagihan,0,',','.') ?> Total</span>
            </div>
          </div>
          
          <!-- Payment Details -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl p-6 shadow-md card-hover border-t-4 border-red-500">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm text-gray-500 font-medium">Denda Keterlambatan</p>
                  <p class="text-2xl font-bold text-red-600">Rp <?= number_format($data['denda'],0,',','.') ?></p>
                </div>
                <div class="bg-red-100 p-3 rounded-full">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
              </div>
            </div>
            
            <div class="bg-white rounded-xl p-6 shadow-md card-hover border-t-4 border-yellow-500">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm text-gray-500 font-medium">Sisa Tagihan</p>
                  <p class="text-2xl font-bold text-yellow-700">Rp <?= number_format($sisa,0,',','.') ?></p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-full">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                  </svg>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Last Payment Section -->
    <?php if ($lastPay): ?>
      <div class="mt-8 bg-gradient-to-r from-blue-50 to-indigo-50 p-6 rounded-2xl shadow-md border border-blue-100">
        <div class="flex items-center gap-4 mb-4">
          <div class="bg-blue-100 p-3 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
          </div>
          <h3 class="text-lg font-bold text-blue-800">Pembayaran Terakhir</h3>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-inner">
          <div class="flex justify-between items-center">
            <div>
              <p class="text-sm text-gray-500">Tanggal Pembayaran</p>
              <p class="text-lg font-semibold text-gray-800"><?= date('d M Y',strtotime($lastPay['tanggal_pembayaran'])) ?></p>
            </div>
            <div class="text-right">
              <p class="text-sm text-gray-500">Jumlah</p>
              <p class="text-lg font-bold text-blue-600">Rp <?= number_format($lastPay['jumlah_bayar'],0,',','.') ?></p>
            </div>
          </div>
          <div class="mt-3 pt-3 border-t border-gray-100">
            <p class="text-sm text-gray-500">Catatan</p>
            <p class="text-gray-700"><?= htmlspecialchars($lastPay['catatan']?:'-') ?></p>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <!-- Payment History Section -->
    <?php if ($history): ?>
      <div class="mt-8 bg-gradient-to-r from-gray-50 to-gray-100 p-6 rounded-2xl shadow-md border border-gray-200">
        <div class="flex items-center justify-between mb-4">
          <div class="flex items-center gap-4">
            <div class="bg-gray-200 p-3 rounded-full">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-800">Riwayat Pembayaran</h3>
          </div>
        </div>
        <div class="overflow-x-auto">
          <table class="min-w-full bg-white rounded-lg overflow-hidden">
            <thead class="bg-gray-100">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Catatan</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <?php foreach ($history as $h): ?>
                <tr class="hover:bg-gray-50">
                  <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900"><?= date('d M Y',strtotime($h['tanggal_pembayaran'])) ?></td>
                  <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500"><?= htmlspecialchars($h['catatan']?:'-') ?></td>
                  <td class="px-4 py-3 whitespace-nowrap text-sm font-semibold text-gray-900 text-right">Rp <?= number_format($h['jumlah_bayar'],0,',','.') ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>

    <!-- Footer with Logout -->
    <div class="mt-10 text-center">
      <a href="../logout.php"
         class="inline-flex items-center gap-2 bg-gradient-to-r from-gray-800 to-gray-900 text-white px-8 py-3 rounded-full shadow-lg hover:shadow-xl transition-all hover:scale-105">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" />
        </svg>
        Log Out
      </a>
    </div>
  </div>
</body>
</html>