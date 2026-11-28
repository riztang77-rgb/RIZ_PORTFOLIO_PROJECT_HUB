-- =============================================================
-- SISTEM HAJI MODERN - Database Schema
-- Import langsung ke phpMyAdmin
-- =============================================================

CREATE DATABASE IF NOT EXISTS sistem_haji_modern CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sistem_haji_modern;

-- =====================
-- TABLE: users (role: admin, finance, staff, pimpinan)
-- =====================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('admin','finance','staff','pimpinan') NOT NULL DEFAULT 'staff',
    foto VARCHAR(255) DEFAULT NULL,
    status ENUM('aktif','nonaktif') DEFAULT 'aktif',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Password akan di-set otomatis ke "haji123" oleh file setup_admin.php
-- (WAJIB dijalankan 1x lewat browser setelah import database ini, lihat README)
INSERT INTO users (username, password, nama_lengkap, role) VALUES
('admin', '', 'Administrator', 'admin'),
('finance', '', 'Bagian Keuangan', 'finance'),
('staff', '', 'Staff Operasional', 'staff'),
('pimpinan', '', 'Pimpinan', 'pimpinan');

-- =====================
-- TABLE: paket
-- =====================
CREATE TABLE paket (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_paket VARCHAR(20) NOT NULL UNIQUE,
    nama_paket VARCHAR(100) NOT NULL,
    jenis ENUM('Reguler','Plus','VIP','Umroh') DEFAULT 'Reguler',
    harga DECIMAL(15,2) NOT NULL DEFAULT 0,
    fasilitas TEXT,
    hotel VARCHAR(150),
    transportasi VARCHAR(150),
    maskapai VARCHAR(100),
    tanggal_keberangkatan DATE,
    tanggal_kepulangan DATE,
    kuota INT NOT NULL DEFAULT 0,
    status ENUM('buka','tutup','selesai') DEFAULT 'buka',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO paket (kode_paket, nama_paket, jenis, harga, fasilitas, hotel, transportasi, maskapai, tanggal_keberangkatan, tanggal_kepulangan, kuota, status) VALUES
('HR-2027-01', 'Haji Reguler Gelombang 1', 'Reguler', 45000000, 'Makan 3x, Manasik 5x, Perlengkapan, Muthawif', 'Hotel Bintang 3 Makkah-Madinah', 'Bus AC Full', 'Saudia Airlines', '2027-05-10', '2027-06-20', 45, 'buka'),
('HP-2027-01', 'Haji Plus Eksekutif', 'Plus', 85000000, 'Makan 3x, Manasik 5x, Perlengkapan Premium, Muthawif Pribadi', 'Hotel Bintang 5 dekat Masjidil Haram', 'Bus VIP AC', 'Garuda Indonesia', '2027-05-15', '2027-06-15', 25, 'buka'),
('UM-2026-12', 'Umroh Akhir Tahun', 'Umroh', 28000000, 'Makan 3x, Ziarah, Perlengkapan', 'Hotel Bintang 4', 'Bus AC', 'Saudia Airlines', '2026-12-20', '2026-12-30', 40, 'buka');

-- =====================
-- TABLE: jamaah
-- =====================
CREATE TABLE jamaah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_pendaftaran VARCHAR(30) NOT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    nik VARCHAR(20) NOT NULL,
    no_kk VARCHAR(20),
    tempat_lahir VARCHAR(50),
    tanggal_lahir DATE,
    jenis_kelamin ENUM('L','P') NOT NULL,
    alamat TEXT,
    no_hp VARCHAR(20),
    email VARCHAR(100),
    nama_kontak_darurat VARCHAR(100),
    hp_kontak_darurat VARCHAR(20),
    paket_id INT,
    status_pembayaran ENUM('belum_bayar','dp','cicilan','lunas') DEFAULT 'belum_bayar',
    status_dokumen ENUM('belum_lengkap','lengkap') DEFAULT 'belum_lengkap',
    status_keberangkatan ENUM('menunggu','siap','berangkat','pulang','batal') DEFAULT 'menunggu',
    catatan TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (paket_id) REFERENCES paket(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO jamaah (no_pendaftaran, nama_lengkap, nik, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, no_hp, email, paket_id, status_pembayaran, status_dokumen, status_keberangkatan) VALUES
('JM-2026-0001', 'Ahmad Fauzi', '3372010101800001', 'Surakarta', '1980-01-01', 'L', 'Jl. Slamet Riyadi No. 10, Surakarta', '081234567001', 'ahmad.fauzi@mail.com', 1, 'cicilan', 'belum_lengkap', 'menunggu'),
('JM-2026-0002', 'Siti Aminah', '3372010202850002', 'Sragen', '1985-02-02', 'P', 'Jl. Veteran No. 5, Sragen', '081234567002', 'siti.aminah@mail.com', 1, 'lunas', 'lengkap', 'siap'),
('JM-2026-0003', 'Bambang Wijaya', '3372010303780003', 'Klaten', '1978-03-03', 'L', 'Jl. Pemuda No. 20, Klaten', '081234567003', 'bambang.w@mail.com', 2, 'dp', 'belum_lengkap', 'menunggu'),
('JM-2026-0004', 'Dewi Lestari', '3372010404900004', 'Surakarta', '1990-04-04', 'P', 'Jl. Adi Sucipto No. 8, Surakarta', '081234567004', 'dewi.lestari@mail.com', 3, 'belum_bayar', 'belum_lengkap', 'menunggu');

-- =====================
-- TABLE: pembayaran (pemasukan / cicilan jamaah)
-- =====================
CREATE TABLE pembayaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_transaksi VARCHAR(30) NOT NULL UNIQUE,
    jamaah_id INT NOT NULL,
    tanggal DATE NOT NULL,
    jumlah DECIMAL(15,2) NOT NULL,
    metode ENUM('Cash','Transfer Bank','EDC','Lainnya') DEFAULT 'Transfer Bank',
    jenis_pembayaran ENUM('DP','Cicilan','Pelunasan') DEFAULT 'Cicilan',
    keterangan VARCHAR(255),
    dicatat_oleh INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (jamaah_id) REFERENCES jamaah(id) ON DELETE CASCADE,
    FOREIGN KEY (dicatat_oleh) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO pembayaran (no_transaksi, jamaah_id, tanggal, jumlah, metode, jenis_pembayaran, keterangan, dicatat_oleh) VALUES
('TRX-2026-0001', 1, '2026-08-01', 15000000, 'Transfer Bank', 'DP', 'DP awal pendaftaran', 1),
('TRX-2026-0002', 2, '2026-07-15', 45000000, 'Transfer Bank', 'Pelunasan', 'Pelunasan penuh', 1),
('TRX-2026-0003', 3, '2026-08-10', 20000000, 'Cash', 'DP', 'DP paket plus', 2);

-- =====================
-- TABLE: pengeluaran
-- =====================
CREATE TABLE pengeluaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_bukti VARCHAR(30) NOT NULL UNIQUE,
    tanggal DATE NOT NULL,
    kategori ENUM('Operasional','Hotel','Transportasi','Konsumsi','Gaji','Marketing','Lainnya') DEFAULT 'Operasional',
    jumlah DECIMAL(15,2) NOT NULL,
    keterangan VARCHAR(255),
    dicatat_oleh INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (dicatat_oleh) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO pengeluaran (no_bukti, tanggal, kategori, jumlah, keterangan, dicatat_oleh) VALUES
('EXP-2026-0001', '2026-08-05', 'Operasional', 2500000, 'ATK dan operasional kantor', 1),
('EXP-2026-0002', '2026-08-12', 'Marketing', 5000000, 'Iklan sosial media', 2);

-- =====================
-- TABLE: invoice
-- =====================
CREATE TABLE invoice (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_invoice VARCHAR(30) NOT NULL UNIQUE,
    jamaah_id INT NOT NULL,
    tanggal DATE NOT NULL,
    jumlah_tagihan DECIMAL(15,2) NOT NULL,
    jatuh_tempo DATE,
    status ENUM('belum_dibayar','sebagian','lunas') DEFAULT 'belum_dibayar',
    keterangan VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (jamaah_id) REFERENCES jamaah(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO invoice (no_invoice, jamaah_id, tanggal, jumlah_tagihan, jatuh_tempo, status, keterangan) VALUES
('INV-2026-0001', 1, '2026-08-01', 45000000, '2027-04-01', 'sebagian', 'Tagihan paket Haji Reguler'),
('INV-2026-0002', 3, '2026-08-10', 85000000, '2027-04-15', 'sebagian', 'Tagihan paket Haji Plus');

-- =====================
-- TABLE: dokumen jamaah
-- =====================
CREATE TABLE dokumen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jamaah_id INT NOT NULL,
    jenis_dokumen ENUM('KTP','KK','Paspor','Buku Nikah','Kartu Kuning','Foto','Surat Mahram','Lainnya') NOT NULL,
    nama_file VARCHAR(255),
    path_file VARCHAR(255),
    status ENUM('belum_upload','sudah_upload','terverifikasi') DEFAULT 'belum_upload',
    uploaded_at DATETIME DEFAULT NULL,
    FOREIGN KEY (jamaah_id) REFERENCES jamaah(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================
-- TABLE: jadwal (manasik, penerbangan, hotel, transportasi)
-- =====================
CREATE TABLE jadwal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paket_id INT NOT NULL,
    jenis ENUM('Manasik','Penerbangan','Hotel','Transportasi','Lainnya') NOT NULL,
    judul VARCHAR(150) NOT NULL,
    tanggal DATE NOT NULL,
    waktu TIME,
    lokasi VARCHAR(150),
    keterangan TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (paket_id) REFERENCES paket(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO jadwal (paket_id, jenis, judul, tanggal, waktu, lokasi, keterangan) VALUES
(1, 'Manasik', 'Manasik Haji Pertemuan 1', '2026-10-05', '08:00:00', 'Aula Kantor Pusat', 'Wajib membawa perlengkapan ihram'),
(1, 'Penerbangan', 'Keberangkatan Jakarta - Jeddah', '2027-05-10', '20:00:00', 'Bandara Soekarno-Hatta', 'Terminal 3 Ultimate'),
(2, 'Manasik', 'Manasik Haji Plus Pertemuan 1', '2026-10-12', '09:00:00', 'Aula Kantor Pusat', 'Sesi khusus jamaah plus');

-- =====================
-- TABLE: notifikasi (log notifikasi sistem)
-- =====================
CREATE TABLE notifikasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    pesan VARCHAR(255) NOT NULL,
    tipe ENUM('warning','info','danger','success') DEFAULT 'info',
    is_read TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================
-- TABLE: activity_log (aktivitas terbaru di dashboard)
-- =====================
CREATE TABLE activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    aktivitas VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO activity_log (user_id, aktivitas) VALUES
(1, 'Menambahkan jamaah baru: Ahmad Fauzi'),
(2, 'Mencatat pembayaran DP dari Bambang Wijaya'),
(1, 'Membuat paket baru: Umroh Akhir Tahun');

-- =====================
-- VIEW: rekap keuangan sederhana (opsional, mempermudah laporan)
-- =====================
CREATE OR REPLACE VIEW v_rekap_bulanan AS
SELECT
  DATE_FORMAT(tanggal, '%Y-%m') AS periode,
  'Pemasukan' AS tipe,
  SUM(jumlah) AS total
FROM pembayaran GROUP BY periode
UNION ALL
SELECT
  DATE_FORMAT(tanggal, '%Y-%m') AS periode,
  'Pengeluaran' AS tipe,
  SUM(jumlah) AS total
FROM pengeluaran GROUP BY periode;

-- =====================
-- VERIFIKASI EMAIL + WHATSAPP
-- =====================
ALTER TABLE jamaah
    ADD COLUMN email_verified_at DATETIME NULL DEFAULT NULL,
    ADD COLUMN phone_verified_at DATETIME NULL DEFAULT NULL;

CREATE TABLE verification_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jamaah_id INT NOT NULL,
    type ENUM('email','phone') NOT NULL,
    destination VARCHAR(150) NOT NULL,
    code_hash VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_verification_lookup (jamaah_id, type, used_at),
    FOREIGN KEY (jamaah_id) REFERENCES jamaah(id) ON DELETE CASCADE
) ENGINE=InnoDB;
