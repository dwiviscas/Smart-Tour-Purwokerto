{{-- [FE] Anggota 2 - Detail Inquiry + Perhitungan Biaya + Buat Reservasi --}}
@extends('layouts.admin')
@section('title', $inquiry->no_inquiry)
@section('judul', 'Inquiry ' . $inquiry->no_inquiry)
@section('subjudul', $inquiry->nama_pelanggan . ($inquiry->instansi ? ' - ' . $inquiry->instansi : ''))
 
@php $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.'); @endphp
 
@section('content')
<div class="flex flex-wrap items-center gap-3">
    <x-badge-status :status="$inquiry->status" class="text-sm" />
    <form action="{{ route('admin.inquiry.status', $inquiry->id) }}" method="POST" class="flex gap-2">
        @csrf @method('PATCH')
        <select name="status" class="rounded-xl border border-gray-300 px-3 py-2 text-sm">
            @foreach (['baru' => 'Baru', 'proposal_dikirim' => 'Proposal Dikirim', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'follow_up' => 'Follow Up'] as $nilai => $teks)
                <option value="{{ $nilai }}" @selected($inquiry->status === $nilai)>{{ $teks }}</option>
            @endforeach
        </select>
        <button class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-white">Ubah Status</button>
    </form>
    <div class="ml-auto flex gap-3">
        <a href="{{ route('admin.inquiry.edit', $inquiry->id) }}" class="rounded-xl bg-white px-5 py-2 font-semibold shadow">Edit</a>
        <a href="{{ route('admin.biaya.create', $inquiry->id) }}" class="rounded-xl bg-third px-5 py-2 font-semibold text-white">Hitung Biaya</a>
        <button type="button" data-modal-buka="modal-reservasi" class="rounded-xl bg-secondary px-5 py-2 font-semibold text-white">Buat Reservasi</button>
    </div>
</div>
 
