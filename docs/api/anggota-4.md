# Dokumentasi REST API - Anggota 4
 
Fitur: **Pegawai & Jadwal Tour**
 
Base URL (saat `php artisan serve` jalan): `http://127.0.0.1:8000`
 
| Method | Endpoint | Keterangan | Parameter filter (opsional) | Contoh |
|---|---|---|---|---|
| GET | `/api/pegawai` | Daftar pegawai (tim & pemandu) | cari, role | `/api/pegawai?role=tour_leader` |
| GET | `/api/pegawai/{id}` | Detail pegawai + hari siap | - | `/api/pegawai/1` |
| GET | `/api/jadwal` | Daftar jadwal tour | status, dari (format 2026-12-20) | `/api/jadwal?status=akan_datang` |
| GET | `/api/jadwal/{id}` | Detail jadwal + tim + checklist | - | `/api/jadwal/1` |
 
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