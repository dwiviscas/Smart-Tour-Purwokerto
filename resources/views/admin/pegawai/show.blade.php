{{--
  [FE] Detail Pemandu (Figma: Tim & Pemandu - Detail Pemandu)

  URL        : /admin/pegawai/{id}
  Nama route : admin.pegawai.show

  Data dari BE (variabel -> kolom yang dipakai):
    $pegawai                   jabatan, keahlian, bahasa, rating, user->nama, user->foto
    $pegawai->ketersediaan     hari
    $jadwalTersedia            id, tanggal_berangkat, paket->nama_paket

  Tombol 'Tugaskan Perjalanan' -> POST admin.penugasan.store
--}}
