{{--
  [FE] Anggota 2 - Paket Wisata (Figma: Paket wisata)

  URL        : /admin/paket
  Nama route : admin.paket.index

  Data dari BE (variabel -> kolom yang dipakai):
    $paket (paginate)        id, kode_paket, nama_paket, harga, kuota_maks, status, destinasi->nama
    $filter                  cari
    $destinasi               id, nama
    $kategori                id, nama

  Modal Tambah Paket: kode_paket, nama_paket, destinasi_id, kategori_id, segmen, tipe_paket, deskripsi, durasi_hari, durasi_malam, harga, kuota_maks, titik_jemput, gambar_utama, tujuan (satu per baris), fasilitas (satu per baris)
--}}
