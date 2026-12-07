<?php

/**
 * [BE] PaketController - CRUD paket wisata (admin)
 *
 * Method & route:
 *   index()   GET    /admin/paket            admin.paket.index   -> admin.paket.index
 *   create()  GET    /admin/paket/create     admin.paket.create  -> admin.paket.form
 *   store()   POST   /admin/paket            admin.paket.store
 *   show()    GET    /admin/paket/{id}       admin.paket.show    -> admin.paket.show
 *   edit()    GET    /admin/paket/{id}/edit  admin.paket.edit    -> admin.paket.form
 *   update()  PUT    /admin/paket/{id}       admin.paket.update
 *   destroy() DELETE /admin/paket/{id}       admin.paket.destroy
 *
 *   Tabel: paket_wisata, destinasi, kategori_paket, paket_tujuan, paket_fasilitas, paket_galeri, itinerary
 */
