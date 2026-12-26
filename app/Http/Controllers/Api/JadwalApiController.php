<?php
 
namespace App\Http\Controllers\Api;
 
use App\Http\Controllers\Controller;
use App\Models\JadwalTour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
 
/**
 * [API] Anggota 4 - REST API Jadwal Tour (Operasional) (hanya membaca data, mengembalikan JSON)
 *   GET /api/jadwal        -> daftar jadwal tour
 *   GET /api/jadwal/{id}   -> detail satu jadwal tour
 *   Contoh filter: /api/jadwal?status=akan_datang
 *   Contoh halaman: /api/jadwal?per_halaman=5&halaman=2
 */
class JadwalApiController extends Controller
{
    // GET /api/jadwal
    public function index(Request $request)
    {
        // 1. Validasi parameter filter (server-side)
        $validator = Validator::make($request->all(), [
            'status' => 'nullable|in:akan_datang,siap_berangkat,berlangsung,selesai,dibatalkan',
            'dari'   => 'nullable|date_format:Y-m-d',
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
        $query = JadwalTour::with(['paket'])->orderBy('tanggal_berangkat');
 
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('dari')) {
            // contoh: ?dari=2026-12-20 -> jadwal yang berangkat mulai tanggal itu
            $query->where('tanggal_berangkat', '>=', $request->dari);
        }
 
        // 3. Bagi per halaman (default 10 data per halaman)
        $hasil = $query->paginate((int) $request->input('per_halaman', 10), ['*'], 'halaman');
        $data  = collect($hasil->items())->map(fn ($j) => $this->ringkas($j));
 
        return response()->json([
            'status'  => true,
            'pesan'   => 'Daftar jadwal tour berhasil diambil',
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
 
    // GET /api/jadwal/{id}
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
 
        $j = JadwalTour::with(['paket', 'penugasan.user', 'checklist'])->find($id);
 
        if (! $j) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Jadwal tour dengan ID ' . $id . ' tidak ditemukan',
                'data'   => null,
            ], 404);
        }
 
        return response()->json([
            'status' => true,
            'pesan'  => 'Detail jadwal tour berhasil diambil',
            'data'   => array_merge($this->ringkas($j), [
                'tim' => $j->penugasan->map(fn ($t) => [
                    'nama'   => $t->user?->nama,
                    'peran'  => $t->peran,
                    'status' => $t->status,
                ]),
                'checklist_lengkap' => $j->checklist->where('status', 'lengkap')->count() . '/' . $j->checklist->count(),
            ]),
        ]);
    }
 
    // Mengubah satu baris data menjadi array yang rapi untuk JSON
    private function ringkas($j)
    {
        return [
            'id'                => $j->id,
            'paket'             => $j->paket?->nama_paket,
            'tanggal_berangkat' => $j->tanggal_berangkat?->format('Y-m-d'),
            'tanggal_pulang'    => $j->tanggal_pulang?->format('Y-m-d'),
            'jam_berangkat'     => $j->jam_berangkat,
            'kuota'             => $j->kuota,
            'terisi'            => $j->terisi,
            'sisa_kuota'        => $j->sisa_kuota,
            'status'            => $j->status,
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