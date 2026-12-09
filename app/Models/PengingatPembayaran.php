<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengingatPembayaran extends Model
{
    protected $table = 'pengingat_pembayaran';

    public $timestamps = false;

    protected $fillable = ['reservasi_id', 'jenis', 'kanal', 'jadwal_kirim', 'status', 'dikirim_pada'];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'reservasi_id');
    }
}
