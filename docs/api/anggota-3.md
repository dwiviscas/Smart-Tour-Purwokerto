# Dokumentasi REST API - Anggota 3

Fitur: **Komplain & Reservasi**

Base URL (saat `php artisan serve` jalan): `http://127.0.0.1:8000`

| Method | Endpoint | Keterangan | Parameter filter (opsional) | Contoh |
|---|---|---|---|---|
| GET | `/api/komplain` | Daftar komplain | cari, status (terbuka/diproses/selesai), kategori | `/api/komplain?status=terbuka` |
| GET | `/api/komplain/{id}` | Detail komplain + tindak lanjut | - | `/api/komplain/1` |
| GET | `/api/reservasi` | Daftar reservasi | cari, status_reservasi, status_pembayaran | `/api/reservasi?status_pembayaran=dp_diterima` |
| GET | `/api/reservasi/{id}` | Detail reservasi + sisa tagihan | - | `/api/reservasi/1` |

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
