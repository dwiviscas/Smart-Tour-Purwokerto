<?php

/**
 * [BE] Model JadwalTour
 *
 * Tabel      : jadwal_tour
 * Wajib isi  : protected $table = 'jadwal_tour'
 * Timestamps : hanya created_at  -> wajib: const UPDATED_AT = null
 * Relasi     : belongsTo PaketWisata, hasMany Reservasi, Penugasan, JadwalVendor, ChecklistH1, LaporanLapangan
 *
 * Kolom lengkap: lihat tabel 'jadwal_tour' di database/smart_tour_db.sql
 */
