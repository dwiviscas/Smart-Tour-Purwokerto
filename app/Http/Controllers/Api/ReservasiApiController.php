<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReservasiApiController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cari' => 'nullable|string|max:100',
            'status_reservasi' => 'nullable|in:menunggu_konfirmasi,dikonfirmasi,berlangsung,selesai,dibatalkan',
            'status_pembayaran' => 'nullable|in:menunggu_dp,dp_diterima,lunas,terlambat,refund',
            'per_halaman' => 'nullable|integer|min:1|max:50',
            'halaman' => 'nullable|integer|min:1',
        ], $this->pesanValidasi());

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan' => 'Parameter tidak valid',
                'error' => $validator->errors(),
            ], 422);
        }

        $query = Reservasi::with(['jadwal.paket'])->latest();

        if ($request->filled('cari')) {
            $query->where(function ($q) use ($request) {
                $q->where('kode_booking', 'like', '%' . $request->cari . '%')
                    ->orWhere('nama_pemesan', 'like', '%' . $request->cari . '%');
            });
        }

        if ($request->filled('status_reservasi')) {
            $query->where('status_reservasi', $request->status_reservasi);
        }

        if ($request->filled('status_pembayaran')) {
            $query->where('status_pembayaran', $request->status_pembayaran);
        }

        $hasil = $query->paginate(
            (int) $request->input('per_halaman', 10),
            ['*'],
            'halaman'
        );

        $data = collect($hasil->items())->map(fn ($r) => $this->ringkas($r));

        return response()->json([
            'status' => true,
            'pesan' => 'Daftar reservasi berhasil diambil',
            'jumlah' => $data->count(),
            'halaman' => [
                'sekarang' => $hasil->currentPage(),
                'terakhir' => $hasil->lastPage(),
                'per_halaman' => $hasil->perPage(),
                'total_data' => $hasil->total(),
            ],
            'data' => $data,
        ]);
    }

    public function show($id)
    {
        $validator = Validator::make(
            ['id' => $id],
            ['id' => 'integer|min:1'],
            $this->pesanValidasi()
        );

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan' => 'ID harus berupa angka',
                'error' => $validator->errors(),
            ], 422);
        }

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

    private function pesanValidasi()
    {
        return [
            'in' => 'Nilai :attribute tidak dikenal. Pilihan yang benar: :values',
            'integer' => ':attribute harus berupa angka bulat',
            'string' => ':attribute harus berupa teks',
            'min' => ':attribute minimal :min',
            'max' => ':attribute maksimal :max',
            'date_format' => ':attribute harus berformat :format',
            'digits' => ':attribute harus terdiri dari :digits angka',
        ];
    }
}
