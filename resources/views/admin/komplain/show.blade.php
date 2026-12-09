{{--
  [FE] Anggota 3 - Detail Komplain + tindak lanjut + sanksi + evaluasi

  URL        : /admin/komplain/{id}
  Nama route : admin.komplain.show

  Data dari BE (variabel -> kolom yang dipakai):
    $komplain                semua kolom + laporan (laporan lapangan terkait)
    $komplain->sanksi        user->nama, jenis_sanksi, keterangan, tanggal
    $kruList                 id, nama (kru yang bertugas di jadwal itu)

  Form sanksi hanya muncul untuk role pimpinan dan bila pelanggaran_sop = 1
--}}
