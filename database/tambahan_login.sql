-- =====================================================
-- TAMBAHAN LOGIN (jalankan SETELAH db_pengeluaran.sql)
-- Mengikuti materi lanjutan Langkah 10-12 (Login Admin)
-- Akun   : username faiqotul / password faiqotul123
-- =====================================================

USE db_pengeluaran;

CREATE TABLE IF NOT EXISTS admin (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50)  UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,   -- 255 karena hasil password_hash() panjang
  nama     VARCHAR(100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- password disimpan dalam bentuk HASH, bukan teks asli
INSERT INTO admin (username, password, nama) VALUES
('faiqotul', '$2y$10$Q.66XpJlHrpjR9G.l.AD1e1L07TzqwjpxNaNBcer6kL1/2Jo9MlxC', 'Faiqotul');
