<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 4 - Model JadwalVendor (tabel: jadwal_vendor) - vendor yang dipakai di satu jadwal */
class JadwalVendor extends Model
{
    protected $table = 'jadwal_vendor';
    const UPDATED_AT = null;
 
    protected $fillable = ['jadwal_id', 'vendor_id', 'layanan', 'qty', 'harga_total', 'status_booking', 'status_bayar'];
 
    // Total yang sudah dibayar ke vendor
    public function getSudahDibayarAttribute()
    {
        return $this->pembayaran()->sum('jumlah');
    }
 
    public function jadwal()
    {
        return $this->belongsTo(JadwalTour::class, 'jadwal_id');
    }
 
    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }
 
    public function pembayaran()
    {
        return $this->hasMany(PembayaranVendor::class, 'jadwal_vendor_id');
    }
}