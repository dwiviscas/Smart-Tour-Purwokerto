<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    public $timestamps = false; // tabel ini memakai kolom tanggal_bayar sendiri

    protected $fillable = [
        'no_pembayaran', 'reservasi_id', 'jenis', 'metode', 'penyedia', 'jumlah',
        'bukti_transfer', 'status', 'tanggal_bayar', 'diverifikasi_oleh', 'tanggal_verifikasi', 'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'datetime',
            'tanggal_verifikasi' => 'datetime',
        ];
    }

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'reservasi_id');
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}
