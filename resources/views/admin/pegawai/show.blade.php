{{-- [FE] Anggota 4 - Detail Pemandu (desain Figma: Tim & Pemandu - Detail Pemandu) --}}
@extends('layouts.admin')
@section('title', $pegawai->user->nama)
@section('judul', 'Detail Pemandu')
@section('subjudul', $pegawai->user->nama . ' - ' . $pegawai->jabatan)
 
@section('content')
<div class="grid gap-6 md:grid-cols-3">
    {{-- Profil singkat --}}
    <div class="rounded-2xl bg-canvas p-6 text-center shadow-md">
        <span class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-secondary text-4xl font-bold text-white">
            {{ strtoupper(substr($pegawai->user->nama, 0, 1)) }}
        </span>
        <p class="mt-4 text-xl font-bold">{{ $pegawai->user->nama }}</p>
        <p class="text-gray-500">{{ $pegawai->user->nama_role }}</p>
        @if ($pegawai->rating)
            <p class="mt-2 flex items-center justify-center gap-1"><x-ikon nama="bintang" class="h-5 w-5 text-amber-400" /> {{ $pegawai->rating }}</p>
        @endif
        <div class="mt-4 text-left text-sm">
            <p class="font-semibold">Keahlian</p><p class="text-gray-600">{{ $pegawai->keahlian ?? '-' }}</p>
            <p class="mt-2 font-semibold">Bahasa</p><p class="text-gray-600">{{ $pegawai->bahasa ?? '-' }}</p>
            <p class="mt-2 font-semibold">Jadwal Ketersediaan</p>
            <div class="mt-1 flex flex-wrap gap-1">
                @foreach ($daftarHari as $nilai => $teks)
                    <span class="rounded px-2 py-1 text-xs {{ $pegawai->ketersediaan->contains('hari', $nilai) ? 'bg-secondary text-white' : 'bg-gray-200 text-gray-400' }}">{{ $teks }}</span>
                @endforeach
            </div>
        </div>
    </div>
 
    <div class="space-y-6 md:col-span-2">
        {{-- Tugaskan Perjalanan --}}
        <form action="{{ route('admin.penugasan.store') }}" method="POST" class="rounded-2xl bg-canvas p-6 shadow-md">
            @csrf
            <input type="hidden" name="user_id" value="{{ $pegawai->user_id }}">
            <h3 class="text-lg font-bold">Tugaskan Perjalanan</h3>
            <div class="mt-4 flex flex-wrap gap-3">
                <select name="jadwal_id" required class="flex-1 rounded-xl border border-gray-300 px-4 py-3">
                    <option value="">- Pilih jadwal -</option>
                    @foreach ($jadwalTersedia as $j)
                        <option value="{{ $j->id }}">{{ $j->paket->nama_paket }} - {{ $j->tanggal_berangkat->format('d M Y') }}</option>
                    @endforeach
                </select>
                <select name="peran" class="rounded-xl border border-gray-300 px-4 py-3">
                    @foreach (['tour_leader' => 'Tour Leader', 'tim_medis' => 'Tim Medis', 'driver' => 'Driver', 'media' => 'Media'] as $nilai => $teks)
                        <option value="{{ $nilai }}" @selected($pegawai->user->role === $nilai)>{{ $teks }}</option>
                    @endforeach
                </select>
                <button class="rounded-xl bg-secondary px-6 font-semibold text-white">Tugaskan</button>
            </div>
        </form>
 
        {{-- Riwayat tugas --}}
        <div class="rounded-2xl bg-canvas p-6 shadow-md">
            <h3 class="text-lg font-bold">Riwayat Tugas</h3>
            @forelse ($riwayatTugas as $t)
                <div class="mt-3 flex items-center justify-between rounded-xl bg-white px-4 py-2 text-sm">
                    <span><a href="{{ route('admin.jadwal.show', $t->jadwal_id) }}" class="font-semibold text-secondary">{{ $t->jadwal->paket->nama_paket }}</a> - {{ $t->jadwal->tanggal_berangkat->format('d M Y') }} ({{ ucwords(str_replace('_', ' ', $t->peran)) }})</span>
                    <x-badge-status :status="$t->status" />
                </div>
            @empty
                <p class="mt-2 text-sm text-gray-500">Belum pernah ditugaskan.</p>
            @endforelse
        </div>
 
        {{-- Edit data --}}
        <form action="{{ route('admin.pegawai.update', $pegawai->id) }}" method="POST" class="space-y-4 rounded-2xl bg-canvas p-6 shadow-md">
            @csrf @method('PUT')
            <h3 class="text-lg font-bold">Edit Data</h3>
            <div class="grid gap-4 md:grid-cols-2">
                <x-form-input label="Nama" name="nama" :value="$pegawai->user->nama" />
                <x-form-input label="Nomor HP" name="no_hp" :value="$pegawai->user->no_hp" />
                <x-form-input label="Jabatan" name="jabatan" :value="$pegawai->jabatan" />
                <x-form-input label="Keahlian" name="keahlian" :value="$pegawai->keahlian" />
                <x-form-input label="Bahasa" name="bahasa" :value="$pegawai->bahasa" />
                <div>
                    <label class="mb-2 block text-sm font-semibold">Status Kerja</label>
                    <select name="status_kerja" class="w-full rounded-xl border border-gray-300 px-4 py-3">
                        @foreach (['tetap' => 'Tetap', 'freelance' => 'Freelance', 'mahasiswa' => 'Mahasiswa'] as $nilai => $teks)
                            <option value="{{ $nilai }}" @selected($pegawai->status_kerja === $nilai)>{{ $teks }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold">Status Akun</label>
                    <select name="status" class="w-full rounded-xl border border-gray-300 px-4 py-3">
                        <option value="aktif" @selected($pegawai->user->status === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected($pegawai->user->status === 'nonaktif')>Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="flex flex-wrap gap-3">
                @foreach ($daftarHari as $nilai => $teks)
                    <label class="flex items-center gap-1 rounded-lg bg-white px-3 py-2 text-sm">
                        <input type="checkbox" name="hari[]" value="{{ $nilai }}" @checked($pegawai->ketersediaan->contains('hari', $nilai))> {{ $teks }}
                    </label>
                @endforeach
            </div>
            <button class="rounded-xl bg-secondary px-8 py-3 font-semibold text-white">Simpan</button>
        </form>
 
        {{-- DELETE: hanya untuk pegawai yang belum pernah bertugas --}}
        @if ($riwayatTugas->isEmpty() && $pegawai->user_id != auth()->id())
            <form action="{{ route('admin.pegawai.destroy', $pegawai->id) }}" method="POST" data-konfirmasi="Yakin hapus {{ $pegawai->user->nama }}? Akun login-nya juga ikut terhapus.">
                @csrf @method('DELETE')
                <button class="w-full rounded-xl bg-red-50 py-3 font-semibold text-red-600">Hapus Pegawai</button>
            </form>
        @elseif ($riwayatTugas->isNotEmpty())
            <p class="text-sm text-gray-500">Pegawai yang sudah punya riwayat tugas tidak bisa dihapus. Ubah Status Akun menjadi Nonaktif.</p>
        @endif
    </div>
</div>
@endsection