// [FE] Anggota 2 - biaya.js
// Halaman Perhitungan Biaya: tambah/hapus baris komponen & hitung total secara langsung.
// (Angka final tetap dihitung ulang di server oleh BiayaController.)
 
const formBiaya = document.getElementById('form-biaya');
 
if (formBiaya) {
    const daftar = document.getElementById('daftar-rincian');
    const rupiah = (angka) => 'Rp ' + Math.round(angka).toLocaleString('id-ID');
 
    // Hitung semua angka di layar
    function hitung() {
        let totalModal = 0;
 
        daftar.querySelectorAll('.baris-rincian').forEach(function (baris) {
            const qty = parseFloat(baris.querySelector('[name$="[qty]"]').value) || 0;
            const harga = parseFloat(baris.querySelector('[name$="[harga_satuan]"]').value) || 0;
            baris.querySelector('.subtotal').textContent = rupiah(qty * harga);
            totalModal += qty * harga;
        });
 
        const peserta = parseFloat(formBiaya.querySelector('[name="jumlah_peserta"]').value) || 1;
        const margin = parseFloat(formBiaya.querySelector('[name="margin_persen"]').value) || 0;
        const totalHarga = totalModal + (totalModal * margin / 100);
 
        document.getElementById('total-modal').textContent = rupiah(totalModal);
        document.getElementById('total-harga').textContent = rupiah(totalHarga);
        document.getElementById('harga-orang').textContent = rupiah(Math.ceil(totalHarga / peserta / 500) * 500);
    }
 
    // Beri nomor ulang name="rincian[0][...]", rincian[1][...], dst
    function nomoriUlang() {
        daftar.querySelectorAll('.baris-rincian').forEach(function (baris, i) {
            baris.querySelectorAll('[name]').forEach(function (input) {
                input.name = input.name.replace(/rincian\[\d+\]/, 'rincian[' + i + ']');
            });
        });
    }
 
    // Tombol "+ Tambah Komponen": salin baris pertama lalu kosongkan isinya
    document.getElementById('tambah-baris').addEventListener('click', function () {
        const baru = daftar.querySelector('.baris-rincian').cloneNode(true);
        baru.querySelector('[name$="[komponen]"]').value = '';
        baru.querySelector('[name$="[qty]"]').value = 1;
        baru.querySelector('[name$="[harga_satuan]"]').value = 0;
        daftar.appendChild(baru);
        nomoriUlang();
        hitung();
    });
 
    // Tombol hapus baris (minimal tersisa 1 baris)
    daftar.addEventListener('click', function (e) {
        if (e.target.classList.contains('hapus-baris') && daftar.querySelectorAll('.baris-rincian').length > 1) {
            e.target.closest('.baris-rincian').remove();
            nomoriUlang();
            hitung();
        }
    });
 
    // Hitung ulang setiap ada angka yang diketik
    formBiaya.addEventListener('input', hitung);
hitung();
}