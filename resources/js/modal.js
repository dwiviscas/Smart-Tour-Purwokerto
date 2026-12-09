// [FE] Anggota 1 - modal.js
// Berisi interaksi umum: modal (popup), notifikasi, konfirmasi hapus.

// ===== 1. MODAL =====
// Tombol pembuka : <button type="button" data-modal-buka="id-modal">
// Tombol penutup : <button type="button" data-modal-tutup>
document.addEventListener('click', function (e) {
    const tombolBuka = e.target.closest('[data-modal-buka]');
    if (tombolBuka) {
        const modal = document.getElementById(tombolBuka.dataset.modalBuka);
        if (modal) modal.classList.remove('hidden');
    }

    const tombolTutup = e.target.closest('[data-modal-tutup]');
    if (tombolTutup) {
        tombolTutup.closest('.modal').classList.add('hidden');
    }
});

// ===== 2. NOTIFIKASI hilang sendiri setelah 4 detik =====
document.querySelectorAll('[data-toast]').forEach(function (toast) {
    setTimeout(function () { toast.remove(); }, 4000);
});

// ===== 3. KONFIRMASI sebelum hapus / batal =====
// Pakai di form: <form data-konfirmasi="Yakin hapus data ini?">
document.querySelectorAll('form[data-konfirmasi]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        if (! confirm(form.dataset.konfirmasi)) e.preventDefault();
    });
});