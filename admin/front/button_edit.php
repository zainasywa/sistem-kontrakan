          <button
            onclick="openEditModal(this)"
            data-user-id="<?= $p['user_id'] ?>"
            data-nama="<?= htmlspecialchars($p['nama']) ?>"
            data-nomor-kamar="<?= htmlspecialchars($p['nomor_kamar']) ?>"
            data-harga="<?= $p['harga_bulanan'] ?>"
            data-masuk="<?= $p['tanggal_masuk'] ?>"
            data-tanggal="<?= $p['tanggal_jatuh_tempo'] ?>"
            data-status="<?= $p['status'] ?>"
            class="px-2 py-1 text-xs sm:text-sm bg-dark-charcoal rounded-lg text-gold font-medium shadow-sm hover:bg-gray-soft transition-all"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="inline h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 113 3L12 15l-4 1 1-4 9.5-9.5z"/>
            </svg>
            Edit
          </button>