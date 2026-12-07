<?php

/**
 * [BE] SandiController - Lupa sandi, verifikasi OTP, reset sandi
 *
 * Method & route:
 *   lupa()      GET  /lupa-sandi   sandi.lupa       -> auth.lupa-sandi
 *   kirimKode() POST /lupa-sandi   sandi.kirim-kode
 *   otp()       GET  /verifikasi   sandi.otp        -> auth.otp
 *   cekOtp()    POST /verifikasi   sandi.cek-otp
 *   reset()     GET  /reset-sandi  sandi.reset      -> auth.reset-sandi
 *   simpan()    POST /reset-sandi  sandi.simpan
 *
 *   Tabel: users, kode_verifikasi
 */
