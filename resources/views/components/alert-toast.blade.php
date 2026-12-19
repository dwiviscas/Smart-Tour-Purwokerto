{{--
  [FE] Anggota 1 - Notifikasi berhasil / gagal (pojok kanan atas)
  Muncul otomatis kalau controller mengirim:
    ->with('sukses', 'Data berhasil disimpan')
    ->with('error', 'Terjadi kesalahan')
  atau kalau ada error validasi form.
--}}
<div class="fixed right-6 top-6 z-50 space-y-3">
    @if (session('sukses'))
        <div data-toast class="flex items-center gap-3 rounded-xl bg-green-600 px-5 py-3 text-white shadow-lg">
            <x-ikon nama="centang" /> {{ session('sukses') }}
        </div>
    @endif
 
    @if (session('error'))
        <div data-toast class="flex items-center gap-3 rounded-xl bg-red-600 px-5 py-3 text-white shadow-lg">
            <x-ikon nama="tutup" /> {{ session('error') }}
        </div>
    @endif
 
    @if ($errors->any())
        <div data-toast class="rounded-xl bg-red-600 px-5 py-3 text-white shadow-lg">
            {{ $errors->first() }}
        </div>
    @endif
</div>
