{{--
  [FE] Anggota 2 - Detail Inquiry + riwayat perhitungan biaya

  URL        : /admin/inquiry/{id}
  Nama route : admin.inquiry.show

  Data dari BE (variabel -> kolom yang dipakai):
    $inquiry                 semua kolom + paket->nama_paket
    $inquiry->perhitunganBiaya id, total_harga, harga_per_orang, margin_persen, status_persetujuan, created_at

  Tombol: Hitung Biaya, ubah status, Buat Reservasi (modal)

  Modal Buat Reservasi: jadwal_id, nama_pemesan, instansi, no_hp, email, jumlah_peserta, harga_per_orang, diskon, nominal_dp, batas_dp, peserta (satu nama per baris)

  Butuh juga: $jadwalList (id, tanggal_berangkat, kuota, terisi, paket->nama_paket), $hargaDisetujui (angka)
--}}
