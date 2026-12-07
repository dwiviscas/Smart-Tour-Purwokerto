{{--
  [FE] Perjalanan Anda (Figma: Perjalanan anda semua / diperjalanan / selesai / tertunda)

  URL        : /perjalanan?tab=...
  Nama route : perjalanan.index

  Data dari BE (variabel -> kolom yang dipakai):
    $reservasi                 kode_booking, status_reservasi, status_pembayaran, jumlah_peserta, total_bayar, jadwal->tanggal_berangkat, jadwal->paket->nama_paket, jadwal->paket->gambar_utama
    $tab                       semua / berlangsung / selesai / tertunda

  Komponen: tab-status, card-perjalanan, badge-status, empty-state
--}}
