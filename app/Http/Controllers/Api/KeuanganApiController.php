<?php 
  
namespace App\Http\Controllers\Api; 
  
use App\Http\Controllers\Controller; 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB; 
  
/** 
 * [API] Anggota 1 - REST API Ringkasan Keuangan Bulanan (dari view v_keuangan_bulanan) 
 *   GET /api/keuangan           -> pendapatan, pengeluaran, laba per bulan 
 *   GET /api/keuangan/{bulan}   -> satu bulan, contoh /api/keuangan/2026-12 
 */ 
class KeuanganApiController extends Controller 
{ // GET /api/keuangan 
    public function index(Request $request) 
    { 
        $query = DB::table('v_keuangan_bulanan')->orderBy('bulan'); 
  
        $data = $query->get()->map(fn ($b) => $this->ringkas($b)); 
  
        return response()->json([ 
            'status' => true, 
            'pesan'  => 'Ringkasan keuangan bulanan berhasil diambil', 
            'jumlah' => $data->count(), 
            'total'  => [ 
                'pendapatan'  => $data->sum('pendapatan'), 
                'pengeluaran' => $data->sum('pengeluaran'), 
                'laba_bersih' => $data->sum('laba_bersih'), 
            ], 
            'data'   => $data, 
        ]); 
    } 
  
    // GET /api/keuangan/{bulan} 
    public function show($bulan) 
    { 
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
}