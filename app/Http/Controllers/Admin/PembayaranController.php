<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\ReservasiTimeline;
use App\Services\KodeGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    public function store(Request $request, $id)
    {
        $reservasi = Reservasi::findOrFail($id);
        $sisa = $reservasi->sisa_tagihan;

        $request->validate([
            'jenis'          => 'required|in:dp,pelunasan,lunas_langsung',
            'metode'         => 'required|in:transfer_bank,e_wallet,qris,tunai',
            'penyedia'       => 'nullable|max:30',
            'jumlah'         => 'required|numeric|min:1|max:' . max(1, $sisa),
            'bukti_transfer' => 'required|image|max:2048',
        ], [
            'jumlah.min'              => 'Nominal pembayaran tidak boleh nol atau negatif.',
            'jumlah.max'              => 'Nominal melebihi sisa tagihan.',
            'bukti_transfer.required' => 'Bukti transfer wajib diunggah.',
            'bukti_transfer.image'    => 'Bukti transfer harus berupa gambar (jpg/png).',
        ]);

        $path = 'storage/' . $request->file('bukti_transfer')->store('bukti-transfer', 'public');

        $pembayaran = Pembayaran::create([
            'no_pembayaran'  => KodeGenerator::noPembayaran(),
            'reservasi_id'   => $reservasi->id,
            'jenis'          => $request->jenis,
            'metode'         => $request->metode,
            'penyedia'       => $request->penyedia,
            'jumlah'         => $request->jumlah,
            'bukti_transfer' => $path,
            'status'         => 'menunggu',
        ]);

        ReservasiTimeline::create([
            'reservasi_id' => $reservasi->id,
            'keterangan'   => 'Pembayaran ' . strtoupper($request->jenis) . ' dicatat, menunggu verifikasi',
            'oleh'         => Auth::id(),
        ]);

        return back()->with('sukses', 'Pembayaran dicatat. Silakan verifikasi.');
    }

    public function verifikasi($id)
    {
        $pembayaran = Pembayaran::with('reservasi')->findOrFail($id);

        $pembayaran->update([
            'status'             => 'berhasil',
            'diverifikasi_oleh'  => Auth::id(),
            'tanggal_verifikasi' => now(),
        ]);

        LogAktivitas::catat('Pembayaran Berhasil - #' . $pembayaran->reservasi->kode_booking, 'pembayaran', $pembayaran->id);

        return back()->with('sukses', 'Pembayaran diverifikasi.');
    }

    public function cekPelunasan()
    {
        DB::statement('CALL sp_cek_pelunasan()');

        $terlambat = Reservasi::where('status_pembayaran', 'terlambat')->count();

        return back()->with('sukses', 'Pengecekan selesai. ' . $terlambat . ' reservasi terlambat bayar.');
    }
}
