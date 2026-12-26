<?php
 
use Illuminate\Support\Facades\Route;
 
use App\Http\Controllers\Auth\LoginController;                  // Anggota 1
use App\Http\Controllers\Admin\DashboardController;             // Anggota 1
use App\Http\Controllers\Admin\KeuanganController;              // Anggota 1
use App\Http\Controllers\Admin\PengaturanController;            // Anggota 1
use App\Http\Controllers\Admin\InquiryController;               // Anggota 2
use App\Http\Controllers\Admin\BiayaController;                 // Anggota 2
use App\Http\Controllers\Admin\PaketController;                 // Anggota 2
use App\Http\Controllers\Admin\VendorController;                // Anggota 2
use App\Http\Controllers\Admin\ReservasiController;             // Anggota 3
use App\Http\Controllers\Admin\SuratOrderController;            // Anggota 3
use App\Http\Controllers\Admin\PembayaranController;            // Anggota 3
use App\Http\Controllers\Admin\KomplainController;              // Anggota 3
use App\Http\Controllers\Admin\JadwalController;                // Anggota 4
use App\Http\Controllers\Admin\PenugasanController;             // Anggota 4
use App\Http\Controllers\Admin\PegawaiController;               // Anggota 4
use App\Http\Controllers\Lapangan\TugasController;              // Anggota 4
use App\Http\Controllers\Lapangan\LaporanController;            // Anggota 4
 
/*
|--------------------------------------------------------------------------
| 1. LOGIN (Anggota 1)
|--------------------------------------------------------------------------
*/
Route::get('/', [LoginController::class, 'arahkan'])->name('beranda');
 
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'form'])->name('login');
    Route::post('/login', [LoginController::class, 'proses'])->name('login.proses');
});
 
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');
 
