<?php
 
namespace App\Http\Controllers\Api;
 
use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use Illuminate\Http\Request;
 
/**
 * [API] Anggota 4 - REST API Pegawai (Tim & Pemandu) (hanya membaca data, mengembalikan JSON)
 *   GET /api/pegawai        -> daftar pegawai
 */
class PegawaiApiController extends Controller
{
    // GET /api/pegawai
    public function index(Request $request)
    {
        $query = Pegawai::with(['user'])->orderBy('id');
 
        $data = $query->get()->map(fn ($p) => $this->ringkas($p));
 
        return response()->json([
            'status' => true,
            'pesan'  => 'Daftar pegawai berhasil diambil',
            'jumlah' => $data->count(),
            'data'   => $data,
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
}