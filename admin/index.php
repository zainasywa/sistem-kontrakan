<?php
// admin/index.php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// include koneksi & helper
require '../conn/db.php';
require '../auth/auth_admin.php';
require '../includes/csrf.php';
require '../includes/functions.php';

require __DIR__ . '/back/refresh.php';
// Generate CSRF token jika belum
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Ambil data penyewa, ambil array penyewa disini
require __DIR__ . '/back/get_penyewa.php';
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
                    animation: {
                        fade: 'fadeIn 1s ease-in-out',
                        slideup: 'slideUp 0.8s ease-out',
                        float: 'float 3s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: 0 },
                            '100%': { opacity: 1 }
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(30px)', opacity: 0 },
                            '100%': { transform: 'translateY(0)', opacity: 1 }
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' }
                        }
                    }
                }
            }
        }
</script>
</head>


<!-- Base -->
<body class="bg-base text-dark-charcoal font-sans min-h-screen px-6 py-10 animate-fade">
<div class="max-w-6xl mx-auto px-4">


<!-- Header -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 animate-slideup">
    <h1 class="text-3xl md:text-4xl font-extrabold text-gold">Panel Admin - Data Penyewa</h1>
    
    <div class="flex gap-3">
        <button
            onclick="toggle('modalTambah')"
            class="px-4 py-2 bg-gold rounded-2xl shadow-lg text-dark-charcoal font-semibold hover:bg-gold-soft transition-all animate-float"
        >
            + Tambah Penyewa
        </button>
        <a href="report.php"
           class="px-4 py-2 bg-blue-600 rounded-2xl shadow-lg text-white font-semibold hover:bg-blue-700 transition-all flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Laporan Keuangan
        </a>
        <a
            href="../logout.php"
            class="px-4 py-2 bg-dark-charcoal rounded-2xl shadow-lg text-gold font-semibold hover:bg-gray-soft transition-all"
        >
            Logout
        </a>
    </div>
</div>

    <!-- Error Message -->
<?php if (!empty($errorMsg)): ?>
<div class="bg-red-200 text-red-800 p-4 rounded-lg mb-6"><?= htmlspecialchars($errorMsg) ?></div>
<?php endif; ?>

<!-- Tabel Penyewa -->
<div class="overflow-x-auto bg-base/80 backdrop-blur-md rounded-2xl shadow-2xl animate-slideup">
  <table class="min-w-full divide-y divide-gold-soft text-sm text-dark-charcoal">


<?php if (isset($_GET['denda'])): ?>
  <div class="mt-4 p-3 bg-green-100 text-green-800 rounded">
    Denda berhasil diperbarui.
  </div>
<?php endif; ?>


<thead class="bg-gold-soft/60 text-left">
      <tr>
        <th class="px-6 py-3 font-medium">Nama</th>
        <th class="px-6 py-3 font-medium">No. Kamar</th>
        <th class="px-6 py-3 font-medium">Masuk</th>
        <th class="px-6 py-3 font-medium">Harga/Bln</th>
        <th class="px-6 py-3 font-medium text-red-700">Tagihan</th>
        <th class="px-6 py-3 font-medium text-green-700">Dibayar</th>
        <th class="px-6 py-3 font-medium text-orange-600">Denda</th>
        <th class="px-6 py-3 font-medium">Sisa</th>
        <th class="px-6 py-3 font-medium">Status</th>
        <th class="px-6 py-3 font-medium">Aksi</th>
      </tr>
    </thead>


