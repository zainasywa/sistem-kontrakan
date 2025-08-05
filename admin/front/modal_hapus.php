<!-- Modal Hapus -->
<div id="modalHapus" class="fixed inset-0 bg-dark-charcoal/50 backdrop-blur-sm flex items-center justify-center z-50 hidden">
  <div class="bg-base rounded-2xl shadow-2xl p-6 w-full max-w-sm animate-slideup relative">
    <button
      onclick="toggle('modalHapus')"
      class="absolute top-2 right-3 text-2xl text-gray-500 hover:text-dark-charcoal transition-colors"
    >
      &times;
    </button>
    <h3 class="text-xl font-extrabold mb-4 text-red-600">Konfirmasi Hapus</h3>
    <p class="text-sm text-dark-charcoal mb-6">Apakah Anda yakin ingin menghapus penyewa ini?</p>
    <form method="POST" action="back/hapus_penyewa.php" class="flex justify-end gap-3">
      <input type="hidden" name="action" value="delete">
      <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
      <input type="hidden" name="user_id" id="hapus_user_id">

      <button
        type="button"
        onclick="toggle('modalHapus')"
        class="px-4 py-2 rounded-full bg-gold-soft/40 text-dark-charcoal font-medium hover:bg-gold-soft transition-all"
      >Batal</button>
      <button
        type="submit"
        class="px-4 py-2 rounded-full bg-red-600 text-white font-medium shadow-md hover:bg-red-700 transition-all"
      >Hapus</button>
    </form>
  </div>
</div>