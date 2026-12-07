<?php

/**
 * [BE] Anggota 2 - Model PerhitunganBiaya
 *
 * Tabel      : perhitungan_biaya
 * Wajib isi  : protected $table = 'perhitungan_biaya';
 * Timestamps : hanya created_at -> wajib: const UPDATED_AT = null;
 * Relasi     : belongsTo Inquiry, hasMany RincianBiaya, belongsTo User (disetujui_oleh)
 *
 * Kolom lengkap: lihat CREATE TABLE perhitungan_biaya di database/smart_tour_db.sql
 */
