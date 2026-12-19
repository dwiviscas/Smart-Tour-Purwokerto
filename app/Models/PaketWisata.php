<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 2 - Model PaketWisata (tabel: paket_wisata) */
class PaketWisata extends Model
{
    protected $table = 'paket_wisata';
 
    protected $fillable = [
        'kode_paket', 'nama_paket', 'destinasi_id', 'kategori_id', 'segmen', 'tipe_paket',
        'deskripsi', 'durasi_hari', 'durasi_malam', 'harga', 'kuota_maks', 'titik_jemput',
        'gambar_utama', 'status', 'dibuat_oleh',
    ];
 
    // Contoh hasil: "2 hari 1 malam"
    public function getDurasiTeksAttribute()
{
        return $this->durasi_hari . ' hari ' . $this->durasi_malam . ' malam';
    }
 
    // ===== Relasi =====
    public function destinasi()
    {
        return $this->belongsTo(Destinasi::class, 'destinasi_id');
    }
 
    public function kategori()
    {
        return $this->belongsTo(KategoriPaket::class, 'kategori_id');
    }
 
    public function galeri()
    {
        return $this->hasMany(PaketGaleri::class, 'paket_id');
    }
 
    public function fasilitas()
    {
        return $this->hasMany(PaketFasilitas::class, 'paket_id');
    }
 
    public function tujuan()
    {
        return $this->hasMany(PaketTujuan::class, 'paket_id')->orderBy('urutan');
    }
 
    public function itinerary()
    {
        return $this->hasMany(Itinerary::class, 'paket_id')->orderBy('hari_ke')->orderBy('urutan');
    }
 
    public function jadwal()
    {
        return $this->hasMany(JadwalTour::class, 'paket_id');
    }
}