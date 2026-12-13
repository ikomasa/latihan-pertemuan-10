-- Import saat database "perpustakaan" sedang dipilih di phpMyAdmin.
-- Hanya menambah 1 tabel baru, tabel lama tidak diubah.
CREATE TABLE IF NOT EXISTS api_tokens (
  token CHAR(64) PRIMARY KEY,
  user_id INT NOT NULL,
  expired_at DATETIME NOT NULL
);
