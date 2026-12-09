{{--
  [FE] Anggota 3 - Komplain & Evaluasi - UC11

  URL        : /admin/komplain
  Nama route : admin.komplain.index

  Data dari BE (variabel -> kolom yang dipakai):
    $komplain (paginate)     id, no_tiket, pelapor, kategori, status, pelanggaran_sop, created_at, reservasi->kode_booking
    $filter                  status
    $reservasiList           id, kode_booking, nama_pemesan
    $jadwalList              id, tanggal_berangkat, paket->nama_paket

  Modal Catat Komplain: reservasi_id, jadwal_id, pelapor, kategori, deskripsi
--}}
