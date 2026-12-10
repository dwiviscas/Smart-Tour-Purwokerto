<?php
 
namespace App\Http\Controllers\Lapangan;
 
use App\Http\Controllers\Controller;
use App\Models\Komplain;
use App\Models\LaporanLapangan;
use App\Models\LogAktivitas;
use App\Models\Penugasan;
use App\Services\KodeGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 
/** [BE] Anggota 4 - Laporan lapangan (UC10) & komplain dari lapangan (UC11) */
class LaporanController extends Controller
{
    // POST /lapangan/jadwal/{id}/laporan
    public function store(Request $request, $id)
    {
        $this->pastikanBertugas($id);
 
        $data = $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:kegiatan,kendala,kejadian,kedatangan',
            'isi_laporan' => 'required',
            'lokasi' => 'nullable|max:150',
            'foto' => 'nullable|image|max:2048',
        ], ['isi_laporan.required' => 'Isi laporan wajib diisi.']);
 
        if ($request->hasFile('foto')) {
            $data['foto'] = 'storage/' . $request->file('foto')->store('laporan', 'public');
        }
        $data['jadwal_id'] = $id;
        $data['user_id'] = Auth::id();
 
        $laporan = LaporanLapangan::create($data);
        LogAktivitas::catat('Laporan lapangan (' . $data['jenis'] . ') dari ' . Auth::user()->nama, 'laporan_lapangan', $laporan->id);
 
        return back()->with('sukses', 'Laporan terkirim.');
    }
 
    // POST /lapangan/jadwal/{id}/komplain
    public function komplain(Request $request, $id)
    {
        $this->pastikanBertugas($id);
 
        $data = $request->validate([
            'pelapor' => 'required|max:100',
            'kategori' => 'required|in:pelayanan,transportasi,hotel,konsumsi,jadwal,lainnya',
            'deskripsi' => 'required',
        ]);
 
        // Komplain dari lapangan selalu disertai laporan lapangan (relasi <<include>> di use case)
        $laporan = LaporanLapangan::create([
            'jadwal_id' => $id,
            'user_id' => Auth::id(),
            'tanggal' => now()->toDateString(),
            'jenis' => 'kejadian',
            'isi_laporan' => 'Komplain dari ' . $data['pelapor'] . ': ' . $data['deskripsi'],
        ]);
 
        $komplain = Komplain::create([
            'no_tiket' => KodeGenerator::noTiket(),
            'jadwal_id' => $id,
            'laporan_id' => $laporan->id,
            'pelapor' => $data['pelapor'],
            'kategori' => $data['kategori'],
            'deskripsi' => $data['deskripsi'],
            'status' => 'terbuka',
            'dicatat_oleh' => Auth::id(),
        ]);
 
        LogAktivitas::catat('Komplain dari lapangan ' . $komplain->no_tiket, 'komplain', $komplain->id);
 
        return back()->with('sukses', 'Komplain tercatat dan diteruskan ke admin.');
    }
 
    private function pastikanBertugas($jadwalId)
    {
        Penugasan::where('jadwal_id', $jadwalId)->where('user_id', Auth::id())->firstOrFail();
    }
}