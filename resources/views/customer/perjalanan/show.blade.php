{{--
  [FE] Detail Perjalanan + Dokumen

  URL        : /perjalanan/{kode_booking}
  Nama route : perjalanan.show

  Data dari BE (variabel -> kolom yang dipakai):
    $reservasi                 semua kolom tabel reservasi
    $reservasi->peserta        nama, no_hp
    $reservasi->timeline       keterangan, created_at
    $reservasi->dokumen        id, jenis, nama_file, ukuran_kb, created_at
    $itinerary                 hari_ke, jam, judul, deskripsi, lokasi, latitude, longitude

  Komponen: timeline, dokumen-item
--}}
