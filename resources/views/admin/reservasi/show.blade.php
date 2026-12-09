
@extends('layouts.admin')
@section('title', 'Reservasi #' . $reservasi->kode_booking)
@section('judul', 'Detail Reservasi #' . $reservasi->kode_booking)
@section('subjudul', $reservasi->jadwal->tanggal_berangkat->format('d M Y') . ' - ' . $reservasi->jumlah_peserta . ' Orang - ' . ucfirst($reservasi->tipe_perjalanan))
@php $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.'); @endphp
@section('content')

<div class="flex flex-wrap items-center gap-3">
    <x-badge-status :status="$reservasi->status_reservasi" class="text-sm" />
    <x-badge-status :status="$reservasi->status_pembayaran" class="text-sm" />

    <div class="ml-auto flex flex-wrap gap-3">
        @if ($reservasi->status_reservasi === 'menunggu_konfirmasi')
            <form action="{{ route('admin.reservasi.konfirmasi', $reservasi->id) }}" method="POST">@csrf @method('PATCH')
                <button class="rounded-xl bg-green-600 px-5 py-2 font-semibold text-white">Konfirmasi</button>
            </form>
        @endif

        @if ($reservasi->suratOrder)
            <a href="{{ route('admin.so.cetak', $reservasi->suratOrder->id) }}" target="_blank" class="rounded-xl bg-third px-5 py-2 font-semibold text-white">Cetak SO {{ $reservasi->suratOrder->no_so }}</a>
        @else
            <form action="{{ route('admin.so.store', $reservasi->id) }}" method="POST">@csrf
                <button class="rounded-xl bg-third px-5 py-2 font-semibold text-white">Terbitkan Surat Order</button>
            </form>
        @endif

        <button type="button" data-modal-buka="modal-bayar" class="rounded-xl bg-secondary px-5 py-2 font-semibold text-white">Catat Pembayaran</button>
        <button type="button" data-modal-buka="modal-struk" class="flex items-center gap-2 rounded-xl bg-primary px-5 py-2 font-semibold text-white">
            <x-ikon nama="printer" class="h-4 w-4" /> Cetak Struk
        </button>

        @if (! in_array($reservasi->status_reservasi, ['dibatalkan', 'selesai']))
            <form action="{{ route('admin.reservasi.batal', $reservasi->id) }}" method="POST" data-konfirmasi="Yakin batalkan reservasi ini?">@csrf @method('PATCH')
                <button class="rounded-xl bg-red-50 px-5 py-2 font-semibold text-red-600">Batalkan</button>
            </form>
        @endif
    </div>
</div>

<div class="mt-6 grid gap-6 md:grid-cols-2">
    <div class="space-y-6">

        <div class="rounded-2xl bg-canvas p-6 shadow-md">
            <h3 class="text-lg font-bold">Informasi Pelanggan</h3>
            <p class="mt-3 font-semibold">{{ $reservasi->nama_pemesan }}</p>
            <p class="text-sm text-gray-500">{{ $reservasi->instansi }}</p>
            <p class="text-sm text-gray-500">{{ $reservasi->email }}</p>
            <p class="text-sm text-gray-500">{{ $reservasi->no_hp }}</p>
            @if ($reservasi->inquiry)
                <a href="{{ route('admin.inquiry.show', $reservasi->inquiry_id) }}" class="mt-2 inline-block text-sm font-semibold text-secondary">Inquiry {{ $reservasi->inquiry->no_inquiry }} &gt;</a>
            @endif
        </div>

        <div class="rounded-2xl bg-canvas p-6 shadow-md">
            <h3 class="text-lg font-bold">Detail Paket</h3>
            <p class="mt-3 font-semibold">{{ $reservasi->jadwal->paket->nama_paket }}</p>
            <p class="text-sm text-gray-500">{{ $reservasi->jadwal->tanggal_berangkat->format('d M Y') }} - {{ $reservasi->jadwal->tanggal_pulang->format('d M Y') }} &middot; {{ $reservasi->jumlah_peserta }} orang</p>
            <a href="{{ route('admin.jadwal.show', $reservasi->jadwal_id) }}" class="mt-2 inline-block text-sm font-semibold text-secondary">Lihat jadwal operasional &gt;</a>
        </div>

        <div class="rounded-2xl bg-canvas p-6 shadow-md">
            <h3 class="text-lg font-bold">Rincian Pembayaran</h3>
            <dl class="mt-3 space-y-2 text-sm">
                <div class="flex justify-between"><dt>Total Paket ({{ $rp($reservasi->harga_per_orang) }} x {{ $reservasi->jumlah_peserta }})</dt><dd>{{ $rp($reservasi->subtotal) }}</dd></div>
                <div class="flex justify-between"><dt>Diskon</dt><dd class="text-red-600">-{{ $rp($reservasi->diskon) }}</dd></div>
                <div class="flex justify-between border-t pt-2 text-base font-bold"><dt>Total Pembayaran</dt><dd>{{ $rp($reservasi->total_bayar) }}</dd></div>
                <div class="flex justify-between"><dt>DP minimal</dt><dd>{{ $rp($reservasi->nominal_dp) }} (batas {{ $reservasi->batas_dp?->format('d M Y') ?? '-' }})</dd></div>
                <div class="flex justify-between"><dt>Sudah dibayar</dt><dd class="text-green-600">{{ $rp($sudahDibayar) }}</dd></div>
                <div class="flex justify-between font-semibold"><dt>Sisa tagihan</dt><dd>{{ $rp($reservasi->total_bayar - $sudahDibayar) }}</dd></div>
                <div class="flex justify-between"><dt>Batas pelunasan (H-7)</dt><dd class="font-semibold">{{ $reservasi->batas_pelunasan?->format('d M Y') ?? '-' }}</dd></div>
            </dl>

            <h4 class="mt-5 font-semibold">Riwayat Pembayaran</h4>
            @forelse ($reservasi->pembayaran as $p)
                <div class="mt-2 flex items-center justify-between rounded-xl bg-white px-4 py-2 text-sm">
                    <div>
                        <p class="font-semibold">{{ strtoupper($p->jenis) }} - {{ $rp($p->jumlah) }}</p>
                        <p class="text-xs text-gray-500">{{ $p->no_pembayaran }} &middot; {{ ucwords(str_replace('_', ' ', $p->metode)) }} {{ $p->penyedia }} &middot; {{ $p->tanggal_bayar?->format('d M Y H:i') }}</p>
                        @if ($p->bukti_transfer)
                            <a href="{{ asset($p->bukti_transfer) }}" target="_blank" class="text-xs font-semibold text-secondary">Lihat bukti</a>
                        @endif
                    </div>
                    @if ($p->status === 'menunggu')
                        <form action="{{ route('admin.pembayaran.verifikasi', $p->id) }}" method="POST">@csrf @method('PATCH')
                            <button class="rounded-lg bg-green-600 px-3 py-1 text-xs font-semibold text-white">Verifikasi</button>
                        </form>
                    @else
                        <x-badge-status :status="$p->status" />
                    @endif
                </div>
            @empty
                <p class="mt-2 text-sm text-gray-500">Belum ada pembayaran.</p>
            @endforelse
        </div>
    </div>

    <div class="space-y-6">

        <div class="rounded-2xl bg-canvas p-6 shadow-md">
            <h3 class="text-lg font-bold">Timeline Reservasi</h3>
            <ol class="mt-4 space-y-4 border-l-2 border-secondary/30 pl-6">
                @foreach ($reservasi->timeline as $t)
                    <li class="relative">
                        <span class="absolute -left-[31px] top-1 h-4 w-4 rounded-full bg-secondary"></span>
                        <p class="font-semibold">{{ $t->keterangan }}</p>
                        <p class="text-xs text-gray-500">{{ $t->created_at->format('d M Y - H.i') }}</p>
                    </li>
                @endforeach
            </ol>
        </div>

        <div class="rounded-2xl bg-canvas p-6 shadow-md">
            <h3 class="text-lg font-bold">Peserta</h3>
            <table class="mt-3 w-full text-sm">
                <tr class="text-left text-gray-500"><th class="py-2">No</th><th>Nama</th><th>Kontak</th></tr>
                @foreach ($reservasi->peserta as $i => $p)
                    <tr class="border-t"><td class="py-2">{{ $i + 1 }}</td><td>{{ $p->nama }}</td><td>{{ $p->no_hp ?? '-' }}</td></tr>
                @endforeach
            </table>
        </div>
    </div>
