
@php $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.'); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk #{{ $reservasi->kode_booking }}</title>
    <style>
        @page { size: 58mm auto; margin: 2mm; }
        body { width: 54mm; margin: 0 auto; font-family: monospace; font-size: 11px; }
        h1 { font-size: 13px; text-align: center; margin: 4px 0; }
        .tengah { text-align: center; }
        .baris { display: flex; justify-content: space-between; }
        hr { border: none; border-top: 1px dashed #000; }
    </style>
</head>
<body onload="window.print()">
    <h1>SMART TOUR PURWOKERTO</h1>
    <p class="tengah">Jl. Patriot No. 38, Purwokerto</p>
    <hr>
    <div class="baris"><span>Booking ID</span><span>#{{ $reservasi->kode_booking }}</span></div>
    <div class="baris"><span>Tanggal</span><span>{{ $reservasi->jadwal->tanggal_berangkat->format('d M Y') }}</span></div>
    <p>{{ $reservasi->jadwal->paket->nama_paket }}</p>
    <p>{{ $reservasi->nama_pemesan }} ({{ $reservasi->jumlah_peserta }} orang)</p>
    <hr>
    <div class="baris"><span>Total Paket</span><span>{{ $rp($reservasi->subtotal) }}</span></div>
    <div class="baris"><span>Diskon</span><span>-{{ $rp($reservasi->diskon) }}</span></div>
    <div class="baris"><b>Total</b><b>{{ $rp($reservasi->total_bayar) }}</b></div>
    <div class="baris"><span>Status</span><span>{{ strtoupper(str_replace('_', ' ', $reservasi->status_pembayaran)) }}</span></div>
    @if ($sertakanPeserta)
        <hr>
        <p><b>Peserta:</b></p>
        @foreach ($reservasi->peserta as $i => $p)
            <p>{{ $i + 1 }}. {{ $p->nama }}</p>
        @endforeach
    @endif
    <hr>
    <p class="tengah">Terima kasih telah menggunakan layanan kami!</p>
</body>
</html>
