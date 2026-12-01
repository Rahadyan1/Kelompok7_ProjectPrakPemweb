-- Database Gelanggang (versi simple). Import lewat phpMyAdmin.
CREATE DATABASE IF NOT EXISTS gelanggang;
USE gelanggang;

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS communities;
DROP TABLE IF EXISTS courts;
DROP TABLE IF EXISTS users;

-- Akun pengguna
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

-- Data lapangan
CREATE TABLE courts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  olahraga VARCHAR(30) NOT NULL,
  lokasi VARCHAR(100) NOT NULL,
  harga INT NOT NULL,
  jam_buka TIME NOT NULL,
  jam_tutup TIME NOT NULL
);

-- Data booking: menghubungkan user dan lapangan
CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  court_id INT NOT NULL,
  tanggal DATE NOT NULL,
  jam_mulai TIME NOT NULL,
  jam_selesai TIME NOT NULL,
  catatan VARCHAR(255),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (court_id) REFERENCES courts(id) ON DELETE CASCADE
);

-- Data komunitas + link grup
CREATE TABLE communities (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  deskripsi VARCHAR(255) NOT NULL,
  link_grup VARCHAR(255) NOT NULL
);

INSERT INTO courts (nama, olahraga, lokasi, harga, jam_buka, jam_tutup) VALUES
('Futsal Garuda A',    'Futsal',    'Jl. Kaliurang Km 5',  120000, '08:00', '23:00'),
('Futsal Garuda B',    'Futsal',    'Jl. Kaliurang Km 5',  100000, '08:00', '23:00'),
('Badminton Merapi 1', 'Badminton', 'Jl. Monjali No. 12',   45000, '07:00', '22:00'),
('Tenis Kotabaru',     'Tenis',     'Jl. Suroto, Kotabaru', 90000, '06:00', '20:00'),
('Basket Sleman Hall', 'Basket',    'Jl. Magelang Km 8',    80000, '08:00', '22:00');

INSERT INTO communities (nama, deskripsi, link_grup) VALUES
('Komunitas Futsal',    'Mabar tiap Jumat malam dan cari lawan sparing.', 'https://chat.whatsapp.com/GANTI-LINK-FUTSAL'),
('Komunitas Badminton', 'Main santai dan latihan teknik, semua level.',   'https://chat.whatsapp.com/GANTI-LINK-BADMINTON'),
('Komunitas Tenis',     'Cari partner tanding dan info turnamen.',        'https://chat.whatsapp.com/GANTI-LINK-TENIS'),
('Komunitas Basket',    'Pickup game akhir pekan.',                       'https://t.me/GANTI_LINK_BASKET');
