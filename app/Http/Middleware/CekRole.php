<?php

/**
 * [BE] Anggota 1 - Middleware CekRole
 *
 * Membatasi halaman berdasarkan kolom users.role.
 * Contoh di route: ->middleware('role:admin,pimpinan')
 * Role yang dipakai: pimpinan, admin, tour_leader, tim_medis
 * Daftarkan alias 'role' di bootstrap/app.php
 */
