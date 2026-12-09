<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 2 - Model PerhitunganBiaya (tabel: perhitungan_biaya) - UC3 */
class PerhitunganBiaya extends Model
{
    protected $table = 'perhitungan_biaya';
    const UPDATED_AT = null;
 
    protected $fillable = [
        'inquiry_id', 'jumlah_peserta', 'total_modal', 'margin_persen', 'harga_per_orang', 'total_harga',
        'luar_margin', 'status_persetujuan', 'disetujui_oleh', 'tanggal_persetujuan', 'catatan', 'dibuat_oleh',
    ];
 
    protected function casts(): array
    {
        return ['tanggal_persetujuan' => 'datetime'];
    }
 
    public function inquiry()
    {
        return $this->belongsTo(Inquiry::class, 'inquiry_id');
    }
 
    public function rincian()
    {
        return $this->hasMany(RincianBiaya::class, 'perhitungan_id');
    }
 
    public function penyetuju()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }
}
