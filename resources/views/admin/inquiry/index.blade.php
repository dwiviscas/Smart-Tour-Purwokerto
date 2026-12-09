{{-- [FE] Anggota 2 - Daftar Inquiry Pelanggan (UC1) - gaya tabel Figma: Reservasi --}}
@extends('layouts.admin')
@section('title', 'Inquiry')
@section('judul', 'Inquiry Pelanggan')
@section('subjudul', 'Catat semua permintaan dari WhatsApp, telepon, kantor, dan sales')
 
@section('content')
<div class="flex flex-wrap items-center gap-3">
    <form method="GET" class="flex flex-1 flex-wrap gap-3">
        <input name="cari" value="{{ $filter['cari'] ?? '' }}" placeholder="Cari nomor, nama, atau instansi..."
               class="min-w-64 flex-1 rounded-xl border border-gray-300 px-4 py-2">
        <select name="status" class="rounded-xl border border-gray-300 px-4 py-2">
            <option value="">Semua Status</option>
            @foreach (['baru' => 'Baru', 'proposal_dikirim' => 'Proposal Dikirim', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'follow_up' => 'Follow Up'] as $nilai => $teks)
                <option value="{{ $nilai }}" @selected(($filter['status'] ?? '') === $nilai)>{{ $teks }}</option>
            @endforeach
        </select>
        <select name="sumber" class="rounded-xl border border-gray-300 px-4 py-2">
            <option value="">Semua Sumber</option>
            @foreach (['whatsapp', 'telepon', 'kantor', 'media_sosial', 'sales', 'website', 'e_katalog', 'atourin'] as $s)
                <option value="{{ $s }}" @selected(($filter['sumber'] ?? '') === $s)>{{ ucwords(str_replace('_', ' ', $s)) }}</option>
            @endforeach
        </select>
        <button class="rounded-xl bg-primary px-5 py-2 font-semibold text-white">Filter</button>
    </form>
    <a href="{{ route('admin.inquiry.create') }}" class="rounded-xl bg-secondary px-5 py-2 font-semibold text-white">+ Tambah Inquiry</a>
</div>
<div class="mt-6 overflow-hidden rounded-2xl bg-canvas shadow-md">
    <table class="w-full text-sm">
        <thead class="bg-primary text-left text-white">
            <tr>
                <th class="px-4 py-3">No. Inquiry</th><th>Pelanggan</th><th>Segmen</th><th>Sumber</th>
                <th>Peserta</th><th>Rencana</th><th>Status</th><th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inquiry as $i)
                <tr class="border-t border-gray-200 bg-white">
                    <td class="px-4 py-3 font-semibold">{{ $i->no_inquiry }}</td>
                    <td>{{ $i->nama_pelanggan }}<br><span class="text-xs text-gray-500">{{ $i->instansi }}</span></td>
                    <td>{{ ucwords(str_replace('_', ' ', $i->segmen_pelanggan)) }}</td>
                    <td>{{ ucwords(str_replace('_', ' ', $i->sumber)) }}</td>
                    <td>{{ $i->jumlah_peserta ?? '-' }}</td>
                    <td>{{ $i->tanggal_rencana?->format('d M Y') ?? '-' }}</td>
                    <td><x-badge-status :status="$i->status" /></td>
                    <td class="pr-4 text-right"><a href="{{ route('admin.inquiry.show', $i->id) }}" class="font-semibold text-secondary">Lihat detail &gt;</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="p-6"><x-empty-state pesan="Belum ada inquiry." /></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
 
<div class="mt-6">{{ $inquiry->links() }}</div>
@endsection