{{--
  [FE] Detail Reservasi + modal Cetak Struk (Figma: Detail Reservasi, Cetak struk)

  URL        : /admin/reservasi/{id}
  Nama route : admin.reservasi.show

  Data dari BE (variabel -> kolom yang dipakai):
    $reservasi                 semua kolom tabel reservasi
    $reservasi->peserta        nama, no_hp
    $reservasi->timeline       keterangan, created_at
    $reservasi->pembayaran     id, no_pembayaran, jenis, metode, penyedia, jumlah, status, bukti_transfer, tanggal_bayar
    $reservasi->tambahan       layanan->nama, qty, harga, subtotal

  Tombol: konfirmasi reservasi, verifikasi pembayaran, cetak struk

  Komponen: timeline, modal, badge-status

  JS: resources/js/modal.js
--}}
