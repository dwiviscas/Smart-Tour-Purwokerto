{{--
  [FE] Anggota 1 - Layout halaman TOUR LEADER & TIM MEDIS
  Dibuat sederhana dan nyaman dibuka di HP (satu kolom, tombol besar).
  Cara pakai:
    @extends('layouts.lapangan')
    @section('title', 'Tugas Saya')
    @section('content') ... @endsection
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lapangan') - Smart Tour</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas font-sans text-primary antialiased">
 
    <header class="bg-primary text-white">
        <div class="mx-auto flex max-w-xl items-center justify-between px-4 py-4">
            <a href="{{ route('lapangan.tugas') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Smart Tour" class="h-10">
            </a>
            <div class="flex items-center gap-3 text-right">
                <div>
                    <p class="text-sm font-semibold">{{ auth()->user()->nama }}</p>
                    <p class="text-xs text-white/70">{{ auth()->user()->nama_role }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button title="Keluar" class="rounded-lg bg-white/15 p-2"><x-ikon nama="keluar" /></button>
                </form>
            </div>
        </div>
    </header>
 
    <x-alert-toast />
 
    <main class="mx-auto max-w-xl px-4 py-6">
        @yield('content')
    </main>
</body>
</html>
