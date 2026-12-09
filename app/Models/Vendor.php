<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 2 - Model Vendor (tabel: vendor) - bus, hotel, restoran, tiket wisata (UC7) */
class Vendor extends Model
{
    protected $table = 'vendor';
 
    protected $fillable = ['nama_vendor', 'kategori', 'kontak_person', 'no_hp', 'email', 'alamat', 'kapasitas', 'keterangan', 'status'];
 
    public function kontrak()
    {
        return $this->hasMany(KontrakVendor::class, 'vendor_id')->latest('tanggal_mulai');
    }
 
    public function jadwalVendor()
    {
        return $this->hasMany(JadwalVendor::class, 'vendor_id');
    }
}