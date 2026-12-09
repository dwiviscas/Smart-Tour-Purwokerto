{{--
  [FE] Anggota 2 - Isian form paket (dipakai di modal Tambah Paket & modal Edit Paket)
  Cara pakai: @include('admin.paket.form-isian', ['paket' => null])   <- tambah
              @include('admin.paket.form-isian', ['paket' => $paket]) <- edit
--}}
<div class="grid max-h-[60vh] gap-4 overflow-y-auto pr-2 md:grid-cols-2">
    <x-form-input label="Kode Paket" name="kode_paket" :value="$paket?->kode_paket" placeholder="Contoh: BLI" />
    <x-form-input label="Nama Paket" name="nama_paket" :value="$paket?->nama_paket" placeholder="Contoh: Bali Classic Tour" />
<div>
        <label class="mb-2 block text-sm font-semibold">Destinasi</label>
        <select name="destinasi_id" class="w-full rounded-xl border border-gray-300 px-4 py-3">
            @foreach ($destinasi as $d)
                <option value="{{ $d->id }}" @selected(old('destinasi_id', $paket?->destinasi_id) == $d->id)>{{ $d->nama }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold">Kategori</label>
        <select name="kategori_id" class="w-full rounded-xl border border-gray-300 px-4 py-3">
            <option value="">-</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}" @selected(old('kategori_id', $paket?->kategori_id) == $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold">Segmen (lini produk)</label>
        <select name="segmen" class="w-full rounded-xl border border-gray-300 px-4 py-3">
            @foreach (['smart_tour' => 'Smart Tour', 'smart_holiday' => 'Smart Holiday', 'al_azam' => 'Al-Azam', 'smart_ticketing' => 'Smart Ticketing'] as $nilai => $teks)
                <option value="{{ $nilai }}" @selected(old('segmen', $paket?->segmen) === $nilai)>{{ $teks }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold">Tipe Paket</label>
        <select name="tipe_paket" class="w-full rounded-xl border border-gray-300 px-4 py-3">
            @foreach (['fixed' => 'Fixed Package', 'open_trip' => 'Open Trip', 'custom' => 'Custom Trip'] as $nilai => $teks)
                <option value="{{ $nilai }}" @selected(old('tipe_paket', $paket?->tipe_paket) === $nilai)>{{ $teks }}</option>
            @endforeach
        </select>
    </div>
 
    <x-form-input label="Durasi (hari)" name="durasi_hari" type="number" min="1" :value="$paket?->durasi_hari ?? 1" />
    <x-form-input label="Durasi (malam)" name="durasi_malam" type="number" min="0" :value="$paket?->durasi_malam ?? 0" />
    <x-form-input label="Harga per orang (Rp)" name="harga" type="number" min="0" :value="$paket ? (int) $paket->harga : null" />
    <x-form-input label="Kapasitas (orang)" name="kuota_maks" type="number" min="1" :value="$paket?->kuota_maks ?? 40" />
    <x-form-input label="Titik Jemput" name="titik_jemput" :value="$paket?->titik_jemput" />
 
    <div>
        <label class="mb-2 block text-sm font-semibold">Status</label>
        <select name="status" class="w-full rounded-xl border border-gray-300 px-4 py-3">
            <option value="aktif" @selected(old('status', $paket?->status) === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status', $paket?->status) === 'nonaktif')>Nonaktif</option>
        </select>
    </div>
 
    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-semibold">Deskripsi</label>
        <textarea name="deskripsi" rows="3" class="w-full rounded-xl border border-gray-300 px-4 py-3">{{ old('deskripsi', $paket?->deskripsi) }}</textarea>
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold">Tujuan <span class="font-normal text-gray-400">(satu per baris)</span></label>
        <textarea name="tujuan" rows="4" class="w-full rounded-xl border border-gray-300 px-4 py-3">{{ $paket ? $paket->tujuan->pluck('nama_tujuan')->join("\n") : '' }}</textarea>
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold">Fasilitas <span class="font-normal text-gray-400">(satu per baris)</span></label>
        <textarea name="fasilitas" rows="4" class="w-full rounded-xl border border-gray-300 px-4 py-3">{{ $paket ? $paket->fasilitas->pluck('fasilitas')->join("\n") : '' }}</textarea>
    </div>
    <div class="md:col-span-2">
<label class="mb-2 block text-sm font-semibold">Gambar Utama <span class="font-normal text-gray-400">(jpg/png, maks 2 MB)</span></label>
        <input type="file" name="gambar_utama" accept="image/*" class="w-full text-sm">
    </div>
</div>