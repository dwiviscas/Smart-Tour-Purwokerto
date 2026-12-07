<?php

/**
 * [BE] Anggota 2 - PaketController - Paket wisata & itinerary (UC2 Mengelola Paket & Itinerary)
 *
 * Method & route:
 *   index()   GET    /admin/paket            -> admin.paket.index   -> view admin.paket.index (+ modal Tambah Paket)
 *   store()   POST   /admin/paket            -> admin.paket.store
 *   show()    GET    /admin/paket/{id}       -> admin.paket.show    -> view admin.paket.show  (+ modal Edit Paket)
 *   update()  PUT    /admin/paket/{id}       -> admin.paket.update
 *   destroy() DELETE /admin/paket/{id}       -> admin.paket.destroy
 *   tambahItinerary() POST   /admin/paket/{id}/itinerary -> admin.itinerary.store
 *   hapusItinerary()  DELETE /admin/itinerary/{id}       -> admin.itinerary.destroy
 *
 *   Tabel: paket_wisata, destinasi, kategori_paket, paket_tujuan, paket_fasilitas, itinerary
 */
