<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\DB;
 
/** [BE] Anggota 1 - Dashboard operasional (Figma: Admin 1) - UC12 */
class DashboardController extends Controller
{
    public function index()
    {
        // 1. Angka ringkasan (dari VIEW database v_dashboard_ringkasan)
        $ringkasan = DB::table('v_dashboard_ringkasan')->first();
 
        // 2. Pembayaran yang mendekati / melewati batas H-7
        $jatuhTempo = DB::table('v_pembayaran_jatuh_tempo')->orderBy('sisa_hari')->take(5)->get();
 
        // 3. Kesiapan H-1 untuk jadwal yang akan berangkat
        $kesiapanH1 = DB::table('v_kesiapan_h1')
            ->whereIn('status', ['akan_datang', 'siap_berangkat'])
            ->orderBy('tanggal_berangkat')
            ->take(5)
            ->get();
 
        // 4. "Peringatan & Tindakan"
        $tindakan = [
            'menunggu_konfirmasi' => DB::table('reservasi')->where('status_reservasi', 'menunggu_konfirmasi')->count(),
            'menunggu_verifikasi' => DB::table('pembayaran')->where('status', 'menunggu')->count(),
            'komplain_terbuka'    => $ringkasan->komplain_terbuka ?? 0,
        ];
 
        // 5. Aktivitas terbaru
        $aktivitas = LogAktivitas::with('user')->latest('created_at')->take(5)->get();
 
        // 6. Grafik "Tren Reservasi" 6 bulan terakhir
        $trenReservasi = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->startOfMonth()->subMonths($i);
            $trenReservasi[] = [
                'bulan' => $bulan->format('M'),
                'jumlah' => DB::table('reservasi')
                    ->whereYear('created_at', $bulan->year)
                    ->whereMonth('created_at', $bulan->month)
                    ->count(),
            ];
        }
 
        // 7. Sapaan sesuai jam
        $jam = now()->hour;
        $sapaan = $jam < 11 ? 'Pagi' : ($jam < 15 ? 'Siang' : ($jam < 18 ? 'Sore' : 'Malam'));
 
        return view('admin.dashboard', compact(
            'ringkasan', 'jatuhTempo', 'kesiapanH1', 'tindakan', 'aktivitas', 'trenReservasi', 'sapaan'
        ));
    }
}
