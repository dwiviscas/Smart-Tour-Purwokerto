{{-- [FE] Anggota 2 - Perhitungan Biaya Paket (UC3). Hitung otomatis di layar oleh resources/js/biaya.js --}}
@extends('layouts.admin')
@section('title', 'Hitung Biaya')
@section('judul', 'Perhitungan Biaya')
@section('subjudul', $inquiry->no_inquiry . ' - ' . $inquiry->nama_pelanggan)
 
@section('content')
<form action="{{ route('admin.biaya.store', $inquiry->id) }}" method="POST" id="form-biaya" class="max-w-5xl space-y-6">
    @csrf
    <div class="grid gap-5 rounded-2xl bg-canvas p-6 shadow-md md:grid-cols-3">
        <x-form-input label="Jumlah Peserta" name="jumlah_peserta" type="number" min="1" :value="$inquiry->jumlah_peserta ?? 1" data-hitung />
        <x-form-input label="Margin Keuntungan (%)" name="margin_persen" type="number" min="0" max="100" step="0.5" value="15" data-hitung />
        <div class="text-sm text-gray-500">
            Margin wajar: <b>{{ \App\Http\Controllers\Admin\BiayaController::MARGIN_MIN }}% - {{ \App\Http\Controllers\Admin\BiayaController::MARGIN_MAKS }}%</b>.
            Di luar itu harus disetujui Pimpinan.
        </div>
    </div>
 
    {{-- Tabel komponen biaya --}}
    <div class="rounded-2xl bg-canvas p-6 shadow-md">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-bold">Komponen Biaya</h3>
            <button type="button" id="tambah-baris" class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white">+ Tambah Komponen</button>
        </div>
 
        <table class="mt-4 w-full text-sm">
            <thead class="text-left text-gray-500">
                <tr><th class="py-2">Komponen</th><th>Kategori</th><th class="w-20">Qty</th><th class="w-40">Harga Satuan</th><th class="w-36 text-right">Subtotal</th><th class="w-10"></th></tr>
            </thead>
            <tbody id="daftar-rincian">
                {{-- Baris contoh pertama. Baris berikutnya ditambah oleh biaya.js dengan menyalin baris ini --}}
                <tr class="baris-rincian border-t">
                    <td class="py-2 pr-2"><input name="rincian[0][komponen]" required placeholder="Contoh: Sewa bus 40 seat" class="w-full rounded-lg border border-gray-300 px-3 py-2"></td>
                    <td class="pr-2">
                        <select name="rincian[0][kategori]" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                            <option value="transportasi">Transportasi</option>
                            <option value="hotel">Hotel</option>
                            <option value="konsumsi">Konsumsi</option>
                            <option value="tiket_wisata">Tiket Wisata</option>
                            <option value="personel">Personel (TL, medis)</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </td>
                    <td class="pr-2"><input name="rincian[0][qty]" type="number" min="1" value="1" data-hitung class="w-full rounded-lg border border-gray-300 px-3 py-2"></td>
                    <td class="pr-2"><input name="rincian[0][harga_satuan]" type="number" min="0" value="0" data-hitung class="w-full rounded-lg border border-gray-300 px-3 py-2"></td>
                    <td class="subtotal text-right font-semibold">Rp 0</td>
                    <td class="text-right"><button type="button" class="hapus-baris text-red-500" title="Hapus">&times;</button></td>
                </tr>
            </tbody>
        </table>
    </div>
 
    {{-- Ringkasan (diisi otomatis oleh biaya.js) --}}
    <div class="grid gap-5 md:grid-cols-3">
        <div class="rounded-2xl bg-canvas p-5 shadow-md"><p class="text-sm text-gray-500">Total Modal</p><p id="total-modal" class="text-2xl font-bold">Rp 0</p></div>
        <div class="rounded-2xl bg-canvas p-5 shadow-md"><p class="text-sm text-gray-500">Total Harga Jual</p><p id="total-harga" class="text-2xl font-bold">Rp 0</p></div>
        <div class="rounded-2xl bg-canvas p-5 shadow-md"><p class="text-sm text-gray-500">Harga per Orang (perkiraan)</p><p id="harga-orang" class="text-2xl font-bold text-secondary">Rp 0</p></div>
    </div>
 
    <div>
        <label class="mb-2 block text-sm font-semibold">Catatan</label>
        <textarea name="catatan" rows="2" class="w-full rounded-xl border border-gray-300 px-4 py-3"></textarea>
    </div>
 
    <div class="flex gap-3">
        <a href="{{ route('admin.inquiry.show', $inquiry->id) }}" class="rounded-xl bg-white px-6 py-3 font-semibold shadow">Batal</a>
        <button class="rounded-xl bg-secondary px-8 py-3 font-semibold text-white">Simpan Perhitungan</button>
    </div>
</form>
@endsection