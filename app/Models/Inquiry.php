<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 2 - Model Inquiry (tabel: inquiry) - permintaan pelanggan (UC1) */
class Inquiry extends Model
{
    protected $table = 'inquiry';
 
    protected $fillable = [
        'no_inquiry', 'nama_pelanggan', 'instansi', 'segmen_pelanggan', 'no_hp', 'email', 'sumber',
        'paket_id', 'tujuan', 'jumlah_peserta', 'tanggal_rencana', 'kebutuhan', 'status', 'admin_id',
    ];
 
    protected function casts(): array
    {
        return ['tanggal_rencana' => 'date'];
    }
 
    public function paket()
    {
        return $this->belongsTo(PaketWisata::class, 'paket_id');
    }
 
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
 
    public function perhitunganBiaya()
    {
        return $this->hasMany(PerhitunganBiaya::class, 'inquiry_id')->latest('created_at');
    }
 
    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'inquiry_id');
    }
}