<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/**
 * [BE] Anggota 4 - Model ChecklistH1 (tabel: checklist_h1) - UC9
 * Trigger database: kalau semua item "lengkap", jadwal otomatis jadi "siap_berangkat".
 */
class ChecklistH1 extends Model
{
    protected $table = 'checklist_h1';
    public $timestamps = false;
 
    protected $fillable = ['jadwal_id', 'item', 'status', 'catatan', 'dicek_oleh', 'dicek_pada'];
 
    protected function casts(): array
    {
        return ['dicek_pada' => 'datetime'];
    }
 
    // Contoh: "perlengkapan_p3k" -> "Perlengkapan P3k"
    public function getNamaItemAttribute()
    {
        return ucwords(str_replace('_', ' ', $this->item));
    }
 
    public function jadwal()
    {
        return $this->belongsTo(JadwalTour::class, 'jadwal_id');
    }
 
    public function pengecek()
    {
        return $this->belongsTo(User::class, 'dicek_oleh');
    }
}