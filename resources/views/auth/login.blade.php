{{-- [FE] Anggota 1 - Login (desain Figma: LOGIN ADMIN) --}}
@extends('layouts.auth')
@section('title', 'Login')
 
@section('content')
    <h1 class="text-3xl font-bold">Masuk</h1>
    <p class="mt-2 text-gray-500">Untuk Pimpinan, Admin, Tour Leader, dan Tim Medis.</p>
 
    <form action="{{ route('login.proses') }}" method="POST" class="mt-8 space-y-5">
        @csrf
        <x-form-input label="Email" name="email" type="email" placeholder="nama@smarttour.com" />
        <x-form-input label="Kata Sandi" name="password" type="password" placeholder="Kata Sandi" />
 
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="remember" class="rounded"> Ingat saya
        </label>
 
        <button class="w-full rounded-xl bg-secondary py-3 font-semibold text-white hover:bg-blue-700">Masuk</button>
    </form>
 
    <p class="mt-8 text-center text-xs text-gray-400">Lupa kata sandi? Hubungi admin untuk direset.</p>
@endsection
