<?php
 
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\LogAktivitas;
use App\Models\PerhitunganBiaya;
use App\Models\RincianBiaya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
 
/**
 * [BE] Anggota 2 - Perhitungan Biaya Paket (UC3)
 *
 * Rumus:
 *   total_modal     = jumlah (qty x harga_satuan) semua komponen
 *   total_harga     = total_modal + (total_modal x margin%)
 *   harga_per_orang = total_harga / jumlah_peserta (dibulatkan ke atas, kelipatan 500)
 *
 * Kalau margin di luar batas wajar (MARGIN_MIN - MARGIN_MAKS),
 * harga harus disetujui Pimpinan dulu (sesuai activity diagram laporan APSI).
 */
class BiayaController extends Controller
{
    const MARGIN_MIN = 10;
    const MARGIN_MAKS = 30;
 
    // GET /admin/inquiry/{id}/biaya
    public function create($id)
    {
        $inquiry = Inquiry::findOrFail($id);
 
        return view('admin.inquiry.biaya', compact('inquiry'));
    }
 
    // POST /admin/inquiry/{id}/biaya
    public function store(Request $request, $id)
    {
        $inquiry = Inquiry::findOrFail($id);
 
        $request->validate([
            'jumlah_peserta' => 'required|integer|min:1',
            'margin_persen' => 'required|numeric|min:0|max:100',
            'rincian' => 'required|array|min:1',
            'rincian.*.komponen' => 'required|max:100',
            'rincian.*.kategori' => 'required|in:transportasi,hotel,konsumsi,tiket_wisata,personel,lainnya',
            'rincian.*.qty' => 'required|integer|min:1',
            'rincian.*.harga_satuan' => 'required|numeric|min:0',
        ], [
            'rincian.required' => 'Isi minimal satu komponen biaya.',
            'rincian.*.komponen.required' => 'Nama komponen wajib diisi.',
        ]);
 
        // 1. Hitung total modal
        $totalModal = 0;
        foreach ($request->rincian as $r) {
            $totalModal += $r['qty'] * $r['harga_satuan'];
        }
 
        // 2. Hitung harga jual
        $margin = $request->margin_persen;
        $totalHarga = $totalModal + ($totalModal * $margin / 100);
        $hargaPerOrang = ceil($totalHarga / $request->jumlah_peserta / 500) * 500;
 
        // 3. Perlu persetujuan Pimpinan?
        $luarMargin = $margin < self::MARGIN_MIN || $margin > self::MARGIN_MAKS;
 
        DB::transaction(function () use ($request, $inquiry, $totalModal, $margin, $totalHarga, $hargaPerOrang, $luarMargin) {
            $biaya = PerhitunganBiaya::create([
                'inquiry_id' => $inquiry->id,
                'jumlah_peserta' => $request->jumlah_peserta,
                'total_modal' => $totalModal,
                'margin_persen' => $margin,
                'harga_per_orang' => $hargaPerOrang,
                'total_harga' => $hargaPerOrang * $request->jumlah_peserta,
                'luar_margin' => $luarMargin,
                'status_persetujuan' => $luarMargin ? 'menunggu' : 'tidak_perlu',
                'catatan' => $request->catatan,
                'dibuat_oleh' => Auth::id(),
            ]);
 
            foreach ($request->rincian as $r) {
                RincianBiaya::create([
                    'perhitungan_id' => $biaya->id,
                    'komponen' => $r['komponen'],
                    'kategori' => $r['kategori'],
                    'qty' => $r['qty'],
                    'harga_satuan' => $r['harga_satuan'],
                    'subtotal' => $r['qty'] * $r['harga_satuan'],
                ]);
            }
        });
 
        LogAktivitas::catat('Biaya dihitung untuk ' . $inquiry->no_inquiry, 'inquiry', $inquiry->id);
 
        $pesan = $luarMargin
            ? 'Biaya disimpan. Margin di luar batas, menunggu persetujuan Pimpinan.'
            : 'Biaya berhasil dihitung dan disimpan.';
 
        return redirect()->route('admin.inquiry.show', $inquiry->id)->with('sukses', $pesan);
    }
 
    // PATCH /admin/biaya/{id}/setujui  (hanya Pimpinan)
    public function setujui($id)
    {
        return $this->putuskan($id, 'disetujui');
    }
 
    // PATCH /admin/biaya/{id}/tolak  (hanya Pimpinan)
    public function tolak($id)
    {
        return $this->putuskan($id, 'ditolak');
    }
 
    private function putuskan($id, $status)
    {
        $biaya = PerhitunganBiaya::with('inquiry')->findOrFail($id);
        $biaya->update([
            'status_persetujuan' => $status,
            'disetujui_oleh' => Auth::id(),
            'tanggal_persetujuan' => now(),
        ]);
 
        LogAktivitas::catat('Harga ' . $biaya->inquiry->no_inquiry . ' ' . $status . ' Pimpinan', 'perhitungan_biaya', $biaya->id);
 
        return back()->with('sukses', 'Harga ' . $status . '.');
    }
}