<?php

/**
 * [BE] Anggota 4 - JadwalController - Operasional tour: jadwal, checklist H-1, vendor jadwal (UC8 & UC9)
 *
 * Method & route:
 *   index()    GET   /admin/jadwal              -> admin.jadwal.index -> view admin.jadwal.index (+ modal Tambah Jadwal Tour)
 *   store()    POST  /admin/jadwal              -> admin.jadwal.store
 *   show()     GET   /admin/jadwal/{id}         -> admin.jadwal.show  -> view admin.jadwal.show
 *   ubahStatus() PATCH /admin/jadwal/{id}/status -> admin.jadwal.status
 *   buatChecklist()  POST  /admin/jadwal/{id}/checklist -> admin.checklist.buat  (CALL sp_buat_checklist)
 *   ubahChecklist()  PATCH /admin/checklist/{id}        -> admin.checklist.update (trigger: semua lengkap -> siap_berangkat)
 *   tambahVendor()   POST  /admin/jadwal/{id}/vendor    -> admin.jadwal-vendor.store
 *   bayarVendor()    POST  /admin/jadwal-vendor/{id}/bayar -> admin.pembayaran-vendor.store (H-7 s.d. H-1)
 *
 *   Sumber: jadwal_tour, checklist_h1, jadwal_vendor, pembayaran_vendor, laporan_lapangan; view SQL v_kesiapan_h1
 */
