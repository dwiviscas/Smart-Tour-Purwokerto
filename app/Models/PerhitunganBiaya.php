<?php

/**
 * [BE] Model PerhitunganBiaya
 *
 * Tabel      : perhitungan_biaya
 * Wajib isi  : protected $table = 'perhitungan_biaya'
 * Timestamps : hanya created_at  -> wajib: const UPDATED_AT = null
 * Relasi     : belongsTo Inquiry, hasMany RincianBiaya  (tahap lanjutan)
 *
 * Kolom lengkap: lihat tabel 'perhitungan_biaya' di database/smart_tour_db.sql
 */
