{{--
  [FE] Anggota 4 - Detail Operasional Tour (Figma) + Checklist H-1 + Vendor + Laporan

  URL        : /admin/jadwal/{id}
  Nama route : admin.jadwal.show

  Data dari BE (variabel -> kolom yang dipakai):
    $jadwal                  semua kolom + paket
    $itinerary               hari_ke, jam, judul, lokasi
    $penugasan               id, peran, status, user->nama
    $checklist               id, item, status, catatan
    $jadwalVendor            id, layanan, harga_total, status_booking, status_bayar, vendor->nama_vendor
    $laporan                 tanggal, jenis, isi_laporan, user->nama
    $personelList            id, nama, role
    $vendorList              id, nama_vendor, kategori
--}}
