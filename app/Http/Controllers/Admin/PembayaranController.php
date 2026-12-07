<?php

/**
 * [BE] Anggota 3 - PembayaranController - Catat & verifikasi DP / pelunasan (UC5) + pengingat (UC6). Tidak punya halaman sendiri: tampil di Detail Reservasi & Dashboard
 *
 * Method & route:
 *   store()        POST  /admin/reservasi/{id}/pembayaran -> admin.pembayaran.store  (admin catat DP/pelunasan + bukti transfer, dari modal di Detail Reservasi)
 *   verifikasi()   PATCH /admin/pembayaran/{id}/verifikasi -> admin.pembayaran.verifikasi (trigger ubah status reservasi otomatis)
 *   cekPelunasan() POST  /admin/pembayaran/cek-pelunasan  -> admin.pembayaran.cek   (menjalankan CALL sp_cek_pelunasan(); tombol di Dashboard)
 *
 *   Tabel: pembayaran, pengingat_pembayaran
 */
