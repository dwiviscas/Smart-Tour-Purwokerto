<?php

/**
 * [BE] Anggota 2 - Model PaketWisata
 *
 * Tabel      : paket_wisata
 * Wajib isi  : protected $table = 'paket_wisata';
 * Timestamps : created_at + updated_at -> biarkan default Laravel
 * Relasi     : belongsTo Destinasi, KategoriPaket; hasMany PaketFasilitas, PaketTujuan, Itinerary, JadwalTour
 *
 * Kolom lengkap: lihat CREATE TABLE paket_wisata di database/smart_tour_db.sql
 */
