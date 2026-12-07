<?php

/**
 * [BE] Anggota 1 - LoginController - Login semua pengguna (pimpinan, admin, tour leader, tim medis) & logout
 *
 * Method & route:
 *   arahkan()  GET  /                -> beranda   (arahkan sesuai role: admin/pimpinan -> admin.dashboard, TL/medis -> lapangan.tugas)
 *   form()     GET  /login           -> login         -> view auth.login
 *   proses()   POST /login           -> login.proses
 *   logout()   POST /logout          -> logout
 *
 *   Tabel: users (cek kolom role & status = aktif)
 */
