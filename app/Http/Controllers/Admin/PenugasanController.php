<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Penugasan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 
/**
 * [BE] Anggota 4 - Penugasan Tour Leader & Tim Medis (UC8)
 * Trigger database otomatis:
 *  - menolak kalau personel sudah bertugas di tanggal yang bentrok
 *  - mengirim notifikasi ke personel yang ditugaskan
 */
class PenugasanController extends Controller
{
    // POST /admin/penugasan
    public function store(Request $request)
    {
        $data = $request->validate([
            'jadwal_id' => 'required|exists:jadwal_tour,id',
            'user_id' => 'required|exists:users,id',
            'peran' => 'required|in:tour_leader,tim_medis,driver,media',
        ]);
 
        $data['ditugaskan_oleh'] = Auth::id();
 
        try {
            $penugasan = Penugasan::create($data);
        } catch (QueryException $e) {
            // Bentrok jadwal (dari trigger) atau orang yang sama sudah ditugaskan di jadwal ini
            return back()->with('error', 'Gagal menugaskan: personel sudah bertugas di tanggal tersebut.');
        }
 
        LogAktivitas::catat('Penugasan ' . str_replace('_', ' ', $data['peran']), 'penugasan', $penugasan->id);
 
        return back()->with('sukses', 'Personel berhasil ditugaskan dan sudah diberi notifikasi.');
    }
 
    // DELETE /admin/penugasan/{id}
    public function destroy($id)
    {
        Penugasan::findOrFail($id)->delete();
 
        return back()->with('sukses', 'Penugasan dihapus.');
    }
}