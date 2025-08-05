<!-- Modal Tambah Penyewa -->
<div id="modalTambah" class="fixed inset-0 bg-dark-charcoal/50 backdrop-blur-sm flex items-center justify-center z-50 hidden">
  <div class="bg-base rounded-2xl shadow-2xl p-8 w-full max-w-lg animate-slideup relative">
    <button
      onclick="toggle('modalTambah')"
      class="absolute top-3 right-4 text-2xl text-gray-500 hover:text-dark-charcoal transition-colors"
    >
      &times;
    </button>
    <h2 class="text-2xl md:text-3xl font-extrabold mb-6 text-gold">Tambah Penyewa</h2>
    <form action="back/tambah_penyewa.php" method="POST" class="space-y-4">
      <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
      

<!-- Input Tambah Penyewas -->
<div class="space-y-4">
  <!-- Nama Penyewa -->
  <div>
    <label for="nama" class="block text-sm font-medium text-black mb-1">Nama Penyewa</label>
    <input
      required name="nama" type="text" id="nama" placeholder="Masukkan nama penyewa"
      class="w-full px-4 py-2 bg-gold-soft/30 text-dark-charcoal rounded-lg focus:outline-none focus:ring-2 focus:ring-gold transition"
    >
  </div>

  <!-- Nomor Kamar -->
  <div>
    <label for="nomor_kamar" class="block text-sm font-medium text-black mb-1">Nomor Kamar</label>
    <input
      required name="nomor_kamar" type="text" id="nomor_kamar" placeholder="Masukkan nomor kamar"
      class="w-full px-4 py-2 bg-gold-soft/30 text-dark-charcoal rounded-lg focus:outline-none focus:ring-2 focus:ring-gold transition"
    >
  </div>

  <!-- Harga Bulanan -->
  <div>
    <label for="harga_bulanan" class="block text-sm font-medium text-black mb-1">Harga Bulanan</label>
    <input
      required name="harga_bulanan" type="number" id="harga_bulanan" placeholder="Masukkan harga bulanan"
      class="w-full px-4 py-2 bg-gold-soft/30 text-dark-charcoal rounded-lg focus:outline-none focus:ring-2 focus:ring-gold transition"
    >
  </div>

  <!-- Tanggal Masuk -->
  <div>
    <label for="tanggal_masuk" class="block text-sm font-medium text-black mb-1">Tanggal Masuk</label>
    <input
      required name="tanggal_masuk" type="date" id="tanggal_masuk"
      class="w-full px-4 py-2 bg-gold-soft/30 text-dark-charcoal rounded-lg focus:outline-none focus:ring-2 focus:ring-gold transition"
    >
  </div>

  <!-- Username Login -->
  <div>
    <label for="username" class="block text-sm font-medium text-black mb-1">Username Login</label>
    <input
      required name="username" type="text" id="username" placeholder="Buat username untuk login"
      class="w-full px-4 py-2 bg-gold-soft/30 text-dark-charcoal rounded-lg focus:outline-none focus:ring-2 focus:ring-gold transition"
    >
  </div>

  <!-- Password -->
  <div>
    <label for="password" class="block text-sm font-medium text-black mb-1">Password</label>
    <input
      required name="password" type="password" id="password" placeholder="Buat password untuk login"
      class="w-full px-4 py-2 bg-gold-soft/30 text-dark-charcoal rounded-lg focus:outline-none focus:ring-2 focus:ring-gold transition"
    >
  </div>
</div>

      <div class="text-right">
        <button
          type="submit"
          class="px-5 py-2 bg-dark-charcoal text-gold font-semibold rounded-2xl shadow-md hover:bg-gray-soft transition-all"
        >
          Simpan
        </button>
      </div>
    </form>
  </div>
</div>