-- =====================================================
-- Quiz PBWL - Sistem Informasi Pemesanan Ayam
-- Jalankan di phpMyAdmin (tab SQL) atau import file ini
-- =====================================================

CREATE DATABASE IF NOT EXISTS dbpemesananayam
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE dbpemesananayam;

-- -----------------------------------------------------
-- Tabel pelanggan
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS tb_pelanggan (
    pel_id INT(11) NOT NULL AUTO_INCREMENT,
    pel_nama VARCHAR(100) NOT NULL,
    pel_alamat TEXT NOT NULL,
    pel_hp VARCHAR(30) NOT NULL,
    PRIMARY KEY (pel_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Tabel layanan (jenis ayam dan harga per kilogram)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS tb_layanan (
    lay_id INT(11) NOT NULL AUTO_INCREMENT,
    lay_jenis VARCHAR(100) NOT NULL,
    lay_harga INT(11) NOT NULL,
    PRIMARY KEY (lay_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Tabel transaksi (pesanan ayam)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS tb_transaksi (
    trans_id INT(11) NOT NULL AUTO_INCREMENT,
    trans_id_pelanggan INT(11) NOT NULL,
    trans_id_layanan INT(11) NOT NULL,
    trans_tgl_masuk DATE NOT NULL,
    trans_tgl_selesai DATE NOT NULL,
    trans_berat INT(11) NOT NULL,
    trans_total INT(11) NOT NULL,
    PRIMARY KEY (trans_id),
    KEY idx_trans_pelanggan (trans_id_pelanggan),
    KEY idx_trans_layanan (trans_id_layanan),
    CONSTRAINT fk_trans_pelanggan
        FOREIGN KEY (trans_id_pelanggan) REFERENCES tb_pelanggan (pel_id),
    CONSTRAINT fk_trans_layanan
        FOREIGN KEY (trans_id_layanan) REFERENCES tb_layanan (lay_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Tabel users (untuk login)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS tb_users (
    user_id INT(11) NOT NULL AUTO_INCREMENT,
    user_name VARCHAR(50) NOT NULL,
    user_password VARCHAR(256) NOT NULL,
    user_namalengkap VARCHAR(100) NOT NULL,
    user_aktif TINYINT(3) NOT NULL DEFAULT 1,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_user_name (user_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Data awal
-- -----------------------------------------------------
INSERT INTO tb_pelanggan (pel_nama, pel_alamat, pel_hp) VALUES
('Siti Rahmawati', 'Jl. Gatot Subroto No. 25, Medan', '082167890123'),
('Andin', 'Tuntungan', '089262729112'),
('Yani', 'Pancing', '082416256251'),
('Dina', 'Sutomo', '08946252726');

INSERT INTO tb_layanan (lay_jenis, lay_harga) VALUES
('Ayam Broiler', 38000),
('Ayam Kampung', 75000),
('Ayam Pejantan', 55000);

INSERT INTO tb_transaksi
    (trans_id_pelanggan, trans_id_layanan, trans_tgl_masuk, trans_tgl_selesai, trans_berat, trans_total) VALUES
(1, 1, '2026-11-28', '2026-11-29', 5, 190000),
(2, 2, '2026-11-29', '2026-11-30', 3, 225000),
(3, 3, '2026-11-30', '2026-12-01', 4, 220000),
(4, 1, '2026-12-01', '2026-12-02', 20, 760000);

-- Akun login: username = admin, password = admin (disimpan sebagai hash bcrypt)
INSERT INTO tb_users (user_name, user_password, user_namalengkap, user_aktif) VALUES
('admin', '$2y$12$VzOIvC7uORdGAVxcAdBvteF9jqQTzEc9j4ZLNJI0..W742fqdww5W', 'Administrator', 1);
