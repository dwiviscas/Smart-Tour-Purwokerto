<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\PengeluaranOperasional;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
 
/** [BE] Anggota 1 - Keuangan (Figma: Keuangan) */
class KeuanganController extends Controller
{
    // GET /admin/keuangan?dari=2026-07&sampai=2026-12
    public function index(Request $request)
    {
        // Bawaan: 6 bulan terakhir (format tahun-bulan, contoh 2026-12)
        $dari = $request->get('dari', now()->subMonths(5)->format('Y-m'));
        $sampai = $request->get('sampai', now()->format('Y-m'));
 
        // Pendapatan & pengeluaran per bulan (dari VIEW database v_keuangan_bulanan)
        $grafik = DB::table('v_keuangan_bulanan')
            ->whereBetween('bulan', [$dari, $sampai])
            ->orderBy('bulan')
            ->get();
 
        $total = [
            'total_pendapatan' => $grafik->sum('pendapatan'),
            'total_pengeluaran' => $grafik->sum('pengeluaran'),
            'laba_bersih' => $grafik->sum('laba_bersih'),
        ];
 
        $pengeluaran = PengeluaranOperasional::latest('tanggal')->take(10)->get();
        $filter = ['dari' => $dari, 'sampai' => $sampai];
 
        return view('admin.keuangan', compact('grafik', 'total', 'pengeluaran', 'filter'));
    }
 
    // POST /admin/keuangan/pengeluaran
    public function simpanPengeluaran(Request $request)
    {
        $data = $request->validate([
            'kategori' => 'required|in:honor_personel,perlengkapan,promosi,operasional_kantor,lainnya',
            'keterangan' => 'required|max:255',
            'jumlah' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
        ]);
 
        $data['dicatat_oleh'] = Auth::id();
        $pengeluaran = PengeluaranOperasional::create($data);
 
        LogAktivitas::catat('Pengeluaran dicatat: ' . $data['keterangan'], 'pengeluaran_operasional', $pengeluaran->id);
 
        return back()->with('sukses', 'Pengeluaran berhasil dicatat.');
    }
 
    // PUT /admin/keuangan/pengeluaran/{id}  -> UPDATE (ubah pengeluaran)
    public function ubahPengeluaran(Request $request, $id)
    {
        $pengeluaran = PengeluaranOperasional::findOrFail($id);
 
        $data = $request->validate([
            'kategori' => 'required|in:honor_personel,perlengkapan,promosi,operasional_kantor,lainnya',
            'keterangan' => 'required|max:255',
            'jumlah' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
        ]);
 
        $pengeluaran->update($data);
        LogAktivitas::catat('Pengeluaran diubah: ' . $data['keterangan'], 'pengeluaran_operasional', $pengeluaran->id);
 
        return back()->with('sukses', 'Pengeluaran berhasil diubah.');
    }
 
    // DELETE /admin/keuangan/pengeluaran/{id}  -> DELETE (hapus pengeluaran)
    public function hapusPengeluaran($id)
    {
        $pengeluaran = PengeluaranOperasional::findOrFail($id);
        $keterangan = $pengeluaran->keterangan;
 
        $pengeluaran->delete();
        LogAktivitas::catat('Pengeluaran dihapus: ' . $keterangan, 'pengeluaran_operasional', $id);
 
        return back()->with('sukses', 'Pengeluaran berhasil dihapus.');
    }
}
