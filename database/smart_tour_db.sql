-- =====================================================================
--  DATABASE  : smart_tour_db
--  Sistem Informasi Manajemen Operasional Smart Tour Purwokerto
--  Kelompok 6 - SI-09C - Tugas Besar APSI
--  Kompatibel: MySQL 5.7+/8.x (Laragon) dan MariaDB 10.3+ (XAMPP)
--  Cara pakai: phpMyAdmin > tab Import > pilih file ini > Go
--              atau HeidiSQL (Laragon) > File > Run SQL file
-- =====================================================================

DROP DATABASE IF EXISTS smart_tour_db;
CREATE DATABASE smart_tour_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_tour_db;

SET FOREIGN_KEY_CHECKS = 0;

-- =====================================================================
-- 1. PENGGUNA & HAK AKSES
-- =====================================================================

-- Semua akun: pimpinan, admin, tour leader, tim medis, driver, customer
CREATE TABLE users (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama              VARCHAR(100) NOT NULL,
    email             VARCHAR(100) NOT NULL UNIQUE,
    no_hp             VARCHAR(20)  NULL UNIQUE COMMENT 'unik, dipakai untuk login "Email atau Nomor HP"',
    password          VARCHAR(255) NULL COMMENT 'hash bcrypt; NULL bila daftar lewat Google/Facebook',
    login_provider    ENUM('email','google','facebook') NOT NULL DEFAULT 'email',
    provider_id       VARCHAR(100) NULL COMMENT 'ID akun Google/Facebook',
    role              ENUM('pimpinan','admin','tour_leader','tim_medis','driver','media','customer')
                      NOT NULL DEFAULT 'customer',
    foto              VARCHAR(255) NULL,
    alamat            VARCHAR(255) NULL,
    status            ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    email_verified_at DATETIME NULL,
    remember_token    VARCHAR(100) NULL,
    created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Kode OTP 4 digit untuk verifikasi email & reset kata sandi (layar "Email Verification")
CREATE TABLE kode_verifikasi (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email       VARCHAR(100) NOT NULL,
    kode        CHAR(4) NOT NULL,
    jenis       ENUM('verifikasi_email','reset_password') NOT NULL,
    kedaluwarsa DATETIME NOT NULL,
    dipakai     TINYINT(1) NOT NULL DEFAULT 0,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB;

-- Data tambahan pegawai (menu "Tim & Pemandu" / "Tambah Pegawai")
CREATE TABLE pegawai (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id       INT UNSIGNED NOT NULL UNIQUE,
    nik_pegawai   VARCHAR(30) NULL UNIQUE,
    jabatan       VARCHAR(50) NOT NULL COMMENT 'Tour Guide, Tim Medis, Driver, Admin, dst',
    keahlian      VARCHAR(255) NULL COMMENT 'contoh: Sejarah, budaya, alam',
    bahasa        VARCHAR(100) NULL COMMENT 'contoh: Indonesia, Inggris, Jepang',
    status_kerja  ENUM('tetap','freelance','mahasiswa') NOT NULL DEFAULT 'tetap',
    rating        DECIMAL(2,1) NULL COMMENT 'rating pemandu, contoh 4.9',
    tanggal_masuk DATE NULL,
    CONSTRAINT fk_pegawai_user FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- "Jadwal Ketersediaan" pemandu (hari apa saja bisa bertugas)
CREATE TABLE ketersediaan_pegawai (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pegawai_id  INT UNSIGNED NOT NULL,
    hari        ENUM('sen','sel','rab','kam','jum','sab','min') NOT NULL,
    UNIQUE KEY uq_ketersediaan (pegawai_id, hari),
    CONSTRAINT fk_ketersediaan_pegawai FOREIGN KEY (pegawai_id) REFERENCES pegawai(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Menu "Pengaturan": preferensi notifikasi & privasi tiap akun
CREATE TABLE pengaturan_user (
    user_id            INT UNSIGNED PRIMARY KEY,
    notif_email        TINYINT(1) NOT NULL DEFAULT 1,
    notif_whatsapp     TINYINT(1) NOT NULL DEFAULT 1,
    notif_sistem       TINYINT(1) NOT NULL DEFAULT 1,
    profil_publik      TINYINT(1) NOT NULL DEFAULT 0,
    bahasa             ENUM('id','en') NOT NULL DEFAULT 'id',
    updated_at         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_pengaturan_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Menu "Bantuan dan masukan"
CREATE TABLE masukan (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NULL,
    jenis       ENUM('bantuan','masukan','laporan_bug') NOT NULL DEFAULT 'masukan',
    isi         TEXT NOT NULL,
    status      ENUM('baru','dibaca','selesai') NOT NULL DEFAULT 'baru',
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_masukan_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================================
-- 2. PAKET WISATA & ITINERARY
-- =====================================================================

CREATE TABLE kategori_paket (
    id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama  VARCHAR(50) NOT NULL UNIQUE COMMENT 'Pantai, Gunung, Wisata Alam, Religi, ...'
) ENGINE=InnoDB;

CREATE TABLE destinasi (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(100) NOT NULL,
    provinsi   VARCHAR(100) NULL,
    negara     VARCHAR(50)  NOT NULL DEFAULT 'Indonesia',
    deskripsi  TEXT NULL,
    gambar     VARCHAR(255) NULL,
    latitude   DECIMAL(10,7) NULL COMMENT 'untuk "Peta & Lokasi Perjalanan"',
    longitude  DECIMAL(10,7) NULL,
    populer    TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'tampil di "Destinasi Populer"'
) ENGINE=InnoDB;

CREATE TABLE paket_wisata (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_paket      VARCHAR(10) NOT NULL UNIQUE COMMENT 'BLI, BRM, LMB, ...',
    nama_paket      VARCHAR(150) NOT NULL,
    destinasi_id    INT UNSIGNED NOT NULL,
    kategori_id     INT UNSIGNED NULL,
    segmen          ENUM('smart_tour','smart_holiday','al_azam','smart_ticketing')
                    NOT NULL DEFAULT 'smart_tour' COMMENT 'lini produk perusahaan',
    tipe_paket      ENUM('fixed','open_trip','custom') NOT NULL DEFAULT 'fixed',
    deskripsi       TEXT NULL,
    durasi_hari     TINYINT UNSIGNED NOT NULL,
    durasi_malam    TINYINT UNSIGNED NOT NULL DEFAULT 0,
    harga           DECIMAL(12,2) NOT NULL COMMENT 'harga per orang',
    kuota_maks      SMALLINT UNSIGNED NOT NULL DEFAULT 40,
    titik_jemput    VARCHAR(150) NULL,
    gambar_utama    VARCHAR(255) NULL,
    status          ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    dibuat_oleh     INT UNSIGNED NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_paket_harga CHECK (harga >= 0),
    CONSTRAINT fk_paket_destinasi FOREIGN KEY (destinasi_id) REFERENCES destinasi(id) ON UPDATE CASCADE,
    CONSTRAINT fk_paket_kategori  FOREIGN KEY (kategori_id)  REFERENCES kategori_paket(id) ON DELETE SET NULL,
    CONSTRAINT fk_paket_pembuat   FOREIGN KEY (dibuat_oleh)  REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE paket_galeri (
    id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    paket_id  INT UNSIGNED NOT NULL,
    gambar    VARCHAR(255) NOT NULL,
    keterangan VARCHAR(150) NULL,
    CONSTRAINT fk_galeri_paket FOREIGN KEY (paket_id) REFERENCES paket_wisata(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- "Fasilitas Paket": Hotel, Transportasi, Tiket masuk, Makan siang, Snack & Minuman, ...
CREATE TABLE paket_fasilitas (
    id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    paket_id  INT UNSIGNED NOT NULL,
    fasilitas VARCHAR(100) NOT NULL,
    CONSTRAINT fk_fasilitas_paket FOREIGN KEY (paket_id) REFERENCES paket_wisata(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- "Tujuan :" di Detail Paket Wisata (Tanah Lot, Pantai Melasti, GWK)
CREATE TABLE paket_tujuan (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    paket_id    INT UNSIGNED NOT NULL,
    nama_tujuan VARCHAR(100) NOT NULL,
    urutan      TINYINT UNSIGNED NOT NULL DEFAULT 1,
    CONSTRAINT fk_tujuan_paket FOREIGN KEY (paket_id) REFERENCES paket_wisata(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- "Itinerary Perjalanan": Hari 1 - Tanah Lot, dst
CREATE TABLE itinerary (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    paket_id   INT UNSIGNED NOT NULL,
    hari_ke    TINYINT UNSIGNED NOT NULL,
    jam        TIME NULL,
    judul      VARCHAR(150) NOT NULL,
    deskripsi  TEXT NULL,
    lokasi     VARCHAR(150) NULL,
    latitude   DECIMAL(10,7) NULL,
    longitude  DECIMAL(10,7) NULL,
    urutan     TINYINT UNSIGNED NOT NULL DEFAULT 1,
    CONSTRAINT fk_itinerary_paket FOREIGN KEY (paket_id) REFERENCES paket_wisata(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- "Pilih Paket Tambahan": Asuransi Perjalanan, Dokumentasi Profesional, Penjemputan, ...
CREATE TABLE layanan_tambahan (
    id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama    VARCHAR(100) NOT NULL,
    harga   DECIMAL(12,2) NOT NULL DEFAULT 0,
    satuan  ENUM('per_orang','per_pesanan') NOT NULL DEFAULT 'per_orang',
    status  ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    CONSTRAINT chk_tambahan_harga CHECK (harga >= 0)
) ENGINE=InnoDB;

-- Jadwal keberangkatan per paket ("Tambah Jadwal Tour", "Jadwal Ketersediaan")
CREATE TABLE jadwal_tour (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    paket_id          INT UNSIGNED NOT NULL,
    tanggal_berangkat DATE NOT NULL,
    tanggal_pulang    DATE NOT NULL,
    jam_berangkat     TIME NULL,
    kuota             SMALLINT UNSIGNED NOT NULL,
    terisi            SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    status            ENUM('akan_datang','siap_berangkat','berlangsung','selesai','dibatalkan')
                      NOT NULL DEFAULT 'akan_datang',
    created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_jadwal_tanggal CHECK (tanggal_pulang >= tanggal_berangkat),
    CONSTRAINT fk_jadwal_paket FOREIGN KEY (paket_id) REFERENCES paket_wisata(id) ON UPDATE CASCADE,
    INDEX idx_jadwal_tanggal (tanggal_berangkat)
) ENGINE=InnoDB;

-- =====================================================================
-- 3. INQUIRY, PERHITUNGAN BIAYA, RESERVASI, SURAT ORDER
-- =====================================================================

-- Permintaan pelanggan yang dicatat admin (dari WA, telepon, kantor, sales, e-Katalog)
CREATE TABLE inquiry (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    no_inquiry       VARCHAR(30) NOT NULL UNIQUE,
    nama_pelanggan   VARCHAR(100) NOT NULL,
    instansi         VARCHAR(150) NULL COMMENT 'nama sekolah / instansi / perusahaan',
    segmen_pelanggan ENUM('paud_tk_sd','smp_sma','universitas','instansi_pemerintah','korporat','umum')
                     NOT NULL DEFAULT 'umum',
    no_hp            VARCHAR(20) NOT NULL,
    email            VARCHAR(100) NULL,
    sumber           ENUM('whatsapp','telepon','kantor','media_sosial','sales','website','e_katalog','atourin')
                     NOT NULL DEFAULT 'whatsapp',
    paket_id         INT UNSIGNED NULL COMMENT 'NULL bila custom trip',
    tujuan           VARCHAR(150) NULL,
    jumlah_peserta   SMALLINT UNSIGNED NULL,
    tanggal_rencana  DATE NULL,
    kebutuhan        TEXT NULL,
    status           ENUM('baru','proposal_dikirim','disetujui','ditolak','follow_up')
                     NOT NULL DEFAULT 'baru',
    admin_id         INT UNSIGNED NULL,
    created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_inquiry_paket FOREIGN KEY (paket_id) REFERENCES paket_wisata(id) ON DELETE SET NULL,
    CONSTRAINT fk_inquiry_admin FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Perhitungan biaya (terutama custom trip) + persetujuan harga oleh Pimpinan
CREATE TABLE perhitungan_biaya (
    id                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    inquiry_id         INT UNSIGNED NOT NULL,
    jumlah_peserta     SMALLINT UNSIGNED NOT NULL,
    total_modal        DECIMAL(14,2) NOT NULL DEFAULT 0,
    margin_persen      DECIMAL(5,2)  NOT NULL DEFAULT 0,
    harga_per_orang    DECIMAL(12,2) NOT NULL DEFAULT 0,
    total_harga        DECIMAL(14,2) NOT NULL DEFAULT 0,
    luar_margin        TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = perlu persetujuan Pimpinan',
    status_persetujuan ENUM('tidak_perlu','menunggu','disetujui','ditolak') NOT NULL DEFAULT 'tidak_perlu',
    disetujui_oleh     INT UNSIGNED NULL,
    tanggal_persetujuan DATETIME NULL,
    catatan            TEXT NULL,
    dibuat_oleh        INT UNSIGNED NULL,
    created_at         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_biaya_inquiry  FOREIGN KEY (inquiry_id)     REFERENCES inquiry(id) ON DELETE CASCADE,
    CONSTRAINT fk_biaya_approver FOREIGN KEY (disetujui_oleh) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_biaya_pembuat  FOREIGN KEY (dibuat_oleh)    REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Komponen biaya: bus, hotel, konsumsi, tiket, TL, dll
CREATE TABLE rincian_biaya (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    perhitungan_id INT UNSIGNED NOT NULL,
    komponen       VARCHAR(100) NOT NULL,
    kategori       ENUM('transportasi','hotel','konsumsi','tiket_wisata','personel','lainnya') NOT NULL,
    qty            SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    harga_satuan   DECIMAL(12,2) NOT NULL,
    subtotal       DECIMAL(14,2) NOT NULL,
    CONSTRAINT chk_rincian_harga CHECK (harga_satuan >= 0),
    CONSTRAINT fk_rincian_perhitungan FOREIGN KEY (perhitungan_id) REFERENCES perhitungan_biaya(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Reservasi / booking (dari website customer ATAU dari inquiry admin)
CREATE TABLE reservasi (
    id                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_booking       VARCHAR(20) NOT NULL UNIQUE COMMENT 'contoh: BLI3234',
    user_id            INT UNSIGNED NULL COMMENT 'akun customer, NULL bila dicatat admin',
    inquiry_id         INT UNSIGNED NULL,
    jadwal_id          INT UNSIGNED NOT NULL,
    nama_pemesan       VARCHAR(100) NOT NULL,
    instansi           VARCHAR(150) NULL,
    email              VARCHAR(100) NULL,
    no_hp              VARCHAR(20) NOT NULL,
    tipe_perjalanan    ENUM('private','grup') NOT NULL DEFAULT 'grup',
    jumlah_peserta     SMALLINT UNSIGNED NOT NULL,
    harga_per_orang    DECIMAL(12,2) NOT NULL,
    subtotal           DECIMAL(14,2) NOT NULL,
    biaya_tambahan     DECIMAL(14,2) NOT NULL DEFAULT 0,
    diskon             DECIMAL(14,2) NOT NULL DEFAULT 0,
    total_bayar        DECIMAL(14,2) NOT NULL,
    nominal_dp         DECIMAL(14,2) NOT NULL DEFAULT 0,
    batas_dp           DATE NULL,
    batas_pelunasan    DATE NULL COMMENT 'otomatis H-7 dari tanggal berangkat (trigger)',
    status_reservasi   ENUM('menunggu_konfirmasi','dikonfirmasi','berlangsung','selesai','dibatalkan')
                       NOT NULL DEFAULT 'menunggu_konfirmasi',
    status_pembayaran  ENUM('menunggu_dp','dp_diterima','lunas','terlambat','refund')
                       NOT NULL DEFAULT 'menunggu_dp',
    catatan            TEXT NULL,
    dikonfirmasi_oleh  INT UNSIGNED NULL,
    created_at         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_reservasi_peserta CHECK (jumlah_peserta > 0),
    CONSTRAINT chk_reservasi_total   CHECK (total_bayar >= 0 AND diskon >= 0),
    CONSTRAINT fk_reservasi_user    FOREIGN KEY (user_id)    REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_reservasi_inquiry FOREIGN KEY (inquiry_id) REFERENCES inquiry(id) ON DELETE SET NULL,
    CONSTRAINT fk_reservasi_jadwal  FOREIGN KEY (jadwal_id)  REFERENCES jadwal_tour(id) ON UPDATE CASCADE,
    CONSTRAINT fk_reservasi_admin   FOREIGN KEY (dikonfirmasi_oleh) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_reservasi_status (status_reservasi, status_pembayaran),
    INDEX idx_reservasi_pelunasan (batas_pelunasan)
) ENGINE=InnoDB;

-- "Data Peserta" / "Sertakan Rincian Peserta"
CREATE TABLE peserta (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reservasi_id  INT UNSIGNED NOT NULL,
    nama          VARCHAR(100) NOT NULL,
    no_hp         VARCHAR(20) NULL,
    jenis_kelamin ENUM('L','P') NULL,
    tanggal_lahir DATE NULL,
    catatan_kesehatan VARCHAR(255) NULL COMMENT 'untuk tim medis',
    CONSTRAINT fk_peserta_reservasi FOREIGN KEY (reservasi_id) REFERENCES reservasi(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE reservasi_tambahan (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reservasi_id  INT UNSIGNED NOT NULL,
    tambahan_id   INT UNSIGNED NOT NULL,
    qty           SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    harga         DECIMAL(12,2) NOT NULL,
    subtotal      DECIMAL(14,2) NOT NULL,
    CONSTRAINT fk_rt_reservasi FOREIGN KEY (reservasi_id) REFERENCES reservasi(id) ON DELETE CASCADE,
    CONSTRAINT fk_rt_tambahan  FOREIGN KEY (tambahan_id)  REFERENCES layanan_tambahan(id)
) ENGINE=InnoDB;

-- "Timeline Reservasi": Reservasi dibuat -> Dikonfirmasi admin -> Pembayaran berhasil -> ...
CREATE TABLE reservasi_timeline (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reservasi_id  INT UNSIGNED NOT NULL,
    keterangan    VARCHAR(150) NOT NULL,
    oleh          INT UNSIGNED NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_timeline_reservasi FOREIGN KEY (reservasi_id) REFERENCES reservasi(id) ON DELETE CASCADE,
    CONSTRAINT fk_timeline_user      FOREIGN KEY (oleh) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Surat Order dengan nomor unik
CREATE TABLE surat_order (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    no_so          VARCHAR(30) NOT NULL UNIQUE COMMENT 'contoh: SO/2026/11/0001',
    reservasi_id   INT UNSIGNED NOT NULL UNIQUE,
    tanggal_terbit DATE NOT NULL,
    file_pdf       VARCHAR(255) NULL,
    status         ENUM('draft','terbit','final','batal') NOT NULL DEFAULT 'terbit',
    diterbitkan_oleh INT UNSIGNED NULL,
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_so_reservasi FOREIGN KEY (reservasi_id) REFERENCES reservasi(id) ON DELETE CASCADE,
    CONSTRAINT fk_so_admin     FOREIGN KEY (diterbitkan_oleh) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================================
-- 4. PEMBAYARAN, PENGINGAT, REFUND
-- =====================================================================

CREATE TABLE pembayaran (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    no_pembayaran   VARCHAR(30) NOT NULL UNIQUE,
    reservasi_id    INT UNSIGNED NOT NULL,
    jenis           ENUM('dp','pelunasan','lunas_langsung') NOT NULL,
    metode          ENUM('transfer_bank','e_wallet','qris','tunai') NOT NULL,
    penyedia        VARCHAR(30) NULL COMMENT 'BCA, BNI, BRI, Mandiri, DANA, OVO, GoPay, ShopeePay',
    jumlah          DECIMAL(14,2) NOT NULL,
    bukti_transfer  VARCHAR(255) NULL,
    status          ENUM('menunggu','berhasil','gagal') NOT NULL DEFAULT 'menunggu',
    tanggal_bayar   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    diverifikasi_oleh INT UNSIGNED NULL,
    tanggal_verifikasi DATETIME NULL,
    catatan         VARCHAR(255) NULL,
    CONSTRAINT chk_pembayaran_jumlah CHECK (jumlah > 0),
    CONSTRAINT fk_bayar_reservasi FOREIGN KEY (reservasi_id) REFERENCES reservasi(id) ON DELETE CASCADE,
    CONSTRAINT fk_bayar_verifikator FOREIGN KEY (diverifikasi_oleh) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Pengingat pelunasan H-7 (dikirim sistem)
CREATE TABLE pengingat_pembayaran (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reservasi_id   INT UNSIGNED NOT NULL,
    jenis          ENUM('dp','pelunasan_h7','terlambat') NOT NULL,
    kanal          ENUM('sistem','email','whatsapp') NOT NULL DEFAULT 'sistem',
    jadwal_kirim   DATE NOT NULL,
    status         ENUM('terjadwal','terkirim','gagal') NOT NULL DEFAULT 'terjadwal',
    dikirim_pada   DATETIME NULL,
    CONSTRAINT fk_pengingat_reservasi FOREIGN KEY (reservasi_id) REFERENCES reservasi(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE refund (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reservasi_id   INT UNSIGNED NOT NULL,
    jumlah         DECIMAL(14,2) NOT NULL,
    alasan         TEXT NOT NULL,
    status         ENUM('diajukan','disetujui','ditolak','selesai') NOT NULL DEFAULT 'diajukan',
    diproses_oleh  INT UNSIGNED NULL,
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_refund_jumlah CHECK (jumlah > 0),
    CONSTRAINT fk_refund_reservasi FOREIGN KEY (reservasi_id) REFERENCES reservasi(id) ON DELETE CASCADE,
    CONSTRAINT fk_refund_admin     FOREIGN KEY (diproses_oleh) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================================
-- 5. VENDOR (bus, hotel, restoran, tiket wisata)
-- =====================================================================

CREATE TABLE vendor (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_vendor  VARCHAR(150) NOT NULL,
    kategori     ENUM('transportasi','hotel','restoran','tiket_wisata','lainnya') NOT NULL,
    kontak_person VARCHAR(100) NULL,
    no_hp        VARCHAR(20) NULL,
    email        VARCHAR(100) NULL,
    alamat       VARCHAR(255) NULL,
    kapasitas    SMALLINT UNSIGNED NULL COMMENT 'kursi bus / kamar hotel / kursi restoran',
    keterangan   VARCHAR(255) NULL COMMENT 'contoh: plat D 3342 IK',
    status       ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Kontrak vendor + klausul wajib patuh SOP
CREATE TABLE kontrak_vendor (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    vendor_id      INT UNSIGNED NOT NULL,
    no_kontrak     VARCHAR(50) NOT NULL UNIQUE,
    tanggal_mulai  DATE NOT NULL,
    tanggal_selesai DATE NULL,
    setuju_sop     TINYINT(1) NOT NULL DEFAULT 0,
    file_kontrak   VARCHAR(255) NULL,
    file_sop       VARCHAR(255) NULL,
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_kontrak_vendor FOREIGN KEY (vendor_id) REFERENCES vendor(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Vendor yang dipakai untuk satu jadwal tour
CREATE TABLE jadwal_vendor (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    jadwal_id      INT UNSIGNED NOT NULL,
    vendor_id      INT UNSIGNED NOT NULL,
    layanan        VARCHAR(150) NOT NULL COMMENT 'contoh: Bus 40 seat, 10 kamar deluxe',
    qty            SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    harga_total    DECIMAL(14,2) NOT NULL,
    status_booking ENUM('dihubungi','tersedia','tidak_tersedia','terkunci','siap','batal')
                   NOT NULL DEFAULT 'dihubungi',
    status_bayar   ENUM('belum_bayar','dp','lunas') NOT NULL DEFAULT 'belum_bayar',
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_jv_harga CHECK (harga_total >= 0),
    CONSTRAINT fk_jv_jadwal FOREIGN KEY (jadwal_id) REFERENCES jadwal_tour(id) ON DELETE CASCADE,
    CONSTRAINT fk_jv_vendor FOREIGN KEY (vendor_id) REFERENCES vendor(id)
) ENGINE=InnoDB;

-- Pembayaran ke vendor (rentang H-7 s.d. H-1)
CREATE TABLE pembayaran_vendor (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    jadwal_vendor_id INT UNSIGNED NOT NULL,
    jenis            ENUM('dp','pelunasan') NOT NULL,
    jumlah           DECIMAL(14,2) NOT NULL,
    tanggal_bayar    DATE NOT NULL,
    bukti_transfer   VARCHAR(255) NULL,
    dicatat_oleh     INT UNSIGNED NULL,
    created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_pv_jumlah CHECK (jumlah > 0),
    CONSTRAINT fk_pv_jv    FOREIGN KEY (jadwal_vendor_id) REFERENCES jadwal_vendor(id) ON DELETE CASCADE,
    CONSTRAINT fk_pv_admin FOREIGN KEY (dicatat_oleh) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================================
-- 6. PENUGASAN TL/TIM MEDIS, CHECKLIST H-1, LAPORAN LAPANGAN
-- =====================================================================

CREATE TABLE penugasan (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    jadwal_id       INT UNSIGNED NOT NULL,
    user_id         INT UNSIGNED NOT NULL,
    peran           ENUM('tour_leader','tim_medis','driver','media') NOT NULL,
    status          ENUM('ditugaskan','dikonfirmasi','ditolak','selesai') NOT NULL DEFAULT 'ditugaskan',
    ditugaskan_oleh INT UNSIGNED NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_penugasan (jadwal_id, user_id),
    CONSTRAINT fk_tugas_jadwal FOREIGN KEY (jadwal_id) REFERENCES jadwal_tour(id) ON DELETE CASCADE,
    CONSTRAINT fk_tugas_user   FOREIGN KEY (user_id)   REFERENCES users(id),
    CONSTRAINT fk_tugas_admin  FOREIGN KEY (ditugaskan_oleh) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Checklist kesiapan H-1: bus, surat jalan, TL, tim medis, P3K
CREATE TABLE checklist_h1 (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    jadwal_id   INT UNSIGNED NOT NULL,
    item        ENUM('konfirmasi_bus','surat_jalan','tour_leader','tim_medis','perlengkapan_p3k','konfirmasi_hotel','lainnya') NOT NULL,
    status      ENUM('belum','lengkap') NOT NULL DEFAULT 'belum',
    catatan     VARCHAR(255) NULL,
    dicek_oleh  INT UNSIGNED NULL,
    dicek_pada  DATETIME NULL,
    UNIQUE KEY uq_checklist (jadwal_id, item),
    CONSTRAINT fk_checklist_jadwal FOREIGN KEY (jadwal_id) REFERENCES jadwal_tour(id) ON DELETE CASCADE,
    CONSTRAINT fk_checklist_user   FOREIGN KEY (dicek_oleh) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE laporan_lapangan (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    jadwal_id   INT UNSIGNED NOT NULL,
    user_id     INT UNSIGNED NOT NULL COMMENT 'TL / tim medis pelapor',
    tanggal     DATE NOT NULL,
    jenis       ENUM('kegiatan','kendala','kejadian','kedatangan') NOT NULL DEFAULT 'kegiatan',
    isi_laporan TEXT NOT NULL,
    lokasi      VARCHAR(150) NULL,
    foto        VARCHAR(255) NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_laporan_jadwal FOREIGN KEY (jadwal_id) REFERENCES jadwal_tour(id) ON DELETE CASCADE,
    CONSTRAINT fk_laporan_user   FOREIGN KEY (user_id)   REFERENCES users(id)
) ENGINE=InnoDB;

-- =====================================================================
-- 7. KOMPLAIN, SANKSI, EVALUASI, ULASAN
-- =====================================================================

CREATE TABLE komplain (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    no_tiket         VARCHAR(30) NOT NULL UNIQUE,
    reservasi_id     INT UNSIGNED NULL,
    jadwal_id        INT UNSIGNED NULL,
    laporan_id       INT UNSIGNED NULL COMMENT 'laporan lapangan terkait (include)',
    pelapor          VARCHAR(100) NOT NULL,
    kategori         ENUM('pelayanan','transportasi','hotel','konsumsi','jadwal','lainnya') NOT NULL,
    deskripsi        TEXT NOT NULL,
    pelanggaran_sop  TINYINT(1) NOT NULL DEFAULT 0,
    tindak_lanjut    TEXT NULL,
    status           ENUM('terbuka','diproses','selesai') NOT NULL DEFAULT 'terbuka',
    dicatat_oleh     INT UNSIGNED NULL,
    created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_komplain_reservasi FOREIGN KEY (reservasi_id) REFERENCES reservasi(id) ON DELETE SET NULL,
    CONSTRAINT fk_komplain_jadwal    FOREIGN KEY (jadwal_id)    REFERENCES jadwal_tour(id) ON DELETE SET NULL,
    CONSTRAINT fk_komplain_laporan   FOREIGN KEY (laporan_id)   REFERENCES laporan_lapangan(id) ON DELETE SET NULL,
    CONSTRAINT fk_komplain_admin     FOREIGN KEY (dicatat_oleh) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Sanksi kru yang melanggar SOP (diputuskan Pimpinan)
CREATE TABLE sanksi (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    komplain_id     INT UNSIGNED NOT NULL,
    user_id         INT UNSIGNED NOT NULL COMMENT 'kru yang disanksi',
    jenis_sanksi    ENUM('teguran_lisan','teguran_tertulis','potong_honor','skorsing','diberhentikan') NOT NULL,
    keterangan      TEXT NULL,
    diputuskan_oleh INT UNSIGNED NULL,
    tanggal         DATE NOT NULL,
    CONSTRAINT fk_sanksi_komplain FOREIGN KEY (komplain_id) REFERENCES komplain(id) ON DELETE CASCADE,
    CONSTRAINT fk_sanksi_user     FOREIGN KEY (user_id) REFERENCES users(id),
    CONSTRAINT fk_sanksi_pimpinan FOREIGN KEY (diputuskan_oleh) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Evaluasi ganda pasca-tur: internal tim & panitia pemesan
CREATE TABLE evaluasi (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    jadwal_id     INT UNSIGNED NOT NULL,
    reservasi_id  INT UNSIGNED NULL,
    jenis         ENUM('internal_tim','panitia_pemesan') NOT NULL,
    skor          TINYINT UNSIGNED NOT NULL COMMENT '1-5',
    catatan       TEXT NULL,
    dicatat_oleh  INT UNSIGNED NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_evaluasi_skor CHECK (skor BETWEEN 1 AND 5),
    CONSTRAINT fk_eval_jadwal    FOREIGN KEY (jadwal_id)    REFERENCES jadwal_tour(id) ON DELETE CASCADE,
    CONSTRAINT fk_eval_reservasi FOREIGN KEY (reservasi_id) REFERENCES reservasi(id) ON DELETE SET NULL,
    CONSTRAINT fk_eval_admin     FOREIGN KEY (dicatat_oleh) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Ulasan publik di website ("Kata Mereka Tentang Smart Tour")
CREATE TABLE ulasan (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id       INT UNSIGNED NOT NULL,
    paket_id      INT UNSIGNED NOT NULL,
    reservasi_id  INT UNSIGNED NULL,
    rating        TINYINT UNSIGNED NOT NULL,
    komentar      TEXT NULL,
    tampil        TINYINT(1) NOT NULL DEFAULT 1,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_ulasan_rating CHECK (rating BETWEEN 1 AND 5),
    CONSTRAINT fk_ulasan_user      FOREIGN KEY (user_id)  REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_ulasan_paket     FOREIGN KEY (paket_id) REFERENCES paket_wisata(id) ON DELETE CASCADE,
    CONSTRAINT fk_ulasan_reservasi FOREIGN KEY (reservasi_id) REFERENCES reservasi(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================================
-- 8. DOKUMEN, NOTIFIKASI, CHAT, KEUANGAN, LOG
-- =====================================================================

-- "Dokumen Perjalanan": E-Ticket, Voucher Hotel, Travel Insurance, Itinerary PDF
CREATE TABLE dokumen_perjalanan (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reservasi_id  INT UNSIGNED NOT NULL,
    jenis         ENUM('e_ticket','voucher_hotel','asuransi','itinerary','surat_order','struk','lainnya') NOT NULL,
    nama_file     VARCHAR(150) NOT NULL,
    path_file     VARCHAR(255) NOT NULL,
    ukuran_kb     INT UNSIGNED NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_dokumen_reservasi FOREIGN KEY (reservasi_id) REFERENCES reservasi(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE notifikasi (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    judul       VARCHAR(150) NOT NULL,
    pesan       TEXT NULL,
    tipe        ENUM('reservasi','pembayaran','jadwal','penugasan','komplain','sistem') NOT NULL DEFAULT 'sistem',
    link        VARCHAR(255) NULL,
    dibaca      TINYINT(1) NOT NULL DEFAULT 0,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_notif_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_notif_user (user_id, dibaca)
) ENGINE=InnoDB;

-- Fitur "Chat" / "Percakapan" customer <-> admin
CREATE TABLE percakapan (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id  INT UNSIGNED NOT NULL,
    admin_id     INT UNSIGNED NULL,
    reservasi_id INT UNSIGNED NULL,
    status       ENUM('terbuka','ditutup') NOT NULL DEFAULT 'terbuka',
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_chat_customer  FOREIGN KEY (customer_id)  REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_chat_admin     FOREIGN KEY (admin_id)     REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_chat_reservasi FOREIGN KEY (reservasi_id) REFERENCES reservasi(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE pesan (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    percakapan_id INT UNSIGNED NOT NULL,
    pengirim_id   INT UNSIGNED NOT NULL,
    isi           TEXT NOT NULL,
    lampiran      VARCHAR(255) NULL,
    dibaca        TINYINT(1) NOT NULL DEFAULT 0,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pesan_percakapan FOREIGN KEY (percakapan_id) REFERENCES percakapan(id) ON DELETE CASCADE,
    CONSTRAINT fk_pesan_pengirim   FOREIGN KEY (pengirim_id)   REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Pengeluaran operasional di luar vendor (gaji TL, BBM, P3K, iklan, dll) - menu "Keuangan"
CREATE TABLE pengeluaran_operasional (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    jadwal_id     INT UNSIGNED NULL,
    kategori      ENUM('honor_personel','perlengkapan','promosi','operasional_kantor','lainnya') NOT NULL,
    keterangan    VARCHAR(255) NOT NULL,
    jumlah        DECIMAL(14,2) NOT NULL,
    tanggal       DATE NOT NULL,
    bukti         VARCHAR(255) NULL,
    dicatat_oleh  INT UNSIGNED NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_pengeluaran_jumlah CHECK (jumlah > 0),
    CONSTRAINT fk_pengeluaran_jadwal FOREIGN KEY (jadwal_id) REFERENCES jadwal_tour(id) ON DELETE SET NULL,
    CONSTRAINT fk_pengeluaran_admin  FOREIGN KEY (dicatat_oleh) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- "Aktivitas Terbaru" di dashboard admin + jejak audit
CREATE TABLE log_aktivitas (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NULL,
    aktivitas   VARCHAR(255) NOT NULL,
    tabel       VARCHAR(50) NULL,
    data_id     INT UNSIGNED NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_log_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- 9. TRIGGER (otomatisasi sesuai activity diagram)
-- =====================================================================
DELIMITER $$

-- Batas pelunasan otomatis = H-7 dari tanggal berangkat
CREATE TRIGGER trg_reservasi_batas_pelunasan
BEFORE INSERT ON reservasi
FOR EACH ROW
BEGIN
    DECLARE v_berangkat DATE;
    SELECT tanggal_berangkat INTO v_berangkat FROM jadwal_tour WHERE id = NEW.jadwal_id;
    IF NEW.batas_pelunasan IS NULL THEN
        SET NEW.batas_pelunasan = DATE_SUB(v_berangkat, INTERVAL 7 DAY);
    END IF;
END$$

-- Kuota terisi bertambah saat reservasi dibuat, dan dicek agar tidak melebihi kuota
CREATE TRIGGER trg_reservasi_kuota
AFTER INSERT ON reservasi
FOR EACH ROW
BEGIN
    DECLARE v_sisa INT;
    SELECT kuota - terisi INTO v_sisa FROM jadwal_tour WHERE id = NEW.jadwal_id;
    IF NEW.jumlah_peserta > v_sisa THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Kuota jadwal tour tidak mencukupi';
    END IF;
    UPDATE jadwal_tour SET terisi = terisi + NEW.jumlah_peserta WHERE id = NEW.jadwal_id;
    INSERT INTO reservasi_timeline (reservasi_id, keterangan) VALUES (NEW.id, 'Reservasi dibuat');
END$$

-- Kuota dikembalikan bila reservasi dibatalkan
CREATE TRIGGER trg_reservasi_batal
AFTER UPDATE ON reservasi
FOR EACH ROW
BEGIN
    IF NEW.status_reservasi = 'dibatalkan' AND OLD.status_reservasi <> 'dibatalkan' THEN
        UPDATE jadwal_tour SET terisi = GREATEST(terisi - OLD.jumlah_peserta, 0) WHERE id = OLD.jadwal_id;
    END IF;
END$$

-- Status pembayaran reservasi ikut berubah saat pembayaran diverifikasi "berhasil"
CREATE TRIGGER trg_pembayaran_verifikasi
AFTER UPDATE ON pembayaran
FOR EACH ROW
BEGIN
    DECLARE v_total_masuk DECIMAL(14,2);
    DECLARE v_total_bayar DECIMAL(14,2);
    IF NEW.status = 'berhasil' AND OLD.status <> 'berhasil' THEN
        SELECT COALESCE(SUM(jumlah),0) INTO v_total_masuk
          FROM pembayaran WHERE reservasi_id = NEW.reservasi_id AND status = 'berhasil';
        SELECT total_bayar INTO v_total_bayar FROM reservasi WHERE id = NEW.reservasi_id;

        IF v_total_masuk >= v_total_bayar THEN
            UPDATE reservasi SET status_pembayaran = 'lunas' WHERE id = NEW.reservasi_id;
            INSERT INTO reservasi_timeline (reservasi_id, keterangan, oleh)
                 VALUES (NEW.reservasi_id, 'Pembayaran lunas', NEW.diverifikasi_oleh);
        ELSE
            UPDATE reservasi SET status_pembayaran = 'dp_diterima' WHERE id = NEW.reservasi_id;
            INSERT INTO reservasi_timeline (reservasi_id, keterangan, oleh)
                 VALUES (NEW.reservasi_id, 'DP diterima', NEW.diverifikasi_oleh);
        END IF;
    END IF;
END$$

-- Cegah bentrok jadwal: satu personel tidak boleh bertugas di dua tour yang tanggalnya tumpang tindih
CREATE TRIGGER trg_penugasan_bentrok
BEFORE INSERT ON penugasan
FOR EACH ROW
BEGIN
    DECLARE v_bentrok INT;
    SELECT COUNT(*) INTO v_bentrok
      FROM penugasan p
      JOIN jadwal_tour j  ON j.id = p.jadwal_id
      JOIN jadwal_tour jb ON jb.id = NEW.jadwal_id
     WHERE p.user_id = NEW.user_id
       AND p.status <> 'ditolak'
       AND j.status <> 'dibatalkan'
       AND j.tanggal_berangkat <= jb.tanggal_pulang
       AND j.tanggal_pulang   >= jb.tanggal_berangkat;
    IF v_bentrok > 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Bentrok jadwal: personel sudah bertugas di tanggal tersebut';
    END IF;
END$$

-- Notifikasi otomatis ke personel yang ditugaskan
CREATE TRIGGER trg_penugasan_notif
AFTER INSERT ON penugasan
FOR EACH ROW
BEGIN
    INSERT INTO notifikasi (user_id, judul, pesan, tipe)
    SELECT NEW.user_id, 'Tugas perjalanan baru',
           CONCAT('Anda ditugaskan sebagai ', REPLACE(NEW.peran,'_',' '), ' untuk ', p.nama_paket,
                  ' tanggal ', DATE_FORMAT(j.tanggal_berangkat,'%d-%m-%Y')),
           'penugasan'
      FROM jadwal_tour j JOIN paket_wisata p ON p.id = j.paket_id
     WHERE j.id = NEW.jadwal_id;
END$$

-- Jadwal otomatis "siap_berangkat" bila semua item checklist H-1 lengkap
CREATE TRIGGER trg_checklist_lengkap
AFTER UPDATE ON checklist_h1
FOR EACH ROW
BEGIN
    DECLARE v_belum INT;
    SELECT COUNT(*) INTO v_belum FROM checklist_h1 WHERE jadwal_id = NEW.jadwal_id AND status = 'belum';
    IF v_belum = 0 THEN
        UPDATE jadwal_tour SET status = 'siap_berangkat'
         WHERE id = NEW.jadwal_id AND status = 'akan_datang';
    END IF;
END$$

-- =====================================================================
-- 10. STORED PROCEDURE
-- =====================================================================

-- Tandai pembayaran terlambat (lewat H-7 belum lunas) dan buat pengingat.
-- Panggil harian dari aplikasi / cron:  CALL sp_cek_pelunasan();
CREATE PROCEDURE sp_cek_pelunasan()
BEGIN
    -- pengingat untuk reservasi yang jatuh tempo dalam 3 hari ke depan
    INSERT INTO pengingat_pembayaran (reservasi_id, jenis, jadwal_kirim)
    SELECT r.id, 'pelunasan_h7', CURDATE()
      FROM reservasi r
     WHERE r.status_pembayaran IN ('menunggu_dp','dp_diterima')
       AND r.status_reservasi <> 'dibatalkan'
       AND r.batas_pelunasan BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 3 DAY)
       AND NOT EXISTS (SELECT 1 FROM pengingat_pembayaran pp
                        WHERE pp.reservasi_id = r.id AND pp.jenis = 'pelunasan_h7'
                          AND pp.jadwal_kirim = CURDATE());

    -- tandai terlambat
    UPDATE reservasi
       SET status_pembayaran = 'terlambat'
     WHERE status_pembayaran IN ('menunggu_dp','dp_diterima')
       AND status_reservasi <> 'dibatalkan'
       AND batas_pelunasan < CURDATE();
END$$

-- Buat 5 item checklist H-1 default untuk satu jadwal:  CALL sp_buat_checklist(1);
CREATE PROCEDURE sp_buat_checklist(IN p_jadwal_id INT UNSIGNED)
BEGIN
    INSERT IGNORE INTO checklist_h1 (jadwal_id, item) VALUES
        (p_jadwal_id, 'konfirmasi_bus'),
        (p_jadwal_id, 'surat_jalan'),
        (p_jadwal_id, 'tour_leader'),
        (p_jadwal_id, 'tim_medis'),
        (p_jadwal_id, 'perlengkapan_p3k');
END$$

DELIMITER ;

-- =====================================================================
-- 11. VIEW untuk dashboard & laporan
-- =====================================================================

-- Ringkasan angka di dashboard admin/pimpinan
CREATE OR REPLACE VIEW v_dashboard_ringkasan AS
SELECT
    (SELECT COUNT(*) FROM reservasi WHERE status_reservasi NOT IN ('dibatalkan','selesai'))       AS reservasi_aktif,
    (SELECT COUNT(*) FROM reservasi)                                                             AS total_reservasi,
    (SELECT COUNT(*) FROM paket_wisata WHERE status = 'aktif')                                  AS total_paket,
    (SELECT COUNT(*) FROM jadwal_tour WHERE status IN ('siap_berangkat','berlangsung'))         AS tur_aktif,
    (SELECT COUNT(*) FROM reservasi WHERE status_pembayaran IN ('menunggu_dp','dp_diterima')
        AND batas_pelunasan BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY))           AS jatuh_tempo_7_hari,
    (SELECT COUNT(*) FROM reservasi WHERE status_pembayaran = 'terlambat')                      AS pembayaran_terlambat,
    (SELECT COUNT(*) FROM komplain WHERE status <> 'selesai')                                   AS komplain_terbuka,
    (SELECT COALESCE(SUM(jumlah),0) FROM pembayaran WHERE status = 'berhasil')                  AS total_pendapatan,
    (SELECT COALESCE(SUM(jumlah),0) FROM pembayaran_vendor)
      + (SELECT COALESCE(SUM(jumlah),0) FROM pengeluaran_operasional)                           AS total_pengeluaran;

-- Daftar pembayaran yang mendekati / melewati H-7
CREATE OR REPLACE VIEW v_pembayaran_jatuh_tempo AS
SELECT r.id, r.kode_booking, r.nama_pemesan, r.no_hp, p.nama_paket,
       j.tanggal_berangkat, r.batas_pelunasan, r.total_bayar,
       COALESCE((SELECT SUM(b.jumlah) FROM pembayaran b
                  WHERE b.reservasi_id = r.id AND b.status = 'berhasil'),0)                    AS sudah_dibayar,
       r.total_bayar - COALESCE((SELECT SUM(b.jumlah) FROM pembayaran b
                  WHERE b.reservasi_id = r.id AND b.status = 'berhasil'),0)                    AS sisa_tagihan,
       DATEDIFF(r.batas_pelunasan, CURDATE())                                                   AS sisa_hari,
       r.status_pembayaran
  FROM reservasi r
  JOIN jadwal_tour  j ON j.id = r.jadwal_id
  JOIN paket_wisata p ON p.id = j.paket_id
 WHERE r.status_pembayaran IN ('menunggu_dp','dp_diterima','terlambat')
   AND r.status_reservasi <> 'dibatalkan';

-- Kesiapan H-1 per jadwal
CREATE OR REPLACE VIEW v_kesiapan_h1 AS
SELECT j.id AS jadwal_id, p.nama_paket, j.tanggal_berangkat, j.status,
       COUNT(c.id)                       AS total_item,
       SUM(c.status = 'lengkap')         AS item_lengkap,
       SUM(c.status = 'belum')           AS item_belum
  FROM jadwal_tour j
  JOIN paket_wisata p ON p.id = j.paket_id
  LEFT JOIN checklist_h1 c ON c.jadwal_id = j.id
 GROUP BY j.id, p.nama_paket, j.tanggal_berangkat, j.status;

-- Pendapatan vs pengeluaran per bulan (grafik "Pendapatan VS Pengeluaran")
CREATE OR REPLACE VIEW v_keuangan_bulanan AS
SELECT bulan,
       SUM(pendapatan)  AS pendapatan,
       SUM(pengeluaran) AS pengeluaran,
       SUM(pendapatan) - SUM(pengeluaran) AS laba_bersih
FROM (
    SELECT DATE_FORMAT(tanggal_bayar,'%Y-%m') AS bulan, jumlah AS pendapatan, 0 AS pengeluaran
      FROM pembayaran WHERE status = 'berhasil'
    UNION ALL
    SELECT DATE_FORMAT(tanggal_bayar,'%Y-%m'), 0, jumlah FROM pembayaran_vendor
    UNION ALL
    SELECT DATE_FORMAT(tanggal,'%Y-%m'), 0, jumlah FROM pengeluaran_operasional
) t
GROUP BY bulan;

-- Rating rata-rata tiap paket
CREATE OR REPLACE VIEW v_rating_paket AS
SELECT p.id AS paket_id, p.nama_paket,
       ROUND(COALESCE(AVG(u.rating),0),1) AS rating,
       COUNT(u.id)                         AS jumlah_ulasan
  FROM paket_wisata p
  LEFT JOIN ulasan u ON u.paket_id = p.id AND u.tampil = 1
 GROUP BY p.id, p.nama_paket;

-- =====================================================================
-- 12. DATA CONTOH (seed)
--     Semua akun contoh memakai kata sandi:  password
-- =====================================================================

INSERT INTO users (nama, email, no_hp, password, role, email_verified_at) VALUES
('Apid Maulana',          'pimpinan@smarttour.com', '082220750885', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pimpinan',    NOW()),
('Admin Smart Tour',      'admin@smarttour.com',    '081233454566', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin',       NOW()),
('Rahmat Samuel Hidayat', 'samuel33@gmail.com',     '082234893791', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'tour_leader', NOW()),
('Rahma Wapala',          'rahmanih@gmail.com',     '083292870938', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'tim_medis',   NOW()),
('Kurniawan',             'kurniawan@smarttour.com','085231254546', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'driver',      NOW()),
('Yunita Rahmah',         'yunita@gmail.com',       '085764732947', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer',    NOW());

INSERT INTO users (nama, email, no_hp, password, role, email_verified_at) VALUES
('Iqbal', 'iqbal@smarttour.com', '081277778888', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'media', NOW());

INSERT INTO pegawai (user_id, nik_pegawai, jabatan, keahlian, bahasa, status_kerja, rating, tanggal_masuk) VALUES
(3, 'TL-001', 'Tour Guide', 'Sejarah, budaya, alam', 'Indonesia, Inggris', 'mahasiswa', 4.9, '2024-02-01'),
(4, 'MD-001', 'Tim Medis',  'P3K, pertolongan pertama', 'Indonesia', 'freelance', NULL, '2024-05-10'),
(5, 'DR-001', 'Driver',     'Rute Jawa-Bali', 'Indonesia', 'tetap', NULL, '2023-01-15'),
(7, 'MDA-001','Media',      'Live TikTok & dokumentasi', 'Indonesia', 'tetap', NULL, '2024-08-01');

INSERT INTO ketersediaan_pegawai (pegawai_id, hari) VALUES
(1,'sen'),(1,'sel'),(1,'kam'),(1,'sab');

INSERT INTO pengaturan_user (user_id) VALUES (1),(2),(3),(4),(5),(6),(7);

INSERT INTO kategori_paket (nama) VALUES ('Pantai'), ('Gunung'), ('Wisata Alam'), ('Sejarah & Budaya'), ('Religi');

INSERT INTO destinasi (nama, provinsi, negara, deskripsi, populer) VALUES
('Bali',         'Bali',                'Indonesia', 'Liburan seru di Pulau Dewata', 1),
('Bromo',        'Jawa Timur',          'Indonesia', 'Rasakan pesona matahari terbit di Gunung Bromo', 1),
('Lombok',       'Nusa Tenggara Barat', 'Indonesia', 'Pantai dan bukit eksotis', 1),
('Labuan Bajo',  'Nusa Tenggara Timur', 'Indonesia', 'Pulau Komodo dan Pink Beach', 1),
('Candi Prambanan','DI Yogyakarta',     'Indonesia', 'Candi Hindu terbesar di Indonesia', 0);

INSERT INTO paket_wisata (kode_paket, nama_paket, destinasi_id, kategori_id, segmen, tipe_paket, deskripsi,
                          durasi_hari, durasi_malam, harga, kuota_maks, titik_jemput, dibuat_oleh) VALUES
('BLI', 'Bali Classic Tour',  1, 1, 'smart_tour',    'fixed',     'Tanah Lot, Pantai Melasti, Garuda Wisnu Kencana', 3, 2, 1250000, 40, 'Bandara Internasional Ngurah Rai', 2),
('BRM', 'Bromo Sunrise Trip', 2, 2, 'smart_holiday', 'open_trip', 'Panorama matahari terbit, lautan pasir, hingga pemandangan pegunungan', 2, 1, 900000, 40, 'Kantor Smart Tour Purwokerto', 2),
('LMB', 'Lombok 4D 2N',       3, 1, 'smart_tour',    'fixed',     'Gili Trawangan dan Pantai Kuta Mandalika', 4, 2, 1700000, 30, 'Bandara Lombok', 2),
('LBJ', 'Labuan Bajo Explore',4, 3, 'smart_holiday', 'fixed',     'Sailing Komodo 3 hari', 3, 2, 2500000, 20, 'Bandara Komodo', 2);

INSERT INTO paket_fasilitas (paket_id, fasilitas) VALUES
(1,'Hotel'),(1,'Transportasi'),(1,'Tiket masuk'),(1,'Makan siang'),(1,'Pemandu wisata'),(1,'Dokumentasi perjalanan'),
(2,'Transportasi (Bus/Mobil)'),(2,'Jeep Bromo'),(2,'Snack & Minuman'),(2,'Pemandu berpengalaman');

INSERT INTO itinerary (paket_id, hari_ke, jam, judul, deskripsi, lokasi, urutan) VALUES
(1, 1, '08:00:00', 'Penjemputan wisatawan',      'Titik penjemputan di bandara',    'Bandara Ngurah Rai', 1),
(1, 1, '14:00:00', 'Mengunjungi Tanah Lot',      'Pura yang indah di tepi laut',    'Tanah Lot', 2),
(1, 1, '18:00:00', 'Check in hotel & istirahat', NULL,                              'The Vila Bali', 3),
(1, 2, '09:00:00', 'Pantai Melasti',             NULL,                              'Uluwatu', 1),
(1, 3, '10:00:00', 'Garuda Wisnu Kencana',       'Dilanjutkan kepulangan',          'GWK', 1),
(2, 1, '22:00:00', 'Penjemputan dan perjalanan menuju Bromo', NULL,                 'Purwokerto', 1),
(2, 2, '04:00:00', 'Sunrise Penanjakan',         'Sunrise, lautan pasir, dan kembali', 'Bromo', 1);

INSERT INTO layanan_tambahan (nama, harga, satuan) VALUES
('Travel Insurance',         25000, 'per_orang'),
('Dokumentasi Profesional',  50000, 'per_pesanan'),
('Snack & Minuman',          20000, 'per_orang');

INSERT INTO paket_tujuan (paket_id, nama_tujuan, urutan) VALUES
(1, 'Tanah Lot', 1), (1, 'Pantai Melasti', 2), (1, 'Garuda Wisnu Kencana', 3),
(2, 'Penanjakan', 1), (2, 'Lautan Pasir', 2), (2, 'Kawah Bromo', 3);

INSERT INTO jadwal_tour (paket_id, tanggal_berangkat, tanggal_pulang, jam_berangkat, kuota) VALUES
(1, '2026-12-21', '2026-12-23', '08:00:00', 40),
(2, '2026-12-26', '2026-12-27', '22:00:00', 40),
(3, '2027-01-10', '2027-01-13', '07:00:00', 30);

INSERT INTO vendor (nama_vendor, kategori, kontak_person, no_hp, alamat, kapasitas, keterangan) VALUES
('Sinar Jaya Trans', 'transportasi', 'Bambang', '0835758439',  'Jln. Veteran No 32, Pabuaran, Purwokerto', 40, 'Bus pariwisata 40 seat'),
('Trans Jaya',       'transportasi', 'Iqbal',   '0837463728',  'Purwokerto',                               40, 'Plat D 3342 IK'),
('Hotel Anugrah',    'hotel',        'Seto',    '081211112222','Denpasar, Bali',                           60, NULL),
('The Vila Bali',    'hotel',        'Gufron',  '081233334444','Kuta, Bali',                               30, NULL),
('Bali Food',        'restoran',     'Dwi',     '081255556666','Kuta, Bali',                              100, NULL);

INSERT INTO kontrak_vendor (vendor_id, no_kontrak, tanggal_mulai, tanggal_selesai, setuju_sop) VALUES
(1, 'KTR/2026/001', '2026-01-01', '2026-12-31', 1),
(3, 'KTR/2026/002', '2026-01-01', '2026-12-31', 1);

-- Inquiry + perhitungan biaya (contoh custom trip sekolah)
INSERT INTO inquiry (no_inquiry, nama_pelanggan, instansi, segmen_pelanggan, no_hp, sumber, paket_id, tujuan,
                     jumlah_peserta, tanggal_rencana, kebutuhan, status, admin_id) VALUES
('INQ-20261201-001', 'Ibu Sari', 'SMP Negeri 1 Purwokerto', 'smp_sma', '081298765432', 'whatsapp', NULL, 'Yogyakarta',
 40, '2027-02-15', 'Study tour 1 hari ke Prambanan + outbound', 'proposal_dikirim', 2);

INSERT INTO perhitungan_biaya (inquiry_id, jumlah_peserta, total_modal, margin_persen, harga_per_orang, total_harga,
                               luar_margin, status_persetujuan, dibuat_oleh) VALUES
(1, 40, 14000000, 15, 402500, 16100000, 0, 'tidak_perlu', 2);

INSERT INTO rincian_biaya (perhitungan_id, komponen, kategori, qty, harga_satuan, subtotal) VALUES
(1, 'Sewa bus 40 seat',    'transportasi', 1,  4500000, 4500000),
(1, 'Tiket Prambanan',     'tiket_wisata', 40, 50000,   2000000),
(1, 'Makan siang',         'konsumsi',     40, 35000,   1400000),
(1, 'Paket outbound',      'lainnya',      1,  5100000, 5100000),
(1, 'Honor TL & tim medis','personel',     2,  500000,  1000000);

-- Reservasi contoh (batas_pelunasan diisi otomatis oleh trigger)
INSERT INTO reservasi (kode_booking, user_id, jadwal_id, nama_pemesan, email, no_hp, tipe_perjalanan, jumlah_peserta,
                       harga_per_orang, subtotal, biaya_tambahan, diskon, total_bayar, nominal_dp, batas_dp,
                       status_reservasi, dikonfirmasi_oleh) VALUES
('BLI3234', 6, 1, 'Yunita Rahmah', 'yunita@gmail.com', '085764732947', 'grup', 2,
 1250000, 2500000, 50000, 200000, 2350000, 1000000, '2026-12-08', 'dikonfirmasi', 2);

INSERT INTO peserta (reservasi_id, nama, no_hp, jenis_kelamin) VALUES
(1, 'Yunita Rahmah', '085764732947', 'P'),
(1, 'Dwi Visca',     '081200001111', 'P');

INSERT INTO reservasi_tambahan (reservasi_id, tambahan_id, qty, harga, subtotal) VALUES
(1, 1, 2, 25000, 50000);

INSERT INTO surat_order (no_so, reservasi_id, tanggal_terbit, diterbitkan_oleh) VALUES
('SO/2026/12/0001', 1, '2026-12-04', 2);

-- Pembayaran DP: dibuat "menunggu", lalu diverifikasi -> trigger ubah status reservasi
INSERT INTO pembayaran (no_pembayaran, reservasi_id, jenis, metode, penyedia, jumlah, status) VALUES
('PAY-20261204-001', 1, 'dp', 'transfer_bank', 'BCA', 1000000, 'menunggu');
UPDATE pembayaran SET status = 'berhasil', diverifikasi_oleh = 2, tanggal_verifikasi = NOW() WHERE id = 1;

INSERT INTO jadwal_vendor (jadwal_id, vendor_id, layanan, qty, harga_total, status_booking, status_bayar) VALUES
(1, 1, 'Bus pariwisata 40 seat', 1, 6000000, 'terkunci', 'dp'),
(1, 4, 'Kamar deluxe 2 malam',   10, 8000000, 'terkunci', 'dp');

INSERT INTO pembayaran_vendor (jadwal_vendor_id, jenis, jumlah, tanggal_bayar, dicatat_oleh) VALUES
(1, 'dp', 2000000, '2026-12-04', 2),
(2, 'dp', 3000000, '2026-12-04', 2);

INSERT INTO penugasan (jadwal_id, user_id, peran, ditugaskan_oleh) VALUES
(1, 3, 'tour_leader', 2),
(1, 4, 'tim_medis',   2),
(1, 5, 'driver',      2);

CALL sp_buat_checklist(1);

INSERT INTO ulasan (user_id, paket_id, reservasi_id, rating, komentar) VALUES
(6, 1, 1, 5, 'Sangat nyaman dan aman, saya sangat puas');

INSERT INTO percakapan (customer_id, admin_id, reservasi_id) VALUES (6, 2, 1);
INSERT INTO pesan (percakapan_id, pengirim_id, isi) VALUES
(1, 6, 'Untuk dokumen ini bisa diunduh kembali?'),
(1, 2, 'Tentu! Silakan unduh kembali melalui menu Dokumen ya');

INSERT INTO log_aktivitas (user_id, aktivitas, tabel, data_id) VALUES
(2, 'Reservasi BLI3234 dikonfirmasi', 'reservasi', 1),
(2, 'Pembayaran DP BLI3234 diverifikasi', 'pembayaran', 1);

-- =====================================================================
-- SELESAI. Cek hasil:
--   SELECT * FROM v_dashboard_ringkasan;
--   SELECT * FROM v_pembayaran_jatuh_tempo;
--   SELECT * FROM v_kesiapan_h1;
-- =====================================================================
