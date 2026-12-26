@php
    $r = $so->reservasi;
    $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Order {{ $so->no_so }}</title>
    <style>
        @page { size: A4; margin: 20mm; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #142d4e; }
        h1 { font-size: 18px; margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td, th { border: 1px solid #ccc; padding: 6px; text-align: left; }
        .kop { border-bottom: 3px solid #142d4e; padding-bottom: 8px; margin-bottom: 16px; }
        .ttd { margin-top: 50px; width: 40%; float: right; text-align: center; }
    </style>
</head>
<body onload="window.print()">
    <div class="kop">
        <h1>CV SMART 99 - SMART TOUR & HOLIDAY</h1>
        <p>Jl. Patriot No. 38, Gandasuli, Karangpucung, Purwokerto Selatan, Banyumas &middot; +62 822-2075-0885</p>
    </div>
    <h2 style="text-align:center">SURAT ORDER</h2>
    <p style="text-align:center">Nomor: <b>{{ $so->no_so }}</b> &middot; Tanggal terbit: {{ \Carbon\Carbon::parse($so->tanggal_terbit)->format('d M Y') }}</p>
    <table>
        <tr><th width="30%">Kode Booking</th><td>#{{ $r->kode_booking }}</td></tr>
        <tr><th>Pemesan</th><td>{{ $r->nama_pemesan }} {{ $r->instansi ? '(' . $r->instansi . ')' : '' }}</td></tr>
        <tr><th>Kontak</th><td>{{ $r->no_hp }} {{ $r->email }}</td></tr>
        <tr><th>Paket</th><td>{{ $r->jadwal->paket->nama_paket }} ({{ $r->jadwal->paket->destinasi->nama }})</td></tr>
        <tr><th>Jadwal</th><td>{{ $r->jadwal->tanggal_berangkat->format('d M Y') }} s.d. {{ $r->jadwal->tanggal_pulang->format('d M Y') }}</td></tr>
        <tr><th>Jumlah Peserta</th><td>{{ $r->jumlah_peserta }} orang</td></tr>
        <tr><th>Harga per Orang</th><td>{{ $rp($r->harga_per_orang) }}</td></tr>
        <tr><th>Diskon</th><td>{{ $rp($r->diskon) }}</td></tr>
        <tr><th>Total Biaya</th><td><b>{{ $rp($r->total_bayar) }}</b></td></tr>
        <tr><th>DP</th><td>{{ $rp($r->nominal_dp) }} (paling lambat {{ $r->batas_dp?->format('d M Y') ?? '-' }})</td></tr>
        <tr><th>Batas Pelunasan (H-7)</th><td><b>{{ $r->batas_pelunasan?->format('d M Y') ?? '-' }}</b></td></tr>
    </table>
    <p style="margin-top:16px"><b>Daftar Peserta</b></p>
    <table>
        <tr><th width="10%">No</th><th>Nama</th></tr>
        @foreach ($r->peserta as $i => $p)
            <tr><td>{{ $i + 1 }}</td><td>{{ $p->nama }}</td></tr>
        @endforeach
    </table>
    <div class="ttd">
        <p>Purwokerto, {{ \Carbon\Carbon::parse($so->tanggal_terbit)->format('d M Y') }}</p>
        <p style="margin-top:60px"><b>Admin Smart Tour</b></p>
    </div>
</body>
</html>
