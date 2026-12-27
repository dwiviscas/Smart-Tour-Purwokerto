<?php

// Letak file ini: app/Http/Controllers/Auth/LoginController.php
namespace App\Http\Controllers\Auth;

// Memanggil class Controller dasar milik Laravel
use App\Http\Controllers\Controller;
// Request: untuk membaca isian form (email, kata sandi)
use Illuminate\Http\Request;
// Auth: alat bawaan Laravel untuk login, cek login, dan logout
use Illuminate\Support\Facades\Auth;

/**
 * [BE] Anggota 1 - LoginController
 * Satu halaman login untuk semua pengguna. Setelah login,
 * pengguna diarahkan ke halaman sesuai role-nya.
 */
// Class ini mewarisi (extends) Controller, jadi punya semua fitur controller Laravel
class LoginController extends Controller
{
    // ===== FUNGSI 1: GET /  -> arahkan sesuai role =====
    public function arahkan()
    {
        // Auth::check() = apakah pengguna sudah login? Tanda ! artinya "belum"
        if (! Auth::check()) {
            // Belum login -> arahkan ke halaman login (route bernama 'login')
            return redirect()->route('login');
        }

        // Ambil role pengguna yang sedang login (admin, pimpinan, tour_leader, dst.)
        $role = Auth::user()->role;

        // in_array = cek apakah $role ada di dalam daftar [...]
        if (in_array($role, ['admin', 'pimpinan'])) {
            // Admin dan pimpinan masuk ke dashboard
            return redirect()->route('admin.dashboard');
        }

        if (in_array($role, ['tour_leader', 'tim_medis'])) {
            // Tour leader dan tim medis masuk ke halaman tugas lapangan
            return redirect()->route('lapangan.tugas');
        }

        // Role lain (driver, media) belum punya halaman di sistem ini
        // Keluarkan akunnya dari sesi login
        Auth::logout();
        // Kembali ke login, sambil membawa pesan error
        return redirect()->route('login')->with('error', 'Akun ini belum punya akses ke sistem.');
    }

    // ===== FUNGSI 2: GET /login  -> tampilkan halaman login =====
    public function form()
    {
        // Menampilkan file resources/views/auth/login.blade.php
        return view('auth.login');
    }

    // ===== FUNGSI 3: POST /login  -> proses saat tombol Masuk ditekan =====
    public function proses(Request $request)
    {
        // Validasi isian form di sisi server
        $request->validate([
            'email' => 'required|email',   // wajib diisi dan formatnya harus email
            'password' => 'required',      // wajib diisi
        ], [
            // Pesan error versi bahasa Indonesia
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak benar.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // Auth::attempt = coba login dengan data di bawah, hasilnya true/false
        $berhasil = Auth::attempt([
            'email' => $request->email,           // email yang diketik
            'password' => $request->password,     // kata sandi yang diketik (dicocokkan dengan hash)
            'status' => 'aktif',                  // akun nonaktif tidak bisa masuk
        ], $request->boolean('remember'));        // true kalau kotak "Ingat saya" dicentang

        // Kalau login gagal
        if (! $berhasil) {
            // back() = kembali ke form
            // withInput() = email yang tadi diketik tetap terisi
            // with('error', ...) = kirim pesan error untuk ditampilkan
            return back()->withInput()->with('error', 'Email atau kata sandi salah.');
        }

        // Keamanan: buat ulang ID sesi supaya sesi lama tidak bisa dibajak
        $request->session()->regenerate();

        // Login berhasil -> ke 'beranda' (yang menjalankan fungsi arahkan() di atas)
        return redirect()->route('beranda');
    }

    // ===== FUNGSI 4: POST /logout  -> keluar =====
    public function logout(Request $request)
    {
        // Keluarkan pengguna dari login
        Auth::logout();
        // Hapus semua data sesi
        $request->session()->invalidate();
        // Ganti token CSRF dengan yang baru
        $request->session()->regenerateToken();

        // Kembali ke login dengan pesan sukses
        return redirect()->route('login')->with('sukses', 'Anda sudah keluar.');
    }
}