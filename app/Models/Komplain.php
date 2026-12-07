<?php

/**
 * [BE] Anggota 3 - Model Komplain
 *
 * Tabel      : komplain
 * Wajib isi  : protected $table = 'komplain';
 * Timestamps : created_at + updated_at -> biarkan default Laravel
 * Relasi     : belongsTo Reservasi, JadwalTour, LaporanLapangan; hasMany Sanksi
 *
 * Kolom lengkap: lihat CREATE TABLE komplain di database/smart_tour_db.sql
 */
