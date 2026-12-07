{{--
  [FE] Pesan 3/3 - Ringkasan (Figma: Pilih Ringkasan)

  URL        : /pesan/{kode_paket}/ringkasan
  Nama route : booking.ringkasan

  Data dari BE (variabel -> kolom yang dipakai):
    $ringkasan                 nama_paket, durasi_hari, durasi_malam, jumlah_peserta, tanggal_berangkat, harga_per_orang, tambahan[] (nama, harga), total_bayar, nama_pemesan, no_hp

  Tombol 'Lanjut ke Pembayaran' -> POST booking.simpan

  Komponen: stepper-booking (langkah 3)
--}}
