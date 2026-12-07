<?php

/**
 * [BE] PembayaranController - Pembayaran oleh customer
 *
 * Method & route:
 *   form()     GET  /bayar/{kode_booking}           bayar.form     -> customer.bayar.form
 *   simpan()   POST /bayar/{kode_booking}           bayar.simpan
 *   berhasil() GET  /bayar/{kode_booking}/berhasil  bayar.berhasil -> customer.bayar.berhasil
 *
 *   Tabel: reservasi, pembayaran
 */
