<!-- Modal Bayar -->
<div id="modalBayar" class="fixed inset-0 bg-dark-charcoal/50 backdrop-blur-sm flex items-center justify-center z-50 hidden">
  <div class="bg-base rounded-2xl shadow-2xl p-8 w-full max-w-lg animate-slideup relative">
    <button
      onclick="toggle('modalBayar')"
      class="absolute top-3 right-4 text-2xl text-gray-500 hover:text-dark-charcoal transition-colors"
    >
      &times;
    </button>
    <h2 class="text-2xl md:text-3xl font-extrabold mb-6 text-gold">Input Pembayaran</h2>
    <form action="back/bayar_penyewa.php" method="POST" class="space-y-4">
      <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
      <input type="hidden" name="user_id" id="bayar_user_id">

      <!-- Jumlah Bayar Field -->
      <div>
        <label for="jumlah_bayar" class="block text-sm font-medium text-black mb-1">Jumlah Bayar (Rp)</label>
        <input
          required name="jumlah_bayar" type="number" id="jumlah_bayar" placeholder="Masukkan jumlah pembayaran"
          class="w-full px-4 py-2 bg-gold-soft/30 text-dark-charcoal rounded-lg focus:outline-none focus:ring-2 focus:ring-gold transition"
        >
      </div>

      <!-- Catatan Field -->
      <div>
        <label for="catatan" class="block text-sm font-medium text-black mb-1">Catatan (Opsional)</label>
        <textarea
          name="catatan" id="catatan" placeholder="Tambahkan catatan jika perlu"
          class="w-full px-4 py-2 h-24 bg-gold-soft/30 text-dark-charcoal rounded-lg focus:outline-none focus:ring-2 focus:ring-gold transition resize-none"
        ></textarea>
      </div>

      <div class="text-right">
        <button
          type="submit"
          class="px-5 py-2 bg-gold text-dark-charcoal font-semibold rounded-2xl shadow-md hover:bg-gold-soft transition-all"
        >
          Simpan Pembayaran
        </button>
      </div>
    </form>
  </div>
</div>