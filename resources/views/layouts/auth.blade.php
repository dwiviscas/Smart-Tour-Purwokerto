{{-- [FE] Anggota 1 - Layout halaman login: kiri gambar + logo, kanan form --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') - Smart Tour</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-canvas font-sans text-primary antialiased">
    <x-alert-toast />
 
    <div class="grid min-h-screen md:grid-cols-2">
        <div class="relative hidden bg-primary bg-cover bg-center md:block"
             style="background-image: url('{{ asset('images/login-bg.jpg') }}')">
            <div class="absolute inset-0 bg-primary/70"></div>
            <div class="relative flex h-full flex-col justify-center px-16 text-white">
                <p class="text-4xl font-semibold">Welcome To</p>
                <img src="{{ asset('images/logo.png') }}" alt="Smart Tour" class="mt-4 h-28 w-fit">
                <p class="mt-6 max-w-sm text-white/80">Sistem Informasi Manajemen Operasional Smart Tour Purwokerto</p>
            </div>
        </div>
 
        <div class="flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-md">
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
