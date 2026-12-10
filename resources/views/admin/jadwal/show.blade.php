{{-- [FE] Anggota 4 - Detail Operasional Tour (Figma) + Penugasan + Checklist H-1 + Vendor + Laporan --}}
@extends('layouts.admin')
@section('title', $jadwal->paket->nama_paket)
@section('judul', 'Detail Itinerary')
@section('subjudul', $jadwal->paket->nama_paket . ' - ' . $jadwal->tanggal_berangkat->format('d M Y') . ' - ' . $jadwal->terisi . ' Orang')
 
@php $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.'); @endphp
 
@section('content')
{{-- Status jadwal --}}
<div class="flex flex-wrap items-center gap-3">
    <x-badge-status :status="$jadwal->status" class="text-sm" />
    <form action="{{ route('admin.jadwal.status', $jadwal->id) }}" method="POST" class="flex gap-2">
        @csrf @method('PATCH')
        <select name="status" class="rounded-xl border border-gray-300 px-3 py-2 text-sm">
            @foreach (['akan_datang' => 'Akan Datang', 'siap_berangkat' => 'Siap Berangkat', 'berlangsung' => 'Berlangsung', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $nilai => $teks)
                <option value="{{ $nilai }}" @selected($jadwal->status === $nilai)>{{ $teks }}</option>
            @endforeach
        </select>
        <button class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-white">Ubah Status</button>
    </form>
    <span class="ml-auto text-sm text-gray-500">{{ $jadwal->tanggal_berangkat->format('d M Y') }} - {{ $jadwal->tanggal_pulang->format('d M Y') }} &middot; jam {{ $jadwal->jam_berangkat ? substr($jadwal->jam_berangkat, 0, 5) : '-' }}</span>
</div>
 
<div class="mt-6 grid gap-6 md:grid-cols-3">
    {{-- ===== ITINERARY PER HARI ===== --}}
    <div class="rounded-2xl bg-canvas p-6 shadow-md md:col-span-2">
        <h3 class="text-lg font-bold">Itinerary</h3>
        @forelse ($itinerary->groupBy('hari_ke') as $hari => $kegiatan)
            <p class="mt-4 font-bold text-secondary">Hari {{ $hari }} - {{ $jadwal->tanggal_berangkat->copy()->addDays($hari - 1)->format('d M Y') }}</p>
            <ol class="mt-2 space-y-2 border-l-2 border-secondary/30 pl-5">
                @foreach ($kegiatan as $k)
                    <li><span class="text-sm text-gray-400">{{ $k->jam ? substr($k->jam, 0, 5) : '' }}</span> <span class="font-semibold">{{ $k->judul }}</span> <span class="text-sm text-gray-500">{{ $k->lokasi }}</span></li>
                @endforeach
            </ol>
        @empty
            <p class="mt-3 text-sm text-gray-500">Itinerary belum diisi di menu Paket Wisata.</p>
        @endforelse
    </div>
 
    {{-- ===== PENUGASAN ===== --}}
    <div class="rounded-2xl bg-canvas p-6 shadow-md">
        <h3 class="text-lg font-bold">Penugasan</h3>
        @forelse ($penugasan as $p)
            <div class="mt-3 flex items-center justify-between rounded-xl bg-white px-4 py-2">
                <div>
                    <p class="font-semibold">{{ $p->user->nama }}</p>
                    <p class="text-xs text-gray-500">{{ ucwords(str_replace('_', ' ', $p->peran)) }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <x-badge-status :status="$p->status" />
                    <form action="{{ route('admin.penugasan.destroy', $p->id) }}" method="POST" data-konfirmasi="Hapus penugasan ini?">
                        @csrf @method('DELETE')
                        <button class="text-red-500" title="Hapus"><x-ikon nama="hapus" class="h-4 w-4" /></button>
                    </form>
                </div>
            </div>
        @empty
            <p class="mt-2 text-sm text-gray-500">Belum ada personel.</p>
        @endforelse
 
        <form action="{{ route('admin.penugasan.store') }}" method="POST" class="mt-4 space-y-2">
            @csrf
            <input type="hidden" name="jadwal_id" value="{{ $jadwal->id }}">
            <select name="user_id" required class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm">
                <option value="">- Pilih personel -</option>
                @foreach ($personelList as $orang)
                    <option value="{{ $orang->id }}">{{ $orang->nama }} ({{ $orang->nama_role }})</option>
                @endforeach
            </select>
            <select name="peran" class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm">
                <option value="tour_leader">Tour Leader</option>
                <option value="tim_medis">Tim Medis</option>
                <option value="driver">Driver</option>
                <option value="media">Media</option>
            </select>
            <button class="w-full rounded-xl bg-secondary py-2 text-sm font-semibold text-white">Tugaskan</button>
        </form>
    </div>
</div>
 
<div class="mt-6 grid gap-6 md:grid-cols-2">
    {{-- ===== CHECKLIST H-1 (UC9) ===== --}}
    <div class="rounded-2xl bg-canvas p-6 shadow-md">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-bold">Checklist Kesiapan H-1</h3>
            @if ($checklist->isEmpty())
                <form action="{{ route('admin.checklist.buat', $jadwal->id) }}" method="POST">@csrf
                    <button class="rounded-lg bg-primary px-3 py-1 text-sm font-semibold text-white">Buat Checklist</button>
                </form>
            @else
                <span class="text-sm font-semibold">{{ $checklist->where('status', 'lengkap')->count() }}/{{ $checklist->count() }} lengkap</span>
            @endif
        </div>
        @foreach ($checklist as $c)
            <form action="{{ route('admin.checklist.update', $c->id) }}" method="POST" class="mt-3 flex items-center justify-between rounded-xl bg-white px-4 py-2">
                @csrf @method('PATCH')
                <div>
                    <p class="font-semibold">{{ $c->nama_item }}</p>
                    <p class="text-xs text-gray-500">{{ $c->pengecek ? 'dicek ' . $c->pengecek->nama . ', ' . $c->dicek_pada->format('d M H:i') : 'belum dicek' }}</p>
                </div>
                <button class="flex items-center gap-2">
                    <x-badge-status :status="$c->status" />
                    <span class="text-xs text-secondary">{{ $c->status === 'lengkap' ? 'Batalkan' : 'Tandai lengkap' }}</span>
                </button>
            </form>
        @endforeach
        <p class="mt-3 text-xs text-gray-500">Kalau semua item lengkap, status jadwal otomatis menjadi "Siap Berangkat".</p>
    </div>
 
    {{-- ===== VENDOR & PEMBAYARAN VENDOR ===== --}}
    <div class="rounded-2xl bg-canvas p-6 shadow-md">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-bold">Transportasi, Hotel & Vendor</h3>
            <button type="button" data-modal-buka="modal-vendor" class="rounded-lg bg-primary px-3 py-1 text-sm font-semibold text-white">+ Vendor</button>
        </div>
        @forelse ($jadwalVendor as $jv)
            <div class="mt-3 rounded-xl bg-white px-4 py-3">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-semibold">{{ $jv->vendor->nama_vendor }}</p>
                        <p class="text-xs text-gray-500">{{ $jv->layanan }} &middot; {{ $rp($jv->harga_total) }} &middot; dibayar {{ $rp($jv->sudah_dibayar) }}</p>
                    </div>
                    <div class="flex gap-1">
                        <x-badge-status :status="$jv->status_booking" />
                        <x-badge-status :status="$jv->status_bayar" />
                    </div>
                </div>
                @if ($jv->status_bayar !== 'lunas')
                    <button type="button" data-modal-buka="modal-bayar-{{ $jv->id }}" class="mt-2 text-sm font-semibold text-secondary">Catat pembayaran &gt;</button>
                @endif
            </div>
        @empty
            <p class="mt-2 text-sm text-gray-500">Belum ada vendor untuk jadwal ini.</p>
        @endforelse
    </div>
</div>
 
{{-- ===== LAPORAN LAPANGAN ===== --}}
<div class="mt-6 rounded-2xl bg-canvas p-6 shadow-md">
    <h3 class="text-lg font-bold">Laporan Lapangan</h3>
    @forelse ($laporan as $l)
        <div class="mt-3 rounded-xl bg-white px-4 py-3 text-sm">
            <p><b>{{ $l->user->nama }}</b> &middot; {{ ucfirst($l->jenis) }} &middot; {{ $l->tanggal->format('d M Y') }} {{ $l->lokasi ? '· ' . $l->lokasi : '' }}</p>
            <p class="mt-1 text-gray-600">{{ $l->isi_laporan }}</p>
            @if ($l->foto) <a href="{{ asset($l->foto) }}" target="_blank" class="text-xs font-semibold text-secondary">Lihat foto</a> @endif
        </div>
    @empty
        <p class="mt-2 text-sm text-gray-500">Belum ada laporan dari tour leader / tim medis.</p>
    @endforelse
</div>
 
{{-- ===== MODAL TAMBAH VENDOR KE JADWAL ===== --}}
<x-modal id="modal-vendor" judul="Tambah Vendor ke Jadwal">
    <form action="{{ route('admin.jadwal-vendor.store', $jadwal->id) }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="mb-2 block text-sm font-semibold">Vendor</label>
            <select name="vendor_id" required class="w-full rounded-xl border border-gray-300 px-4 py-3">
                @foreach ($vendorList as $v)
                    <option value="{{ $v->id }}">{{ $v->nama_vendor }} ({{ ucwords(str_replace('_', ' ', $v->kategori)) }})</option>
                @endforeach
            </select>
        </div>
        <x-form-input label="Layanan" name="layanan" placeholder="Contoh: Bus pariwisata 40 seat" />
        <div class="grid gap-4 md:grid-cols-2">
            <x-form-input label="Jumlah (qty)" name="qty" type="number" min="1" value="1" />
            <x-form-input label="Harga Total (Rp)" name="harga_total" type="number" min="0" />
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold">Status Booking</label>
            <select name="status_booking" class="w-full rounded-xl border border-gray-300 px-4 py-3">
                @foreach (['dihubungi' => 'Dihubungi', 'tersedia' => 'Tersedia', 'tidak_tersedia' => 'Tidak Tersedia', 'terkunci' => 'Terkunci', 'siap' => 'Siap'] as $nilai => $teks)
                    <option value="{{ $nilai }}">{{ $teks }}</option>
                @endforeach
            </select>
        </div>
        <button class="w-full rounded-xl bg-secondary py-3 font-semibold text-white">Simpan</button>
    </form>
</x-modal>
 
{{-- ===== MODAL BAYAR VENDOR (H-7 s.d. H-1) ===== --}}
@foreach ($jadwalVendor as $jv)
    <x-modal id="modal-bayar-{{ $jv->id }}" judul="Bayar {{ $jv->vendor->nama_vendor }}">
        <form action="{{ route('admin.pembayaran-vendor.store', $jv->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <p class="rounded-xl bg-canvas p-3 text-sm">Sisa tagihan vendor: <b>{{ $rp($jv->harga_total - $jv->sudah_dibayar) }}</b></p>
            <select name="jenis" class="w-full rounded-xl border border-gray-300 px-4 py-3">
                <option value="dp">DP</option>
                <option value="pelunasan">Pelunasan</option>
            </select>
            <x-form-input label="Jumlah (Rp)" name="jumlah" type="number" min="1" />
            <x-form-input label="Tanggal Bayar" name="tanggal_bayar" type="date" :value="date('Y-m-d')" />
            <div>
                <label class="mb-2 block text-sm font-semibold">Bukti Transfer <span class="font-normal text-gray-400">(opsional)</span></label>
                <input type="file" name="bukti_transfer" accept="image/*" class="w-full text-sm">
            </div>
            <button class="w-full rounded-xl bg-secondary py-3 font-semibold text-white">Simpan Pembayaran</button>
        </form>
    </x-modal>
@endforeach
@endsection