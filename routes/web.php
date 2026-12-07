<?php

/*
| [BE] routes/web.php - DAFTAR SEMUA ROUTE (Anggota 1 menulis file ini sekali di awal)
| Format: METHOD  URL  ->  nama route  ->  Controller@method  ->  view
|
| ===== AUTH (Anggota 1) =====
| GET    /                         -> beranda            -> Auth\LoginController@arahkan
| GET    /login                    -> login              -> Auth\LoginController@form     -> auth.login
| POST   /login                    -> login.proses       -> Auth\LoginController@proses
| POST   /logout                   -> logout             -> Auth\LoginController@logout
|
| ===== ADMIN & PIMPINAN (prefix /admin, middleware role:admin,pimpinan) =====
| --- Anggota 1 ---
| GET    /admin/dashboard                 -> admin.dashboard          -> Admin\DashboardController@index   -> admin.dashboard
| GET    /admin/keuangan                  -> admin.keuangan           -> Admin\KeuanganController@index    -> admin.keuangan
| POST   /admin/keuangan/pengeluaran      -> admin.pengeluaran.store  -> Admin\KeuanganController@simpanPengeluaran
| GET    /admin/pengaturan                -> admin.pengaturan         -> Admin\PengaturanController@index  -> admin.pengaturan
| PUT    /admin/pengaturan                -> admin.pengaturan.update  -> Admin\PengaturanController@update
|
| --- Anggota 2 ---
| GET    /admin/inquiry                   -> admin.inquiry.index      -> Admin\InquiryController@index     -> admin.inquiry.index
| GET    /admin/inquiry/create            -> admin.inquiry.create     -> Admin\InquiryController@create    -> admin.inquiry.form
| POST   /admin/inquiry                   -> admin.inquiry.store      -> Admin\InquiryController@store
| GET    /admin/inquiry/{id}              -> admin.inquiry.show       -> Admin\InquiryController@show      -> admin.inquiry.show
| GET    /admin/inquiry/{id}/edit         -> admin.inquiry.edit       -> Admin\InquiryController@edit      -> admin.inquiry.form
| PUT    /admin/inquiry/{id}              -> admin.inquiry.update     -> Admin\InquiryController@update
| PATCH  /admin/inquiry/{id}/status       -> admin.inquiry.status     -> Admin\InquiryController@status
| GET    /admin/inquiry/{id}/biaya        -> admin.biaya.create       -> Admin\BiayaController@create      -> admin.inquiry.biaya
| POST   /admin/inquiry/{id}/biaya        -> admin.biaya.store        -> Admin\BiayaController@store
| PATCH  /admin/biaya/{id}/setujui        -> admin.biaya.setujui      -> Admin\BiayaController@setujui     (+ middleware role:pimpinan)
| PATCH  /admin/biaya/{id}/tolak          -> admin.biaya.tolak        -> Admin\BiayaController@tolak       (+ middleware role:pimpinan)
| GET    /admin/paket                     -> admin.paket.index        -> Admin\PaketController@index       -> admin.paket.index   (+ modal Tambah Paket)
| POST   /admin/paket                     -> admin.paket.store        -> Admin\PaketController@store
| GET    /admin/paket/{id}                -> admin.paket.show         -> Admin\PaketController@show        -> admin.paket.show
| PUT    /admin/paket/{id}                -> admin.paket.update       -> Admin\PaketController@update
| DELETE /admin/paket/{id}                -> admin.paket.destroy      -> Admin\PaketController@destroy
| POST   /admin/paket/{id}/itinerary      -> admin.itinerary.store    -> Admin\PaketController@tambahItinerary
| DELETE /admin/itinerary/{id}            -> admin.itinerary.destroy  -> Admin\PaketController@hapusItinerary
| GET    /admin/vendor                    -> admin.vendor.index       -> Admin\VendorController@index      -> admin.vendor.index  (+ modal Tambah Vendor & Kontrak)
| POST   /admin/vendor                    -> admin.vendor.store       -> Admin\VendorController@store
| PUT    /admin/vendor/{id}               -> admin.vendor.update      -> Admin\VendorController@update
| DELETE /admin/vendor/{id}               -> admin.vendor.destroy     -> Admin\VendorController@destroy
| POST   /admin/vendor/{id}/kontrak       -> admin.kontrak.store      -> Admin\VendorController@simpanKontrak
|
| --- Anggota 3 ---
| GET    /admin/reservasi                 -> admin.reservasi.index    -> Admin\ReservasiController@index   -> admin.reservasi.index
| POST   /admin/reservasi                 -> admin.reservasi.store    -> Admin\ReservasiController@store
| GET    /admin/reservasi/{id}            -> admin.reservasi.show     -> Admin\ReservasiController@show    -> admin.reservasi.show
| PATCH  /admin/reservasi/{id}/konfirmasi -> admin.reservasi.konfirmasi -> Admin\ReservasiController@konfirmasi
| PATCH  /admin/reservasi/{id}/batal      -> admin.reservasi.batal    -> Admin\ReservasiController@batal
| GET    /admin/reservasi/{id}/struk      -> admin.reservasi.struk    -> Admin\ReservasiController@struk   -> admin.reservasi.struk
| POST   /admin/reservasi/{id}/surat-order -> admin.so.store          -> Admin\SuratOrderController@store
| GET    /admin/surat-order/{id}/cetak    -> admin.so.cetak           -> Admin\SuratOrderController@cetak  -> admin.surat-order.cetak
| POST   /admin/reservasi/{id}/pembayaran -> admin.pembayaran.store   -> Admin\PembayaranController@store
| PATCH  /admin/pembayaran/{id}/verifikasi -> admin.pembayaran.verifikasi -> Admin\PembayaranController@verifikasi
| POST   /admin/pembayaran/cek-pelunasan  -> admin.pembayaran.cek     -> Admin\PembayaranController@cekPelunasan
| GET    /admin/komplain                  -> admin.komplain.index     -> Admin\KomplainController@index    -> admin.komplain.index (+ modal Catat Komplain)
| POST   /admin/komplain                  -> admin.komplain.store     -> Admin\KomplainController@store
| GET    /admin/komplain/{id}             -> admin.komplain.show      -> Admin\KomplainController@show     -> admin.komplain.show
| PATCH  /admin/komplain/{id}             -> admin.komplain.update    -> Admin\KomplainController@update
| POST   /admin/komplain/{id}/sanksi      -> admin.sanksi.store       -> Admin\KomplainController@sanksi   (+ middleware role:pimpinan)
| POST   /admin/jadwal/{id}/evaluasi      -> admin.evaluasi.store     -> Admin\KomplainController@evaluasi
|
| --- Anggota 4 ---
| GET    /admin/jadwal                    -> admin.jadwal.index       -> Admin\JadwalController@index      -> admin.jadwal.index  (+ modal Tambah Jadwal Tour)
| POST   /admin/jadwal                    -> admin.jadwal.store       -> Admin\JadwalController@store
| GET    /admin/jadwal/{id}               -> admin.jadwal.show        -> Admin\JadwalController@show       -> admin.jadwal.show
| PATCH  /admin/jadwal/{id}/status        -> admin.jadwal.status      -> Admin\JadwalController@ubahStatus
| POST   /admin/jadwal/{id}/checklist     -> admin.checklist.buat     -> Admin\JadwalController@buatChecklist
| PATCH  /admin/checklist/{id}            -> admin.checklist.update   -> Admin\JadwalController@ubahChecklist
| POST   /admin/jadwal/{id}/vendor        -> admin.jadwal-vendor.store -> Admin\JadwalController@tambahVendor
| POST   /admin/jadwal-vendor/{id}/bayar  -> admin.pembayaran-vendor.store -> Admin\JadwalController@bayarVendor
| POST   /admin/penugasan                 -> admin.penugasan.store    -> Admin\PenugasanController@store
| DELETE /admin/penugasan/{id}            -> admin.penugasan.destroy  -> Admin\PenugasanController@destroy
| GET    /admin/pegawai                   -> admin.pegawai.index      -> Admin\PegawaiController@index     -> admin.pegawai.index
| POST   /admin/pegawai                   -> admin.pegawai.store      -> Admin\PegawaiController@store
| GET    /admin/pegawai/{id}              -> admin.pegawai.show       -> Admin\PegawaiController@show      -> admin.pegawai.show
| PUT    /admin/pegawai/{id}              -> admin.pegawai.update     -> Admin\PegawaiController@update
|
| ===== TOUR LEADER & TIM MEDIS (prefix /lapangan, middleware role:tour_leader,tim_medis) - Anggota 4 =====
| GET    /lapangan/tugas                     -> lapangan.tugas          -> Lapangan\TugasController@index      -> lapangan.tugas
| PATCH  /lapangan/penugasan/{id}/konfirmasi -> lapangan.penugasan.konfirmasi -> Lapangan\TugasController@konfirmasi
| GET    /lapangan/jadwal/{id}               -> lapangan.jadwal         -> Lapangan\TugasController@show       -> lapangan.jadwal
| PATCH  /lapangan/checklist/{id}            -> lapangan.checklist      -> Lapangan\TugasController@checklist
| POST   /lapangan/jadwal/{id}/laporan       -> lapangan.laporan.store  -> Lapangan\LaporanController@store
| POST   /lapangan/jadwal/{id}/komplain      -> lapangan.komplain.store -> Lapangan\LaporanController@komplain

*/
