{{--
  [FE] Detail Operasional Tour (Figma: Detail Operasional Tour)

  URL        : /admin/jadwal/{id}
  Nama route : admin.jadwal.show

  Data dari BE (variabel -> kolom yang dipakai):
    $jadwal                    tanggal_berangkat, tanggal_pulang, terisi, status, paket->nama_paket
    $itinerary                 hari_ke, jam, judul, deskripsi, lokasi
    $penugasan                 peran, status, user->nama
    $jadwalVendor              layanan, status_booking, vendor->nama_vendor, vendor->kategori, vendor->keterangan

  Komponen: timeline
--}}
