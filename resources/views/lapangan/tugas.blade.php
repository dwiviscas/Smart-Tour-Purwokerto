{{-- [FE] Anggota 4 - Tugas Saya (Tour Leader & Tim Medis) --}}
@extends('layouts.lapangan')
@section('title', 'Tugas Saya')
 
@section('content')
<h1 class="text-2xl font-bold">Tugas Saya</h1>
<p class="text-sm text-gray-500">Jadwal perjalanan yang ditugaskan kepada Anda.</p>
 
<div class="mt-6 space-y-4">
    @forelse ($tugas as $t)
        <div class="rounded-2xl bg-white p-5 shadow">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-lg font-bold">{{ $t->jadwal->paket->nama_paket }}</p>
                    <p class="text-sm text-gray-500">{{ $t->jadwal->tanggal_berangkat->format('d M Y') }} - {{ $t->jadwal->tanggal_pulang->format('d M Y') }}</p>
                    <p class="text-sm text-gray-500">Sebagai: {{ ucwords(str_replace('_', ' ', $t->peran)) }}</p>
                </div>
                <x-badge-status :status="$t->status" />
            </div>
 
            <div class="mt-4 flex gap-3">
                @if ($t->status === 'ditugaskan')
                    <form action="{{ route('lapangan.penugasan.konfirmasi', $t->id) }}" method="POST" class="flex-1">
                        @csrf @method('PATCH')
                        <button class="w-full rounded-xl bg-green-600 py-3 font-semibold text-white">Konfirmasi Tugas</button>
                    </form>
                @endif
                <a href="{{ route('lapangan.jadwal', $t->jadwal_id) }}" class="flex-1 rounded-xl bg-secondary py-3 text-center font-semibold text-white">Buka Detail</a>
            </div>
        </div>
    @empty
        <x-empty-state pesan="Belum ada tugas untuk Anda." />
    @endforelse
</div>
@endsection