<?php

/**
 * [BE] Anggota 3 - Model Reservasi
 *
 * Tabel      : reservasi
 * Wajib isi  : protected $table = 'reservasi';
 * Timestamps : created_at + updated_at -> biarkan default Laravel
 * Relasi     : belongsTo Inquiry, JadwalTour; hasMany Peserta, Pembayaran, ReservasiTimeline, PengingatPembayaran, Komplain; hasOne SuratOrder
 *
 * Kolom lengkap: lihat CREATE TABLE reservasi di database/smart_tour_db.sql
 */
