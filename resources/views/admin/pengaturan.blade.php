{{-- [FE] Anggota 1 - Pengaturan (desain Figma: Pengaturan) --}}
@extends('layouts.admin')
@section('title', 'Pengaturan')
@section('judul', 'Pengaturan')
@section('subjudul', 'Atur profile anda disini')
 
@section('content')
<form action="{{ route('admin.pengaturan.update') }}" method="POST" class="grid max-w-4xl gap-6">
    @csrf
    @method('PUT')
 
    <div class="rounded-2xl bg-canvas p-6 shadow">
        <h2 class="mb-5 text-xl font-bold">Profil</h2>
        <div class="grid gap-5 md:grid-cols-2">
            <x-form-input label="Nama" name="nama" :value="$user->nama" />
            <x-form-input label="Email" name="email" type="email" :value="$user->email" />
            <x-form-input label="Nomor Telepon" name="no_hp" :value="$user->no_hp" />
        </div>
    </div>
 
    <div class="rounded-2xl bg-canvas p-6 shadow">
        <h2 class="mb-2 text-xl font-bold">Ganti Kata Sandi</h2>
        <p class="mb-5 text-sm text-gray-500">Kosongkan kalau tidak ingin mengganti.</p>
        <div class="grid gap-5 md:grid-cols-3">
            <x-form-input label="Kata sandi lama" name="sandi_lama" type="password" />
            <x-form-input label="Kata sandi baru" name="sandi_baru" type="password" />
            <x-form-input label="Ulangi sandi baru" name="sandi_baru_confirmation" type="password" />
        </div>
    </div>
 
    <div class="rounded-2xl bg-canvas p-6 shadow">
        <h2 class="mb-5 text-xl font-bold">Notifikasi</h2>
        <div class="space-y-3">
            <label class="flex items-center gap-3"><input type="checkbox" name="notif_email" @checked($pengaturan->notif_email)> Kirim notifikasi lewat email</label>
            <label class="flex items-center gap-3"><input type="checkbox" name="notif_whatsapp" @checked($pengaturan->notif_whatsapp)> Kirim notifikasi lewat WhatsApp</label>
            <label class="flex items-center gap-3"><input type="checkbox" name="notif_sistem" @checked($pengaturan->notif_sistem)> Tampilkan notifikasi di sistem</label>
        </div>
    </div>
 
    <div class="rounded-2xl bg-canvas p-6 shadow">
        <h2 class="mb-5 text-xl font-bold">Privasi</h2>
        <label class="flex items-center gap-3"><input type="checkbox" name="profil_publik" @checked($pengaturan->profil_publik)> Tampilkan profil saya ke pengguna lain</label>
    </div>
 
    <div class="rounded-2xl bg-canvas p-6 shadow">
        <h2 class="mb-2 text-xl font-bold">Tentang</h2>
        <p class="text-sm text-gray-600">Sistem Informasi Manajemen Operasional Smart Tour Purwokerto &middot; Kelompok 6 SI-09C &middot; versi 1.0</p>
    </div>
 
    <div class="rounded-2xl bg-canvas p-6 shadow">
        <h2 class="mb-5 text-xl font-bold">Bantuan dan masukan</h2>
        <textarea name="masukan" rows="3" placeholder="Tulis kendala atau saran (boleh dikosongkan)"
                  class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none"></textarea>
    </div>
 
    <div>
        <button class="rounded-xl bg-secondary px-8 py-3 font-semibold text-white hover:bg-blue-700">Simpan Pengaturan</button>
    </div>
</form>
@endsection
