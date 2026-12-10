{{-- [FE] Anggota 3 - Detail Komplain: tindak lanjut, sanksi (Pimpinan), evaluasi ganda --}}
@extends('layouts.admin')
@section('title', $komplain->no_tiket)
@section('judul', 'Komplain ' . $komplain->no_tiket)
@section('subjudul', 'Dilaporkan oleh ' . $komplain->pelapor . ' pada ' . $komplain->created_at->format('d M Y H:i'))
 
@section('content')
<div class="grid gap-6 md:grid-cols-2">
    <div class="space-y-6">
        {{-- Isi komplain --}}
        <div class="rounded-2xl bg-canvas p-6 shadow-md">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold">Isi Komplain</h3>
                <x-badge-status :status="$komplain->status" />
            </div>
            <p class="mt-2 text-sm text-gray-500">Kategori: {{ ucfirst($komplain->kategori) }}
                @if ($komplain->reservasi) &middot; <a href="{{ route('admin.reservasi.show', $komplain->reservasi_id) }}" class="text-secondary">#{{ $komplain->reservasi->kode_booking }}</a> @endif
                @if ($komplain->jadwal) &middot; {{ $komplain->jadwal->paket->nama_paket }} ({{ $komplain->jadwal->tanggal_berangkat->format('d M Y') }}) @endif
            </p>
            <p class="mt-4">{{ $komplain->deskripsi }}</p>
 
            @if ($komplain->laporan)
                <div class="mt-4 rounded-xl bg-white p-4 text-sm">
                    <p class="font-semibold">Laporan lapangan terkait ({{ $komplain->laporan->user->nama ?? '-' }})</p>
                    <p class="mt-1 text-gray-600">{{ $komplain->laporan->isi_laporan }}</p>
                </div>
            @endif
        </div>
 
        {{-- Tindak lanjut --}}
        <form action="{{ route('admin.komplain.update', $komplain->id) }}" method="POST" class="space-y-4 rounded-2xl bg-canvas p-6 shadow-md">
            @csrf @method('PATCH')
            <h3 class="text-lg font-bold">Tindak Lanjut</h3>
            <textarea name="tindak_lanjut" rows="4" class="w-full rounded-xl border border-gray-300 px-4 py-3"
                      placeholder="Tuliskan tindakan yang sudah dilakukan">{{ $komplain->tindak_lanjut }}</textarea>
            <label class="flex items-center gap-2"><input type="checkbox" name="pelanggaran_sop" value="1" @checked($komplain->pelanggaran_sop)> Komplain disebabkan kru melanggar SOP</label>
            <div class="flex gap-3">
                <select name="status" class="flex-1 rounded-xl border border-gray-300 px-4 py-3">
                    @foreach (['terbuka' => 'Terbuka', 'diproses' => 'Diproses', 'selesai' => 'Selesai'] as $nilai => $teks)
                        <option value="{{ $nilai }}" @selected($komplain->status === $nilai)>{{ $teks }}</option>
                    @endforeach
                </select>
                <button class="rounded-xl bg-secondary px-6 font-semibold text-white">Simpan</button>
            </div>
        </form>
 
        {{-- DELETE: hanya muncul kalau komplain belum punya sanksi --}}
        @if ($komplain->sanksi->isEmpty())
            <form action="{{ route('admin.komplain.destroy', $komplain->id) }}" method="POST" data-konfirmasi="Yakin hapus komplain {{ $komplain->no_tiket }}?">
                @csrf @method('DELETE')
                <button class="w-full rounded-xl bg-red-50 py-3 font-semibold text-red-600">Hapus Komplain</button>
            </form>
        @endif
    </div>
 
    <div class="space-y-6">
        {{-- Sanksi kru --}}
        <div class="rounded-2xl bg-canvas p-6 shadow-md">
            <h3 class="text-lg font-bold">Sanksi Kru</h3>
            @forelse ($komplain->sanksi as $s)
                <div class="mt-3 rounded-xl bg-white p-3 text-sm">
                    <b>{{ $s->user->nama ?? '-' }}</b> - {{ ucwords(str_replace('_', ' ', $s->jenis_sanksi)) }} ({{ $s->tanggal->format('d M Y') }})
                    <p class="text-gray-500">{{ $s->keterangan }}</p>
                </div>
            @empty
                <p class="mt-2 text-sm text-gray-500">Belum ada sanksi.</p>
            @endforelse
 
            {{-- Form sanksi: hanya Pimpinan & hanya kalau ada pelanggaran SOP --}}
            @if (auth()->user()->role === 'pimpinan' && $komplain->pelanggaran_sop)
                <form action="{{ route('admin.sanksi.store', $komplain->id) }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <select name="user_id" required class="w-full rounded-xl border border-gray-300 px-4 py-3">
                        <option value="">- Pilih kru -</option>
                        @foreach ($kruList as $kru)
                            <option value="{{ $kru->id }}">{{ $kru->nama }} ({{ $kru->nama_role }})</option>
                        @endforeach
                    </select>
                    <select name="jenis_sanksi" class="w-full rounded-xl border border-gray-300 px-4 py-3">
                        @foreach (['teguran_lisan', 'teguran_tertulis', 'potong_honor', 'skorsing', 'diberhentikan'] as $j)
                            <option value="{{ $j }}">{{ ucwords(str_replace('_', ' ', $j)) }}</option>
                        @endforeach
                    </select>
                    <textarea name="keterangan" rows="2" placeholder="Keterangan" class="w-full rounded-xl border border-gray-300 px-4 py-3"></textarea>
                    <button class="w-full rounded-xl bg-red-600 py-3 font-semibold text-white">Putuskan Sanksi</button>
                </form>
            @elseif ($komplain->pelanggaran_sop)
                <p class="mt-3 text-sm text-amber-600">Sanksi diputuskan oleh Pimpinan.</p>
            @endif
        </div>
 
        {{-- Evaluasi ganda --}}
        <div class="rounded-2xl bg-canvas p-6 shadow-md">
            <h3 class="text-lg font-bold">Evaluasi Pasca-Tur</h3>
            @if ($komplain->jadwal_id)
                @forelse ($evaluasi as $e)
                    <div class="mt-3 rounded-xl bg-white p-3 text-sm">
                        <b>{{ $e->jenis === 'internal_tim' ? 'Internal Tim' : 'Panitia Pemesan' }}</b> - skor {{ $e->skor }}/5
                        <p class="text-gray-500">{{ $e->catatan }}</p>
                    </div>
                @empty
                    <p class="mt-2 text-sm text-gray-500">Belum ada evaluasi untuk jadwal ini.</p>
                @endforelse
 
                <form action="{{ route('admin.evaluasi.store', $komplain->jadwal_id) }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <input type="hidden" name="reservasi_id" value="{{ $komplain->reservasi_id }}">
                    <div class="grid grid-cols-2 gap-3">
                        <select name="jenis" class="rounded-xl border border-gray-300 px-4 py-3">
                            <option value="internal_tim">Internal Tim</option>
                            <option value="panitia_pemesan">Panitia Pemesan</option>
                        </select>
                        <select name="skor" class="rounded-xl border border-gray-300 px-4 py-3">
                            @for ($i = 5; $i >= 1; $i--) <option value="{{ $i }}">Skor {{ $i }}</option> @endfor
                        </select>
                    </div>
                    <textarea name="catatan" rows="2" placeholder="Catatan evaluasi" class="w-full rounded-xl border border-gray-300 px-4 py-3"></textarea>
                    <button class="w-full rounded-xl bg-secondary py-3 font-semibold text-white">Simpan Evaluasi</button>
                </form>
            @else
                <p class="mt-2 text-sm text-gray-500">Komplain ini tidak terhubung ke jadwal tour.</p>
            @endif
        </div>
    </div>
</div>
@endsection