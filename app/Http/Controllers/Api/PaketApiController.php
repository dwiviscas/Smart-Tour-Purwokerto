<?php 
  
namespace App\Http\Controllers\Api; 
  
use App\Http\Controllers\Controller; 
use App\Models\PaketWisata; 
use Illuminate\Http\Request; 
  
/** 
 * [API] Anggota 2 - REST API Paket Wisata (hanya membaca data, mengembalikan JSON) 
 *   GET /api/paket        -> daftar paket wisata 
 */ 
class PaketApiController extends Controller 
{ 
    // GET /api/paket 
    public function index(Request $request) 
    { 
        $query = PaketWisata::with(['destinasi', 'kategori'])->orderBy('nama_paket');
         $data = $query->get()->map(fn ($p) => $this->ringkas($p)); 
  
        return response()->json([ 
            'status' => true, 
            'pesan'  => 'Daftar paket wisata berhasil diambil', 
            'jumlah' => $data->count(), 
            'data'   => $data, 
        ]); 
    } 
  
    // Mengubah satu baris data menjadi array yang rapi untuk JSON 
    private function ringkas($p) 
    { 
        return [ 
            'id'         => $p->id, 
            'kode_paket' => $p->kode_paket, 
            'nama_paket' => $p->nama_paket, 
            'destinasi'  => $p->destinasi?->nama, 
            'kategori'   => $p->kategori?->nama, 
            'segmen'     => $p->segmen, 
            'durasi'     => $p->durasi_teks, 
            'harga'      => (int) $p->harga, 
            'kuota_maks' => $p->kuota_maks, 
            'status'     => $p->status, 
        ]; 
    } 
}