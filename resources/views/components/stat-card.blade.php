{{--
  [FE] Anggota 1 - Kartu angka ringkasan (Dashboard & Keuangan)
  Cara pakai: <x-stat-card judul="Total Reservasi" nilai="122" ikon="reservasi" warna="blue" keterangan="dari 3 bulan terakhir" />
--}}
@props(['judul', 'nilai', 'ikon' => 'reservasi', 'warna' => 'blue', 'keterangan' => null])
 
@php
    $warnaIkon = [
        'blue'   => 'bg-blue-100 text-blue-600',
        'green'  => 'bg-green-100 text-green-600',
        'purple' => 'bg-purple-100 text-purple-600',
        'orange' => 'bg-orange-100 text-orange-600',
        'teal'   => 'bg-teal-100 text-teal-600',
    ][$warna] ?? 'bg-blue-100 text-blue-600';
@endphp
 
<div class="rounded-2xl bg-canvas p-5 shadow-md">
    <div class="flex items-center gap-3">
        <span class="flex h-10 w-10 items-center justify-center rounded-full {{ $warnaIkon }}">
            <x-ikon :nama="$ikon" />
        </span>
        <p class="text-sm font-semibold text-primary">{{ $judul }}</p>
    </div>
    <p class="mt-3 text-2xl font-bold text-primary">{{ $nilai }}</p>
    @if ($keterangan)
        <p class="mt-2 text-xs text-gray-500">{{ $keterangan }}</p>
    @endif
</div>
