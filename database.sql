CREATE DATABASE IF NOT EXISTS db_pelanggaran;

USE db_pelanggaran;

CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'guru', 'siswa') NOT NULL
);

CREATE TABLE IF NOT EXISTS kelas (
    id_kelas INT AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS guru (
    id_guru INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    id_user INT NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS siswa (
    id_siswa INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nis VARCHAR(20) NOT NULL UNIQUE,
    id_kelas INT NOT NULL,
    id_user INT NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS kategori_pelanggaran (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_pelanggaran VARCHAR(100) NOT NULL UNIQUE,
    point INT NOT NULL
);

CREATE TABLE IF NOT EXISTS pelanggaran (
    id_pelanggaran INT AUTO_INCREMENT PRIMARY KEY,
    id_siswa INT NOT NULL,
    id_kategori INT NOT NULL,
    id_guru INT NOT NULL,
    tanggal DATE NOT NULL,
    keterangan TEXT NULL
);

CREATE TABLE IF NOT EXISTS panggilan_orang_tua (
    id_panggilan INT AUTO_INCREMENT PRIMARY KEY,
    id_siswa INT NOT NULL UNIQUE,
    total_poin INT NOT NULL,
    tanggal DATE NOT NULL
);

INSERT INTO users (username, password, role) VALUES
('admin', 'admin123', 'admin'),
('guru', 'guru123', 'guru'),
('siswa', 'siswa123', 'siswa')
ON DUPLICATE KEY UPDATE
    password = VALUES(password),
    role = VALUES(role);

INSERT IGNORE INTO kelas (nama_kelas) VALUES
('XI RPL B'),
('XI RPL A'),
('XI RPL C');

INSERT IGNORE INTO kategori_pelanggaran (nama_pelanggaran, point) VALUES
('Rambut Panjang bagi Laki-laki', 10),
('Atribut Tidak Lengkap', 10),
('Terlambat', 10),
('Berkelahi', 30),
('Merokok', 50);

INSERT INTO guru (nama, id_user)
SELECT 'Budi Santoso', u.id_user
FROM users u
WHERE u.username = 'guru'
  AND NOT EXISTS (SELECT 1 FROM guru g WHERE g.id_user = u.id_user);

INSERT INTO siswa (nama, nis, id_kelas, id_user)
SELECT 'Andi Pratama', '2024001', kl.id_kelas, u.id_user
FROM users u
JOIN kelas kl ON kl.nama_kelas = 'XI RPL B'
WHERE u.username = 'siswa'
  AND NOT EXISTS (SELECT 1 FROM siswa s WHERE s.id_user = u.id_user);
