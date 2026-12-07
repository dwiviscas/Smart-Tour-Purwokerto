<?php

/**
 * [BE] Model JadwalVendor
 *
 * Tabel      : jadwal_vendor
 * Wajib isi  : protected $table = 'jadwal_vendor'
 * Timestamps : hanya created_at  -> wajib: const UPDATED_AT = null
 * Relasi     : belongsTo JadwalTour, belongsTo Vendor, hasMany PembayaranVendor
 *
 * Kolom lengkap: lihat tabel 'jadwal_vendor' di database/smart_tour_db.sql
 */
