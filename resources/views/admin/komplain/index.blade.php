{{-- [FE] Anggota 3 - Komplain & Evaluasi (UC11) + modal Catat Komplain --}}
@extends('layouts.admin')
@section('title', 'Komplain & Evaluasi')
@section('judul', 'Komplain & Evaluasi')
@section('subjudul', 'Catat keluhan, tindak lanjut, sanksi kru, dan evaluasi pasca-tur')
 
@section('content')
<div class="flex flex-wrap items-center gap-3">
    <div class="flex gap-2">
        @foreach (['' => 'Semua', 'terbuka' => 'Terbuka', 'diproses' => 'Diproses', 'selesai' => 'Selesai'] as $nilai => $teks)
            <a href="{{ route('admin.komplain.index', $nilai ? ['status' => $nilai] : []) }}"
               class="rounded-full px-4 py-2 text-sm font-semibold {{ ($filter['status'] ?? '') === $nilai ? 'bg-secondary text-white' : 'bg-canvas' }}">{{ $teks }}</a>
        @endforeach
    </div>
    <button type="button" data-modal-buka="modal-komplain" class="ml-auto rounded-xl bg-secondary px-5 py-2 font-semibold text-white">+ Catat Komplain</button>
</div>
 
<div class="mt-6 overflow-hidden rounded-2xl bg-canvas shadow-md">
    <table class="w-full text-sm">
        <thead class="bg-primary text-left text-white">
            <tr><th class="px-4 py-3">No. Tiket</th><th>Pelapor</th><th>Kategori</th><th>Reservasi / Jadwal</th><th>Langgar SOP</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($komplain as $k)
                <tr class="border-t border-gray-200 bg-white">
                    <td class="px-4 py-3 font-semibold">{{ $k->no_tiket }}<br><span class="text-xs font-normal text-gray-500">{{ $k->created_at->format('d M Y') }}</span></td>
                    <td>{{ $k->pelapor }}</td>
                    <td>{{ ucfirst($k->kategori) }}</td>
                    <td>
                        {{ $k->reservasi ? '#' . $k->reservasi->kode_booking : '-' }}<br>
                        <span class="text-xs text-gray-500">{{ $k->jadwal->paket->nama_paket ?? '' }}</span>
                    </td>
                    <td>{{ $k->pelanggaran_sop ? 'Ya' : 'Tidak' }}</td>
                    <td><x-badge-status :status="$k->status" /></td>
                    <td class="pr-4 text-right"><a href="{{ route('admin.komplain.show', $k->id) }}" class="font-semibold text-secondary">Lihat detail &gt;</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-6"><x-empty-state pesan="Belum ada komplain." /></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
 
<div class="mt-6">{{ $komplain->links() }}</div>
 
<x-modal id="modal-komplain" judul="Catat Komplain">
    <form action="{{ route('admin.komplain.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="mb-2 block text-sm font-semibold">Reservasi <span class="font-normal text-gray-400">(opsional)</span></label>
            <select name="reservasi_id" class="w-full rounded-xl border border-gray-300 px-4 py-3">
                <option value="">-</option>
                @foreach ($reservasiList as $r)
                    <option value="{{ $r->id }}">#{{ $r->kode_booking }} - {{ $r->nama_pemesan }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold">Jadwal Tour <span class="font-normal text-gray-400">(opsional)</span></label>
            <select name="jadwal_id" class="w-full rounded-xl border border-gray-300 px-4 py-3">
                <option value="">-</option>
                @foreach ($jadwalList as $j)
                    <option value="{{ $j->id }}">{{ $j->paket->nama_paket }} - {{ $j->tanggal_berangkat->format('d M Y') }}</option>
                @endforeach
            </select>
        </div>
        <x-form-input label="Pelapor" name="pelapor" placeholder="Nama pelanggan / panitia" />
        <div>
            <label class="mb-2 block text-sm font-semibold">Kategori</label>
            <select name="kategori" class="w-full rounded-xl border border-gray-300 px-4 py-3">
                @foreach (['pelayanan', 'transportasi', 'hotel', 'konsumsi', 'jadwal', 'lainnya'] as $kat)
                    <option value="{{ $kat }}">{{ ucfirst($kat) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold">Isi Komplain</label>
            <textarea name="deskripsi" rows="4" required class="w-full rounded-xl border border-gray-300 px-4 py-3"></textarea>
        </div>
        <button class="w-full rounded-xl bg-secondary py-3 font-semibold text-white">Simpan Komplain</button>
    </form>
</x-modal>
@endsection