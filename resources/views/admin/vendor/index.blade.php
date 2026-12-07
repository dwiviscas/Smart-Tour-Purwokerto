{{--
  [FE] Anggota 2 - Vendor (Figma: Vendor + Tambah Vendor)

  URL        : /admin/vendor
  Nama route : admin.vendor.index

  Data dari BE (variabel -> kolom yang dipakai):
    $vendor (paginate)       id, nama_vendor, kategori, no_hp, status
    $filter                  cari, kategori

  Modal Tambah/Edit Vendor: nama_vendor, kategori, kontak_person, no_hp, alamat, kapasitas, keterangan, status

  Modal Kontrak: no_kontrak, tanggal_mulai, tanggal_selesai, setuju_sop, file_kontrak

  Kolom tambahan per baris: $v->kontrak (no_kontrak, tanggal_selesai, setuju_sop)
--}}
