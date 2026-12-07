<?php

/**
 * [BE] Anggota 4 - Model JadwalVendor
 *
 * Tabel      : jadwal_vendor
 * Wajib isi  : protected $table = 'jadwal_vendor';
 * Timestamps : hanya created_at -> wajib: const UPDATED_AT = null;
 * Relasi     : belongsTo JadwalTour, belongsTo Vendor, hasMany PembayaranVendor
 *
 * Kolom lengkap: lihat CREATE TABLE jadwal_vendor di database/smart_tour_db.sql
 */
