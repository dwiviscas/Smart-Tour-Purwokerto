<?php

/**
 * [BE] Model Reservasi
 *
 * Tabel      : reservasi
 * Wajib isi  : protected $table = 'reservasi'
 * Timestamps : created_at + updated_at  -> biarkan default Laravel
 * Relasi     : belongsTo User, belongsTo JadwalTour, hasMany Peserta, Pembayaran, ReservasiTambahan, ReservasiTimeline, DokumenPerjalanan, hasOne SuratOrder
 *
 * Kolom lengkap: lihat tabel 'reservasi' di database/smart_tour_db.sql
 */
