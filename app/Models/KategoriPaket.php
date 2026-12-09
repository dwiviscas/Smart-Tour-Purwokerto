<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 2 - Model KategoriPaket (tabel: kategori_paket) - Pantai, Gunung, dll */
class KategoriPaket extends Model
{
    protected $table = 'kategori_paket';
    public $timestamps = false;
 
    protected $fillable = ['nama'];
 
    public function paket()
    {
        return $this->hasMany(PaketWisata::class, 'kategori_id');
    }
}