<?php

/**
 * [BE] ReservasiController - Reservasi: daftar, detail, konfirmasi, batal, cetak struk
 *
 * Method & route:
 *   index()      GET   /admin/reservasi                 admin.reservasi.index      -> admin.reservasi.index
 *   show()       GET   /admin/reservasi/{id}            admin.reservasi.show       -> admin.reservasi.show
 *   konfirmasi() PATCH /admin/reservasi/{id}/konfirmasi admin.reservasi.konfirmasi
 *   batal()      PATCH /admin/reservasi/{id}/batal      admin.reservasi.batal
 *   struk()      GET   /admin/reservasi/{id}/struk      admin.reservasi.struk
 *
 *   Tabel: reservasi, peserta, reservasi_timeline, pembayaran, reservasi_tambahan
 */
