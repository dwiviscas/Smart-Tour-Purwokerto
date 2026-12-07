{{--
  [FE] Dashboard (Figma: Admin 1)

  URL        : /admin/dashboard
  Nama route : admin.dashboard

  Data dari BE (variabel -> kolom yang dipakai):
    $ringkasan                 reservasi_aktif, total_reservasi, total_paket, tur_aktif, jatuh_tempo_7_hari, pembayaran_terlambat, total_pendapatan, total_pengeluaran
    $peringatan                kode_booking, nama_pemesan, sisa_hari, sisa_tagihan, status_pembayaran
    $aktivitas                 aktivitas, created_at, user->nama
    $trenReservasi             bulan, jumlah

  Komponen: stat-card, chart, tabel-data

  JS: resources/js/chart.js
--}}
