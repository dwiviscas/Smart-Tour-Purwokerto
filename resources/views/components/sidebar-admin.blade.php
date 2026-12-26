{{-- [FE] Anggota 1 - Menu kiri halaman admin (desain Figma: Admin 1) --}}
@php
    // [teks menu, nama route, ikon, pola route yang dianggap aktif]
    $menu = [
        ['Dashboard',           'admin.dashboard',       'beranda',     'admin.dashboard'],
        ['Inquiry',             'admin.inquiry.index',   'chat',        'admin.inquiry.*'],
        ['Reservasi',           'admin.reservasi.index', 'reservasi',   'admin.reservasi.*'],
        ['Operasional Tour',    'admin.jadwal.index',    'operasional', 'admin.jadwal.*'],
        ['Paket Wisata',        'admin.paket.index',     'paket',       'admin.paket.*'],
        ['Vendor',              'admin.vendor.index',    'vendor',      'admin.vendor.*'],
        ['Tim & Pemandu',       'admin.pegawai.index',   'tim',         'admin.pegawai.*'],
        ['Komplain & Evaluasi', 'admin.komplain.index',  'perisai',     'admin.komplain.*'],
        ['Keuangan',            'admin.keuangan',        'uang',        'admin.keuangan'],
        ['Pengaturan',          'admin.pengaturan',      'pengaturan',  'admin.pengaturan*'],
    ];
@endphp
 
<aside class="fixed inset-y-0 left-0 flex w-64 flex-col bg-primary px-4 py-6 text-white">
    <a href="{{ route('admin.dashboard') }}" class="block px-4">
        <img src="{{ asset('images/logo.png') }}" alt="Smart Tour" class="h-14">
    </a>
 
    <nav class="mt-8 flex-1 space-y-1 overflow-y-auto">
        @foreach ($menu as [$teks, $rute, $ikon, $pola])
            <a href="{{ route($rute) }}"
               class="flex items-center gap-4 rounded-xl px-4 py-3 font-semibold transition
                      {{ request()->routeIs($pola) ? 'bg-secondary' : 'hover:bg-white/10' }}">
                <x-ikon :nama="$ikon" class="h-6 w-6" />
                {{ $teks }}
            </a>
        @endforeach
    </nav>
 
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="flex w-full items-center gap-4 rounded-xl px-4 py-3 font-semibold hover:bg-white/10">
            <x-ikon nama="keluar" class="h-6 w-6" /> Keluar
        </button>
    </form>
</aside>
