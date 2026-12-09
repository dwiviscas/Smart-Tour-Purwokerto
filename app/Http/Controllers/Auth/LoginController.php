<?php
 
namespace App\Http\Controllers\Auth;
 
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 
/**
 * [BE] Anggota 1 - LoginController
 * Satu halaman login untuk semua pengguna. Setelah login,
 * pengguna diarahkan ke halaman sesuai role-nya.
 */
class LoginController extends Controller
{
    // GET /  -> arahkan sesuai role
    public function arahkan()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }
 
        $role = Auth::user()->role;
 
        if (in_array($role, ['admin', 'pimpinan'])) {
            return redirect()->route('admin.dashboard');
        }
 
        if (in_array($role, ['tour_leader', 'tim_medis'])) {
            return redirect()->route('lapangan.tugas');
        }
 
        // Role lain (driver, media) belum punya halaman di sistem ini
        Auth::logout();
        return redirect()->route('login')->with('error', 'Akun ini belum punya akses ke sistem.');
    }
 
    // GET /login
    public function form()
    {
        return view('auth.login');
    }
 
    // POST /login
    public function proses(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak benar.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);
 
        $berhasil = Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
            'status' => 'aktif', // akun nonaktif tidak bisa masuk
        ], $request->boolean('remember'));
 
        if (! $berhasil) {
            return back()->withInput()->with('error', 'Email atau kata sandi salah.');
        }
 
        $request->session()->regenerate(); // keamanan: buat ulang sesi
 
        return redirect()->route('beranda');
    }
 
    // POST /logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
 
        return redirect()->route('login')->with('sukses', 'Anda sudah keluar.');
    }
}
