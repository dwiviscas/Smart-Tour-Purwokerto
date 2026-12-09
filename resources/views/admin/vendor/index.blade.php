{{-- [FE] Anggota 2 - Vendor (desain Figma: Vendor & Tambah Vendor) + modal edit & kontrak --}}
@extends('layouts.admin')
@section('title', 'Vendor')
@section('judul', 'Vendor')
@section('subjudul', 'Kelola Transportasi, Hotel, Restoran dll')
 
@php
    $kategoriVendor = ['transportasi' => 'Transportasi (Bus/Mobil)', 'hotel' => 'Hotel', 'restoran' => 'Restoran', 'tiket_wisata' => 'Tiket Wisata', 'lainnya' => 'Lainnya'];
@endphp
 
@section('content')
<div class="flex flex-wrap items-center gap-3">
    <form method="GET" class="flex flex-1 gap-3">
        <input name="cari" value="{{ $filter['cari'] ?? '' }}" placeholder="Cari nama vendor...."
               class="flex-1 rounded-xl border border-gray-300 px-4 py-2">
        <select name="kategori" class="rounded-xl border border-gray-300 px-4 py-2">
            <option value="">Semua Kategori</option>
            @foreach ($kategoriVendor as $nilai => $teks)
                <option value="{{ $nilai }}" @selected(($filter['kategori'] ?? '') === $nilai)>{{ $teks }}</option>
            @endforeach
        </select>
        <button class="rounded-xl bg-primary px-5 py-2 font-semibold text-white">Cari</button>
    </form>
    <button type="button" data-modal-buka="modal-tambah" class="rounded-xl bg-secondary px-5 py-2 font-semibold text-white">+ Tambah Vendor</button>
</div>
 
<div class="mt-6 overflow-hidden rounded-2xl bg-canvas shadow-md">
    <table class="w-full text-sm">
        <thead class="bg-primary text-left text-white">
            <tr><th class="px-4 py-3">Nama Vendor</th><th>Kategori</th><th>Kontak</th><th>Kontrak</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($vendor as $v)
                @php $kontrak = $v->kontrak->first(); @endphp
                <tr class="border-t border-gray-200 bg-white">
                    <td class="px-4 py-3 font-semibold">{{ $v->nama_vendor }}<br><span class="text-xs font-normal text-gray-500">{{ $v->keterangan }}</span></td>
                    <td>{{ $kategoriVendor[$v->kategori] ?? $v->kategori }}</td>
                    <td>{{ $v->no_hp ?? '-' }}<br><span class="text-xs text-gray-500">{{ $v->kontak_person }}</span></td>
                    <td>
                        @if ($kontrak)
                            {{ $kontrak->no_kontrak }}<br>
                            <span class="text-xs {{ $kontrak->setuju_sop ? 'text-green-600' : 'text-red-600' }}">{{ $kontrak->setuju_sop ? 'Setuju SOP' : 'Belum setuju SOP' }}</span>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td><x-badge-status :status="$v->status" /></td>
                    <td class="space-x-2 pr-4 text-right">
                        <button type="button" data-modal-buka="modal-edit-{{ $v->id }}" class="font-semibold text-secondary">Lihat detail &gt;</button>
                        <button type="button" data-modal-buka="modal-kontrak-{{ $v->id }}" class="font-semibold text-third">Kontrak</button>
                    </td>
</tr>
            @empty
                <tr><td colspan="6" class="p-6"><x-empty-state pesan="Belum ada vendor." /></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
 
<div class="mt-6">{{ $vendor->links() }}</div>
 
{{-- ===== MODAL TAMBAH VENDOR (Figma: Tambah Vendor Baru) ===== --}}
<x-modal id="modal-tambah" judul="Tambah Vendor Baru">
    <form action="{{ route('admin.vendor.store') }}" method="POST" class="space-y-4">
        @csrf
        <x-form-input label="Nama Vendor" name="nama_vendor" placeholder="Contoh: Sinar Jaya Trans" />
        <div>
            <label class="mb-2 block text-sm font-semibold">Kategori Vendor</label>
            <select name="kategori" class="w-full rounded-xl border border-gray-300 px-4 py-3">
                @foreach ($kategoriVendor as $nilai => $teks) <option value="{{ $nilai }}">{{ $teks }}</option> @endforeach
            </select>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            <x-form-input label="Kontak Person" name="kontak_person" />
            <x-form-input label="Nomor Kontak/WhatsApp" name="no_hp" />
        </div>
        <x-form-input label="Alamat / Lokasi" name="alamat" />
        <div class="grid gap-4 md:grid-cols-2">
            <x-form-input label="Kapasitas" name="kapasitas" type="number" min="0" />
            <x-form-input label="Keterangan" name="keterangan" placeholder="Contoh: Plat D 3342 IK" />
        </div>
        <input type="hidden" name="status" value="aktif">
        <div class="flex gap-3">
            <button type="button" data-modal-tutup class="flex-1 rounded-xl bg-canvas py-3 font-semibold">Batal</button>
            <button class="flex-1 rounded-xl bg-secondary py-3 font-semibold text-white">Simpan Vendor</button>
        </div>
    </form>
