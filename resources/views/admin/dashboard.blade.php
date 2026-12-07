{{--
  [FE] Anggota 1 - Dashboard (Figma: Admin 1) - UC12

  URL        : /admin/dashboard
  Nama route : admin.dashboard

  Data dari BE (variabel -> kolom yang dipakai):
    $ringkasan               reservasi_aktif, total_reservasi, tur_aktif, jatuh_tempo_7_hari, pembayaran_terlambat, komplain_terbuka, total_pendapatan (v_dashboard_ringkasan)
    $jatuhTempo              kode_booking, nama_pemesan, nama_paket, batas_pelunasan, sisa_tagihan, sisa_hari (v_pembayaran_jatuh_tempo)
    $kesiapanH1              nama_paket, tanggal_berangkat, item_lengkap, total_item (v_kesiapan_h1)
    $aktivitas               aktivitas, created_at, user->nama
    $trenReservasi           bulan, jumlah
    $tindakan                menunggu_konfirmasi, menunggu_verifikasi, komplain_terbuka (angka)

  Komponen: stat-card, badge-status

  Tombol 'Cek Pelunasan H-7' -> POST admin.pembayaran.cek
--}}
