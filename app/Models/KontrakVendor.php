<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 2 - Model KontrakVendor (tabel: kontrak_vendor) - kontrak + klausul wajib patuh SOP */
class KontrakVendor extends Model
{
    protected $table = 'kontrak_vendor';
    const UPDATED_AT = null;
 
    protected $fillable = ['vendor_id', 'no_kontrak', 'tanggal_mulai', 'tanggal_selesai', 'setuju_sop', 'file_kontrak', 'file_sop'];
 
    protected function casts(): array
    {
        return ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date'];
    }
 
    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }
}
