<?php 
  
use App\Http\Controllers\Api\JadwalApiController; 
use App\Http\Controllers\Api\KeuanganApiController; 
use App\Http\Controllers\Api\KomplainApiController; 
use App\Http\Controllers\Api\PaketApiController; 
use App\Http\Controllers\Api\PegawaiApiController; 
use App\Http\Controllers\Api\PengeluaranApiController; 
use App\Http\Controllers\Api\ReservasiApiController; 
use App\Http\Controllers\Api\VendorApiController; 
use Illuminate\Support\Facades\Route; 
  
/* 
| [API] routes/api.php - Anggota 1 menulis file ini SEKALI untuk semua anggota. 
| Semua alamat di file ini otomatis diawali /api, contoh: /api/paket 
| Hanya GET (membaca data) dan semua jawabannya berbentuk JSON. 
*/ 
  
// ===== Anggota 1 ===== 
Route::get('/pengeluaran', [PengeluaranApiController::class, 'index'])->name('api.pengeluaran.index'); 
Route::get('/pengeluaran/{id}', [PengeluaranApiController::class, 'show'])->name('api.pengeluaran.show'); 
Route::get('/keuangan', [KeuanganApiController::class, 'index'])->name('api.keuangan.index'); 
Route::get('/keuangan/{bulan}', [KeuanganApiController::class, 'show'])->name('api.keuangan.show'); 
  
// ===== Anggota 2 ===== 
Route::get('/paket', [PaketApiController::class, 'index'])->name('api.paket.index'); 
Route::get('/paket/{id}', [PaketApiController::class, 'show'])->name('api.paket.show'); 
Route::get('/vendor', [VendorApiController::class, 'index'])->name('api.vendor.index'); 
Route::get('/vendor/{id}', [VendorApiController::class, 'show'])->name('api.vendor.show'); 
  
// ===== Anggota 3 ===== 
Route::get('/komplain', [KomplainApiController::class, 'index'])->name('api.komplain.index'); 
Route::get('/komplain/{id}', [KomplainApiController::class, 'show'])->name('api.komplain.show'); 
Route::get('/reservasi', [ReservasiApiController::class, 'index'])->name('api.reservasi.index'); 
Route::get('/reservasi/{id}', [ReservasiApiController::class, 'show'])->name('api.reservasi.show'); 
// ===== Anggota 4 ===== 
Route::get('/pegawai', [PegawaiApiController::class, 'index'])->name('api.pegawai.index'); 
Route::get('/pegawai/{id}', [PegawaiApiController::class, 'show'])->name('api.pegawai.show'); 
Route::get('/jadwal', [JadwalApiController::class, 'index'])->name('api.jadwal.index'); 
Route::get('/jadwal/{id}', [JadwalApiController::class, 'show'])->name('api.jadwal.show'); 