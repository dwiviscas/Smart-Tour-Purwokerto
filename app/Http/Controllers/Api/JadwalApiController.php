<?php
 
namespace App\Http\Controllers\Api;
 
use App\Http\Controllers\Controller;
use App\Models\JadwalTour;
use Illuminate\Http\Request;
 
/**
 * [API] Anggota 4 - REST API Jadwal Tour (Operasional) (hanya membaca data, mengembalikan JSON)
 *   GET /api/jadwal        -> daftar jadwal tour
 *   GET /api/jadwal/{id}   -> detail satu jadwal tour
 */
class JadwalApiController extends Controller
{
    // GET /api/jadwal
    public function index(Request $request)
    {
        $query = JadwalTour::with(['paket'])->orderBy('tanggal_berangkat');
 
        $data = $query->get()->map(fn ($j) => $this->ringkas($j));
 
        return response()->json([
            'status' => true,
            'pesan'  => 'Daftar jadwal tour berhasil diambil',
            'jumlah' => $data->count(),
            'data'   => $data,
        ]);
    }
 
    // GET /api/jadwal/{id}
    public function show($id)
    {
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
}