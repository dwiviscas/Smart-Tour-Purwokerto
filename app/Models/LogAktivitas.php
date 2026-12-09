<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
 
/**
 * [BE] Anggota 1 - Model LogAktivitas (tabel: log_aktivitas)
 * Tampil di "Aktivitas Terbaru" dashboard admin.
 *
 * Cara pakai di controller mana pun:
 *   LogAktivitas::catat('Reservasi BLI3234 dikonfirmasi', 'reservasi', $reservasi->id);
 */
class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';
    const UPDATED_AT = null;
 
    protected $fillable = ['user_id', 'aktivitas', 'tabel', 'data_id'];
 
    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }
 
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
 
    // Fungsi bantu supaya mencatat log cukup satu baris
    public static function catat($aktivitas, $tabel = null, $dataId = null)
    {
        return self::create([
            'user_id' => Auth::id(),
            'aktivitas' => $aktivitas,
            'tabel' => $tabel,
            'data_id' => $dataId,
        ]);
    }
}
