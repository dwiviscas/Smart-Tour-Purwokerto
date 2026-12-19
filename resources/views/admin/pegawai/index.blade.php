{{-- [FE] Anggota 4 - Tim & Pemandu (desain Figma) + modal Tambah Pegawai --}}
@extends('layouts.admin')
@section('title', 'Tim & Pemandu')
@section('judul', 'Tim & Pemandu')
@section('subjudul', 'Kelola pemandu wisata & staf operasional')
 
@section('content')
<div class="flex flex-wrap items-center gap-3">
    <form method="GET" class="flex flex-1 gap-3">
        <input name="cari" value="{{ $filter['cari'] ?? '' }}" placeholder="Cari nama pegawai...."
               class="flex-1 rounded-xl border border-gray-300 px-4 py-2">
        <button class="rounded-xl bg-primary px-5 py-2 font-semibold text-white">Cari</button>
    </form>
    <button type="button" data-modal-buka="modal-pegawai" class="rounded-xl bg-secondary px-5 py-2 font-semibold text-white">+ Tambah Pegawai</button>
</div>
 
<div class="mt-6 overflow-hidden rounded-2xl bg-canvas shadow-md">
    <table class="w-full text-sm">
        <thead class="bg-primary text-left text-white">
            <tr><th class="px-4 py-3">Nama</th><th>Role</th><th>Jabatan</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($pegawai as $p)
                <tr class="border-t border-gray-200 bg-white">
                    <td class="px-4 py-3 font-semibold">{{ $p->user->nama }}<br><span class="text-xs font-normal text-gray-500">{{ $p->user->email }}</span></td>
                    <td>{{ $p->user->nama_role }}</td>
                    <td>{{ $p->jabatan }}</td>
                    <td><x-badge-status :status="$p->user->status" /></td>
                    <td class="pr-4 text-right"><a href="{{ route('admin.pegawai.show', $p->id) }}" class="font-semibold text-secondary">Lihat detail &gt;</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-6"><x-empty-state pesan="Belum ada pegawai." /></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
 
<div class="mt-6">{{ $pegawai->links() }}</div>
 
<x-modal id="modal-pegawai" judul="Tambah Pegawai" lebar="max-w-2xl">
    <form action="{{ route('admin.pegawai.store') }}" method="POST" class="space-y-4">
        @csrf
        <div class="grid gap-4 md:grid-cols-2">
            <x-form-input label="Nama" name="nama" />
            <x-form-input label="Email (untuk login)" name="email" type="email" />
            <x-form-input label="Nomor HP" name="no_hp" />
            <div>
                <label class="mb-2 block text-sm font-semibold">Role</label>
                <select name="role" class="w-full rounded-xl border border-gray-300 px-4 py-3">
                    <option value="tour_leader">Tour Leader</option>
                    <option value="tim_medis">Tim Medis</option>
                    <option value="driver">Driver</option>
                    <option value="media">Media</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <x-form-input label="Jabatan" name="jabatan" placeholder="Contoh: Tour Guide" />
            <div>
                <label class="mb-2 block text-sm font-semibold">Status Kerja</label>
                <select name="status_kerja" class="w-full rounded-xl border border-gray-300 px-4 py-3">
                    <option value="tetap">Tetap</option>
                    <option value="freelance">Freelance</option>
                    <option value="mahasiswa">Mahasiswa</option>
                </select>
            </div>
            <x-form-input label="Keahlian" name="keahlian" placeholder="Contoh: Sejarah, budaya, alam" />
            <x-form-input label="Bahasa" name="bahasa" placeholder="Contoh: Indonesia, Inggris" />
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold">Jadwal Ketersediaan</label>
            <div class="flex flex-wrap gap-3">
                @foreach (\App\Http\Controllers\Admin\PegawaiController::HARI as $nilai => $teks)
                    <label class="flex items-center gap-1 rounded-lg bg-canvas px-3 py-2 text-sm"><input type="checkbox" name="hari[]" value="{{ $nilai }}"> {{ $teks }}</label>
                @endforeach
            </div>
        </div>
        <p class="text-xs text-gray-500">Kata sandi awal akun pegawai: <b>password</b></p>
        <button class="w-full rounded-xl bg-secondary py-3 font-semibold text-white">Simpan Pegawai</button>
    </form>
</x-modal>
@endsection