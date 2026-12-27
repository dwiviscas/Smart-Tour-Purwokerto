{{-- [FE] Anggota 1 - Dashboard (desain Figma: Admin 1) - UC12 --}}
@extends('layouts.admin')

@section('title', 'Dashboard')
@section('judul', 'Dashboard')
@section('subjudul', 'Berikut ringkasan aktivitas Smart Tour hari ini')

@php
    $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.');
    $maksTren = max(1, collect($trenReservasi)->max('jumlah'));
@endphp

@section('content')

<h2 class="text-3xl font-semibold">Selamat {{ $sapaan }}, {{ auth()->user()->nama }} 👋</h2>

{{-- ===== 1. KARTU RINGKASAN ===== --}}
<div class="mt-6 grid gap-5 md:grid-cols-4">
    <x-stat-card judul="Total Reservasi" :nilai="$ringkasan->total_reservasi" ikon="reservasi" warna="blue"
                 :keterangan="$ringkasan->reservasi_aktif . ' reservasi aktif'" />
    <x-stat-card judul="Pendapatan" :nilai="$rp($ringkasan->total_pendapatan)" ikon="uang" warna="green"
                 keterangan="dari pembayaran terverifikasi" />
    <x-stat-card judul="Tur Aktif" :nilai="$ringkasan->tur_aktif" ikon="jam" warna="purple"
                 keterangan="siap berangkat / berlangsung" />
    <x-stat-card judul="Pembayaran Tertunda" :nilai="$ringkasan->jatuh_tempo_7_hari + $ringkasan->pembayaran_terlambat" ikon="kartu" warna="orange"
                 :keterangan="$ringkasan->pembayaran_terlambat . ' terlambat'" />
</div>

<div class="mt-6 grid gap-5 md:grid-cols-3">

    {{-- ===== 2. TREN RESERVASI (grafik batang sederhana) ===== --}}
    <!-- BAGIAN Tren Reservasi -->
    <div class="rounded-2xl bg-canvas p-6 shadow-md md:col-span-2">
        <h3 class="text-lg font-bold">Tren Reservasi</h3>
        <div class="mt-6 flex h-48 items-end justify-around gap-4 border-b-2 border-primary">
            @foreach ($trenReservasi as $t)
                <div class="flex flex-1 flex-col items-center justify-end">
                    <span class="mb-1 text-xs font-semibold">{{ $t['jumlah'] }}</span>
                    <div class="w-10 rounded-t bg-secondary" style="height: {{ max(4, $t['jumlah'] / $maksTren * 160) }}px"></div>
                </div>
            @endforeach
        </div>
        <div class="mt-2 flex justify-around text-sm text-gray-500">
            @foreach ($trenReservasi as $t)
                <span class="flex-1 text-center">{{ $t['bulan'] }}</span>
            @endforeach
        </div>
    </div>

    {{-- ===== 3. AKTIVITAS TERBARU ===== --}}
    <div class="rounded-2xl bg-canvas p-6 shadow-md">
        <h3 class="text-lg font-bold">Aktivitas Terbaru</h3>
        <div class="mt-4 space-y-4">
            @forelse ($aktivitas as $a)
                <div class="flex gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-secondary">
                        <x-ikon nama="reservasi" class="h-4 w-4" />
                    </span>
                    <div>
                        <p class="text-sm font-semibold">{{ $a->aktivitas }}</p>
                        <p class="text-xs text-gray-500">{{ $a->user->nama ?? 'Sistem' }} - {{ $a->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada aktivitas.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- ===== 4. PERINGATAN & TINDAKAN ===== --}}