</div>

<x-modal id="modal-bayar" judul="Catat Pembayaran">
    <form action="{{ route('admin.pembayaran.store', $reservasi->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <p class="rounded-xl bg-canvas p-3 text-sm">Sisa tagihan: <b>{{ $rp($reservasi->total_bayar - $sudahDibayar) }}</b></p>
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold">Jenis</label>
                <select name="jenis" class="w-full rounded-xl border border-gray-300 px-4 py-3">
                    <option value="dp">DP</option>
                    <option value="pelunasan">Pelunasan</option>
                    <option value="lunas_langsung">Lunas Langsung</option>
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Metode</label>
                <select name="metode" class="w-full rounded-xl border border-gray-300 px-4 py-3">
                    <option value="transfer_bank">Transfer Bank</option>
                    <option value="e_wallet">E-Wallet</option>
                    <option value="qris">QRIS</option>
                    <option value="tunai">Tunai</option>
                </select>
            </div>
        </div>
        <x-form-input label="Bank / E-Wallet" name="penyedia" placeholder="Contoh: BCA" />
        <x-form-input label="Jumlah (Rp)" name="jumlah" type="number" min="1" :value="(int) min($reservasi->nominal_dp ?: $reservasi->total_bayar, $reservasi->total_bayar - $sudahDibayar)" />
        <div>
            <label class="mb-2 block text-sm font-semibold">Bukti Transfer <span class="font-normal text-gray-400">(jpg/png, maks 2 MB)</span></label>
            <input type="file" name="bukti_transfer" accept="image/*" required class="w-full text-sm">
        </div>
        <button class="w-full rounded-xl bg-secondary py-3 font-semibold text-white">Simpan Pembayaran</button>
    </form>
</x-modal>

<x-modal id="modal-struk" judul="Cetak Struk Reservasi">
    <form action="{{ route('admin.reservasi.struk', $reservasi->id) }}" method="GET" target="_blank" class="space-y-4">
        <p class="text-sm text-gray-600">Struk dibuka di tab baru dalam ukuran kertas <b>58mm</b> (printer thermal). Pilih printer di jendela cetak browser.</p>
        <label class="flex items-center gap-2"><input type="checkbox" name="peserta" value="1" checked> Sertakan Rincian Peserta</label>
        <div class="flex gap-3">
            <button type="button" data-modal-tutup class="flex-1 rounded-xl bg-canvas py-3 font-semibold">Batal</button>
            <button class="flex-1 rounded-xl bg-secondary py-3 font-semibold text-white">Cetak Struk</button>
        </div>
    </form>
</x-modal>
@endsection
