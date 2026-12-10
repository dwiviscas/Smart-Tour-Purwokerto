<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Reservasi;
use App\Models\ReservasiTimeline;
use App\Models\SuratOrder;
use App\Services\KodeGenerator;
use Illuminate\Support\Facades\Auth;

class SuratOrderController extends Controller
{
    public function store($id)
    {
        $reservasi = Reservasi::with('suratOrder')->findOrFail($id);

        if ($reservasi->suratOrder) {
            return back()->with('error', 'Surat Order untuk reservasi ini sudah terbit.');
        }

        $so = SuratOrder::create([
            'no_so'            => KodeGenerator::noSuratOrder(),
            'reservasi_id'     => $reservasi->id,
            'tanggal_terbit'   => now()->toDateString(),
            'status'           => 'terbit',
            'diterbitkan_oleh' => Auth::id(),
        ]);

        ReservasiTimeline::create([
            'reservasi_id' => $reservasi->id,
            'keterangan'   => 'Surat Order ' . $so->no_so . ' diterbitkan',
            'oleh'         => Auth::id(),
        ]);

        LogAktivitas::catat('Surat Order ' . $so->no_so . ' terbit', 'surat_order', $so->id);

        return back()->with('sukses', 'Surat Order ' . $so->no_so . ' berhasil diterbitkan.');
    }

    public function cetak($id)
    {
        $so = SuratOrder::with(['reservasi.jadwal.paket.destinasi', 'reservasi.peserta'])->findOrFail($id);

        return view('admin.surat-order.cetak', compact('so'));
    }
}
