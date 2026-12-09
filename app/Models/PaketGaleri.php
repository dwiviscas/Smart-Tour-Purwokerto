<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 2 - Model PaketGaleri (tabel: paket_galeri) */
class PaketGaleri extends Model
{
    protected $table = 'paket_galeri';
    public $timestamps = false;
 
    protected $fillable = ['paket_id', 'gambar', 'keterangan'];
 
    public function paket()
    {
        return $this->belongsTo(PaketWisata::class, 'paket_id');
    }
}