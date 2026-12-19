<?php
 
namespace App\Models;
 
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
 
/**
 * [BE] Anggota 1 - Model User (tabel: users)
 * Semua pengguna sistem: pimpinan, admin, tour_leader, tim_medis, driver, media.
 */
class User extends Authenticatable
{
    use Notifiable;
 
    protected $table = 'users';
 
    // Kolom yang boleh diisi lewat User::create([...])
    protected $fillable = ['nama', 'email', 'no_hp', 'password', 'role', 'foto', 'alamat', 'status', 'email_verified_at'];
 
    // Kolom yang disembunyikan
    protected $hidden = ['password', 'remember_token'];
 
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // password otomatis di-hash saat disimpan
        ];
    }
 
    // Contoh: "tour_leader" -> "Tour Leader"
    public function getNamaRoleAttribute()
    {
        return ucwords(str_replace('_', ' ', $this->role));
    }
 
    // ===== Relasi =====
    public function pegawai()
    {
        return $this->hasOne(Pegawai::class, 'user_id');
    }
 
    public function pengaturan()
    {
        return $this->hasOne(PengaturanUser::class, 'user_id');
    }
 
    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'user_id');
    }
 
    public function penugasan()
    {
        return $this->hasMany(Penugasan::class, 'user_id');
    }
}
