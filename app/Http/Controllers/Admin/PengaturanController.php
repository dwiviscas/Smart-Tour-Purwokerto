<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Masukan;
use App\Models\PengaturanUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
 
/** [BE] Anggota 1 - Pengaturan (Figma: Pengaturan) */
class PengaturanController extends Controller
{
    // GET /admin/pengaturan
    public function index()
    {
        $user = Auth::user();
        $pengaturan = PengaturanUser::firstOrCreate(['user_id' => $user->id]);
 
        return view('admin.pengaturan', compact('user', 'pengaturan'));
    }
 
    // PUT /admin/pengaturan
    public function update(Request $request)
    {
        $user = Auth::user();
 
        $data = $request->validate([
            'nama' => 'required|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'no_hp' => 'nullable|max:20|unique:users,no_hp,' . $user->id,
            'sandi_lama' => 'nullable|required_with:sandi_baru',
            'sandi_baru' => 'nullable|min:8|confirmed',
            'masukan' => 'nullable|max:1000',
        ], [
            'sandi_baru.min' => 'Kata sandi baru minimal 8 karakter.',
            'sandi_baru.confirmed' => 'Ulangi kata sandi baru tidak sama.',
        ]);
 
        // 1. Profil
        $user->nama = $data['nama'];
        $user->email = $data['email'];
        $user->no_hp = $data['no_hp'];
 
        // 2. Ganti kata sandi (kalau diisi)
        if ($request->filled('sandi_baru')) {
            if (! Hash::check($request->sandi_lama, $user->password)) {
                return back()->with('error', 'Kata sandi lama salah.');
            }
            $user->password = $request->sandi_baru; // otomatis di-hash oleh model User
        }
        $user->save();
 
        // 3. Notifikasi & privasi (checkbox dicentang = 1, tidak = 0)
        PengaturanUser::updateOrCreate(['user_id' => $user->id], [
            'notif_email' => $request->boolean('notif_email'),
            'notif_whatsapp' => $request->boolean('notif_whatsapp'),
            'notif_sistem' => $request->boolean('notif_sistem'),
            'profil_publik' => $request->boolean('profil_publik'),
        ]);
 
        // 4. Bantuan & masukan (kalau diisi)
        if ($request->filled('masukan')) {
            Masukan::create(['user_id' => $user->id, 'isi' => $request->masukan]);
        }
 
        return back()->with('sukses', 'Pengaturan berhasil disimpan.');
    }
}
