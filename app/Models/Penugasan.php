<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/**
 * [BE] Anggota 4 - Model Penugasan (tabel: penugasan)
 * Trigger database otomatis: menolak jadwal bentrok & mengirim notifikasi ke personel.
 */
class Penugasan extends Model
{
    protected $table = 'penugasan';
    const UPDATED_AT = null;
 
    protected $fillable = ['jadwal_id', 'user_id', 'peran', 'status', 'ditugaskan_oleh'];
 
    public function jadwal()
    {
        return $this->belongsTo(JadwalTour::class, 'jadwal_id');
    }
 
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}