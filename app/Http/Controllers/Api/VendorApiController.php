<?php 
  
namespace App\Http\Controllers\Api; 
  
use App\Http\Controllers\Controller; 
use App\Models\Vendor; 
use Illuminate\Http\Request; 
  
/** 
 * [API] Anggota 2 - REST API Vendor (hanya membaca data, mengembalikan JSON) 
 *   GET /api/vendor        -> daftar vendor 
 *   GET /api/vendor/{id}   -> detail satu vendor 
 */ 
class VendorApiController extends Controller 
{ 
    // GET /api/vendor 
    public function index(Request $request) 
    { 
        $query = Vendor::with([])->orderBy('nama_vendor'); 
  
        $data = $query->get()->map(fn ($v) => $this->ringkas($v)); return response()->json([ 
            'status' => true, 
            'pesan'  => 'Daftar vendor berhasil diambil', 
            'jumlah' => $data->count(), 
            'data'   => $data, 
        ]); 
    } 
  
    // GET /api/vendor/{id} 
    public function show($id) 
    { 
        $v = Vendor::with(['kontrak'])->find($id); 
  
        if (! $v) { 
            return response()->json([ 
                'status' => false, 
                'pesan'  => 'Vendor dengan ID ' . $id . ' tidak ditemukan', 
                'data'   => null, 
            ], 404); 
        } 
  
        return response()->json([ 
            'status' => true, 
            'pesan'  => 'Detail vendor berhasil diambil', 
            'data'   => array_merge($this->ringkas($v), [ 
            'email'   => $v->email, 
            'alamat'  => $v->alamat, 
            'kontrak' => $v->kontrak->map(fn ($k) => [ 
                'no_kontrak'      => $k->no_kontrak, 
                'tanggal_mulai'   => $k->tanggal_mulai?->format('Y-m-d'), 
                'tanggal_selesai' => $k->tanggal_selesai?->format('Y-m-d'), 
                'setuju_sop'      => (bool) $k->setuju_sop, 
            ]), 
            ]), 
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