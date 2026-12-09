<?php

namespace App\Services;

use App\Models\Komplain;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\SuratOrder;

class KodeGenerator
{
    public static function kodeBooking($kodePaket)
    {
        // Ulangi sampai dapat kode yang belum dipakai
        do {
            $kode = strtoupper($kodePaket) . random_int(1000, 9999);
        } while (Reservasi::where('kode_booking', $kode)->exists());

        return $kode;
    }

    public static function noSuratOrder()
    {
        $awalan = 'SO/' . date('Y/m') . '/';
        $urutan = SuratOrder::where('no_so', 'like', $awalan . '%')->count() + 1;

        return $awalan . str_pad($urutan, 4, '0', STR_PAD_LEFT);
    }

    public static function noPembayaran()
    {
        do {
            $nomor = 'PAY-' . date('Ymd') . '-' . random_int(1000, 9999);
        } while (Pembayaran::where('no_pembayaran', $nomor)->exists());

        return $nomor;
    }

    public static function noTiket()
    {
        $awalan = 'KMP-' . date('Ymd') . '-';
        $urutan = Komplain::where('no_tiket', 'like', $awalan . '%')->count() + 1;

        return $awalan . str_pad($urutan, 3, '0', STR_PAD_LEFT);
    }
}
