<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 2 - Model RincianBiaya (tabel: rincian_biaya) - komponen biaya: bus, hotel, dll */
class RincianBiaya extends Model
{
    protected $table = 'rincian_biaya';
    public $timestamps = false;
 
    protected $fillable = ['perhitungan_id', 'komponen', 'kategori', 'qty', 'harga_satuan', 'subtotal'];
 
    public function perhitungan()
    {
        return $this->belongsTo(PerhitunganBiaya::class, 'perhitungan_id');
    }
}