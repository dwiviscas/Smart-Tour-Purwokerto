{{-- [FE] Anggota 1 - Keuangan (desain Figma: Keuangan) --}}
@extends('layouts.admin')
@section('title', 'Keuangan')
@section('judul', 'Keuangan')
@section('subjudul', 'Kelola keuangan perusahaan')
 
@php
    $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.');
    $maks = max(1, $grafik->max('pendapatan'), $grafik->max('pengeluaran'));
@endphp
 
@section('content')
{{-- Filter periode --}}
<form method="GET" class="flex flex-wrap items-end gap-3">
    <div>
        <label class="text-sm font-semibold">Dari bulan</label>
        <input type="month" name="dari" value="{{ $filter['dari'] }}" class="mt-1 block rounded-xl border border-gray-300 px-4 py-2">
    </div>
    <div>
        <label class="text-sm font-semibold">Sampai bulan</label>
        <input type="month" name="sampai" value="{{ $filter['sampai'] }}" class="mt-1 block rounded-xl border border-gray-300 px-4 py-2">
    </div>
    <button class="rounded-xl bg-secondary px-5 py-2 font-semibold text-white">Terapkan</button>
    <button type="button" data-modal-buka="modal-pengeluaran" class="ml-auto rounded-xl bg-primary px-5 py-2 font-semibold text-white">+ Catat Pengeluaran</button>
</form>
 
{{-- Kartu total --}}
<div class="mt-6 grid gap-5 md:grid-cols-3">
    <x-stat-card judul="Total Pendapatan" :nilai="$rp($total['total_pendapatan'])" ikon="uang" warna="green" />
    <x-stat-card judul="Total Pengeluaran" :nilai="$rp($total['total_pengeluaran'])" ikon="kartu" warna="orange" />
    <x-stat-card judul="Laba Bersih" :nilai="$rp($total['laba_bersih'])" ikon="uang" warna="blue" />
</div>
 
{{-- Grafik Pendapatan VS Pengeluaran --}}
<div class="mt-6 rounded-2xl bg-canvas p-6 shadow-md">
    <div class="flex items-center justify-between">
        <h3 class="text-lg font-bold">Pendapatan VS Pengeluaran</h3>
        <div class="flex gap-4 text-sm">
            <span class="flex items-center gap-2"><span class="h-3 w-3 rounded bg-secondary"></span> Pendapatan</span>
            <span class="flex items-center gap-2"><span class="h-3 w-3 rounded bg-red-500"></span> Pengeluaran</span>
        </div>
    </div>
 
    @if ($grafik->isEmpty())
        <div class="mt-6"><x-empty-state pesan="Belum ada data keuangan di periode ini." /></div>
    @else
        <div class="mt-6 flex h-56 items-end justify-around border-b-2 border-primary">
            @foreach ($grafik as $g)
                <div class="flex items-end gap-1" title="{{ $g->bulan }}">
                    <div class="w-6 rounded-t bg-secondary" style="height: {{ max(4, $g->pendapatan / $maks * 200) }}px"></div>
                    <div class="w-6 rounded-t bg-red-500" style="height: {{ max(4, $g->pengeluaran / $maks * 200) }}px"></div>
                </div>
            @endforeach
        </div>
        <div class="mt-2 flex justify-around text-sm text-gray-500">
            @foreach ($grafik as $g)
                <span>{{ \Carbon\Carbon::createFromFormat('Y-m', $g->bulan)->format('M Y') }}</span>
            @endforeach
        </div>
    @endif
</div>
 
{{-- Pengeluaran terbaru --}}
<div class="mt-6 rounded-2xl bg-canvas p-6 shadow-md">
    <h3 class="text-lg font-bold">Pengeluaran Operasional Terbaru</h3>
    <table class="mt-4 w-full text-sm">
        <tr class="text-left text-gray-500"><th class="py-2">Tanggal</th><th>Kategori</th><th>Keterangan</th><th class="text-right">Jumlah</th><th class="text-right">Aksi</th></tr>
        @forelse ($pengeluaran as $p)
            <tr class="border-t">
                <td class="py-2">{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}</td>
                <td>{{ ucwords(str_replace('_', ' ', $p->kategori)) }}</td>
                <td>{{ $p->keterangan }}</td>
                <td class="text-right">{{ $rp($p->jumlah) }}</td>
                <td class="py-2 text-right">
                    <div class="flex justify-end gap-2">
                        {{-- UPDATE: buka modal edit milik baris ini --}}
                        <button type="button" data-modal-buka="modal-edit-pengeluaran-{{ $p->id }}" class="rounded-lg bg-blue-50 px-3 py-1 font-semibold text-secondary">Edit</button>
                        {{-- DELETE: minta konfirmasi dulu --}}
                        <form action="{{ route('admin.pengeluaran.destroy', $p->id) }}" method="POST" data-konfirmasi="Yakin hapus pengeluaran ini?">
                            @csrf @method('DELETE')
                            <button class="rounded-lg bg-red-50 px-3 py-1 font-semibold text-red-600">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="py-4 text-center text-gray-500">Belum ada pengeluaran.</td></tr>
        @endforelse
    </table>
</div>
 
{{-- Modal catat pengeluaran --}}
<x-modal id="modal-pengeluaran" judul="Catat Pengeluaran">
    <form action="{{ route('admin.pengeluaran.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="mb-2 block text-sm font-semibold">Kategori</label>
            <select name="kategori" class="w-full rounded-xl border border-gray-300 px-4 py-3">
                <option value="honor_personel">Honor Personel</option>
                <option value="perlengkapan">Perlengkapan</option>
                <option value="promosi">Promosi</option>
                <option value="operasional_kantor">Operasional Kantor</option>
                <option value="lainnya">Lainnya</option>
            </select>
        </div>
        <x-form-input label="Keterangan" name="keterangan" placeholder="Contoh: Beli perlengkapan P3K" />
        <x-form-input label="Jumlah (Rp)" name="jumlah" type="number" min="1" />
        <x-form-input label="Tanggal" name="tanggal" type="date" :value="date('Y-m-d')" />
        <button class="w-full rounded-xl bg-secondary py-3 font-semibold text-white">Simpan</button>
    </form>
</x-modal>
 
{{-- Modal EDIT pengeluaran (satu modal untuk setiap baris) --}}
@foreach ($pengeluaran as $p)
    <x-modal id="modal-edit-pengeluaran-{{ $p->id }}" judul="Edit Pengeluaran">
        <form action="{{ route('admin.pengeluaran.update', $p->id) }}" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="mb-2 block text-sm font-semibold">Kategori</label>
                <select name="kategori" class="w-full rounded-xl border border-gray-300 px-4 py-3">
                    @foreach (['honor_personel' => 'Honor Personel', 'perlengkapan' => 'Perlengkapan', 'promosi' => 'Promosi', 'operasional_kantor' => 'Operasional Kantor', 'lainnya' => 'Lainnya'] as $nilai => $teks)
                        <option value="{{ $nilai }}" @selected($p->kategori === $nilai)>{{ $teks }}</option>
                    @endforeach
                </select>
            </div>
            <x-form-input label="Keterangan" name="keterangan" :value="$p->keterangan" />
            <x-form-input label="Jumlah (Rp)" name="jumlah" type="number" min="1" :value="(int) $p->jumlah" />
            <x-form-input label="Tanggal" name="tanggal" type="date" :value="\Carbon\Carbon::parse($p->tanggal)->format('Y-m-d')" />
            <button class="w-full rounded-xl bg-secondary py-3 font-semibold text-white">Simpan Perubahan</button>
        </form>
    </x-modal>
@endforeach
@endsection
