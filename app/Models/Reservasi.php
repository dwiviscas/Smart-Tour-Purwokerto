<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi';

    protected $fillable = [
        'kode_booking', 'inquiry_id', 'jadwal_id', 'nama_pemesan', 'instansi', 'email', 'no_hp',
        'tipe_perjalanan', 'jumlah_peserta', 'harga_per_orang', 'subtotal', 'biaya_tambahan', 'diskon',
        'total_bayar', 'nominal_dp', 'batas_dp', 'batas_pelunasan', 'status_reservasi', 'status_pembayaran',
        'catatan', 'dikonfirmasi_oleh',
    ];

    protected function casts(): array
    {
        return ['batas_dp' => 'date', 'batas_pelunasan' => 'date'];
    }

    // Total yang sudah dibayar & sudah diverifikasi
    public function getSudahDibayarAttribute()
    {
        return $this->pembayaran()->where('status', 'berhasil')->sum('jumlah');
    }

    // Sisa tagihan
    public function getSisaTagihanAttribute()
    {
        return $this->total_bayar - $this->sudah_dibayar;
    }

    // ===== Relasi =====
    public function inquiry()
    {
        return $this->belongsTo(Inquiry::class, 'inquiry_id');
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalTour::class, 'jadwal_id');
    }

    public function peserta()
    {
        return $this->hasMany(Peserta::class, 'reservasi_id');
    }

    public function timeline()
    {
        return $this->hasMany(ReservasiTimeline::class, 'reservasi_id')->orderBy('created_at');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'reservasi_id');
    }

    public function suratOrder()
    {
        return $this->hasOne(SuratOrder::class, 'reservasi_id');
    }

    public function komplain()
    {
        return $this->hasMany(Komplain::class, 'reservasi_id');
    }
}
