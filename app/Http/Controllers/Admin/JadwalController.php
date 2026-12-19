<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\ChecklistH1;
use App\Models\JadwalTour;
use App\Models\JadwalVendor;
use App\Models\LogAktivitas;
use App\Models\PaketWisata;
use App\Models\PembayaranVendor;
use App\Models\Penugasan;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
 
/**
 * [BE] Anggota 4 - Operasional Tour (desain Figma: Operasional Tour, Tambah Jadwal, Detail Operasional)
 * UC8 Menjadwalkan TL & Tim Medis, UC9 Mengecek Kesiapan H-1, pembayaran vendor H-7 s.d. H-1
 */
class JadwalController extends Controller
{
    // GET /admin/jadwal
    public function index(Request $request)
    {
        $query = JadwalTour::with('paket');
 
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
 
        $jadwal = $query->orderByDesc('tanggal_berangkat')->paginate(10)->withQueryString();
        $paketList = PaketWisata::where('status', 'aktif')->orderBy('nama_paket')->get(['id', 'nama_paket', 'kuota_maks', 'durasi_hari']);
        $tourLeader = User::where('role', 'tour_leader')->where('status', 'aktif')->orderBy('nama')->get(['id', 'nama']);
        $filter = $request->only('status');
 
        return view('admin.jadwal.index', compact('jadwal', 'paketList', 'tourLeader', 'filter'));
    }
 
    // POST /admin/jadwal  (modal "Tambah Jadwal Tour")
    public function store(Request $request)
    {
        $data = $request->validate([
            'paket_id' => 'required|exists:paket_wisata,id',
            'tanggal_berangkat' => 'required|date|after:today',
            'tanggal_pulang' => 'required|date|after_or_equal:tanggal_berangkat',
            'jam_berangkat' => 'nullable|date_format:H:i',
            'kuota' => 'required|integer|min:1',
            'user_id' => 'nullable|exists:users,id',
        ], [
            'tanggal_berangkat.after' => 'Tanggal berangkat harus setelah hari ini.',
            'tanggal_pulang.after_or_equal' => 'Tanggal pulang tidak boleh sebelum tanggal berangkat.',
        ]);
 
        try {
            $jadwal = DB::transaction(function () use ($data) {
                $jadwal = JadwalTour::create([
                    'paket_id' => $data['paket_id'],
                    'tanggal_berangkat' => $data['tanggal_berangkat'],
                    'tanggal_pulang' => $data['tanggal_pulang'],
                    'jam_berangkat' => $data['jam_berangkat'] ?? null,
                    'kuota' => $data['kuota'],
                ]);
 
                // Tour leader (kalau dipilih). Trigger database menolak kalau bentrok jadwal.
                if (! empty($data['user_id'])) {
                    Penugasan::create([
                        'jadwal_id' => $jadwal->id,
                        'user_id' => $data['user_id'],
                        'peran' => 'tour_leader',
                        'ditugaskan_oleh' => Auth::id(),
                    ]);
                }
 
                // Siapkan 5 item checklist H-1 (stored procedure di database)
                DB::statement('CALL sp_buat_checklist(?)', [$jadwal->id]);
 
                return $jadwal;
            });
        } catch (QueryException $e) {
            return back()->withInput()->with('error', 'Gagal: tour leader sudah bertugas di tanggal tersebut.');
        }
 
        LogAktivitas::catat('Jadwal Tur Dibuat - ' . $jadwal->paket->nama_paket, 'jadwal_tour', $jadwal->id);
 
        return redirect()->route('admin.jadwal.show', $jadwal->id)->with('sukses', 'Jadwal tour berhasil dibuat.');
    }
 
