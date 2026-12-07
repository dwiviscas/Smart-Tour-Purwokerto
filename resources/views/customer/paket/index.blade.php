{{--
  [FE] Daftar Paket Wisata (Figma: Paket Wisata 1)

  URL        : /paket
  Nama route : paket.index

  Data dari BE (variabel -> kolom yang dipakai):
    $paket (paginate)          kode_paket, nama_paket, harga, durasi_hari, durasi_malam, gambar_utama, destinasi->nama
    $kategori                  id, nama
    $filter                    cari, kategori_id

  Komponen: search-bar, filter-dropdown, card-paket, pagination, empty-state
--}}
