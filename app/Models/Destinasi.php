<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 2 - Model Destinasi (tabel: destinasi) - Bali, Bromo, dll */
class Destinasi extends Model
{
    protected $table = 'destinasi';
    public $timestamps = false;
 
    protected $fillable = ['nama', 'provinsi', 'negara', 'deskripsi', 'gambar', 'latitude', 'longitude', 'populer'];
 
    public function paket()
    {
        return $this->hasMany(PaketWisata::class, 'destinasi_id');
    }
}