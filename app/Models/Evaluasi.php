<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluasi extends Model
{
    protected $table = 'evaluasi';

    const UPDATED_AT = null;

    protected $fillable = ['jadwal_id', 'reservasi_id', 'jenis', 'skor', 'catatan', 'dicatat_oleh'];

    public function jadwal()
    {
        return $this->belongsTo(JadwalTour::class, 'jadwal_id');
    }
}
