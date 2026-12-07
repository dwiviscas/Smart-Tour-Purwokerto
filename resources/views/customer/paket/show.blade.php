{{--
  [FE] Detail Paket (Figma: Lihat detail paket wisata)

  URL        : /paket/{kode_paket}
  Nama route : paket.show

  Data dari BE (variabel -> kolom yang dipakai):
    $paket                     kode_paket, nama_paket, deskripsi, harga, durasi_hari, durasi_malam, kuota_maks, titik_jemput, gambar_utama, destinasi->nama
    $paket->galeri             gambar, keterangan
    $paket->fasilitas          fasilitas
    $paket->tujuan             nama_tujuan, urutan
    $paket->itinerary          hari_ke, jam, judul, deskripsi, lokasi, latitude, longitude
    $rating                    rating, jumlah_ulasan  (dari v_rating_paket)

  Tombol 'Pesan Sekarang' -> route booking.peserta
--}}