</x-modal>
 
{{-- ===== MODAL EDIT & KONTRAK per vendor ===== --}}
@foreach ($vendor as $v)
    <x-modal id="modal-edit-{{ $v->id }}" judul="Detail Vendor">
        <form action="{{ route('admin.vendor.update', $v->id) }}" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <x-form-input label="Nama Vendor" name="nama_vendor" :value="$v->nama_vendor" />
            <div>
                <label class="mb-2 block text-sm font-semibold">Kategori Vendor</label>
                <select name="kategori" class="w-full rounded-xl border border-gray-300 px-4 py-3">
                    @foreach ($kategoriVendor as $nilai => $teks) <option value="{{ $nilai }}" @selected($v->kategori === $nilai)>{{ $teks }}</option> @endforeach
                </select>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <x-form-input label="Kontak Person" name="kontak_person" :value="$v->kontak_person" />
                <x-form-input label="Nomor Kontak/WhatsApp" name="no_hp" :value="$v->no_hp" />
            </div>
            <x-form-input label="Alamat / Lokasi" name="alamat" :value="$v->alamat" />
            <div class="grid gap-4 md:grid-cols-3">
                <x-form-input label="Kapasitas" name="kapasitas" type="number" min="0" :value="$v->kapasitas" />
                <x-form-input label="Keterangan" name="keterangan" :value="$v->keterangan" />
                <div>
                    <label class="mb-2 block text-sm font-semibold">Status</label>
                    <select name="status" class="w-full rounded-xl border border-gray-300 px-4 py-3">
                        <option value="aktif" @selected($v->status === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected($v->status === 'nonaktif')>Nonaktif</option>
                    </select>
                </div>
            </div>
            <button class="w-full rounded-xl bg-secondary py-3 font-semibold text-white">Simpan Perubahan</button>
        </form>
        <form action="{{ route('admin.vendor.destroy', $v->id) }}" method="POST" data-konfirmasi="Yakin hapus vendor ini?" class="mt-3">
            @csrf @method('DELETE')
            <button class="w-full rounded-xl bg-red-50 py-3 font-semibold text-red-600">Hapus Vendor</button>
        </form>
    </x-modal>
 
    <x-modal id="modal-kontrak-{{ $v->id }}" judul="Kontrak & SOP - {{ $v->nama_vendor }}">
        @foreach ($v->kontrak as $k)
            <div class="mb-3 rounded-xl bg-canvas p-3 text-sm">
                <b>{{ $k->no_kontrak }}</b> &middot; {{ $k->tanggal_mulai->format('d M Y') }} s.d. {{ $k->tanggal_selesai?->format('d M Y') ?? '-' }}
                &middot; {{ $k->setuju_sop ? 'Setuju SOP' : 'Belum setuju SOP' }}
                @if ($k->file_kontrak) &middot; <a href="{{ asset($k->file_kontrak) }}" target="_blank" class="text-secondary">Lihat file</a> @endif
            </div>
        @endforeach
        <form action="{{ route('admin.kontrak.store', $v->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <x-form-input label="Nomor Kontrak" name="no_kontrak" placeholder="Contoh: KTR/2026/003" />
            <div class="grid gap-4 md:grid-cols-2">
                <x-form-input label="Tanggal Mulai" name="tanggal_mulai" type="date" />
                <x-form-input label="Tanggal Selesai" name="tanggal_selesai" type="date" />
            </div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="setuju_sop" value="1"> Vendor menyetujui klausul wajib patuh SOP perjalanan</label>
            <div>
                <label class="mb-2 block text-sm font-semibold">File Kontrak <span class="font-normal text-gray-400">(pdf/jpg/png, opsional)</span></label>
                <input type="file" name="file_kontrak" class="w-full text-sm">
            </div>
            <button class="w-full rounded-xl bg-secondary py-3 font-semibold text-white">Simpan Kontrak</button>
        </form>
    </x-modal>
@endforeach
@endsection