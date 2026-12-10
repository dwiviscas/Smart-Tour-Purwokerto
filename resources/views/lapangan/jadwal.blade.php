{{-- [FE] Anggota 4 - Detail tugas: checklist H-1, laporan lapangan, komplain (Tour Leader & Tim Medis) --}}
@extends('layouts.lapangan')
@section('title', $jadwal->paket->nama_paket)
 
@section('content')
<a href="{{ route('lapangan.tugas') }}" class="text-sm text-gray-500">&larr; Kembali</a>
<h1 class="mt-2 text-2xl font-bold">{{ $jadwal->paket->nama_paket }}</h1>
<p class="text-sm text-gray-500">{{ $jadwal->tanggal_berangkat->format('d M Y') }} - {{ $jadwal->tanggal_pulang->format('d M Y') }} &middot; {{ $jadwal->terisi }} peserta</p>
<div class="mt-2"><x-badge-status :status="$jadwal->status" /></div>
 
{{-- ===== TIM ===== --}}
<div class="mt-6 rounded-2xl bg-white p-5 shadow">
    <h2 class="font-bold">Tim yang bertugas</h2>
    @foreach ($jadwal->penugasan as $p)
        <p class="mt-2 text-sm">{{ $p->user->nama }} <span class="text-gray-500">- {{ ucwords(str_replace('_', ' ', $p->peran)) }}</span></p>
    @endforeach
</div>
 
{{-- ===== CHECKLIST H-1 ===== --}}
<div class="mt-4 rounded-2xl bg-white p-5 shadow">
    <h2 class="font-bold">Checklist Kesiapan H-1</h2>
    @forelse ($checklist as $c)
        <form action="{{ route('lapangan.checklist', $c->id) }}" method="POST" class="mt-3">
            @csrf @method('PATCH')
            <button class="flex w-full items-center justify-between rounded-xl border px-4 py-3 {{ $c->status === 'lengkap' ? 'border-green-500 bg-green-50' : 'border-gray-200' }}">
                <span class="font-semibold">{{ $c->nama_item }}</span>
                <x-badge-status :status="$c->status" />
            </button>
        </form>
    @empty
        <p class="mt-2 text-sm text-gray-500">Checklist belum dibuat admin.</p>
    @endforelse
</div>
 
{{-- ===== RENCANA PERJALANAN ===== --}}
<div class="mt-4 rounded-2xl bg-white p-5 shadow">
    <h2 class="font-bold">Rencana Perjalanan</h2>
    @forelse ($jadwal->paket->itinerary->groupBy('hari_ke') as $hari => $kegiatan)
        <p class="mt-3 text-sm font-bold text-secondary">Hari {{ $hari }}</p>
        @foreach ($kegiatan as $k)
            <p class="text-sm">{{ $k->jam ? substr($k->jam, 0, 5) : '' }} {{ $k->judul }}</p>
        @endforeach
    @empty
        <p class="mt-2 text-sm text-gray-500">Belum ada itinerary.</p>
    @endforelse
</div>
 
{{-- ===== FORM LAPORAN LAPANGAN (UC10) ===== --}}
<form action="{{ route('lapangan.laporan.store', $jadwal->id) }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-3 rounded-2xl bg-white p-5 shadow">
    @csrf
    <h2 class="font-bold">Kirim Laporan Lapangan</h2>
    <div class="grid grid-cols-2 gap-3">
        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="rounded-xl border border-gray-300 px-3 py-3">
        <select name="jenis" class="rounded-xl border border-gray-300 px-3 py-3">
            <option value="kegiatan">Kegiatan</option>
            <option value="kendala">Kendala</option>
            <option value="kejadian">Kejadian</option>
            <option value="kedatangan">Kedatangan</option>
        </select>
    </div>
    <input name="lokasi" placeholder="Lokasi (opsional)" class="w-full rounded-xl border border-gray-300 px-4 py-3">
    <textarea name="isi_laporan" rows="3" required placeholder="Contoh: Rombongan tiba di Tanah Lot pukul 14.00, semua peserta sehat."
              class="w-full rounded-xl border border-gray-300 px-4 py-3"></textarea>
    <input type="file" name="foto" accept="image/*" class="w-full text-sm">
    <button class="w-full rounded-xl bg-secondary py-3 font-semibold text-white">Kirim Laporan</button>
</form>
 
{{-- ===== FORM KOMPLAIN DARI LAPANGAN (UC11) ===== --}}
<form action="{{ route('lapangan.komplain.store', $jadwal->id) }}" method="POST" class="mt-4 space-y-3 rounded-2xl bg-white p-5 shadow">
    @csrf
    <h2 class="font-bold">Catat Komplain Peserta</h2>
    <input name="pelapor" required placeholder="Nama pelapor" class="w-full rounded-xl border border-gray-300 px-4 py-3">
    <select name="kategori" class="w-full rounded-xl border border-gray-300 px-4 py-3">
        @foreach (['pelayanan', 'transportasi', 'hotel', 'konsumsi', 'jadwal', 'lainnya'] as $kat)
            <option value="{{ $kat }}">{{ ucfirst($kat) }}</option>
        @endforeach
    </select>
    <textarea name="deskripsi" rows="3" required placeholder="Isi keluhan" class="w-full rounded-xl border border-gray-300 px-4 py-3"></textarea>
    <button class="w-full rounded-xl bg-red-600 py-3 font-semibold text-white">Kirim Komplain</button>
</form>
 
{{-- ===== RIWAYAT LAPORAN ===== --}}
<div class="mt-4 rounded-2xl bg-white p-5 shadow">
    <h2 class="font-bold">Riwayat Laporan</h2>
    @forelse ($laporan as $l)
        <div class="mt-3 border-t pt-3 text-sm">
            <p><b>{{ $l->user->nama }}</b> &middot; {{ ucfirst($l->jenis) }} &middot; {{ $l->tanggal->format('d M') }}</p>
            <p class="text-gray-600">{{ $l->isi_laporan }}</p>
        </div>
    @empty
        <p class="mt-2 text-sm text-gray-500">Belum ada laporan.</p>
    @endforelse
</div>
@endsection