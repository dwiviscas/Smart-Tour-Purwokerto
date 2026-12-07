{{--
  [FE] Anggota 3 - Detail Reservasi (Figma: Detail Reservasi)

  URL        : /admin/reservasi/{id}
  Nama route : admin.reservasi.show

  Data dari BE (variabel -> kolom yang dipakai):
    $reservasi               semua kolom reservasi
    $reservasi->peserta      nama, no_hp
    $reservasi->timeline     keterangan, created_at
    $reservasi->pembayaran   id, no_pembayaran, jenis, metode, jumlah, status, bukti_transfer, tanggal_bayar
    $reservasi->suratOrder   id, no_so, tanggal_terbit
    $sudahDibayar            angka

  Tombol: Konfirmasi, Batal, Terbitkan SO, Verifikasi pembayaran

  Modal Catat Pembayaran: jenis (dp/pelunasan/lunas_langsung), metode, penyedia, jumlah, bukti_transfer

  Modal Cetak Struk (Figma): pilihan sertakan rincian peserta -> buka admin.reservasi.struk
--}}
