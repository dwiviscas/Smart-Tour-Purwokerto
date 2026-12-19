<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 2 - Model Itinerary (tabel: itinerary) - rencana perjalanan per hari */
class Itinerary extends Model
{
    protected $table = 'itinerary';
    public $timestamps = false;
 
    protected $fillable = ['paket_id', 'hari_ke', 'jam', 'judul', 'deskripsi', 'lokasi', 'latitude', 'longitude', 'urutan'];
    public function paket()
    {
        return $this->belongsTo(PaketWisata::class, 'paket_id');
    }
}