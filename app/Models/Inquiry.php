<?php

/**
 * [BE] Anggota 2 - Model Inquiry
 *
 * Tabel      : inquiry
 * Wajib isi  : protected $table = 'inquiry';
 * Timestamps : created_at + updated_at -> biarkan default Laravel
 * Relasi     : belongsTo PaketWisata, belongsTo User (admin_id), hasMany PerhitunganBiaya, hasMany Reservasi
 *
 * Kolom lengkap: lihat CREATE TABLE inquiry di database/smart_tour_db.sql
 */
