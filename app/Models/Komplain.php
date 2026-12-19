<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Komplain extends Model
{
    protected $table = 'komplain';

    protected $fillable = [
        'no_tiket', 'reservasi_id', 'jadwal_id', 'laporan_id', 'pelapor', 'kategori', 'deskripsi',
        'pelanggaran_sop', 'tindak_lanjut', 'status', 'dicatat_oleh',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'reservasi_id');
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalTour::class, 'jadwal_id');
    }

    public function laporan()
    {
        return $this->belongsTo(LaporanLapangan::class, 'laporan_id');
    }

    public function sanksi()
    {
        return $this->hasMany(Sanksi::class, 'komplain_id');
    }
}
