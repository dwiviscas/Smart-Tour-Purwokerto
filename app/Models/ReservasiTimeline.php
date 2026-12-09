<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservasiTimeline extends Model
{
    protected $table = 'reservasi_timeline';

    const UPDATED_AT = null;

    protected $fillable = ['reservasi_id', 'keterangan', 'oleh'];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'reservasi_id');
    }
}