    // GET /admin/jadwal/{id}
    public function show($id)
    {
        $jadwal = JadwalTour::with(['paket.itinerary', 'reservasi'])->findOrFail($id);
 
        $itinerary = $jadwal->paket->itinerary;
        $penugasan = Penugasan::with('user')->where('jadwal_id', $id)->get();
        $checklist = ChecklistH1::with('pengecek')->where('jadwal_id', $id)->get();
        $jadwalVendor = JadwalVendor::with(['vendor', 'pembayaran'])->where('jadwal_id', $id)->get();
        $laporan = $jadwal->laporan()->with('user')->get();
 
        // Pilihan untuk form
        $personelList = User::whereIn('role', ['tour_leader', 'tim_medis', 'driver', 'media'])
            ->where('status', 'aktif')->orderBy('nama')->get(['id', 'nama', 'role']);
        $vendorList = Vendor::where('status', 'aktif')->orderBy('nama_vendor')->get(['id', 'nama_vendor', 'kategori']);
 
        return view('admin.jadwal.show', compact(
            'jadwal', 'itinerary', 'penugasan', 'checklist', 'jadwalVendor', 'laporan', 'personelList', 'vendorList'
        ));
    }
 
    // PATCH /admin/jadwal/{id}/status
    public function ubahStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:akan_datang,siap_berangkat,berlangsung,selesai,dibatalkan']);
 
        $jadwal = JadwalTour::findOrFail($id);
        $jadwal->update(['status' => $request->status]);
 
        // Reservasi ikut berubah saat tour berangkat / selesai
        if (in_array($request->status, ['berlangsung', 'selesai'])) {
            $jadwal->reservasi()
                ->whereIn('status_reservasi', ['dikonfirmasi', 'berlangsung'])
                ->update(['status_reservasi' => $request->status]);
        }
 
        return back()->with('sukses', 'Status jadwal diubah.');
    }
 
    // POST /admin/jadwal/{id}/checklist  -> buat 5 item checklist (kalau belum ada)
    public function buatChecklist($id)
    {
        DB::statement('CALL sp_buat_checklist(?)', [$id]);
 
        return back()->with('sukses', 'Checklist H-1 disiapkan.');
    }
 
    // PATCH /admin/checklist/{id}  -> centang / batal centang item
    public function ubahChecklist(Request $request, $id)
    {
        $item = ChecklistH1::findOrFail($id);
        $item->update([
            'status' => $item->status === 'lengkap' ? 'belum' : 'lengkap',
            'catatan' => $request->catatan,
            'dicek_oleh' => Auth::id(),
            'dicek_pada' => now(),
        ]);
        // Trigger database: kalau semua item lengkap, jadwal otomatis "siap_berangkat"
 
        return back()->with('sukses', 'Checklist diperbarui.');
    }
 
    // POST /admin/jadwal/{id}/vendor  -> pilih vendor untuk jadwal ini
    public function tambahVendor(Request $request, $id)
    {
        $data = $request->validate([
            'vendor_id' => 'required|exists:vendor,id',
            'layanan' => 'required|max:150',
            'qty' => 'required|integer|min:1',
            'harga_total' => 'required|numeric|min:0',
            'status_booking' => 'required|in:dihubungi,tersedia,tidak_tersedia,terkunci,siap,batal',
        ]);
 
        $data['jadwal_id'] = $id;
        JadwalVendor::create($data);
 
        return back()->with('sukses', 'Vendor ditambahkan ke jadwal.');
    }
 
    // POST /admin/jadwal-vendor/{id}/bayar  -> catat pembayaran ke vendor
    public function bayarVendor(Request $request, $id)
    {
        $jv = JadwalVendor::findOrFail($id);
        $sisa = $jv->harga_total - $jv->sudah_dibayar;
 
        $data = $request->validate([
            'jenis' => 'required|in:dp,pelunasan',
            'jumlah' => 'required|numeric|min:1|max:' . max(1, $sisa),
            'tanggal_bayar' => 'required|date',
            'bukti_transfer' => 'nullable|image|max:2048',
        ], ['jumlah.max' => 'Nominal melebihi sisa tagihan vendor.']);
 
        if ($request->hasFile('bukti_transfer')) {
            $data['bukti_transfer'] = 'storage/' . $request->file('bukti_transfer')->store('bukti-vendor', 'public');
        }
        $data['jadwal_vendor_id'] = $jv->id;
        $data['dicatat_oleh'] = Auth::id();
        PembayaranVendor::create($data);
 
        // Perbarui status bayar vendor
        $jv->update(['status_bayar' => $jv->fresh()->sudah_dibayar >= $jv->harga_total ? 'lunas' : 'dp']);
 
        return back()->with('sukses', 'Pembayaran vendor dicatat.');
    }
}