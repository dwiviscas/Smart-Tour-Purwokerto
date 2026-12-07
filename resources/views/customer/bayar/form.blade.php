{{--
  [FE] Pembayaran (Figma: Pembayaran)

  URL        : /bayar/{kode_booking}
  Nama route : bayar.form

  Data dari BE (variabel -> kolom yang dipakai):
    $reservasi                 kode_booking, total_bayar, nominal_dp, status_pembayaran

  Input form: jenis (dp / lunas_langsung), metode (transfer_bank / e_wallet / qris), penyedia, jumlah, bukti_transfer

  Komponen: pilihan-metode-bayar
--}}
