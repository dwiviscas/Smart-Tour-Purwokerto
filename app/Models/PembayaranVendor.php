<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 4 - Model PembayaranVendor (tabel: pembayaran_vendor) - bayar vendor H-7 s.d. H-1 */
class PembayaranVendor extends Model
{
    protected $table = 'pembayaran_vendor';
    const UPDATED_AT = null;
 
    protected $fillable = ['jadwal_vendor_id', 'jenis', 'jumlah', 'tanggal_bayar', 'bukti_transfer', 'dicatat_oleh'];
 
    protected function casts(): array
    {
        return ['tanggal_bayar' => 'date'];
    }
 
    public function jadwalVendor()
    {
        return $this->belongsTo(JadwalVendor::class, 'jadwal_vendor_id');
    }
}