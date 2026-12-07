<?php

/**
 * [BE] Anggota 2 - VendorController - Vendor & kontrak (UC7 Mengelola Vendor)
 *
 * Method & route:
 *   index()   GET    /admin/vendor              -> admin.vendor.index -> view admin.vendor.index (+ modal Tambah Vendor, Edit Vendor, Kontrak)
 *   store()   POST   /admin/vendor              -> admin.vendor.store
 *   update()  PUT    /admin/vendor/{id}         -> admin.vendor.update
 *   destroy() DELETE /admin/vendor/{id}         -> admin.vendor.destroy
 *   simpanKontrak() POST /admin/vendor/{id}/kontrak -> admin.kontrak.store
 *
 *   Tabel: vendor, kontrak_vendor
 */
