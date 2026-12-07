<?php

/**
 * [BE] Anggota 2 - BiayaController - Perhitungan biaya paket & persetujuan harga Pimpinan (UC3 Menghitung Biaya Paket)
 *
 * Method & route:
 *   create()  GET   /admin/inquiry/{id}/biaya -> admin.biaya.create  -> view admin.inquiry.biaya
 *   store()   POST  /admin/inquiry/{id}/biaya -> admin.biaya.store    (hitung total_modal, margin, harga_per_orang; luar_margin -> status_persetujuan = menunggu)
 *   setujui() PATCH /admin/biaya/{id}/setujui -> admin.biaya.setujui  (KHUSUS role pimpinan)
 *   tolak()   PATCH /admin/biaya/{id}/tolak   -> admin.biaya.tolak    (KHUSUS role pimpinan)
 *
 *   Tabel: perhitungan_biaya, rincian_biaya
 */
