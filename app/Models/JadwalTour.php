<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/**
 * [BE] Anggota 4 - Model JadwalTour (tabel: jadwal_tour)
 * Jadwal keberangkatan. Dipakai Reservasi (Anggota 3) & Operasional Tour (Anggota 4).
 */
class JadwalTour extends Model
{
    protected $table = 'jadwal_tour';
    const UPDATED_AT = null;
 
    protected $fillable = ['paket_id', 'tanggal_berangkat', 'tanggal_pulang', 'jam_berangkat', 'kuota', 'terisi', 'status'];
 
    protected function casts(): array
    {
        return [
            'tanggal_berangkat' => 'date',
            'tanggal_pulang' => 'date',
        ];
    }
 
    // Sisa kursi, contoh: kuota 40, terisi 12 -> sisa 28
    public function getSisaKuotaAttribute()
    {
        return $this->kuota - $this->terisi;
    }
 
    public function paket()
    {
        return $this->belongsTo(PaketWisata::class, 'paket_id');
    }
 
    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'jadwal_id');
    }
 
    public function penugasan()
    {
        return $this->hasMany(Penugasan::class, 'jadwal_id');
    }
 
    public function jadwalVendor()
    {
        return $this->hasMany(JadwalVendor::class, 'jadwal_id');
    }
 
    public function checklist()
    {
        return $this->hasMany(ChecklistH1::class, 'jadwal_id');
    }
 
    public function laporan()
    {
        return $this->hasMany(LaporanLapangan::class, 'jadwal_id')->latest('created_at');
    }
}