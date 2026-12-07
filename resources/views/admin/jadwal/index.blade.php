{{--
  [FE] Operasional Tour + modal Tambah Jadwal (Figma: Operasional Tour, Tambah Jadwal)

  URL        : /admin/jadwal
  Nama route : admin.jadwal.index

  Data dari BE (variabel -> kolom yang dipakai):
    $jadwal                    id, tanggal_berangkat, tanggal_pulang, kuota, terisi, status, paket->nama_paket
    $paketList                 id, nama_paket
    $tourLeader                id, nama

  Input modal: paket_id, tanggal_berangkat, tanggal_pulang, kuota, user_id (tour leader)

  Komponen: tabel-data, badge-status, modal
--}}