<tbody class="divide-y bg-white/90">
      <?php foreach ($penyewa as $p): ?>
      <tr class="hover:bg-gold-soft/40 transition-colors animate-fade">
        <td class="px-6 py-4"><?= htmlspecialchars($p['nama']) ?></td>
        <td class="px-6 py-4"><?= htmlspecialchars($p['nomor_kamar'] ?? '-') ?></td>
        <td class="px-6 py-4"><?= $p['tanggal_masuk'] ? date('d M Y', strtotime($p['tanggal_masuk'])) : '-' ?></td>
        <td class="px-6 py-4">Rp <?= number_format($p['harga_bulanan'] ?? 0,0,',','.') ?></td>
        <td class="px-6 py-4 font-semibold text-red-700">Rp <?= number_format($p['total_tagihan'] ?? 0,0,',','.') ?></td>
        <td class="px-6 py-4 font-semibold text-green-700">Rp <?= number_format($p['total_bayar'] ?? 0,0,',','.') ?></td>
        <td class="px-6 py-4 font-semibold text-orange-600">Rp <?= number_format($p['denda'] ?? 0,0,',','.') ?></td>
        <td class="px-6 py-4 font-bold <?= ($p['sisa_tagihan'] ?? 0)>0 ? 'text-red-600' : 'text-green-600' ?>">
          Rp <?= number_format($p['sisa_tagihan'] ?? 0,0,',','.') ?>
        </td>
        <td class="px-6 py-4">
          <span class="font-semibold <?= ($p['sisa_tagihan'] ?? 0)>0 ? 'text-red-600' : 'text-green-600' ?>">
            <?= ($p['sisa_tagihan'] ?? 0)>0 ? 'Belum Lunas' : 'Lunas' ?>
          </span>
        </td>

<td class="px-6 py-4 flex flex-wrap gap-2">
          
          
<!-- Bayar -->
<?php include 'front/button_bayar.php'; ?>

<!-- Edit -->
<?php include 'front/button_edit.php'; ?>
          
<!-- Hapus -->
<?php include 'front/button_hapus.php'; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>


<?php include 'front/modal_tambah.php'; ?>
<?php include 'front/modal_edit.php'; ?>
<?php include 'front/modal_bayar.php'; ?>
<?php include 'front/modal_hapus.php'; ?>


<script src="front/modal.js"></script>

<!-- TABEL RIWAYAT PEMBAYARAN -->
<div class="mt-10 bg-white/90 backdrop-blur-sm rounded-2xl shadow-xl overflow-x-auto animate-slideup">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between px-6 pt-6 pb-2 gap-4">
    <h2 class="text-xl font-extrabold text-dark-charcoal">Riwayat Pembayaran</h2>
    <div class="flex gap-3">
      <a href="export.php" 
         class="px-4 py-2 bg-green-600 rounded-lg shadow text-white font-medium hover:bg-green-700 transition-all flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
          <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
        </svg>
        Export Excel
      </a>
      <a href="print.php" 
         class="px-4 py-2 bg-red-600 rounded-lg shadow text-white font-medium hover:bg-red-700 transition-all flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
          <path fill-rule="evenodd" d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z" clip-rule="evenodd" />
        </svg>
        Cetak PDF
      </a>
    </div>
  </div>
  
  <table class="min-w-full divide-y divide-gold-soft text-sm">
    <thead class="bg-gold-soft text-left">
      <tr>
        <th class="px-6 py-3 font-semibold text-dark-charcoal">Nama Penyewa</th>
        <th class="px-6 py-3 font-semibold text-dark-charcoal">Jumlah Bayar</th>
        <th class="px-6 py-3 font-semibold text-dark-charcoal">Catatan</th>
        <th class="px-6 py-3 font-semibold text-dark-charcoal">Tanggal</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gold-soft">
      <?php
      $query  = "
        SELECT l.jumlah_bayar, l.catatan, l.tanggal, u.nama
        FROM log_pembayaran l
        JOIN users u ON l.user_id = u.id
        ORDER BY l.tanggal DESC
      ";
      $result = mysqli_query($conn, $query);
      if ($result):
        while ($row = mysqli_fetch_assoc($result)):
      ?>
      <tr class="hover:bg-gold-soft/30 transition">
        <td class="px-6 py-4 text-dark-charcoal"><?= htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8') ?></td>
        <td class="px-6 py-4 text-dark-charcoal">Rp <?= number_format($row['jumlah_bayar'], 0, ',', '.') ?></td>
        <td class="px-6 py-4 text-dark-charcoal"><?= htmlspecialchars($row['catatan'] ?: '-', ENT_QUOTES, 'UTF-8') ?></td>
        <td class="px-6 py-4 text-dark-charcoal"><?= date('d M Y, H:i', strtotime($row['tanggal'])) ?></td>
      </tr>
      <?php
        endwhile;
        mysqli_free_result($result);
      endif;
      ?>
    </tbody>
  </table>
</div>

</body>
</html>