<div class="mt-6 rounded-2xl bg-canvas p-6 shadow-md">
    <div class="flex items-center justify-between">
        <h3 class="text-lg font-bold">Peringatan & Tindakan</h3>
        {{-- UC6: jalankan pengecekan pelunasan H-7 & buat pengingat --}}
        <form action="{{ route('admin.pembayaran.cek') }}" method="POST">
            @csrf
            <button class="rounded-lg bg-secondary px-4 py-2 text-sm font-semibold text-white">Cek Pelunasan H-7</button>
        </form>
    </div>
    <div class="mt-4 grid divide-x md:grid-cols-3">
        <a href="{{ route('admin.reservasi.index', ['status' => 'menunggu_konfirmasi']) }}" class="px-4">
            <p class="text-3xl font-bold text-secondary">{{ $tindakan['menunggu_konfirmasi'] }}</p>
            <p class="font-semibold">Reservasi menunggu konfirmasi</p>
            <p class="text-xs text-gray-500">Klik untuk konfirmasi reservasi</p>
        </a>
        <a href="{{ route('admin.reservasi.index') }}" class="px-4">
            <p class="text-3xl font-bold text-amber-500">{{ $tindakan['menunggu_verifikasi'] }}</p>
            <p class="font-semibold">Pembayaran menunggu verifikasi</p>
            <p class="text-xs text-gray-500">Buka detail reservasi untuk verifikasi</p>
        </a>
        <a href="{{ route('admin.komplain.index', ['status' => 'terbuka']) }}" class="px-4">
            <p class="text-3xl font-bold text-red-500">{{ $tindakan['komplain_terbuka'] }}</p>
            <p class="font-semibold">Komplain belum selesai</p>
            <p class="text-xs text-gray-500">Klik untuk menindaklanjuti</p>
        </a>
    </div>
</div>

<div class="mt-6 grid gap-5 md:grid-cols-2">

    {{-- ===== 5. PEMBAYARAN JATUH TEMPO (H-7) ===== --}}
    <div class="rounded-2xl bg-canvas p-6 shadow-md">
        <h3 class="text-lg font-bold">Pembayaran Jatuh Tempo</h3>
        <table class="mt-4 w-full text-sm">
            <tr class="text-left text-gray-500"><th class="py-2">Kode</th><th>Pemesan</th><th>Sisa Tagihan</th><th>Sisa Hari</th></tr>
            @forelse ($jatuhTempo as $j)
                <tr class="border-t">
                    <td class="py-2"><a href="{{ route('admin.reservasi.show', $j->id) }}" class="font-semibold text-secondary">#{{ $j->kode_booking }}</a></td>
                    <td>{{ $j->nama_pemesan }}</td>
                    <td>{{ $rp($j->sisa_tagihan) }}</td>
                    <td class="{{ $j->sisa_hari < 0 ? 'font-bold text-red-600' : '' }}">{{ $j->sisa_hari }} hari</td>
                </tr>
            @empty
                <tr><td colspan="4" class="py-4 text-center text-gray-500">Tidak ada tagihan.</td></tr>
            @endforelse
        </table>
    </div>

    {{-- ===== 6. KESIAPAN H-1 ===== --}}
    <div class="rounded-2xl bg-canvas p-6 shadow-md">
        <h3 class="text-lg font-bold">Kesiapan Keberangkatan (H-1)</h3>
        <table class="mt-4 w-full text-sm">
            <tr class="text-left text-gray-500"><th class="py-2">Paket</th><th>Berangkat</th><th>Checklist</th><th>Status</th></tr>
            @forelse ($kesiapanH1 as $k)
                <tr class="border-t">
                    <td class="py-2"><a href="{{ route('admin.jadwal.show', $k->jadwal_id) }}" class="font-semibold text-secondary">{{ $k->nama_paket }}</a></td>
                    <td>{{ \Carbon\Carbon::parse($k->tanggal_berangkat)->format('d M Y') }}</td>
                    <td>{{ (int) $k->item_lengkap }}/{{ $k->total_item }}</td>
                    <td><x-badge-status :status="$k->status" /></td>
                </tr>
            @empty
                <tr><td colspan="4" class="py-4 text-center text-gray-500">Belum ada jadwal.</td></tr>
            @endforelse
        </table>
    </div>
</div>

@endsection