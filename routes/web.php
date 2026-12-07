<?php

/*
| [BE] routes/web.php - DAFTAR SEMUA ROUTE (tulis kodenya di file ini)
|
| Format: METHOD  URL  ->  nama route  ->  Controller@method  ->  view
|
| ===== AUTH (tamu) =====
| GET    /login                         -> login                  -> Auth\LoginController@form          -> auth.login
| POST   /login                         -> login.proses           -> Auth\LoginController@proses
| GET    /admin/login                   -> admin.login            -> Auth\LoginController@formAdmin     -> auth.login-admin
| POST   /admin/login                   -> admin.login.proses     -> Auth\LoginController@prosesAdmin
| GET    /daftar                        -> daftar                 -> Auth\RegisterController@form       -> auth.daftar
| POST   /daftar                        -> daftar.simpan          -> Auth\RegisterController@simpan
| GET    /lupa-sandi                    -> sandi.lupa             -> Auth\SandiController@lupa          -> auth.lupa-sandi
| POST   /lupa-sandi                    -> sandi.kirim-kode       -> Auth\SandiController@kirimKode
| GET    /verifikasi                    -> sandi.otp              -> Auth\SandiController@otp           -> auth.otp
| POST   /verifikasi                    -> sandi.cek-otp          -> Auth\SandiController@cekOtp
| GET    /reset-sandi                   -> sandi.reset            -> Auth\SandiController@reset         -> auth.reset-sandi
| POST   /reset-sandi                   -> sandi.simpan           -> Auth\SandiController@simpan
| GET    /auth/{provider}               -> login.sosial           -> Auth\SocialController@redirect
| GET    /auth/{provider}/callback      -> login.sosial.callback  -> Auth\SocialController@callback
| POST   /logout                        -> logout                 -> Auth\LoginController@logout
|
| ===== CUSTOMER - publik =====
| GET    /                              -> beranda                -> Customer\BerandaController@index      -> customer.beranda
| GET    /destinasi/{id}                -> destinasi.show         -> Customer\BerandaController@destinasi  -> customer.destinasi
| GET    /paket                         -> paket.index            -> Customer\PaketController@index        -> customer.paket.index
| GET    /paket/{kode_paket}            -> paket.show             -> Customer\PaketController@show         -> customer.paket.show
|
| ===== CUSTOMER - wajib login (middleware: auth, role:customer) =====
| GET    /pesan/{kode_paket}/peserta    -> booking.peserta        -> Customer\BookingController@peserta        -> customer.booking.peserta
| POST   /pesan/{kode_paket}/peserta    -> booking.peserta.simpan -> Customer\BookingController@simpanPeserta
| GET    /pesan/{kode_paket}/tanggal    -> booking.tanggal        -> Customer\BookingController@tanggal        -> customer.booking.tanggal
| POST   /pesan/{kode_paket}/tanggal    -> booking.tanggal.simpan -> Customer\BookingController@simpanTanggal
| GET    /pesan/{kode_paket}/ringkasan  -> booking.ringkasan      -> Customer\BookingController@ringkasan      -> customer.booking.ringkasan
| POST   /pesan/{kode_paket}            -> booking.simpan         -> Customer\BookingController@simpan
| GET    /bayar/{kode_booking}          -> bayar.form             -> Customer\PembayaranController@form        -> customer.bayar.form
| POST   /bayar/{kode_booking}          -> bayar.simpan           -> Customer\PembayaranController@simpan
| GET    /bayar/{kode_booking}/berhasil -> bayar.berhasil         -> Customer\PembayaranController@berhasil    -> customer.bayar.berhasil
| GET    /perjalanan                    -> perjalanan.index       -> Customer\PerjalananController@index       -> customer.perjalanan.index
| GET    /perjalanan/{kode_booking}     -> perjalanan.show        -> Customer\PerjalananController@show        -> customer.perjalanan.show
| GET    /dokumen/{id}/unduh            -> dokumen.unduh          -> Customer\PerjalananController@unduh
| GET    /chat                          -> chat.index             -> Customer\ChatController@index             -> customer.chat
| POST   /chat                          -> chat.kirim             -> Customer\ChatController@kirim
|
| ===== ADMIN (prefix /admin, middleware: auth, role:admin,pimpinan) =====
| GET    /admin/dashboard                   -> admin.dashboard             -> Admin\DashboardController@index    -> admin.dashboard
| GET    /admin/reservasi                   -> admin.reservasi.index       -> Admin\ReservasiController@index    -> admin.reservasi.index
| GET    /admin/reservasi/{id}              -> admin.reservasi.show        -> Admin\ReservasiController@show     -> admin.reservasi.show
| PATCH  /admin/reservasi/{id}/konfirmasi   -> admin.reservasi.konfirmasi  -> Admin\ReservasiController@konfirmasi
| PATCH  /admin/reservasi/{id}/batal        -> admin.reservasi.batal       -> Admin\ReservasiController@batal
| GET    /admin/reservasi/{id}/struk        -> admin.reservasi.struk       -> Admin\ReservasiController@struk
| PATCH  /admin/pembayaran/{id}/verifikasi  -> admin.pembayaran.verifikasi -> Admin\PembayaranController@verifikasi
| GET    /admin/jadwal                      -> admin.jadwal.index          -> Admin\JadwalController@index       -> admin.jadwal.index
| POST   /admin/jadwal                      -> admin.jadwal.store          -> Admin\JadwalController@store
| GET    /admin/jadwal/{id}                 -> admin.jadwal.show           -> Admin\JadwalController@show        -> admin.jadwal.show
| GET    /admin/kalender                    -> admin.kalender              -> Admin\JadwalController@kalender    -> admin.jadwal.kalender
| GET    /admin/paket                       -> admin.paket.index           -> Admin\PaketController@index        -> admin.paket.index
| GET    /admin/paket/create                -> admin.paket.create          -> Admin\PaketController@create       -> admin.paket.form
| POST   /admin/paket                       -> admin.paket.store           -> Admin\PaketController@store
| GET    /admin/paket/{id}                  -> admin.paket.show            -> Admin\PaketController@show         -> admin.paket.show
| GET    /admin/paket/{id}/edit             -> admin.paket.edit            -> Admin\PaketController@edit         -> admin.paket.form
| PUT    /admin/paket/{id}                  -> admin.paket.update          -> Admin\PaketController@update
| DELETE /admin/paket/{id}                  -> admin.paket.destroy         -> Admin\PaketController@destroy
| GET    /admin/vendor                      -> admin.vendor.index          -> Admin\VendorController@index       -> admin.vendor.index
| POST   /admin/vendor                      -> admin.vendor.store          -> Admin\VendorController@store
| PUT    /admin/vendor/{id}                 -> admin.vendor.update         -> Admin\VendorController@update
| DELETE /admin/vendor/{id}                 -> admin.vendor.destroy        -> Admin\VendorController@destroy
| GET    /admin/pegawai                     -> admin.pegawai.index         -> Admin\PegawaiController@index      -> admin.pegawai.index
| POST   /admin/pegawai                     -> admin.pegawai.store         -> Admin\PegawaiController@store
| GET    /admin/pegawai/{id}                -> admin.pegawai.show          -> Admin\PegawaiController@show       -> admin.pegawai.show
| PUT    /admin/pegawai/{id}                -> admin.pegawai.update        -> Admin\PegawaiController@update
| POST   /admin/penugasan                   -> admin.penugasan.store       -> Admin\PenugasanController@store
| GET    /admin/keuangan                    -> admin.keuangan              -> Admin\KeuanganController@index     -> admin.keuangan
| GET    /admin/pengaturan                  -> admin.pengaturan            -> Admin\PengaturanController@index   -> admin.pengaturan
| PUT    /admin/pengaturan                  -> admin.pengaturan.update     -> Admin\PengaturanController@update
| GET    /admin/chat                        -> admin.chat.index            -> Admin\ChatController@index         -> admin.chat
| POST   /admin/chat/{id}                   -> admin.chat.kirim            -> Admin\ChatController@kirim
|
| ===== TAHAP LANJUTAN (ada di laporan APSI, belum ada di Figma) =====
| Kerjakan setelah semua route di atas selesai dan desainnya sudah dibuat di Figma:
| /admin/inquiry, /admin/surat-order, /admin/komplain, /admin/refund,
| /admin/jadwal/{id}/checklist, /admin/jadwal/{id}/vendor, /lapangan/tugas, /lapangan/laporan

*/
