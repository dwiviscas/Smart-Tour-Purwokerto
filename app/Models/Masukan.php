<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 1 - Model Masukan (tabel: masukan) - menu "Bantuan dan masukan" */
class Masukan extends Model
{
    protected $table = 'masukan';
    const UPDATED_AT = null;
 
    protected $fillable = ['user_id', 'jenis', 'isi', 'status'];
 
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
