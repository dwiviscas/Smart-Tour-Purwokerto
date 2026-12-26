<?php
 
namespace App\Http\Controllers\Api;
 
use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
 
/**
 * [API] Anggota 4 - REST API Pegawai (Tim & Pemandu) (hanya membaca data, mengembalikan JSON)
 *   GET /api/pegawai        -> daftar pegawai
 *   GET /api/pegawai/{id}   -> detail satu pegawai
 *   Contoh filter: /api/pegawai?role=tour_leader
 *   Contoh halaman: /api/pegawai?per_halaman=5&halaman=2
 */
class PegawaiApiController extends Controller
{
    // GET /api/pegawai
    public function index(Request $request)
    {
        // 1. Validasi parameter filter (server-side)
        $validator = Validator::make($request->all(), [
            'cari' => 'nullable|string|max:100',
            'role' => 'nullable|in:pimpinan,admin,tour_leader,tim_medis,driver,media',
            'per_halaman' => 'nullable|integer|min:1|max:50',
            'halaman'     => 'nullable|integer|min:1',
        ], $this->pesanValidasi());
 
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Parameter tidak valid',
                'error'  => $validator->errors(),
            ], 422);
        }
 
        // 2. Ambil data + terapkan filter
        $query = Pegawai::with(['user'])->orderBy('id');
 
        if ($request->filled('cari')) {
            $query->whereHas('user', fn ($q) => $q->where('nama', 'like', '%' . $request->cari . '%'));
        }
        if ($request->filled('role')) {
            $query->whereHas('user', fn ($q) => $q->where('role', $request->role));
        }
 
        // 3. Bagi per halaman (default 10 data per halaman)
        $hasil = $query->paginate((int) $request->input('per_halaman', 10), ['*'], 'halaman');
        $data  = collect($hasil->items())->map(fn ($p) => $this->ringkas($p));
 
        return response()->json([
            'status'  => true,
            'pesan'   => 'Daftar pegawai berhasil diambil',
            'jumlah'  => $data->count(),
            'halaman' => [
                'sekarang'    => $hasil->currentPage(),
                'terakhir'    => $hasil->lastPage(),
                'per_halaman' => $hasil->perPage(),
                'total_data'  => $hasil->total(),
            ],
            'data'    => $data,
        ]);
    }
 
    // GET /api/pegawai/{id}
    public function show($id)
    {
        // id harus berupa angka bulat positif
        $validator = Validator::make(['id' => $id], ['id' => 'integer|min:1'], $this->pesanValidasi());
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan'  => 'ID harus berupa angka',
                'error'  => $validator->errors(),
            ], 422);
        }
 
        $p = Pegawai::with(['user', 'ketersediaan'])->find($id);
 
        if (! $p) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Pegawai dengan ID ' . $id . ' tidak ditemukan',
                'data'   => null,
            ], 404);
        }
 
        return response()->json([
            'status' => true,
            'pesan'  => 'Detail pegawai berhasil diambil',
            'data'   => array_merge($this->ringkas($p), [
                'email'      => $p->user?->email,
                'no_hp'      => $p->user?->no_hp,
                'keahlian'   => $p->keahlian,
                'bahasa'     => $p->bahasa,
                'hari_siap'  => $p->ketersediaan->pluck('hari'),
            ]),
        ]);
    }
 
    // Mengubah satu baris data menjadi array yang rapi untuk JSON
    private function ringkas($p)
    {
        return [
            'id'           => $p->id,
            'nama'         => $p->user?->nama,
            'role'         => $p->user?->role,
            'jabatan'      => $p->jabatan,
            'status_kerja' => $p->status_kerja,
            'rating'       => (float) $p->rating,
            'status_akun'  => $p->user?->status,
        ];
    }
 
    // Pesan error validasi dalam bahasa Indonesia
    private function pesanValidasi()
    {
        return [
            'in'          => 'Nilai :attribute tidak dikenal. Pilihan yang benar: :values',
            'integer'     => ':attribute harus berupa angka bulat',
            'string'      => ':attribute harus berupa teks',
            'min'         => ':attribute minimal :min',
            'max'         => ':attribute maksimal :max',
            'date_format' => ':attribute harus berformat :format',
            'digits'      => ':attribute harus terdiri dari :digits angka',
        ];
    }
}