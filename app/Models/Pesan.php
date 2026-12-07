<?php

/**
 * [BE] Model Pesan
 *
 * Tabel      : pesan
 * Wajib isi  : protected $table = 'pesan'
 * Timestamps : hanya created_at  -> wajib: const UPDATED_AT = null
 * Relasi     : belongsTo Percakapan, belongsTo User (pengirim_id)
 *
 * Kolom lengkap: lihat tabel 'pesan' di database/smart_tour_db.sql
 */
