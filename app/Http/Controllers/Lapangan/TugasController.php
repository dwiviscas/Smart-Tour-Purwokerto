<?php
 
namespace App\Http\Controllers\Lapangan;
 
use App\Http\Controllers\Controller;
use App\Models\ChecklistH1;
use App\Models\JadwalTour;
use App\Models\Penugasan;
use Illuminate\Support\Facades\Auth;
 
/** [BE] Anggota 4 - Halaman Tour Leader & Tim Medis: tugas, konfirmasi, checklist H-1 */
class TugasController extends Controller
{
    // GET /lapangan/tugas
    public function index()
    {
        $tugas = Penugasan::with('jadwal.paket')
            ->where('user_id', Auth::id())
            ->get()
            ->sortByDesc(fn ($t) => $t->jadwal->tanggal_berangkat);
 
        // Tandai notifikasi sudah dibaca
        Auth::user()->notifikasi()->where('dibaca', 0)->update(['dibaca' => 1]);
 
        return view('lapangan.tugas', compact('tugas'));
    }
 
    // PATCH /lapangan/penugasan/{id}/konfirmasi
    public function konfirmasi($id)
    {
        $penugasan = Penugasan::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $penugasan->update(['status' => 'dikonfirmasi']);
 
        return back()->with('sukses', 'Tugas dikonfirmasi. Terima kasih!');
    }
 
    // GET /lapangan/jadwal/{id}
    public function show($id)
    {
        // Hanya boleh membuka jadwal yang ditugaskan ke dirinya
        $penugasan = Penugasan::where('jadwal_id', $id)->where('user_id', Auth::id())->firstOrFail();
 
        $jadwal = JadwalTour::with(['paket.itinerary', 'penugasan.user'])->findOrFail($id);
        $checklist = ChecklistH1::where('jadwal_id', $id)->get();
        $laporan = $jadwal->laporan()->with('user')->get();
 
        return view('lapangan.jadwal', compact('jadwal', 'penugasan', 'checklist', 'laporan'));
    }
 
    // PATCH /lapangan/checklist/{id}  -> TL/medis mengonfirmasi item (contoh: P3K siap)
    public function checklist($id)
    {
        $item = ChecklistH1::findOrFail($id);
 
        // Pastikan item ini milik jadwal yang ditugaskan ke user
        Penugasan::where('jadwal_id', $item->jadwal_id)->where('user_id', Auth::id())->firstOrFail();
 
        $item->update([
            'status' => $item->status === 'lengkap' ? 'belum' : 'lengkap',
            'dicek_oleh' => Auth::id(),
            'dicek_pada' => now(),
        ]);
 
        return back()->with('sukses', 'Checklist diperbarui.');
    }
}