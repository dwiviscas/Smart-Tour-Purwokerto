{{--
  [FE] Reservasi (Figma: Reservasi)

  URL        : /admin/reservasi
  Nama route : admin.reservasi.index

  Data dari BE (variabel -> kolom yang dipakai):
    $reservasi (paginate)      id, kode_booking, nama_pemesan, jumlah_peserta, total_bayar, status_reservasi, status_pembayaran, created_at, jadwal->tanggal_berangkat, jadwal->paket->nama_paket
    $filter                    cari, status

  Komponen: search-bar, filter-dropdown, tabel-data, badge-status, pagination
--}}
