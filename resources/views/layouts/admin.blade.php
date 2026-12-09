{{--
  [FE] Anggota 1 - Layout halaman ADMIN & PIMPINAN (sidebar kiri + topbar + isi)
  Cara pakai di halaman lain:
    @extends('layouts.admin')
    @section('title', 'Reservasi')
    @section('judul', 'Manajemen Reservasi')
    @section('subjudul', 'Kelola semua data reservasi pelanggan')
    @section('content') ... isi halaman ... @endsection
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Smart Tour</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-primary antialiased">
 
    <x-sidebar-admin />
    <x-alert-toast />
 
    <div class="ml-64 min-h-screen px-10 py-8">
        {{-- ===== TOPBAR ===== --}}
        <div class="flex items-start justify-between gap-6">
            <div>
                <h1 class="text-4xl font-bold">@yield('judul')</h1>
                <p class="mt-2 text-gray-500">@yield('subjudul')</p>
            </div>
 
            <div class="flex shrink-0 items-center gap-6">
                @php $jumlahNotif = auth()->user()->notifikasi()->where('dibaca', 0)->count(); @endphp
                <span class="relative" title="Notifikasi">
                    <x-ikon nama="lonceng" class="h-7 w-7" />
                    @if ($jumlahNotif > 0)
                        <span class="absolute -right-2 -top-2 rounded-full bg-red-500 px-1.5 text-xs text-white">{{ $jumlahNotif }}</span>
                    @endif
                </span>
 
                <div class="flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-secondary text-lg font-bold text-white">
                        {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                    </span>
                    <div>
                        <p class="font-bold">{{ auth()->user()->nama_role }}</p>
                        <p class="text-sm text-gray-500">{{ auth()->user()->nama }}</p>
                    </div>
                </div>
            </div>
        </div>
 
        <div class="mt-8">
            @yield('content')
        </div>
    </div>
 
    @stack('scripts')
</body>
</html>
