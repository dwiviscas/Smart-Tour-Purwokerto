{{-- [FE] Anggota 2 - Detail Paket Wisata + Itinerary (desain Figma: Detail Paket Wisata) --}}
@extends('layouts.admin')
@section('title', $paket->nama_paket)
@section('judul', 'Detail Paket Wisata')
@section('subjudul', $paket->kode_paket . ' - ' . $paket->nama_paket)
 
@section('content')
<div class="grid gap-6 md:grid-cols-3">
    {{-- Informasi paket --}}
    <div class="rounded-2xl bg-canvas p-6 shadow-md md:col-span-2">
        <div class="flex items-start justify-between">
            <dl class="space-y-2">
                <div><dt class="inline font-semibold">Nama :</dt> <dd class="inline">{{ $paket->nama_paket }}</dd></div>
                <div><dt class="inline font-semibold">Kapasitas :</dt> <dd class="inline">{{ $paket->kuota_maks }} Orang</dd></div>
                <div><dt class="inline font-semibold">Harga :</dt> <dd class="inline">Rp {{ number_format($paket->harga, 0, ',', '.') }}</dd></div>
                <div><dt class="inline font-semibold">Durasi :</dt> <dd class="inline">{{ $paket->durasi_hari }} hari {{ $paket->durasi_malam }} malam</dd></div>
                <div><dt class="inline font-semibold">Destinasi :</dt> <dd class="inline">{{ $paket->destinasi->nama }}</dd></div>
                <div><dt class="inline font-semibold">Tujuan :</dt> <dd class="inline">{{ $paket->tujuan->pluck('nama_tujuan')->join(', ') ?: '-' }}</dd></div>
                <div><dt class="inline font-semibold">Fasilitas :</dt> <dd class="inline">{{ $paket->fasilitas->pluck('fasilitas')->join(', ') ?: '-' }}</dd></div>
            </dl>
            <x-badge-status :status="$paket->status" />
        </div>
        <p class="mt-4 text-gray-600">{{ $paket->deskripsi }}</p>
 
        <div class="mt-6 flex gap-3">
            <button type="button" data-modal-buka="modal-edit" class="rounded-xl bg-secondary px-6 py-2 font-semibold text-white">Edit</button>
            <form action="{{ route('admin.paket.destroy', $paket->id) }}" method="POST" data-konfirmasi="Yakin hapus paket ini?">
                @csrf @method('DELETE')
                <button class="rounded-xl bg-red-600 px-6 py-2 font-semibold text-white">Hapus</button>
            </form>
        </div>
    </div>
 
    {{-- Gambar --}}
    <div class="overflow-hidden rounded-2xl bg-canvas shadow-md">
        @if ($paket->gambar_utama)
            <img src="{{ asset($paket->gambar_utama) }}" alt="{{ $paket->nama_paket }}" class="h-full w-full object-cover">
        @else
            <div class="flex h-full min-h-48 items-center justify-center bg-gradient-to-br from-secondary to-third text-2xl font-bold text-white">{{ $paket->destinasi->nama }}</div>
        @endif
    </div>
</div>
 
{{-- ===== ITINERARY ===== --}}
<div class="mt-6 grid gap-6 md:grid-cols-3">
    <div class="rounded-2xl bg-canvas p-6 shadow-md md:col-span-2">
        <h3 class="text-lg font-bold">Itinerary Perjalanan</h3>
        @forelse ($paket->itinerary->groupBy('hari_ke') as $hari => $kegiatan)
            <p class="mt-4 font-bold text-secondary">Hari {{ $hari }}</p>
            @foreach ($kegiatan as $k)
                <div class="mt-2 flex items-center justify-between rounded-xl bg-white px-4 py-2">
                    <div>
                        <span class="text-sm text-gray-400">{{ $k->jam ? substr($k->jam, 0, 5) : '--:--' }}</span>
                        <span class="ml-2 font-semibold">{{ $k->judul }}</span>
                        <span class="ml-2 text-sm text-gray-500">{{ $k->lokasi }}</span>
                    </div>
                    <form action="{{ route('admin.itinerary.destroy', $k->id) }}" method="POST" data-konfirmasi="Hapus kegiatan ini?">
                        @csrf @method('DELETE')
                        <button class="text-red-500" title="Hapus"><x-ikon nama="hapus" class="h-4 w-4" /></button>
                    </form>
                </div>
            @endforeach
        @empty
            <div class="mt-4"><x-empty-state pesan="Belum ada itinerary." /></div>
        @endforelse
    </div>
 
    <form action="{{ route('admin.itinerary.store', $paket->id) }}" method="POST" class="h-fit space-y-4 rounded-2xl bg-canvas p-6 shadow-md">
        @csrf
        <h3 class="text-lg font-bold">Tambah Kegiatan</h3>
        <x-form-input label="Hari ke-" name="hari_ke" type="number" min="1" :max="$paket->durasi_hari" value="1" />
        <x-form-input label="Jam" name="jam" type="time" />
        <x-form-input label="Kegiatan" name="judul" placeholder="Contoh: Mengunjungi Tanah Lot" />
        <x-form-input label="Lokasi" name="lokasi" />
        <div>
            <label class="mb-2 block text-sm font-semibold">Keterangan</label>
            <textarea name="deskripsi" rows="2" class="w-full rounded-xl border border-gray-300 px-4 py-3"></textarea>
        </div>
        <button class="w-full rounded-xl bg-secondary py-3 font-semibold text-white">Tambah</button>
    </form>
</div>
 
<x-modal id="modal-edit" judul="Edit Paket Wisata" lebar="max-w-3xl">
    <form action="{{ route('admin.paket.update', $paket->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf @method('PUT')
        @include('admin.paket.form-isian', ['paket' => $paket])
        <button class="w-full rounded-xl bg-secondary py-3 font-semibold text-white">Simpan Perubahan</button>
    </form>
</x-modal>
@endsection