<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\JadwalTour;
use App\Models\LogAktivitas;
use App\Models\PaketWisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 
/** [BE] Anggota 2 - Inquiry Pelanggan (UC1 Mengelola Inquiry Pelanggan) */
class InquiryController extends Controller
{
    // GET /admin/inquiry
    public function index(Request $request)
    {
        $query = Inquiry::query();
 
        if ($request->filled('cari')) {
            $query->where(function ($q) use ($request) {
                $q->where('no_inquiry', 'like', '%' . $request->cari . '%')
                  ->orWhere('nama_pelanggan', 'like', '%' . $request->cari . '%')
                  ->orWhere('instansi', 'like', '%' . $request->cari . '%');
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('sumber')) {
            $query->where('sumber', $request->sumber);
        }
 
        $inquiry = $query->latest()->paginate(10)->withQueryString();
        $filter = $request->only('cari', 'status', 'sumber');
 
        return view('admin.inquiry.index', compact('inquiry', 'filter'));
    }
 
    // GET /admin/inquiry/create
    public function create()
    {
        $inquiry = null; // form kosong
        $paketList = PaketWisata::where('status', 'aktif')->orderBy('nama_paket')->get(['id', 'nama_paket']);
 
        return view('admin.inquiry.form', compact('inquiry', 'paketList'));
    }
 
    // POST /admin/inquiry
    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['no_inquiry'] = $this->buatNomor();
        $data['admin_id'] = Auth::id();
 
        $inquiry = Inquiry::create($data);
        LogAktivitas::catat('Inquiry baru ' . $inquiry->no_inquiry, 'inquiry', $inquiry->id);
 
        return redirect()->route('admin.inquiry.show', $inquiry->id)->with('sukses', 'Inquiry berhasil dicatat.');
    }
 
    // GET /admin/inquiry/{id}
    public function show($id)
    {
        $inquiry = Inquiry::with(['paket', 'perhitunganBiaya.rincian', 'reservasi'])->findOrFail($id);
 
        // Untuk modal "Buat Reservasi": jadwal yang masih bisa dipesan
        $jadwalList = JadwalTour::with('paket')
            ->where('status', 'akan_datang')
            ->where('tanggal_berangkat', '>', today())
            ->orderBy('tanggal_berangkat')
            ->get();
 
        // Harga per orang yang dipakai: hasil perhitungan yang disetujui / tidak perlu persetujuan
        $biayaTerpakai = $inquiry->perhitunganBiaya->first(fn ($b) => in_array($b->status_persetujuan, ['tidak_perlu', 'disetujui']));
        $hargaDisetujui = $biayaTerpakai->harga_per_orang ?? ($inquiry->paket->harga ?? 0);
 
        return view('admin.inquiry.show', compact('inquiry', 'jadwalList', 'hargaDisetujui'));
    }
 
    // GET /admin/inquiry/{id}/edit
    public function edit($id)
    {
        $inquiry = Inquiry::findOrFail($id);
        $paketList = PaketWisata::where('status', 'aktif')->orderBy('nama_paket')->get(['id', 'nama_paket']);
 
        return view('admin.inquiry.form', compact('inquiry', 'paketList'));
    }
 
    // PUT /admin/inquiry/{id}
    public function update(Request $request, $id)
    {
        $inquiry = Inquiry::findOrFail($id);
        $inquiry->update($this->validasi($request));
 
        return redirect()->route('admin.inquiry.show', $id)->with('sukses', 'Inquiry berhasil diperbarui.');
    }
 
    // PATCH /admin/inquiry/{id}/status
    public function status(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:baru,proposal_dikirim,disetujui,ditolak,follow_up']);
 
        $inquiry = Inquiry::findOrFail($id);
        $inquiry->update(['status' => $request->status]);
 
        return back()->with('sukses', 'Status inquiry diubah.');
    }
 
    // ===== Fungsi bantu =====
 
    private function validasi(Request $request)
    {
        return $request->validate([
            'nama_pelanggan' => 'required|max:100',
            'instansi' => 'nullable|max:150',
            'segmen_pelanggan' => 'required|in:paud_tk_sd,smp_sma,universitas,instansi_pemerintah,korporat,umum',
            'no_hp' => 'required|max:20',
            'email' => 'nullable|email|max:100',
            'sumber' => 'required|in:whatsapp,telepon,kantor,media_sosial,sales,website,e_katalog,atourin',
            'paket_id' => 'nullable|exists:paket_wisata,id',
            'tujuan' => 'nullable|max:150',
            'jumlah_peserta' => 'nullable|integer|min:1',
            'tanggal_rencana' => 'nullable|date',
            'kebutuhan' => 'nullable',
        ], [
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
        ]);
    }
 
    // Contoh hasil: INQ-20261207-001
    private function buatNomor()
    {
        $awalan = 'INQ-' . date('Ymd') . '-';
        $urutan = Inquiry::where('no_inquiry', 'like', $awalan . '%')->count() + 1;
 
        return $awalan . str_pad($urutan, 3, '0', STR_PAD_LEFT);
    }
}