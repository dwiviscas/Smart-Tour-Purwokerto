<?php 
  
namespace App\Http\Controllers\Api; 
  
use App\Http\Controllers\Controller; 
use App\Models\Vendor; 
use Illuminate\Http\Request; 
  
/** 
 * [API] Anggota 2 - REST API Vendor (hanya membaca data, mengembalikan JSON) 
 *   GET /api/vendor        -> daftar vendor 
 */class VendorApiController extends Controller 
{ 
    // GET /api/vendor 
    public function index(Request $request) 
    { 
        $query = Vendor::with([])->orderBy('nama_vendor'); 
  
        $data = $query->get()->map(fn ($v) => $this->ringkas($v)); 
  
        return response()->json([ 
            'status' => true, 
            'pesan'  => 'Daftar vendor berhasil diambil', 
            'jumlah' => $data->count(), 
            'data'   => $data, 
        ]); 
    } 
  
    // Mengubah satu baris data menjadi array yang rapi untuk JSON 
    private function ringkas($v) 
    { 
        return [ 
            'id'            => $v->id, 
            'nama_vendor'   => $v->nama_vendor, 
            'kategori'      => $v->kategori, 
            'kontak_person' => $v->kontak_person, 
            'no_hp'         => $v->no_hp, 
            'kapasitas'     => $v->kapasitas, 
            'status'        => $v->status, 
        ]; 
    } 
} 