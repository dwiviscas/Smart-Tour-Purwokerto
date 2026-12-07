{{--
  [FE] Anggota 2 - Perhitungan Biaya Paket - UC3

  URL        : /admin/inquiry/{id}/biaya
  Nama route : admin.biaya.create

  Data dari BE (variabel -> kolom yang dipakai):
    $inquiry                 no_inquiry, nama_pelanggan, jumlah_peserta

  Input: jumlah_peserta, margin_persen, rincian[komponen, kategori, qty, harga_satuan] (baris bisa ditambah dengan JS)

  JS: resources/js/biaya.js menghitung subtotal & total langsung di layar
--}}
