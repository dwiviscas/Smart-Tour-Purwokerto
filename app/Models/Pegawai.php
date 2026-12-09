<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 4 - Model Pegawai (tabel: pegawai) - data tambahan Tim & Pemandu */
class Pegawai extends Model
{
    protected $table = 'pegawai';
    public $timestamps = false;
 
    protected $fillable = ['user_id', 'nik_pegawai', 'jabatan', 'keahlian', 'bahasa', 'status_kerja', 'rating', 'tanggal_masuk'];
 
    protected function casts(): array
    {
        return ['tanggal_masuk' => 'date'];
    }
 
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
 
    public function ketersediaan()
    {
        return $this->hasMany(KetersediaanPegawai::class, 'pegawai_id');
    }
}