<div class="mt-6 grid gap-6 md:grid-cols-3">
    {{-- Data inquiry --}}
    <div class="rounded-2xl bg-canvas p-6 shadow-md">
        <h3 class="text-lg font-bold">Informasi Pelanggan</h3>
        <dl class="mt-4 space-y-2 text-sm">
            <div><dt class="text-gray-500">No. HP</dt><dd class="font-semibold">{{ $inquiry->no_hp }}</dd></div>
            <div><dt class="text-gray-500">Email</dt><dd class="font-semibold">{{ $inquiry->email ?? '-' }}</dd></div>
            <div><dt class="text-gray-500">Segmen</dt><dd class="font-semibold">{{ ucwords(str_replace('_', ' ', $inquiry->segmen_pelanggan)) }}</dd></div>
            <div><dt class="text-gray-500">Sumber</dt><dd class="font-semibold">{{ ucwords(str_replace('_', ' ', $inquiry->sumber)) }}</dd></div>
            <div><dt class="text-gray-500">Paket</dt><dd class="font-semibold">{{ $inquiry->paket->nama_paket ?? 'Custom trip' }}</dd></div>
            <div><dt class="text-gray-500">Tujuan</dt><dd class="font-semibold">{{ $inquiry->tujuan ?? '-' }}</dd></div>
            <div><dt class="text-gray-500">Jumlah Peserta</dt><dd class="font-semibold">{{ $inquiry->jumlah_peserta ?? '-' }}</dd></div>
            <div><dt class="text-gray-500">Tanggal Rencana</dt><dd class="font-semibold">{{ $inquiry->tanggal_rencana?->format('d M Y') ?? '-' }}</dd></div>
            <div><dt class="text-gray-500">Kebutuhan</dt><dd>{{ $inquiry->kebutuhan ?? '-' }}</dd></div>
        </dl>
    </div>
 
    {{-- Riwayat perhitungan biaya --}}
    <div class="rounded-2xl bg-canvas p-6 shadow-md md:col-span-2">
        <h3 class="text-lg font-bold">Perhitungan Biaya</h3>
        @forelse ($inquiry->perhitunganBiaya as $b)
            <div class="mt-4 rounded-xl bg-white p-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xl font-bold text-secondary">{{ $rp($b->harga_per_orang) }} <span class="text-sm font-normal text-gray-500">/ orang</span></p>
                        <p class="text-xs text-gray-500">{{ $b->jumlah_peserta }} peserta &middot; modal {{ $rp($b->total_modal) }} &middot; margin {{ $b->margin_persen }}% &middot; total {{ $rp($b->total_harga) }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-badge-status :status="$b->status_persetujuan" />
                        {{-- Tombol keputusan hanya untuk Pimpinan --}}
                        @if ($b->status_persetujuan === 'menunggu' && auth()->user()->role === 'pimpinan')
                            <form action="{{ route('admin.biaya.setujui', $b->id) }}" method="POST">@csrf @method('PATCH')
                                <button class="rounded-lg bg-green-600 px-3 py-1 text-sm font-semibold text-white">Setujui</button>
                            </form>
                            <form action="{{ route('admin.biaya.tolak', $b->id) }}" method="POST">@csrf @method('PATCH')
                                <button class="rounded-lg bg-red-600 px-3 py-1 text-sm font-semibold text-white">Tolak</button>
                            </form>
                        @endif
                    </div>
                </div>
                <table class="mt-3 w-full text-xs">
                    @foreach ($b->rincian as $r)
                        <tr class="border-t"><td class="py-1">{{ $r->komponen }}</td><td>{{ $r->qty }} x {{ $rp($r->harga_satuan) }}</td><td class="text-right">{{ $rp($r->subtotal) }}</td></tr>
                    @endforeach
                </table>
            </div>
        @empty
            <div class="mt-4"><x-empty-state pesan="Belum ada perhitungan biaya. Klik tombol 'Hitung Biaya'." /></div>
        @endforelse
 
        @if ($inquiry->reservasi->isNotEmpty())
            <h3 class="mt-6 text-lg font-bold">Reservasi dari Inquiry Ini</h3>
            @foreach ($inquiry->reservasi as $r)
                <a href="{{ route('admin.reservasi.show', $r->id) }}" class="mt-2 block font-semibold text-secondary">#{{ $r->kode_booking }} &gt;</a>
            @endforeach
        @endif
    </div>
</div>
 
{{-- ===== MODAL BUAT RESERVASI (dikirim ke ReservasiController milik Anggota 3) ===== --}}
<x-modal id="modal-reservasi" judul="Buat Reservasi" lebar="max-w-2xl">
    <form action="{{ route('admin.reservasi.store') }}" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" name="inquiry_id" value="{{ $inquiry->id }}">
 
        <div>
            <label class="mb-2 block text-sm font-semibold">Jadwal Keberangkatan</label>
            <select name="jadwal_id" required class="w-full rounded-xl border border-gray-300 px-4 py-3">
                <option value="">- Pilih jadwal -</option>
                @foreach ($jadwalList as $j)
                    <option value="{{ $j->id }}">{{ $j->paket->nama_paket }} - {{ $j->tanggal_berangkat->format('d M Y') }} (sisa {{ $j->sisa_kuota }} kursi)</option>
                @endforeach
            </select>
            @if ($jadwalList->isEmpty())
                <p class="mt-1 text-xs text-red-600">Belum ada jadwal. Buat dulu di menu Operasional Tour.</p>
            @endif
        </div>
 
        <div class="grid gap-4 md:grid-cols-2">
            <x-form-input label="Nama Pemesan" name="nama_pemesan" :value="$inquiry->nama_pelanggan" />
            <x-form-input label="Instansi" name="instansi" :value="$inquiry->instansi" />
            <x-form-input label="No. HP" name="no_hp" :value="$inquiry->no_hp" />
            <x-form-input label="Email" name="email" type="email" :value="$inquiry->email" />
            <x-form-input label="Jumlah Peserta" name="jumlah_peserta" type="number" min="1" :value="$inquiry->jumlah_peserta ?? 1" />
            <x-form-input label="Harga per Orang (Rp)" name="harga_per_orang" type="number" min="0" :value="(int) $hargaDisetujui" />
            <x-form-input label="Diskon (Rp)" name="diskon" type="number" min="0" value="0" />
            <x-form-input label="Nominal DP (Rp)" name="nominal_dp" type="number" min="0" value="0" />
            <x-form-input label="Batas Bayar DP" name="batas_dp" type="date" :value="now()->addDays(3)->format('Y-m-d')" />
        </div>
 
        <div>
            <label class="mb-2 block text-sm font-semibold">Daftar Peserta <span class="font-normal text-gray-400">(satu nama per baris, boleh dikosongkan)</span></label>
            <textarea name="peserta" rows="4" class="w-full rounded-xl border border-gray-300 px-4 py-3"></textarea>
        </div>
 
        <button class="w-full rounded-xl bg-secondary py-3 font-semibold text-white">Simpan Reservasi</button>
    </form>
</x-modal>
@endsection