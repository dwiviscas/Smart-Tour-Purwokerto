<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Destinasi;
use App\Models\Itinerary;
use App\Models\KategoriPaket;
use App\Models\LogAktivitas;
use App\Models\PaketFasilitas;
use App\Models\PaketTujuan;
use App\Models\PaketWisata;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 
/** [BE] Anggota 2 - Paket Wisata & Itinerary (UC2) - desain Figma: Paket wisata & Detail Paket */
class PaketController extends Controller
{
    // GET /admin/paket
    public function index(Request $request)
    {
        $query = PaketWisata::with('destinasi');
 
        if ($request->filled('cari')) {
            $query->where('nama_paket', 'like', '%' . $request->cari . '%');
        }
 
        $paket = $query->latest()->paginate(9)->withQueryString();
        $destinasi = Destinasi::orderBy('nama')->get(['id', 'nama']);
        $kategori = KategoriPaket::orderBy('nama')->get(['id', 'nama']);
        $filter = $request->only('cari');
 
        return view('admin.paket.index', compact('paket', 'destinasi', 'kategori', 'filter'));
    }
 
    // POST /admin/paket
    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['dibuat_oleh'] = Auth::id();
 
        if ($request->hasFile('gambar_utama')) {
            $data['gambar_utama'] = 'storage/' . $request->file('gambar_utama')->store('paket', 'public');
        }
        $paket = PaketWisata::create($data);
        $this->simpanTujuanFasilitas($paket, $request);
 
        LogAktivitas::catat('Paket baru: ' . $paket->nama_paket, 'paket_wisata', $paket->id);
 
        return redirect()->route('admin.paket.show', $paket->id)->with('sukses', 'Paket berhasil ditambahkan.');
    }
 
    // GET /admin/paket/{id}
    public function show($id)
    {
        $paket = PaketWisata::with(['destinasi', 'kategori', 'tujuan', 'fasilitas', 'itinerary'])->findOrFail($id);
        $destinasi = Destinasi::orderBy('nama')->get(['id', 'nama']);
        $kategori = KategoriPaket::orderBy('nama')->get(['id', 'nama']);
 
        return view('admin.paket.show', compact('paket', 'destinasi', 'kategori'));
    }
 
    // PUT /admin/paket/{id}
    public function update(Request $request, $id)
    {
        $paket = PaketWisata::findOrFail($id);
        $data = $this->validasi($request, $paket->id);
 
        if ($request->hasFile('gambar_utama')) {
            $data['gambar_utama'] = 'storage/' . $request->file('gambar_utama')->store('paket', 'public');
        } else {
            unset($data['gambar_utama']); // jangan hapus gambar lama
        }
 
        $paket->update($data);
        $this->simpanTujuanFasilitas($paket, $request);
 
        return back()->with('sukses', 'Paket berhasil diperbarui.');
    }
 
    // DELETE /admin/paket/{id}
    public function destroy($id)
    {
        $paket = PaketWisata::findOrFail($id);
 
        try {
            $paket->delete();
        } catch (QueryException $e) {
            // Paket yang sudah punya jadwal tidak bisa dihapus -> cukup dinonaktifkan
            $paket->update(['status' => 'nonaktif']);
            return redirect()->route('admin.paket.index')->with('sukses', 'Paket sudah punya jadwal, jadi dinonaktifkan.');
        }
 
        return redirect()->route('admin.paket.index')->with('sukses', 'Paket berhasil dihapus.');
    }
 
    // POST /admin/paket/{id}/itinerary
    public function tambahItinerary(Request $request, $id)
    {
        $paket = PaketWisata::findOrFail($id);
 
        $data = $request->validate([
            'hari_ke' => 'required|integer|min:1|max:' . $paket->durasi_hari,
            'jam' => 'nullable|date_format:H:i',
            'judul' => 'required|max:150',
            'deskripsi' => 'nullable',
            'lokasi' => 'nullable|max:150',
        ]);
 
        $data['paket_id'] = $paket->id;
        $data['urutan'] = $paket->itinerary()->where('hari_ke', $data['hari_ke'])->count() + 1;
        Itinerary::create($data);
 
        return back()->with('sukses', 'Itinerary ditambahkan.');
    }
 
    // DELETE /admin/itinerary/{id}
    public function hapusItinerary($id)
    {
        Itinerary::findOrFail($id)->delete();
 
        return back()->with('sukses', 'Itinerary dihapus.');
    }
 
    // ===== Fungsi bantu =====
 
    private function validasi(Request $request, $idAbaikan = null)
    {
        return $request->validate([
            'kode_paket' => 'required|max:10|unique:paket_wisata,kode_paket' . ($idAbaikan ? ',' . $idAbaikan : ''),
            'nama_paket' => 'required|max:150',
            'destinasi_id' => 'required|exists:destinasi,id',
            'kategori_id' => 'nullable|exists:kategori_paket,id',
            'segmen' => 'required|in:smart_tour,smart_holiday,al_azam,smart_ticketing',
            'tipe_paket' => 'required|in:fixed,open_trip,custom',
            'deskripsi' => 'nullable',
            'durasi_hari' => 'required|integer|min:1',
            'durasi_malam' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'kuota_maks' => 'required|integer|min:1',
            'titik_jemput' => 'nullable|max:150',
            'status' => 'required|in:aktif,nonaktif',
            'gambar_utama' => 'nullable|image|max:2048',
        ], [
            'kode_paket.unique' => 'Kode paket sudah dipakai.',
            'harga.min' => 'Harga tidak boleh negatif.',
        ]);
    }
 
    // Tujuan & fasilitas diketik satu per baris di textarea
    private function simpanTujuanFasilitas(PaketWisata $paket, Request $request)
    {
        $paket->tujuan()->delete();
        $baris = array_filter(array_map('trim', explode("\n", $request->tujuan ?? '')));
        foreach (array_values($baris) as $i => $nama) {
            PaketTujuan::create(['paket_id' => $paket->id, 'nama_tujuan' => $nama, 'urutan' => $i + 1]);
        }
 
        $paket->fasilitas()->delete();
        $baris = array_filter(array_map('trim', explode("\n", $request->fasilitas ?? '')));
        foreach ($baris as $nama) {
            PaketFasilitas::create(['paket_id' => $paket->id, 'fasilitas' => $nama]);
        }
    }
}