<?php

/**
 * [BE] Anggota 3 - ReservasiController - Reservasi (dibuat admin dari inquiry) & detail
 *
 * Method & route:
 *   index()      GET   /admin/reservasi                  -> admin.reservasi.index  -> view admin.reservasi.index
 *   store()      POST  /admin/reservasi                  -> admin.reservasi.store  (dari modal 'Buat Reservasi' di Detail Inquiry)
 *   show()       GET   /admin/reservasi/{id}             -> admin.reservasi.show   -> view admin.reservasi.show (+ modal Catat Pembayaran, Cetak Struk)
 *   konfirmasi() PATCH /admin/reservasi/{id}/konfirmasi  -> admin.reservasi.konfirmasi
 *   batal()      PATCH /admin/reservasi/{id}/batal       -> admin.reservasi.batal
 *   struk()      GET   /admin/reservasi/{id}/struk       -> admin.reservasi.struk  -> view admin.reservasi.struk
 *
 *   Trigger database otomatis: batas_pelunasan H-7, kuota jadwal, timeline 'Reservasi dibuat'
 *   Tabel: reservasi, peserta, reservasi_timeline, inquiry, jadwal_tour
 */
