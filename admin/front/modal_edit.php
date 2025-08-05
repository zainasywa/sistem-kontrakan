<!-- MODAL EDIT PENYEWA -->
<div id="modalEdit" class="fixed inset-0 bg-dark-charcoal/50 backdrop-blur-sm flex items-center justify-center z-50 hidden">
  <div class="bg-base rounded-2xl shadow-2xl p-8 w-full max-w-lg animate-slideup relative">
    <button
      onclick="toggle('modalEdit')"
      class="absolute top-3 right-4 text-2xl text-gray-500 hover:text-dark-charcoal transition-colors"
    >
      &times;
    </button>
    <h2 class="text-2xl font-extrabold mb-6 text-gold">Edit Penyewa</h2>
    <form action="back/update_penyewa.php" method="POST" class="space-y-4">
      <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
      <input type="hidden" name="user_id" id="edit_user_id">

      <!-- Nama -->
      <div>
        <label for="edit_nama" class="block text-sm font-medium mb-1 text-dark-charcoal">Nama Penyewa</label>
        <input
          required name="nama" id="edit_nama" type="text" placeholder="Nama Penyewa"
          class="w-full px-4 py-2 bg-gold-soft/30 text-dark-charcoal rounded-lg focus:outline-none focus:ring-2 focus:ring-gold transition"
        >
      </div>

      <!-- Nomor Kamar -->
      <div>
        <label for="edit_nomor_kamar" class="block text-sm font-medium mb-1 text-dark-charcoal">Nomor Kamar</label>
        <input
          required name="nomor_kamar" id="edit_nomor_kamar" type="text" placeholder="Nomor Kamar"
          class="w-full px-4 py-2 bg-gold-soft/30 text-dark-charcoal rounded-lg focus:outline-none focus:ring-2 focus:ring-gold transition"
        >
      </div>

      <!-- Harga Bulanan -->
      <div>
        <label for="edit_harga" class="block text-sm font-medium mb-1 text-dark-charcoal">Harga Bulanan</label>
        <input
          required name="harga_bulanan" id="edit_harga" type="number" placeholder="Harga Bulanan"
          class="w-full px-4 py-2 bg-gold-soft/30 text-dark-charcoal rounded-lg focus:outline-none focus:ring-2 focus:ring-gold transition"
        >
      </div>

      <!-- Tanggal Masuk -->
      <div>
        <label for="edit_tanggal_masuk" class="block text-sm font-medium mb-1 text-dark-charcoal">Tanggal Masuk</label>
        <input
          required name="tanggal_masuk" id="edit_tanggal_masuk" type="date"
          class="w-full px-4 py-2 bg-gold-soft/30 text-dark-charcoal rounded-lg focus:outline-none focus:ring-2 focus:ring-gold transition"
        >
      </div>

      <!-- Tanggal Jatuh Tempo -->
      <div>
        <label for="edit_tanggal" class="block text-sm font-medium mb-1 text-dark-charcoal">Tanggal Jatuh Tempo</label>
        <input
          required name="tanggal_jatuh_tempo" id="edit_tanggal" type="date"
          class="w-full px-4 py-2 bg-gold-soft/30 text-dark-charcoal rounded-lg focus:outline-none focus:ring-2 focus:ring-gold transition"
        >
      </div>
      

      <!-- Preview Ringkasan -->


      <div class="text-right">
        <button
          type="submit"
          class="px-5 py-2 bg-dark-charcoal text-gold font-semibold rounded-2xl shadow-md hover:bg-gray-soft transition-all"
        >
          Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
</div>