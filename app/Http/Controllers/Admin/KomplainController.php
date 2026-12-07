<?php

/**
 * [BE] Anggota 3 - KomplainController - Komplain, sanksi & evaluasi ganda (UC11 Mencatat Komplain & Evaluasi)
 *
 * Method & route:
 *   index()   GET   /admin/komplain               -> admin.komplain.index  -> view admin.komplain.index (+ modal Catat Komplain)
 *   store()   POST  /admin/komplain               -> admin.komplain.store   (no_tiket otomatis, status terbuka)
 *   show()    GET   /admin/komplain/{id}          -> admin.komplain.show   -> view admin.komplain.show
 *   update()  PATCH /admin/komplain/{id}          -> admin.komplain.update  (tindak lanjut, status, pelanggaran_sop)
 *   sanksi()  POST  /admin/komplain/{id}/sanksi   -> admin.sanksi.store     (KHUSUS role pimpinan)
 *   evaluasi() POST /admin/jadwal/{id}/evaluasi   -> admin.evaluasi.store   (internal_tim / panitia_pemesan)
 *
 *   Tabel: komplain, sanksi, evaluasi, laporan_lapangan
 */
