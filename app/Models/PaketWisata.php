<?php

/**
 * [BE] Model PaketWisata
 *
 * Tabel      : paket_wisata
 * Wajib isi  : protected $table = 'paket_wisata'
 * Timestamps : created_at + updated_at  -> biarkan default Laravel
 * Relasi     : belongsTo Destinasi, belongsTo KategoriPaket, hasMany PaketGaleri, PaketFasilitas, PaketTujuan, Itinerary, JadwalTour, Ulasan
 *
 * Kolom lengkap: lihat tabel 'paket_wisata' di database/smart_tour_db.sql
 */
