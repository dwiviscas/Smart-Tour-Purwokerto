<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class ReservasiApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservasi::with(['jadwal.paket'])->latest();

        $data = $query->get()->map(fn ($r) => $this->ringkas($r));

        return response()->json([
            'status' => true,
            'pesan' => 'Daftar reservasi berhasil diambil',
            'jumlah' => $data->count(),
            'data' => $data,
        ]);
    }

    public function show($id)
    {
        $r = Reservasi::with(['jadwal.paket', 'pembayaran'])->find($id);

        if (! $r) {
            return response()->json([
                'status' => false,
                'pesan' => 'Reservasi dengan ID ' . $id . ' tidak ditemukan',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'status' => true,
            'pesan' => 'Detail reservasi berhasil diambil',
            'data' => array_merge($this->ringkas($r), [
                'sudah_dibayar' => (int) $r->sudah_dibayar,
                'sisa_tagihan' => (int) $r->sisa_tagihan,
                'batas_dp' => $r->batas_dp?->format('Y-m-d'),
                'batas_pelunasan' => $r->batas_pelunasan?->format('Y-m-d'),
            ]),
        ]);
    }

    private function ringkas($r)
    {
        return [
            'id' => $r->id,
            'kode_booking' => $r->kode_booking,
            'nama_pemesan' => $r->nama_pemesan,
            'instansi' => $r->instansi,
            'paket' => $r->jadwal?->paket?->nama_paket,
            'tanggal_berangkat' => $r->jadwal?->tanggal_berangkat?->format('Y-m-d'),
            'jumlah_peserta' => $r->jumlah_peserta,
            'total_bayar' => (int) $r->total_bayar,
            'status_reservasi' => $r->status_reservasi,
            'status_pembayaran' => $r->status_pembayaran,
        ];
    }
}
