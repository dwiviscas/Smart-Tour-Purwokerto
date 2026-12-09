{{-- [FE] Anggota 2 - Paket Wisata (desain Figma: Paket wisata) + modal Tambah Paket --}}
@extends('layouts.admin')
@section('title', 'Paket Wisata')
@section('judul', 'Paket Wisata')
@section('subjudul', 'Kelola semua paket wisata')
 
@section('content')
<div class="flex flex-wrap items-center gap-3">
    <form method="GET" class="flex flex-1 gap-3">
        <input name="cari" value="{{ $filter['cari'] ?? '' }}" placeholder="Cari paket wisata..."
               class="flex-1 rounded-xl border border-gray-300 px-4 py-2">
        <button class="rounded-xl bg-primary px-5 py-2 font-semibold text-white">Cari</button>
    </form>
    <button type="button" data-modal-buka="modal-paket" class="rounded-xl bg-secondary px-5 py-2 font-semibold text-white">+ Tambah Paket Wisata</button>
</div>
 
<div class="mt-6 grid gap-6 md:grid-cols-3">
    @forelse ($paket as $p)
        <div class="overflow-hidden rounded-2xl bg-canvas shadow-md">
            @if ($p->gambar_utama)
                <img src="{{ asset($p->gambar_utama) }}" alt="{{ $p->nama_paket }}" class="h-40 w-full object-cover">
            @else
                <div class="flex h-40 items-end bg-gradient-to-br from-secondary to-third p-4 text-xl font-bold text-white">{{ $p->destinasi->nama }}</div>
            @endif
            <div class="p-5">
                <div class="flex items-start justify-between gap-2">
                    <h3 class="font-bold">{{ $p->nama_paket }}</h3>
                    <x-badge-status :status="$p->status" />
                </div>
                <p class="mt-1 text-sm text-gray-500">{{ $p->kode_paket }} &middot; {{ $p->durasi_hari }}D{{ $p->durasi_malam }}N &middot; {{ $p->kuota_maks }} orang</p>
                <div class="mt-4 flex items-center justify-between">
                    <p class="font-bold text-secondary">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
                    <a href="{{ route('admin.paket.show', $p->id) }}" class="text-sm font-semibold text-secondary">Lihat detail &gt;</a>
                </div>
            </div>
        </div>
    @empty
        <div class="md:col-span-3"><x-empty-state pesan="Belum ada paket wisata." /></div>
    @endforelse
</div>
 
<div class="mt-6">{{ $paket->links() }}</div>
 
<x-modal id="modal-paket" judul="Tambah Paket Wisata" lebar="max-w-3xl">
    <form action="{{ route('admin.paket.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @include('admin.paket.form-isian', ['paket' => null])
        <button class="w-full rounded-xl bg-secondary py-3 font-semibold text-white">Simpan Paket</button>
    </form>
</x-modal>
@endsection
