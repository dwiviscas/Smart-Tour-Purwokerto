<?php

/**
 * [BE] Model Percakapan
 *
 * Tabel      : percakapan
 * Wajib isi  : protected $table = 'percakapan'
 * Timestamps : created_at + updated_at  -> biarkan default Laravel
 * Relasi     : belongsTo User (customer_id), belongsTo User (admin_id), hasMany Pesan
 *
 * Kolom lengkap: lihat tabel 'percakapan' di database/smart_tour_db.sql
 */
