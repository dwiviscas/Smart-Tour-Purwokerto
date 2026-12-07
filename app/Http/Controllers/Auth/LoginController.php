<?php

/**
 * [BE] LoginController - Login user, login admin, logout
 *
 * Method & route:
 *   form()        GET  /login               login               -> auth.login
 *   proses()      POST /login               login.proses
 *   formAdmin()   GET  /admin/login         admin.login         -> auth.login-admin
 *   prosesAdmin() POST /admin/login         admin.login.proses
 *   logout()      POST /logout              logout
 *
 *   Tabel: users
 */
