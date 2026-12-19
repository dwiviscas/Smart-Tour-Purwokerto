<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 1 - Model Notifikasi (tabel: notifikasi) */
class Notifikasi extends Model
{
    protected $table = 'notifikasi';
    const UPDATED_AT = null;
 
    protected $fillable = ['user_id', 'judul', 'pesan', 'tipe', 'link', 'dibaca'];
 
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
