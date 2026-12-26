{{-- [FE] Anggota 3 - Manajemen Reservasi (desain Figma: Reservasi) --}}
@extends('layouts.admin')
@section('title', 'Reservasi')
@section('judul', 'Manajemen Reservasi')
@section('subjudul', 'Kelola semua data reservasi pelanggan')

@section('content')
<form method="GET" class="flex flex-wrap gap-3">
    <input name="cari" value="{{ $filter['cari'] ?? '' }}" placeholder="Cari kode booking / pemesan..."
           class="min-w-64 flex-1 rounded-xl border border-gray-300 px-4 py-2">
    <select name="status" class="rounded-xl border border-gray-300 px-4 py-2">
        <option value="">Semua Status</option>
        @foreach (['menunggu_konfirmasi' => 'Menunggu', 'dikonfirmasi' => 'Dikonfirmasi', 'berlangsung' => 'Berlangsung', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $nilai => $teks)
            <option value="{{ $nilai }}" @selected(($filter['status'] ?? '') === $nilai)>{{ $teks }}</option>
        @endforeach
    </select>
    <select name="paket_id" class="rounded-xl border border-gray-300 px-4 py-2">
        <option value="">Semua Paket</option>
        @foreach ($paketList as $p)
            <option value="{{ $p->id }}" @selected(($filter['paket_id'] ?? '') == $p->id)>{{ $p->nama_paket }}</option>
        @endforeach
    </select>
    <select name="pembayaran" class="rounded-xl border border-gray-300 px-4 py-2">
        <option value="">Semua Pembayaran</option>
        @foreach (['menunggu_dp' => 'Menunggu DP', 'dp_diterima' => 'DP Diterima', 'lunas' => 'Lunas', 'terlambat' => 'Terlambat'] as $nilai => $teks)
            <option value="{{ $nilai }}" @selected(($filter['pembayaran'] ?? '') === $nilai)>{{ $teks }}</option>
        @endforeach
    </select>
    <button class="rounded-xl bg-primary px-5 py-2 font-semibold text-white">Filter</button>
</form>
<p class="mt-2 text-sm text-gray-500">Reservasi baru dibuat dari halaman <a href="{{ route('admin.inquiry.index') }}" class="font-semibold text-secondary">Inquiry</a> (tombol "Buat Reservasi").</p>

<div class="mt-6 overflow-hidden rounded-2xl bg-canvas shadow-md">
    <table class="w-full text-sm">
        <thead class="bg-primary text-left text-white">
            <tr>
                <th class="px-4 py-3">Kode Booking</th><th>Pelanggan</th><th>Paket</th><th>Tanggal</th>
                <th>Peserta</th><th>Pembayaran</th><th>Reservasi</th><th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reservasi as $r)
                <tr class="border-t border-gray-200 bg-white">
                    <td class="px-4 py-3 font-semibold">#{{ $r->kode_booking }}</td>
                    <td>{{ $r->nama_pemesan }}</td>
                    <td>{{ $r->jadwal->paket->nama_paket ?? '-' }}</td>
                    <td>{{ $r->jadwal?->tanggal_berangkat?->format('d M Y') }}</td>
                    <td>{{ $r->jumlah_peserta }} Orang</td>
                    <td><x-badge-status :status="$r->status_pembayaran" /></td>
                    <td><x-badge-status :status="$r->status_reservasi" /></td>
                    <td class="pr-4 text-right"><a href="{{ route('admin.reservasi.show', $r->id) }}" class="font-semibold text-secondary">Lihat detail &gt;</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="p-6"><x-empty-state pesan="Belum ada reservasi." /></td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $reservasi->links() }}</div>
@endsection
