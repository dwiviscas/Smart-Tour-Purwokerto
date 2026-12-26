{{--
  [FE] Anggota 1 - Label status berwarna
  Cara pakai: <x-badge-status :status="$reservasi->status_reservasi" />
  Nilai status diambil langsung dari ENUM database.
--}}
@props(['status'])
 
@php
    $hijau  = 'bg-green-100 text-green-700';
    $kuning = 'bg-amber-100 text-amber-700';
    $biru   = 'bg-blue-100 text-blue-700';
    $merah  = 'bg-red-100 text-red-700';
    $toska  = 'bg-teal-100 text-teal-700';
    $abu    = 'bg-gray-100 text-gray-700';
 
    // nilai_enum => [teks yang tampil, warna]
    $peta = [
        // reservasi.status_reservasi
        'menunggu_konfirmasi' => ['Menunggu', $kuning],
        'dikonfirmasi'        => ['Dikonfirmasi', $hijau],
        'berlangsung'         => ['Berlangsung', $biru],
        'selesai'             => ['Selesai', $toska],
        'dibatalkan'          => ['Dibatalkan', $merah],
        // reservasi.status_pembayaran
        'menunggu_dp'         => ['Menunggu DP', $kuning],
        'dp_diterima'         => ['DP Diterima', $biru],
        'lunas'               => ['Lunas', $hijau],
        'terlambat'           => ['Terlambat', $merah],
        'refund'              => ['Refund', $abu],
        // pembayaran.status & status persetujuan
        'menunggu'            => ['Menunggu', $kuning],
        'berhasil'            => ['Berhasil', $hijau],
        'gagal'               => ['Gagal', $merah],
        'tidak_perlu'         => ['Tidak Perlu', $abu],
        'disetujui'           => ['Disetujui', $hijau],
        'ditolak'             => ['Ditolak', $merah],
        // inquiry.status
        'baru'                => ['Baru', $biru],
        'proposal_dikirim'    => ['Proposal Dikirim', $kuning],
        'follow_up'           => ['Follow Up', $abu],
        // jadwal_tour.status
        'akan_datang'         => ['Akan Datang', $kuning],
        'siap_berangkat'      => ['Siap Berangkat', $biru],
        // penugasan.status
        'ditugaskan'          => ['Ditugaskan', $kuning],
        // checklist_h1.status
        'belum'               => ['Belum', $merah],
        'lengkap'             => ['Lengkap', $hijau],
        // komplain.status
        'terbuka'             => ['Terbuka', $merah],
        'diproses'            => ['Diproses', $kuning],
        // jadwal_vendor
        'dihubungi'           => ['Dihubungi', $abu],
        'tersedia'            => ['Tersedia', $biru],
        'tidak_tersedia'      => ['Tidak Tersedia', $merah],
        'terkunci'            => ['Terkunci', $hijau],
        'siap'                => ['Siap', $hijau],
        'batal'               => ['Batal', $merah],
        'belum_bayar'         => ['Belum Bayar', $merah],
        'dp'                  => ['DP', $biru],
        // umum
        'aktif'               => ['Aktif', $hijau],
        'nonaktif'            => ['Nonaktif', $merah],
    ];
 
    [$teks, $warna] = $peta[$status] ?? [ucwords(str_replace('_', ' ', $status)), $abu];
@endphp
 
<span {{ $attributes->merge(['class' => "inline-block whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold $warna"]) }}>
    {{ $teks }}
</span>

