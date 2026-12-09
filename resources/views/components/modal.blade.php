{{--
  [FE] Anggota 1 - Popup (modal)
  Cara pakai:
    <button data-modal-buka="modal-vendor">Tambah Vendor</button>
 
    <x-modal id="modal-vendor" judul="Tambah Vendor Baru">
        ... isi form ...
    </x-modal>
--}}
@props(['id', 'judul', 'lebar' => 'max-w-lg'])
 
<div id="{{ $id }}" class="modal fixed inset-0 z-40 hidden bg-black/50 p-4">
    <div class="mx-auto mt-16 w-full {{ $lebar }} rounded-2xl bg-white p-6 shadow-xl">
        <div class="mb-5 flex items-center justify-between">
            <h3 class="text-xl font-bold text-primary">{{ $judul }}</h3>
            <button type="button" data-modal-tutup class="text-gray-400 hover:text-gray-700">
                <x-ikon nama="tutup" class="h-6 w-6" />
            </button>
        </div>
        {{ $slot }}
    </div>
</div>
