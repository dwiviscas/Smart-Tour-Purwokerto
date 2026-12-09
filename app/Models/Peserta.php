<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    protected $table = 'peserta';

    public $timestamps = false;

    protected $fillable = [
        'reservasi_id', 'nama', 'no_hp', 'jenis_kelamin', 'tanggal_lahir', 'catatan_kesehatan',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'reservasi_id');
    }
}
