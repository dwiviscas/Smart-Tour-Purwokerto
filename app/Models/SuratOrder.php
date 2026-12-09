<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratOrder extends Model
{
    protected $table = 'surat_order';

    const UPDATED_AT = null;

    protected $fillable = [
        'no_so', 'reservasi_id', 'tanggal_terbit', 'file_pdf', 'status', 'diterbitkan_oleh',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'reservasi_id');
    }
}
