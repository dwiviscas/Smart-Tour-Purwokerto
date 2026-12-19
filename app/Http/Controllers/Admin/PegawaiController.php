<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\JadwalTour;
use App\Models\LaporanLapangan;
use App\Models\KetersediaanPegawai;
use App\Models\LogAktivitas;
use App\Models\Pegawai;
use App\Models\PengaturanUser;
use App\Models\Penugasan;
use App\Models\Sanksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
 
/** [BE] Anggota 4 - Tim & Pemandu (desain Figma: Tim & Pemandu + Detail Pemandu) */
class PegawaiController extends Controller
{
    const HARI = ['sen' => 'Sen', 'sel' => 'Sel', 'rab' => 'Rab', 'kam' => 'Kam', 'jum' => 'Jum', 'sab' => 'Sab', 'min' => 'Min'];
 
    // GET /admin/pegawai
    public function index(Request $request)
    {
        $query = Pegawai::with('user');
 
        if ($request->filled('cari')) {
            $query->whereHas('user', fn ($q) => $q->where('nama', 'like', '%' . $request->cari . '%'));
        }
 
        $pegawai = $query->paginate(10)->withQueryString();
        $filter = $request->only('cari');
 
        return view('admin.pegawai.index', compact('pegawai', 'filter'));
    }
 
    // POST /admin/pegawai  (modal "Tambah Pegawai")
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|max:100',
            'email' => 'required|email|unique:users,email',
            'no_hp' => 'nullable|max:20|unique:users,no_hp',
            'role' => 'required|in:admin,tour_leader,tim_medis,driver,media',
            'jabatan' => 'required|max:50',
            'keahlian' => 'nullable|max:255',
            'bahasa' => 'nullable|max:100',
            'status_kerja' => 'required|in:tetap,freelance,mahasiswa',
            'hari' => 'nullable|array',
        ], ['email.unique' => 'Email sudah dipakai.']);
 
        DB::transaction(function () use ($data) {
            // 1. Akun login. Kata sandi awal: password (minta pegawai menggantinya)
            $user = User::create([
                'nama' => $data['nama'],
                'email' => $data['email'],
                'no_hp' => $data['no_hp'] ?? null,
                'password' => 'password',
                'role' => $data['role'],
            ]);
            PengaturanUser::create(['user_id' => $user->id]);
 
            // 2. Data pegawai
            $pegawai = Pegawai::create([
                'user_id' => $user->id,
                'jabatan' => $data['jabatan'],
                'keahlian' => $data['keahlian'] ?? null,
                'bahasa' => $data['bahasa'] ?? null,
                'status_kerja' => $data['status_kerja'],
                'tanggal_masuk' => now()->toDateString(),
            ]);
 
            // 3. Hari tersedia
            foreach ($data['hari'] ?? [] as $hari) {
                KetersediaanPegawai::create(['pegawai_id' => $pegawai->id, 'hari' => $hari]);
            }
 
            LogAktivitas::catat('Pegawai baru: ' . $user->nama, 'pegawai', $pegawai->id);
        });
 
        return back()->with('sukses', 'Pegawai ditambahkan. Kata sandi awal: password');
    }
 
    // GET /admin/pegawai/{id}
    public function show($id)
    {
        $pegawai = Pegawai::with(['user', 'ketersediaan'])->findOrFail($id);
 
        $riwayatTugas = Penugasan::with('jadwal.paket')
            ->where('user_id', $pegawai->user_id)
            ->latest('created_at')
            ->get();
 
        $jadwalTersedia = JadwalTour::with('paket')
            ->whereIn('status', ['akan_datang', 'siap_berangkat'])
            ->where('tanggal_berangkat', '>=', today())
            ->orderBy('tanggal_berangkat')
            ->get();
 
        $daftarHari = self::HARI;
 
        return view('admin.pegawai.show', compact('pegawai', 'riwayatTugas', 'jadwalTersedia', 'daftarHari'));
    }
 
    // PUT /admin/pegawai/{id}
    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::with('user')->findOrFail($id);
 
        $data = $request->validate([
            'nama' => 'required|max:100',
            'no_hp' => 'nullable|max:20|unique:users,no_hp,' . $pegawai->user_id,
            'jabatan' => 'required|max:50',
            'keahlian' => 'nullable|max:255',
            'bahasa' => 'nullable|max:100',
            'status_kerja' => 'required|in:tetap,freelance,mahasiswa',
            'status' => 'required|in:aktif,nonaktif',
            'hari' => 'nullable|array',
        ]);
 
        $pegawai->user->update(['nama' => $data['nama'], 'no_hp' => $data['no_hp'], 'status' => $data['status']]);
        $pegawai->update([
            'jabatan' => $data['jabatan'],
            'keahlian' => $data['keahlian'],
            'bahasa' => $data['bahasa'],
            'status_kerja' => $data['status_kerja'],
        ]);
 
        // Ganti semua hari tersedia
        $pegawai->ketersediaan()->delete();
        foreach ($data['hari'] ?? [] as $hari) {
            KetersediaanPegawai::create(['pegawai_id' => $pegawai->id, 'hari' => $hari]);
        }
 
        return back()->with('sukses', 'Data pegawai diperbarui.');
    }
 
    // DELETE /admin/pegawai/{id}  -> hapus pegawai + akun login-nya
    public function destroy($id)
    {
        $pegawai = Pegawai::with('user')->findOrFail($id);
        $userId = $pegawai->user_id;
 
        // 1. Tidak boleh menghapus akun sendiri
        if ($userId == Auth::id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }
 
        // 2. Kalau sudah punya riwayat kerja, jangan dihapus (riwayatnya ikut hilang).
        //    Cukup ubah Status Akun menjadi Nonaktif di form Edit Data.
        $punyaRiwayat = Penugasan::where('user_id', $userId)->exists()
            || LaporanLapangan::where('user_id', $userId)->exists()
            || Sanksi::where('user_id', $userId)->exists();
 
        if ($punyaRiwayat) {
            return back()->with('error', 'Pegawai ini sudah punya riwayat tugas. Ubah Status Akun menjadi Nonaktif saja.');
        }
 
        $nama = $pegawai->user->nama;
 
        DB::transaction(function () use ($pegawai, $userId) {
            $pegawai->delete();                 // hari tersedia ikut terhapus (ON DELETE CASCADE)
            User::where('id', $userId)->delete(); // pengaturan & notifikasi ikut terhapus (CASCADE)
        });
 
        LogAktivitas::catat('Pegawai dihapus: ' . $nama, 'pegawai', $id);
 
        return redirect()->route('admin.pegawai.index')->with('sukses', 'Pegawai ' . $nama . ' dihapus.');
    }
}