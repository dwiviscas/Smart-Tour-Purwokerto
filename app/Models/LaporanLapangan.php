<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 4 - Model LaporanLapangan (tabel: laporan_lapangan) - UC10 */
class LaporanLapangan extends Model
{
    protected $table = 'laporan_lapangan';
    const UPDATED_AT = null;
 
    protected $fillable = ['jadwal_id', 'user_id', 'tanggal', 'jenis', 'isi_laporan', 'lokasi', 'foto'];
 
    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }
 
    public function jadwal()
    {
        return $this->belongsTo(JadwalTour::class, 'jadwal_id');
    }
 
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}