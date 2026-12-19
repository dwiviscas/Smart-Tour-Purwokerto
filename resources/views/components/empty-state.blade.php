{{-- [FE] Anggota 1 - Tampilan saat data kosong. Cara pakai: <x-empty-state pesan="Belum ada reservasi" /> --}}
@props(['pesan' => 'Belum ada data.'])
 
<div class="rounded-2xl border-2 border-dashed border-gray-300 p-10 text-center text-gray-500">
    {{ $pesan }}
</div>
