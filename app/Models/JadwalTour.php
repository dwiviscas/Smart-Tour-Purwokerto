<?php

/**
 * [BE] Anggota 4 - Model JadwalTour
 *
 * Tabel      : jadwal_tour
 * Wajib isi  : protected $table = 'jadwal_tour';
 * Timestamps : hanya created_at -> wajib: const UPDATED_AT = null;
 * Relasi     : belongsTo PaketWisata; hasMany Reservasi, Penugasan, ChecklistH1, JadwalVendor, LaporanLapangan
 *
 * Kolom lengkap: lihat CREATE TABLE jadwal_tour di database/smart_tour_db.sql
 */
