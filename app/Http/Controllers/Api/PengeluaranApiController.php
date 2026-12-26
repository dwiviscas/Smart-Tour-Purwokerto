<?php 
  
namespace App\Http\Controllers\Api; 
  
use App\Http\Controllers\Controller; 
use App\Models\PengeluaranOperasional; 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Validator; 
  
/** 
 * [API] Anggota 1 - REST API Pengeluaran Operasional (hanya membaca data, mengembalikan JSON) 
 *   GET /api/pengeluaran        -> daftar pengeluaran operasional 
 *   GET /api/pengeluaran/{id}   -> detail satu pengeluaran 
 *   Contoh filter: /api/pengeluaran?kategori=promosi&bulan=2026-12 
 *   Contoh halaman: /api/pengeluaran?per_halaman=5&halaman=2 
 */ 
class PengeluaranApiController extends Controller 
{ 
    // GET /api/pengeluaran 
    public function index(Request $request) 
    { 
        // 1. Validasi parameter filter (server-side) 
        $validator = Validator::make($request->all(), [ 
            'kategori' => 'nullable|in:honor_personel,perlengkapan,promosi,operasional_kantor,lainnya', 
            'bulan'    => 'nullable|date_format:Y-m', 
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
        $query = PengeluaranOperasional::with(['jadwal.paket'])->orderByDesc('tanggal'); 
  
        if ($request->filled('kategori')) { 
            $query->where('kategori', $request->kategori); 
        } 
        if ($request->filled('bulan')) { 
            // contoh: ?bulan=2026-12 -> semua pengeluaran bulan Desember 2026 
            $query->where('tanggal', 'like', $request->bulan . '%'); 
        } 
  
        // 3. Bagi per halaman (default 10 data per halaman) 
        $hasil = $query->paginate((int) $request->input('per_halaman', 10), ['*'], 'halaman'); 
        $data  = collect($hasil->items())->map(fn ($p) => $this->ringkas($p)); 
  
        return response()->json([ 
            'status'  => true, 
 'pesan'   => 'Daftar pengeluaran operasional berhasil diambil', 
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
  
    // GET /api/pengeluaran/{id} 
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