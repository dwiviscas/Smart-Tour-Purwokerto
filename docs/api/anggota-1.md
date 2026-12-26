# Dokumentasi REST API - Anggota 1 
  
Fitur: **Pengeluaran Operasional & Ringkasan Keuangan** 
  
Base URL (saat `php artisan serve` jalan): `http://127.0.0.1:8000` 
  
| Method | Endpoint | Keterangan | Parameter filter (opsional) | Contoh | 
|---|---|---|---|---| 
| GET | `/api/pengeluaran` | Daftar pengeluaran operasional | kategori (honor_personel, perlengkapan, 
promosi, operasional_kantor, lainnya), bulan (format 2026-12) | `/api/pengeluaran?kategori=promosi` | 
| GET | `/api/pengeluaran/{id}` | Detail satu pengeluaran | - | `/api/pengeluaran/1` | 
| GET | `/api/keuangan` | Pendapatan, pengeluaran, laba per bulan + total | tahun (4 digit) | 
`/api/keuangan?tahun=2026` | 
| GET | `/api/keuangan/{bulan}` | Ringkasan satu bulan | - | `/api/keuangan/2026-12` | 
  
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