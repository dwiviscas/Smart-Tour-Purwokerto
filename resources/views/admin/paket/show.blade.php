{{--
  [FE] Anggota 2 - Detail Paket + Itinerary (Figma: Detail Paket Wisata)

  URL        : /admin/paket/{id}
  Nama route : admin.paket.show

  Data dari BE (variabel -> kolom yang dipakai):
    $paket                   nama_paket, kuota_maks, harga, deskripsi, durasi_hari, durasi_malam
    $paket->tujuan           nama_tujuan
    $paket->itinerary        id, hari_ke, jam, judul, lokasi

  Form tambah itinerary: hari_ke, jam, judul, deskripsi, lokasi

  Tombol: Edit (buka modal Edit Paket, isi sama dengan modal Tambah Paket), Hapus

  Butuh juga: $destinasi (id, nama), $kategori (id, nama) untuk modal Edit
--}}
