document.addEventListener('DOMContentLoaded', () => {
window.toggle = (id) => {
document.getElementById(id).classList.toggle('hidden');
};

window.openHapus = (uid) => {
document.getElementById('hapus_user_id').value = uid;
toggle('modalHapus');
};

window.openBayarModal = (uid) => {
document.getElementById('bayar_user_id').value = uid;
toggle('modalBayar');
};

window.openEditModal = btn => {
document.getElementById('edit_user_id').value       = btn.dataset.userId;
document.getElementById('edit_nama').value          = btn.dataset.nama;
document.getElementById('edit_nomor_kamar').value   = btn.dataset.nomorKamar;
document.getElementById('edit_harga').value         = btn.dataset.harga;
document.getElementById('edit_tanggal_masuk').value = btn.dataset.masuk;
document.getElementById('edit_tanggal').value       = btn.dataset.tanggal;
toggle('modalEdit');
};
});