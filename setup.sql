-- ============================
-- Porto Personal Home Page DB
-- ============================

CREATE TABLE IF NOT EXISTS users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS level (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS studies (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nama VARCHAR(200) NOT NULL,
  idlevel INT NOT NULL,
  keterangan TEXT,
  tahun_lulus YEAR NOT NULL,
  foto_sekolah VARCHAR(255),
  CONSTRAINT fk_studies_level FOREIGN KEY (idlevel) REFERENCES level(id)
);

-- Seed level
-- If you run this multiple times, it will insert duplicates because the table has no unique constraint on `nama`.
INSERT INTO level (nama) VALUES
  ('TK'),
  ('SD'),
  ('SMP'),
  ('SMA'),
  ('S1'),
  ('S2'),
  ('S3');

-- Create a user (example)
-- You must generate a real bcrypt hash for your password using PHP's password_hash().
-- Example (conceptual):
--   password_hash("your_password_here", PASSWORD_DEFAULT)
-- Then paste the resulting hash into the INSERT below.
--
-- INSERT INTO users (username, password, role)
-- VALUES ('admin', '$2y$....', 'admin');

