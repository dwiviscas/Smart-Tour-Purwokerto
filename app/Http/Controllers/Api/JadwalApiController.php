<?php
 
namespace App\Http\Controllers\Api;
 
use App\Http\Controllers\Controller;
use App\Models\JadwalTour;
use Illuminate\Http\Request;
 
/**
 * [API] Anggota 4 - REST API Jadwal Tour (Operasional) (hanya membaca data, mengembalikan JSON)
 *   GET /api/jadwal        -> daftar jadwal tour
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