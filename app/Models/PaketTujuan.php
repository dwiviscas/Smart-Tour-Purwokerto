<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 2 - Model PaketTujuan (tabel: paket_tujuan) */
class PaketTujuan extends Model
{
    protected $table = 'paket_tujuan';
    public $timestamps = false;
 
    protected $fillable = ['paket_id', 'nama_tujuan', 'urutan'];
 
    public function paket()
    {
        return $this->belongsTo(PaketWisata::class, 'paket_id');
    }
}