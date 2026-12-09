<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 2 - Model PaketFasilitas (tabel: paket_fasilitas) */
class PaketFasilitas extends Model
{
    protected $table = 'paket_fasilitas';
    public $timestamps = false;
 
    protected $fillable = ['paket_id', 'fasilitas'];
 
    public function paket()
    {
        return $this->belongsTo(PaketWisata::class, 'paket_id');
    }
}