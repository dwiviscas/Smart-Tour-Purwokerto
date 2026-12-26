<?php 
  
namespace App\Http\Controllers\Api; 
use App\Http\Controllers\Controller; 
use App\Models\Vendor; 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Validator; 
  
/** 
 * [API] Anggota 2 - REST API Vendor (hanya membaca data, mengembalikan JSON) 
 *   GET /api/vendor        -> daftar vendor 
 *   GET /api/vendor/{id}   -> detail satu vendor 
 *   Contoh filter: /api/vendor?kategori=hotel 
 *   Contoh halaman: /api/vendor?per_halaman=5&halaman=2 
 */ 
class VendorApiController extends Controller 
{ 
    // GET /api/vendor 
    public function index(Request $request) 
    { 
        // 1. Validasi parameter filter (server-side) 
        $validator = Validator::make($request->all(), [ 
            'cari'     => 'nullable|string|max:100', 
            'kategori' => 'nullable|in:transportasi,hotel,restoran,tiket_wisata,lainnya', 
            'status'   => 'nullable|in:aktif,nonaktif', 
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
        $query = Vendor::with([])->orderBy('nama_vendor'); 
  
        if ($request->filled('cari')) { 
            $query->where('nama_vendor', 'like', '%' . $request->cari . '%'); 
        } 
        if ($request->filled('kategori')) { 
            $query->where('kategori', $request->kategori); 
        } 
        if ($request->filled('status')) { 
            $query->where('status', $request->status); 
        } 
  
        // 3. Bagi per halaman (default 10 data per halaman) 
        $hasil = $query->paginate((int) $request->input('per_halaman', 10), ['*'], 'halaman'); 
        $data  = collect($hasil->items())->map(fn ($v) => $this->ringkas($v)); 
  
        return response()->json([ 
            'status'  => true, 
            'pesan'   => 'Daftar vendor berhasil diambil', 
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
  
    // GET /api/vendor/{id} 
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