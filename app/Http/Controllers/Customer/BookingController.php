<?php

/**
 * [BE] BookingController - Pemesanan 3 langkah (Data Peserta, Pilih Tanggal, Ringkasan)
 *
 * Method & route:
 *   peserta()        GET  /pesan/{kode_paket}/peserta    booking.peserta         -> customer.booking.peserta
 *   simpanPeserta()  POST /pesan/{kode_paket}/peserta    booking.peserta.simpan
 *   tanggal()        GET  /pesan/{kode_paket}/tanggal    booking.tanggal         -> customer.booking.tanggal
 *   simpanTanggal()  POST /pesan/{kode_paket}/tanggal    booking.tanggal.simpan
 *   ringkasan()      GET  /pesan/{kode_paket}/ringkasan  booking.ringkasan       -> customer.booking.ringkasan
 *   simpan()         POST /pesan/{kode_paket}            booking.simpan
 *
 *   Data langkah 1-2 disimpan sementara di session, baru masuk database di simpan().
 *   Tabel: jadwal_tour, layanan_tambahan, reservasi, peserta, reservasi_tambahan
 */
