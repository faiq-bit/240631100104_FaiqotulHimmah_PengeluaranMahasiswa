-- =====================================================
-- Database : db_pengeluaran
-- Aplikasi : Pencatatan Pengeluaran Mahasiswa
-- Framework: CodeIgniter 3 + MySQL
-- =====================================================

CREATE DATABASE IF NOT EXISTS db_pengeluaran;
USE db_pengeluaran;

-- -----------------------------------------------------
-- Tabel utama: pengeluaran
-- -----------------------------------------------------
CREATE TABLE pengeluaran (
  id_pengeluaran INT(11)      NOT NULL AUTO_INCREMENT,
  tanggal        DATE         NOT NULL,
  kategori       VARCHAR(50)  NOT NULL,
  keterangan     VARCHAR(255) NOT NULL,
  nominal        INT(11)      NOT NULL,
  created_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_pengeluaran)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Data dummy (contoh)
-- -----------------------------------------------------
INSERT INTO pengeluaran (tanggal, kategori, keterangan, nominal) VALUES
('2026-12-01', 'Makan',        'Nasi pecel di kantin kampus',        12000),
('2026-12-01', 'Transportasi', 'Bensin motor',                       25000),
('2026-12-02', 'Kuliah',       'Fotokopi modul Pemrograman CMS',     15000),
('2026-12-03', 'Makan',        'Ayam geprek + es teh',               18000),
('2026-12-04', 'Kos',          'Iuran listrik kos bulan Desember',   50000),
('2026-12-05', 'Hiburan',      'Nongkrong di kafe bareng teman',     30000),
('2026-12-06', 'Kuliah',       'Beli kuota internet 20 GB',          65000),
('2026-12-07', 'Lainnya',      'Sabun, sampo, dan pasta gigi',       35000);

-- -----------------------------------------------------
-- Tabel admin (login) - akun: faiqotul / faiqotul123
-- -----------------------------------------------------
CREATE TABLE admin (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50)  UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  nama     VARCHAR(100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO admin (username, password, nama) VALUES
('faiqotul', '$2y$10$Q.66XpJlHrpjR9G.l.AD1e1L07TzqwjpxNaNBcer6kL1/2Jo9MlxC', 'Faiqotul');
