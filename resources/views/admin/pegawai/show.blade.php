{{--
  [FE] Anggota 4 - Detail Pemandu (Figma)

  URL        : /admin/pegawai/{id}
  Nama route : admin.pegawai.show

  Data dari BE (variabel -> kolom yang dipakai):
    $pegawai                 jabatan, keahlian, bahasa, rating, user->nama
    $pegawai->ketersediaan   hari
    $riwayatTugas            jadwal->tanggal_berangkat, jadwal->paket->nama_paket, peran, status
    $jadwalTersedia          id, tanggal_berangkat, paket->nama_paket

  Tombol 'Tugaskan Perjalanan' -> admin.penugasan.store
--}}