/*
|--------------------------------------------------------------------------
| 2. ADMIN & PIMPINAN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('role:admin,pimpinan')->group(function () {
 
    // ----- Anggota 1: Dashboard, Keuangan, Pengaturan -----
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/keuangan', [KeuanganController::class, 'index'])->name('keuangan');
    Route::post('/keuangan/pengeluaran', [KeuanganController::class, 'simpanPengeluaran'])->name('pengeluaran.store');
    Route::put('/keuangan/pengeluaran/{id}', [KeuanganController::class, 'ubahPengeluaran'])->name('pengeluaran.update');
    Route::delete('/keuangan/pengeluaran/{id}', [KeuanganController::class, 'hapusPengeluaran'])->name('pengeluaran.destroy');
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');
    Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
 
    // ----- Anggota 2: Inquiry, Biaya, Paket, Vendor -----
    Route::get('/inquiry', [InquiryController::class, 'index'])->name('inquiry.index');
    Route::get('/inquiry/create', [InquiryController::class, 'create'])->name('inquiry.create');
    Route::post('/inquiry', [InquiryController::class, 'store'])->name('inquiry.store');
    Route::get('/inquiry/{id}', [InquiryController::class, 'show'])->name('inquiry.show');
    Route::get('/inquiry/{id}/edit', [InquiryController::class, 'edit'])->name('inquiry.edit');
    Route::put('/inquiry/{id}', [InquiryController::class, 'update'])->name('inquiry.update');
    Route::patch('/inquiry/{id}/status', [InquiryController::class, 'status'])->name('inquiry.status');
 
    Route::get('/inquiry/{id}/biaya', [BiayaController::class, 'create'])->name('biaya.create');
    Route::post('/inquiry/{id}/biaya', [BiayaController::class, 'store'])->name('biaya.store');
    Route::patch('/biaya/{id}/setujui', [BiayaController::class, 'setujui'])->name('biaya.setujui')->middleware('role:pimpinan');
    Route::patch('/biaya/{id}/tolak', [BiayaController::class, 'tolak'])->name('biaya.tolak')->middleware('role:pimpinan');
 
    Route::get('/paket', [PaketController::class, 'index'])->name('paket.index');
    Route::post('/paket', [PaketController::class, 'store'])->name('paket.store');
    Route::get('/paket/{id}', [PaketController::class, 'show'])->name('paket.show');
    Route::put('/paket/{id}', [PaketController::class, 'update'])->name('paket.update');
    Route::delete('/paket/{id}', [PaketController::class, 'destroy'])->name('paket.destroy');
    Route::post('/paket/{id}/itinerary', [PaketController::class, 'tambahItinerary'])->name('itinerary.store');
    Route::delete('/itinerary/{id}', [PaketController::class, 'hapusItinerary'])->name('itinerary.destroy');
 
    Route::get('/vendor', [VendorController::class, 'index'])->name('vendor.index');
    Route::post('/vendor', [VendorController::class, 'store'])->name('vendor.store');
    Route::put('/vendor/{id}', [VendorController::class, 'update'])->name('vendor.update');
    Route::delete('/vendor/{id}', [VendorController::class, 'destroy'])->name('vendor.destroy');
    Route::post('/vendor/{id}/kontrak', [VendorController::class, 'simpanKontrak'])->name('kontrak.store');
 
    // ----- Anggota 3: Reservasi, Surat Order, Pembayaran, Komplain -----
    Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
    Route::post('/reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');
    Route::get('/reservasi/{id}', [ReservasiController::class, 'show'])->name('reservasi.show');
    Route::patch('/reservasi/{id}/konfirmasi', [ReservasiController::class, 'konfirmasi'])->name('reservasi.konfirmasi');
    Route::patch('/reservasi/{id}/batal', [ReservasiController::class, 'batal'])->name('reservasi.batal');
    Route::get('/reservasi/{id}/struk', [ReservasiController::class, 'struk'])->name('reservasi.struk');
 
    Route::post('/reservasi/{id}/surat-order', [SuratOrderController::class, 'store'])->name('so.store');
    Route::get('/surat-order/{id}/cetak', [SuratOrderController::class, 'cetak'])->name('so.cetak');
 
    Route::post('/reservasi/{id}/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::patch('/pembayaran/{id}/verifikasi', [PembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');
    Route::post('/pembayaran/cek-pelunasan', [PembayaranController::class, 'cekPelunasan'])->name('pembayaran.cek');
 
    Route::get('/komplain', [KomplainController::class, 'index'])->name('komplain.index');
    Route::post('/komplain', [KomplainController::class, 'store'])->name('komplain.store');
    Route::get('/komplain/{id}', [KomplainController::class, 'show'])->name('komplain.show');
    Route::patch('/komplain/{id}', [KomplainController::class, 'update'])->name('komplain.update');
    Route::delete('/komplain/{id}', [KomplainController::class, 'destroy'])->name('komplain.destroy');
    Route::post('/komplain/{id}/sanksi', [KomplainController::class, 'sanksi'])->name('sanksi.store')->middleware('role:pimpinan');
    Route::post('/jadwal/{id}/evaluasi', [KomplainController::class, 'evaluasi'])->name('evaluasi.store');
 
    // ----- Anggota 4: Operasional Tour, Penugasan, Tim & Pemandu -----
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
    Route::get('/jadwal/{id}', [JadwalController::class, 'show'])->name('jadwal.show');
    Route::patch('/jadwal/{id}/status', [JadwalController::class, 'ubahStatus'])->name('jadwal.status');
    Route::post('/jadwal/{id}/checklist', [JadwalController::class, 'buatChecklist'])->name('checklist.buat');
    Route::patch('/checklist/{id}', [JadwalController::class, 'ubahChecklist'])->name('checklist.update');
    Route::post('/jadwal/{id}/vendor', [JadwalController::class, 'tambahVendor'])->name('jadwal-vendor.store');
    Route::post('/jadwal-vendor/{id}/bayar', [JadwalController::class, 'bayarVendor'])->name('pembayaran-vendor.store');
 
    Route::post('/penugasan', [PenugasanController::class, 'store'])->name('penugasan.store');
    Route::delete('/penugasan/{id}', [PenugasanController::class, 'destroy'])->name('penugasan.destroy');
 
    Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
    Route::post('/pegawai', [PegawaiController::class, 'store'])->name('pegawai.store');
    Route::get('/pegawai/{id}', [PegawaiController::class, 'show'])->name('pegawai.show');
    Route::put('/pegawai/{id}', [PegawaiController::class, 'update'])->name('pegawai.update');
    Route::delete('/pegawai/{id}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');
});
 
/*
|--------------------------------------------------------------------------
| 3. TOUR LEADER & TIM MEDIS (Anggota 4)
|--------------------------------------------------------------------------
*/
Route::prefix('lapangan')->name('lapangan.')->middleware('role:tour_leader,tim_medis')->group(function () {
    Route::get('/tugas', [TugasController::class, 'index'])->name('tugas');
    Route::patch('/penugasan/{id}/konfirmasi', [TugasController::class, 'konfirmasi'])->name('penugasan.konfirmasi');
    Route::get('/jadwal/{id}', [TugasController::class, 'show'])->name('jadwal');
    Route::patch('/checklist/{id}', [TugasController::class, 'checklist'])->name('checklist');
    Route::post('/jadwal/{id}/laporan', [LaporanController::class, 'store'])->name('laporan.store');
    Route::post('/jadwal/{id}/komplain', [LaporanController::class, 'komplain'])->name('komplain.store');
});
