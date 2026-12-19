<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Komplain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * [API] Anggota 3 - REST API Komplain (hanya membaca data, mengembalikan JSON)
 * GET /api/komplain        -> daftar komplain
 * GET /api/komplain/{id}   -> detail satu komplain
 * Contoh filter: /api/komplain?status=terbuka
 */
class KomplainApiController extends Controller
{
    // GET /api/komplain
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cari'     => 'nullable|string|max:100',
            'status'   => 'nullable|in:terbuka,diproses,selesai',
            'kategori' => 'nullable|in:pelayanan,transportasi,hotel,konsumsi,jadwal,lainnya',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Parameter tidak valid',
                'error'  => $validator->errors(),
            ], 422);
        }

        $query = Komplain::with(['reservasi'])->latest();

        if ($request->filled('cari')) {
            $query->where(function ($q) use ($request) {
                $q->where('no_tiket', 'like', '%' . $request->cari . '%')
                  ->orWhere('pelapor', 'like', '%' . $request->cari . '%');
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $data = $query->get()->map(fn ($k) => $this->ringkas($k));

        return response()->json([
            'status' => true,
            'pesan'  => 'Daftar komplain berhasil diambil',
            'jumlah' => $data->count(),
            'data'   => $data,
        ]);
    }

    // GET /api/komplain/{id}
    public function show($id)
    {
        $validator = Validator::make(['id' => $id], ['id' => 'integer|min:1']);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan'  => 'ID harus berupa angka',
                'error'  => $validator->errors(),
            ], 422);
        }

        $k = Komplain::with(['reservasi', 'jadwal.paket', 'sanksi'])->find($id);

        if (! $k) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Komplain dengan ID ' . $id . ' tidak ditemukan',
                'data'   => null,
            ], 404);
        }

        return response()->json([
            'status' => true,
            'pesan'  => 'Detail komplain berhasil diambil',
            'data'   => array_merge($this->ringkas($k), [
                'deskripsi'     => $k->deskripsi,
                'tindak_lanjut' => $k->tindak_lanjut,
                'paket'         => $k->jadwal?->paket?->nama_paket,
                'jumlah_sanksi' => $k->sanksi->count(),
            ]),
        ]);
    }

    // Mengubah satu baris data menjadi array yang rapi untuk JSON
    private function ringkas($k)
    {
        return [
            'id'              => $k->id,
            'no_tiket'        => $k->no_tiket,
            'tanggal'         => $k->created_at?->format('Y-m-d'),
            'pelapor'         => $k->pelapor,
            'kategori'        => $k->kategori,
            'kode_booking'    => $k->reservasi?->kode_booking,
            'pelanggaran_sop' => (bool) $k->pelanggaran_sop,
            'status'          => $k->status,
        ];
    }
}
