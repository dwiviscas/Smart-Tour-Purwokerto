{{-- [FE] Anggota 4 - Operasional Tour + modal Tambah Jadwal (desain Figma: Operasional Tour & Tambah Jadwal) --}}
@extends('layouts.admin')
@section('title', 'Operasional Tour')
@section('judul', 'Operasional Tour')
@section('subjudul', 'Pantau dan kelola jadwal perjalanan')
 
@section('content')
<div class="flex flex-wrap items-center gap-3">
    <div class="flex gap-2">
        @foreach (['' => 'Semua', 'akan_datang' => 'Akan Datang', 'siap_berangkat' => 'Siap Berangkat', 'berlangsung' => 'Berlangsung', 'selesai' => 'Selesai'] as $nilai => $teks)
            <a href="{{ route('admin.jadwal.index', $nilai ? ['status' => $nilai] : []) }}"
               class="rounded-full px-4 py-2 text-sm font-semibold {{ ($filter['status'] ?? '') === $nilai ? 'bg-secondary text-white' : 'bg-canvas' }}">{{ $teks }}</a>
        @endforeach
    </div>
    <button type="button" data-modal-buka="modal-jadwal" class="ml-auto rounded-xl bg-secondary px-5 py-2 font-semibold text-white">+ Tambah Jadwal</button>
</div>
 
<div class="mt-6 overflow-hidden rounded-2xl bg-canvas shadow-md">
    <table class="w-full text-sm">
        <thead class="bg-primary text-left text-white">
            <tr><th class="px-4 py-3">Nama Paket</th><th>Tanggal</th><th>Peserta</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($jadwal as $j)
                <tr class="border-t border-gray-200 bg-white">
                    <td class="px-4 py-3 font-semibold">{{ $j->paket->nama_paket }}</td>
                    <td>{{ $j->tanggal_berangkat->format('d M Y') }} - {{ $j->tanggal_pulang->format('d M Y') }}</td>
                    <td>{{ $j->terisi }}/{{ $j->kuota }}</td>
                    <td><x-badge-status :status="$j->status" /></td>
                    <td class="pr-4 text-right"><a href="{{ route('admin.jadwal.show', $j->id) }}" class="font-semibold text-secondary">Lihat detail &gt;</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-6"><x-empty-state pesan="Belum ada jadwal tour." /></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
 
<div class="mt-6">{{ $jadwal->links() }}</div>
 
{{-- ===== MODAL TAMBAH JADWAL TOUR (Figma: Tambah Jadwal) ===== --}}
<x-modal id="modal-jadwal" judul="Tambah Jadwal Tour">
    <form action="{{ route('admin.jadwal.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="mb-2 block text-sm font-semibold">Pilih Paket Wisata</label>
            <select name="paket_id" required class="w-full rounded-xl border border-gray-300 px-4 py-3">
                @foreach ($paketList as $p)
                    <option value="{{ $p->id }}" @selected(old('paket_id') == $p->id)>{{ $p->nama_paket }} ({{ $p->durasi_hari }} hari, maks {{ $p->kuota_maks }} orang)</option>
                @endforeach
            </select>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            <x-form-input label="Tanggal Berangkat" name="tanggal_berangkat" type="date" />
            <x-form-input label="Tanggal Pulang" name="tanggal_pulang" type="date" />
            <x-form-input label="Jam Berangkat" name="jam_berangkat" type="time" />
            <x-form-input label="Kuota Maksimal Peserta" name="kuota" type="number" min="1" value="40" />
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold">Pilih Tour Leader <span class="font-normal text-gray-400">(opsional)</span></label>
            <select name="user_id" class="w-full rounded-xl border border-gray-300 px-4 py-3">
                <option value="">- Nanti saja -</option>
                @foreach ($tourLeader as $tl)
                    <option value="{{ $tl->id }}">{{ $tl->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-3">
            <button type="button" data-modal-tutup class="flex-1 rounded-xl bg-canvas py-3 font-semibold">Batal</button>
            <button class="flex-1 rounded-xl bg-secondary py-3 font-semibold text-white">Simpan Jadwal</button>
        </div>
    </form>
</x-modal>
@endsection