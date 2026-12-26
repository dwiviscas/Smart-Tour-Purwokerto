<?php 
  
namespace App\Http\Controllers\Api; 
  
use App\Http\Controllers\Controller; 
use App\Models\PaketWisata; 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Validator; 
  
/** 
 * [API] Anggota 2 - REST API Paket Wisata (hanya membaca data, mengembalikan JSON) 
 *   GET /api/paket        -> daftar paket wisata 
 *   GET /api/paket/{id}   -> detail satu paket wisata 
 *   Contoh filter: /api/paket?cari=bali&status=aktif 
 *   Contoh halaman: /api/paket?per_halaman=5&halaman=2 
 */ 
class PaketApiController extends Controller 
{ 
    // GET /api/paket 
    public function index(Request $request) 
    { 
        // 1. Validasi parameter filter (server-side) 
        $validator = Validator::make($request->all(), [ 
            'cari'   => 'nullable|string|max:100', 
            'status' => 'nullable|in:aktif,nonaktif', 
            'segmen' => 'nullable|in:smart_tour,smart_holiday,al_azam,smart_ticketing', 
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
        $query = PaketWisata::with(['destinasi', 'kategori'])->orderBy('nama_paket'); 
  
        if ($request->filled('cari')) { 
            $query->where('nama_paket', 'like', '%' . $request->cari . '%'); 
        } 
        if ($request->filled('status')) { 
            $query->where('status', $request->status); 
        } 
        if ($request->filled('segmen')) { 
            $query->where('segmen', $request->segmen); 
        } 
  
        // 3. Bagi per halaman (default 10 data per halaman) 
        $hasil = $query->paginate((int) $request->input('per_halaman', 10), ['*'], 'halaman'); 
        $data  = collect($hasil->items())->map(fn ($p) => $this->ringkas($p)); 
  
        return response()->json([ 
            'status'  => true, 
            'pesan'   => 'Daftar paket wisata berhasil diambil', 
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
  
    // GET /api/paket/{id} 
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
  
        $p = PaketWisata::with(['destinasi', 'kategori', 'itinerary'])->find($id); 
  
        if (! $p) { 
            return response()->json([ 
                'status' => false, 
                'pesan'  => 'Paket wisata dengan ID ' . $id . ' tidak ditemukan', 
                'data'   => null, ], 404); 
        } 
  
        return response()->json([ 
            'status' => true, 
            'pesan'  => 'Detail paket wisata berhasil diambil', 
            'data'   => array_merge($this->ringkas($p), [ 
                'deskripsi'   => $p->deskripsi, 
                'titik_jemput' => $p->titik_jemput, 
                'itinerary'   => $p->itinerary->map(fn ($i) => [ 
                    'hari_ke' => $i->hari_ke, 
                    'jam'     => $i->jam, 
                    'judul'   => $i->judul, 
                    'lokasi'  => $i->lokasi, 
                ]), 
            ]), 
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