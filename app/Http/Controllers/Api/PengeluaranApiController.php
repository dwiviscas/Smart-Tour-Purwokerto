<?php 
  
namespace App\Http\Controllers\Api; 
  
use App\Http\Controllers\Controller; 
use App\Models\PengeluaranOperasional; 
use Illuminate\Http\Request; 
  
/** 
 * [API] Anggota 1 - REST API Pengeluaran Operasional (hanya membaca data, mengembalikan JSON)
 * *   GET /api/pengeluaran        -> daftar pengeluaran operasional 
 *   GET /api/pengeluaran/{id}   -> detail satu pengeluaran 
 */ 
class PengeluaranApiController extends Controller 
{ 
    // GET /api/pengeluaran 
    public function index(Request $request) 
    { 
        $query = PengeluaranOperasional::with(['jadwal.paket'])->orderByDesc('tanggal'); 
  
        $data = $query->get()->map(fn ($p) => $this->ringkas($p)); 
  
        return response()->json([ 
            'status' => true, 
            'pesan'  => 'Daftar pengeluaran operasional berhasil diambil', 
            'jumlah' => $data->count(), 
            'data'   => $data, 
        ]); 
    } 
  
    // GET /api/pengeluaran/{id} 
    public function show($id) 
    { 
        $p = PengeluaranOperasional::with(['jadwal.paket'])->find($id); 
  
        if (! $p) { 
            return response()->json([ 
                'status' => false, 
                'pesan'  => 'Pengeluaran dengan ID ' . $id . ' tidak ditemukan', 
                'data'   => null, 
            ], 404); 
        } 
  
        return response()->json([ 
            'status' => true, 
            'pesan'  => 'Detail pengeluaran berhasil diambil', 
            'data'   => array_merge($this->ringkas($p), [ 
                'bukti'      => $p->bukti, 
                'dicatat_pada' => $p->created_at?->format('Y-m-d H:i'), 
            ]), 
        ]); 
    } 
  
    // Mengubah satu baris data menjadi array yang rapi untuk JSON 
    private function ringkas($p) 
    { 
        return [ 
            'id'         => $p->id, 
            'tanggal'    => $p->tanggal, 
            'kategori'   => $p->kategori, 
            'keterangan' => $p->keterangan, 
            'jumlah'     => (int) $p->jumlah, 
            'jadwal'     => $p->jadwal?->paket?->nama_paket, 
        ]; 
    } 
} 