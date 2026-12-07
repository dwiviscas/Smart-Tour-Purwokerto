<?php

/**
 * [BE] Anggota 1 - Model LogAktivitas
 *
 * Tabel      : log_aktivitas
 * Wajib isi  : protected $table = 'log_aktivitas';
 * Timestamps : hanya created_at -> wajib: const UPDATED_AT = null;
 * Relasi     : belongsTo User  (+ fungsi bantu LogAktivitas::catat())
 *
 * Kolom lengkap: lihat CREATE TABLE log_aktivitas di database/smart_tour_db.sql
 */
