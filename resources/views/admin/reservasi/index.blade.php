{{--
  [FE] Anggota 3 - Manajemen Reservasi (Figma: Reservasi)

  URL        : /admin/reservasi
  Nama route : admin.reservasi.index

  Data dari BE (variabel -> kolom yang dipakai):
    $reservasi (paginate)    id, kode_booking, nama_pemesan, jumlah_peserta, status_reservasi, status_pembayaran, jadwal->tanggal_berangkat, jadwal->paket->nama_paket
    $paketList               id, nama_paket
    $filter                  cari, status, pembayaran, paket_id
--}}
