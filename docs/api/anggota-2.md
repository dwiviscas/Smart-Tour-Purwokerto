# Dokumentasi REST API - Anggota 2 
  
Fitur: **Paket Wisata & Vendor** 
  
Base URL (saat `php artisan serve` jalan): `http://127.0.0.1:8000` 
  
| Method | Endpoint | Keterangan | Parameter filter (opsional) | Contoh | 
|---|---|---|---|---| 
| GET | `/api/paket` | Daftar paket wisata | cari, status (aktif/nonaktif), segmen | `/api/paket?cari=bali` 
| 
| GET | `/api/paket/{id}` | Detail paket + itinerary | - | `/api/paket/1` | 
| GET | `/api/vendor` | Daftar vendor | cari, kategori, status | `/api/vendor?kategori=hotel` | 
| GET | `/api/vendor/{id}` | Detail vendor + kontrak | - | `/api/vendor/1` | 
  
## Format jawaban (JSON) 
  
Berhasil (kode 200): 
  
```json 
{ 
  "status": true, 
  "pesan": "Daftar ... berhasil diambil", 
  "jumlah": 2, 
  "data": [ { "id": 1, "...": "..." } ] 
} 
``` 
  
Data tidak ditemukan (kode 404): 
  
```json 
{ 
  "status": false, 
  "pesan": "... dengan ID 999 tidak ditemukan", 
  "data": null 
} 
``` 
  
Parameter tidak valid (kode 422): 
  
```json 
{ 
  "status": false, 
  "pesan": "Parameter tidak valid", 
  "error": { "status": ["The selected status is invalid."] } 
} 
``` 
  
## Pembagian halaman (pagination) 
  
Semua endpoint daftar mendukung parameter berikut: 
  
| Parameter | Aturan | Default | Contoh | 
|---|---|---|---| 
| `per_halaman` | angka 1–50 | 10 (keuangan: 12) | `?per_halaman=5` | 
| `halaman` | angka mulai 1 | 1 | `?halaman=2` | 
  
Jawaban daftar sekarang punya bagian `halaman`: 
  
```json 
"halaman": { "sekarang": 1, "terakhir": 2, "per_halaman": 5, "total_data": 8 } 
```
## Pesan validasi 
  
Pesan error validasi memakai bahasa Indonesia, contoh untuk `?per_halaman=100`: 
  
```json 
{ 
  "status": false, 
  "pesan": "Parameter tidak valid", 
  "error": { "per_halaman": ["per halaman maksimal 50"] } 
} 
```