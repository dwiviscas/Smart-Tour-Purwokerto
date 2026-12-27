<?php
 
namespace App\Http\Middleware;
 
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 
/**
 * [BE] Anggota 1 - Middleware CekRole
 * Membatasi halaman berdasarkan kolom users.role.
 * Contoh di route: ->middleware('role:admin,pimpinan')
 */
class CekRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // 1. Belum login -> ke halaman login
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu.');
        }
 
        // 2. Role tidak sesuai -> tolak (halaman 403)
        if (! in_array(Auth::user()->role, $roles)) {
            abort(403, 'Anda tidak punya akses ke halaman ini.');
        }
 
        return $next($request);
    }
}
