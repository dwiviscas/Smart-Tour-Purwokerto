{{--
  [FE] Pesan 2/3 - Pilih Tanggal (Figma: Pilih Tanggal)

  URL        : /pesan/{kode_paket}/tanggal
  Nama route : booking.tanggal

  Data dari BE (variabel -> kolom yang dipakai):
    $paket                     kode_paket, nama_paket
    $jadwal                    id, tanggal_berangkat, tanggal_pulang, kuota, terisi, status
    $tambahan                  id, nama, harga, satuan

  Input form: jadwal_id, tambahan[]

  Komponen: stepper-booking (langkah 2), kalender, pilihan-tambahan

  JS: resources/js/kalender.js, booking.js
--}}
