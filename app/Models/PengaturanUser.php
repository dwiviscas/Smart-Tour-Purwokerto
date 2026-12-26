<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 1 - Model PengaturanUser (tabel: pengaturan_user) */
class PengaturanUser extends Model
{
    protected $table = 'pengaturan_user';
    protected $primaryKey = 'user_id';   // primary key-nya bukan "id"
    public $incrementing = false;        // dan bukan auto increment
    const CREATED_AT = null;             // tabel ini hanya punya updated_at
 
    protected $fillable = ['user_id', 'notif_email', 'notif_whatsapp', 'notif_sistem', 'profil_publik', 'bahasa'];
 
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

