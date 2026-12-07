<?php

/**
 * [BE] Anggota 2 - InquiryController - Inquiry pelanggan (UC1 Mengelola Inquiry Pelanggan)
 *
 * Method & route:
 *   index()  GET   /admin/inquiry            -> admin.inquiry.index  -> view admin.inquiry.index
 *   create() GET   /admin/inquiry/create     -> admin.inquiry.create -> view admin.inquiry.form
 *   store()  POST  /admin/inquiry            -> admin.inquiry.store   (buat no_inquiry otomatis, contoh INQ-20261207-001)
 *   show()   GET   /admin/inquiry/{id}       -> admin.inquiry.show   -> view admin.inquiry.show
 *   edit()   GET   /admin/inquiry/{id}/edit  -> admin.inquiry.edit   -> view admin.inquiry.form
 *   update() PUT   /admin/inquiry/{id}       -> admin.inquiry.update
 *   status() PATCH /admin/inquiry/{id}/status -> admin.inquiry.status (baru/proposal_dikirim/disetujui/ditolak/follow_up)
 *
 *   Tabel: inquiry, paket_wisata
 */
