{{-- [FE] Anggota 2 - Tambah / Edit Inquiry. $inquiry = null saat tambah --}}
@extends('layouts.admin')
@section('title', $inquiry ? 'Edit Inquiry' : 'Tambah Inquiry')
@section('judul', $inquiry ? 'Edit Inquiry' : 'Tambah Inquiry')
@section('subjudul', 'Catat permintaan pelanggan lengkap dengan segmen produk')
 
@section('content')
<form action="{{ $inquiry ? route('admin.inquiry.update', $inquiry->id) : route('admin.inquiry.store') }}" method="POST"
      class="max-w-4xl space-y-6 rounded-2xl bg-canvas p-8 shadow-md">
    @csrf
    @if ($inquiry) @method('PUT') @endif
 
    <div class="grid gap-5 md:grid-cols-2">
        <x-form-input label="Nama Pelanggan / PIC" name="nama_pelanggan" :value="$inquiry?->nama_pelanggan" placeholder="Contoh: Ibu Sari" />
        <x-form-input label="Instansi" name="instansi" :value="$inquiry?->instansi" placeholder="Contoh: SMP Negeri 1 Purwokerto" />
        <x-form-input label="No. HP / WhatsApp" name="no_hp" :value="$inquiry?->no_hp" />
        <x-form-input label="Email" name="email" type="email" :value="$inquiry?->email" />
 
        <div>
            <label class="mb-2 block text-sm font-semibold">Segmen Pelanggan</label>
            <select name="segmen_pelanggan" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3">
                @foreach (['paud_tk_sd' => 'PAUD / TK / SD', 'smp_sma' => 'SMP / SMA', 'universitas' => 'Universitas', 'instansi_pemerintah' => 'Instansi Pemerintah', 'korporat' => 'Korporat', 'umum' => 'Umum'] as $nilai => $teks)
                    <option value="{{ $nilai }}" @selected(old('segmen_pelanggan', $inquiry?->segmen_pelanggan) === $nilai)>{{ $teks }}</option>
                @endforeach
            </select>
        </div>
 
        <div>
            <label class="mb-2 block text-sm font-semibold">Sumber Inquiry</label>
            <select name="sumber" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3">
@foreach (['whatsapp', 'telepon', 'kantor', 'media_sosial', 'sales', 'website', 'e_katalog', 'atourin'] as $s)
                    <option value="{{ $s }}" @selected(old('sumber', $inquiry?->sumber) === $s)>{{ ucwords(str_replace('_', ' ', $s)) }}</option>
                @endforeach
            </select>
        </div>
 
        <div>
            <label class="mb-2 block text-sm font-semibold">Paket yang diminati</label>
            <select name="paket_id" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3">
                <option value="">- Custom trip (paket khusus) -</option>
                @foreach ($paketList as $p)
                    <option value="{{ $p->id }}" @selected(old('paket_id', $inquiry?->paket_id) == $p->id)>{{ $p->nama_paket }}</option>
                @endforeach
            </select>
        </div>
 
        <x-form-input label="Tujuan" name="tujuan" :value="$inquiry?->tujuan" placeholder="Contoh: Yogyakarta" />
        <x-form-input label="Jumlah Peserta" name="jumlah_peserta" type="number" min="1" :value="$inquiry?->jumlah_peserta" />
        <x-form-input label="Tanggal Rencana" name="tanggal_rencana" type="date" :value="$inquiry?->tanggal_rencana?->format('Y-m-d')" />
    </div>
 
    <div>
        <label class="mb-2 block text-sm font-semibold">Kebutuhan</label>
        <textarea name="kebutuhan" rows="4" class="w-full rounded-xl border border-gray-300 px-4 py-3"
                  placeholder="Contoh: Study tour 1 hari ke Prambanan + outbound">{{ old('kebutuhan', $inquiry?->kebutuhan) }}</textarea>
    </div>
 
    <div class="flex gap-3">
        <a href="{{ route('admin.inquiry.index') }}" class="rounded-xl bg-white px-6 py-3 font-semibold shadow">Batal</a>
        <button class="rounded-xl bg-secondary px-8 py-3 font-semibold text-white">Simpan</button>
    </div>
</form>
@endsection