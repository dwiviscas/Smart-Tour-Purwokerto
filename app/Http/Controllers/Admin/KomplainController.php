<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Evaluasi;
use App\Models\JadwalTour;
use App\Models\Komplain;
use App\Models\LogAktivitas;
use App\Models\Reservasi;
use App\Models\Sanksi;
use App\Models\User;
use App\Services\KodeGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 
/** [BE] Anggota 3 - Komplain, sanksi & evaluasi ganda (UC11 Mencatat Komplain & Evaluasi) */
class KomplainController extends Controller
{
    // GET /admin/komplain
    public function index(Request $request)
    {
        $query = Komplain::with(['reservasi', 'jadwal.paket']);
 
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
 
        $komplain = $query->latest()->paginate(10)->withQueryString();
        $filter = $request->only('status');
 
        // Untuk modal "Catat Komplain"
        $reservasiList = Reservasi::latest()->take(50)->get(['id', 'kode_booking', 'nama_pemesan', 'jadwal_id']);
        $jadwalList = JadwalTour::with('paket')->latest('tanggal_berangkat')->take(50)->get();
 
        return view('admin.komplain.index', compact('komplain', 'filter', 'reservasiList', 'jadwalList'));
    }
 
    // POST /admin/komplain
    public function store(Request $request)
    {
        $data = $request->validate([
            'reservasi_id' => 'nullable|exists:reservasi,id',
            'jadwal_id' => 'nullable|exists:jadwal_tour,id',
            'pelapor' => 'required|max:100',
            'kategori' => 'required|in:pelayanan,transportasi,hotel,konsumsi,jadwal,lainnya',
            'deskripsi' => 'required',
        ], ['deskripsi.required' => 'Isi komplain wajib diisi.']);
 
        // Kalau reservasi dipilih tapi jadwal kosong, ambil jadwal dari reservasi
        if (empty($data['jadwal_id']) && ! empty($data['reservasi_id'])) {
            $data['jadwal_id'] = Reservasi::find($data['reservasi_id'])->jadwal_id;
        }
 
        $data['no_tiket'] = KodeGenerator::noTiket();
        $data['status'] = 'terbuka';
        $data['dicatat_oleh'] = Auth::id();
 
        $komplain = Komplain::create($data);
        LogAktivitas::catat('Komplain baru ' . $komplain->no_tiket, 'komplain', $komplain->id);
 
        return redirect()->route('admin.komplain.show', $komplain->id)->with('sukses', 'Komplain dicatat dengan status terbuka.');
    }
 
    // GET /admin/komplain/{id}
    public function show($id)
    {
        $komplain = Komplain::with(['reservasi', 'jadwal.paket', 'laporan.user', 'sanksi.user'])->findOrFail($id);
 
        // Kru yang bertugas di jadwal itu (untuk pilihan sanksi)
        $kruList = $komplain->jadwal_id
            ? User::whereIn('id', function ($q) use ($komplain) {
                $q->select('user_id')->from('penugasan')->where('jadwal_id', $komplain->jadwal_id);
            })->get(['id', 'nama', 'role'])
            : collect();
 
        $evaluasi = $komplain->jadwal_id
            ? Evaluasi::where('jadwal_id', $komplain->jadwal_id)->latest('created_at')->get()
            : collect();
 
        return view('admin.komplain.show', compact('komplain', 'kruList', 'evaluasi'));
    }
 
    // PATCH /admin/komplain/{id}  -> tindak lanjut
    public function update(Request $request, $id)
    {
        $komplain = Komplain::findOrFail($id);
 
        $data = $request->validate([
            'tindak_lanjut' => 'nullable',
            'status' => 'required|in:terbuka,diproses,selesai',
        ]);
        $data['pelanggaran_sop'] = $request->boolean('pelanggaran_sop');
 
        $komplain->update($data);
 
        return back()->with('sukses', 'Tindak lanjut komplain disimpan.');
    }
 
    // DELETE /admin/komplain/{id}  -> hapus komplain (misalnya salah catat)
    public function destroy($id)
    {
        $komplain = Komplain::withCount('sanksi')->findOrFail($id);
 
        // Komplain yang sudah ada sanksinya tidak boleh dihapus (jadi bukti keputusan Pimpinan)
        if ($komplain->sanksi_count > 0) {
            return back()->with('error', 'Komplain ini sudah punya sanksi, jadi tidak bisa dihapus.');
        }
 
        $noTiket = $komplain->no_tiket;
        $komplain->delete();
        LogAktivitas::catat('Komplain dihapus: ' . $noTiket, 'komplain', $id);
 
        return redirect()->route('admin.komplain.index')->with('sukses', 'Komplain ' . $noTiket . ' dihapus.');
    }
 
    // POST /admin/komplain/{id}/sanksi  (hanya Pimpinan)
    public function sanksi(Request $request, $id)
    {
        $komplain = Komplain::findOrFail($id);
 
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'jenis_sanksi' => 'required|in:teguran_lisan,teguran_tertulis,potong_honor,skorsing,diberhentikan',
            'keterangan' => 'nullable',
        ]);
 
        $data['komplain_id'] = $komplain->id;
        $data['diputuskan_oleh'] = Auth::id();
        $data['tanggal'] = now()->toDateString();
        Sanksi::create($data);
 
        LogAktivitas::catat('Sanksi dicatat untuk komplain ' . $komplain->no_tiket, 'sanksi', $komplain->id);
 
        return back()->with('sukses', 'Sanksi dicatat.');
    }
 
    // POST /admin/jadwal/{id}/evaluasi  -> evaluasi ganda pasca-tur
    public function evaluasi(Request $request, $id)
    {
        $jadwal = JadwalTour::findOrFail($id);
 
        $data = $request->validate([
            'jenis' => 'required|in:internal_tim,panitia_pemesan',
            'skor' => 'required|integer|min:1|max:5',
            'catatan' => 'nullable',
            'reservasi_id' => 'nullable|exists:reservasi,id',
        ]);
 
        $data['jadwal_id'] = $jadwal->id;
        $data['dicatat_oleh'] = Auth::id();
        Evaluasi::create($data);
 
        return back()->with('sukses', 'Evaluasi disimpan.');
    }
}