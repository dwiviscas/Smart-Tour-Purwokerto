<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 1 - Model PengeluaranOperasional (tabel: pengeluaran_operasional) */
class PengeluaranOperasional extends Model
{
    protected $table = 'pengeluaran_operasional';
    const UPDATED_AT = null;
 
    protected $fillable = ['jadwal_id', 'kategori', 'keterangan', 'jumlah', 'tanggal', 'bukti', 'dicatat_oleh'];
 
    public function jadwal()
    {
        return $this->belongsTo(JadwalTour::class, 'jadwal_id');
    }
}
