<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
/** [BE] Anggota 4 - Model KetersediaanPegawai (tabel: ketersediaan_pegawai) - "Jadwal Ketersediaan" */
class KetersediaanPegawai extends Model
{
    protected $table = 'ketersediaan_pegawai';
    public $timestamps = false;
 
    protected $fillable = ['pegawai_id', 'hari'];
}