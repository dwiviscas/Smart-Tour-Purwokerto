Smart Tour Purwokerto

Sistem Informasi Manajemen Operasional Smart Tour Purwokerto. Tugas Besar Pengembangan Aplikasi Website - Kelompok 6 - SI-09-C - Telkom University Purwokerto.

Anggota
Anggota 1 - Yunita Rahmah : Login, Dashboard, Keuangan (Pengeluaran), Pengaturan
Anggota 2 - Roy Rangga Mandala : Inquiry, Biaya, Paket Wisata, Vendor
Anggota 3 - Dwi Visca : Reservasi, Surat Order, Pembayaran, Komplain
Anggota 4 - Tierno Andesta Ginting : Operasional Tour, Penugasan, Tim & Pemandu (Pegawai)
Teknologi

Laravel, MySQL, Blade, Tailwind CSS, JavaScript.

Cara Menjalankan
composer install dan npm install
Salin .env.example menjadi .env, lalu php artisan key:generate
Buat database smart_tour_db, import database/smart_tour_db.sql, lalu jalankan database/gambar_paket.sql
php artisan storage:link
Jalankan php artisan serve dan npm run dev

Akun admin: admin@smarttour.com / password

API

Semua GET, hasil JSON: /api/pengeluaran, /api/keuangan, /api/paket, /api/vendor, /api/komplain, /api/reservasi, /api/pegawai, /api/jadwal (tambahkan /{id} untuk detail). Penjelasan per anggota ada di folder docs/api.
