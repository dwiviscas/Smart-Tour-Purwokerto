<?php 
  
namespace App\Http\Controllers\Api; 
  
use App\Http\Controllers\Controller; 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Validator; 
  
/** 
 * [API] Anggota 1 - REST API Ringkasan Keuangan Bulanan (dari view v_keuangan_bulanan) 
 *   GET /api/keuangan           -> pendapatan, pengeluaran, laba per bulan 
 *   GET /api/keuangan/{bulan}   -> satu bulan, contoh /api/keuangan/2026-12 
 *   Contoh filter: /api/keuangan?tahun=2026 
 *   Contoh halaman: /api/keuangan?per_halaman=6&halaman=1 
 */ 
class KeuanganApiController extends Controller 
{ 
    // GET /api/keuangan 
    public function index(Request $request) 
    { 
        $validator = Validator::make($request->all(), [ 
            'tahun' => 'nullable|digits:4', 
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
  
        $query = DB::table('v_keuangan_bulanan')->orderBy('bulan'); 
  
        if ($request->filled('tahun')) { 
            $query->where('bulan', 'like', $request->tahun . '-%'); 
        } 
  
        // Total dihitung dari SEMUA bulan (bukan hanya halaman ini) 
        $semua = (clone $query)->get(); 
  
        $hasil = $query->paginate((int) $request->input('per_halaman', 12), ['*'], 'halaman'); 
        $data  = collect($hasil->items())->map(fn ($b) => $this->ringkas($b)); 
  
        return response()->json([ 
            'status'  => true, 
            'pesan'   => 'Ringkasan keuangan bulanan berhasil diambil', 
            'jumlah'  => $data->count(), 
            'total'   => [ 
                'pendapatan'  => (int) $semua->sum('pendapatan'), 
                'pengeluaran' => (int) $semua->sum('pengeluaran'), 
                'laba_bersih' => (int) $semua->sum('laba_bersih'),
                  ], 
            'halaman' => [ 
                'sekarang'    => $hasil->currentPage(), 
                'terakhir'    => $hasil->lastPage(), 
                'per_halaman' => $hasil->perPage(), 
                'total_data'  => $hasil->total(), 
            ], 
            'data'    => $data, 
        ]); 
    } 
  
    // GET /api/keuangan/{bulan} 
    public function show($bulan) 
    { 
        // format bulan harus TAHUN-BULAN, contoh 2026-12 
        $validator = Validator::make(['bulan' => $bulan], ['bulan' => 'date_format:Y-m'], $this
>pesanValidasi()); 
        if ($validator->fails()) { 
            return response()->json([ 
                'status' => false, 
                'pesan'  => 'Format bulan harus TAHUN-BULAN, contoh 2026-12', 
                'error'  => $validator->errors(), 
            ], 422); 
        } 
  
        $baris = DB::table('v_keuangan_bulanan')->where('bulan', $bulan)->first(); 
  
        if (! $baris) { 
            return response()->json([ 
                'status' => false, 
                'pesan'  => 'Belum ada transaksi pada bulan ' . $bulan, 
                'data'   => null, 
            ], 404); 
        } 
  
        return response()->json([ 
            'status' => true, 
            'pesan'  => 'Ringkasan keuangan bulan ' . $bulan . ' berhasil diambil', 
            'data'   => $this->ringkas($baris), 
        ]); 
    } 
  
    // Mengubah satu baris data menjadi array yang rapi untuk JSON 
    private function ringkas($b) 
    { 
        return [ 
            'bulan'       => $b->bulan, 
            'pendapatan'  => (int) $b->pendapatan, 
            'pengeluaran' => (int) $b->pengeluaran, 
            'laba_bersih' => (int) $b->laba_bersih, 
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