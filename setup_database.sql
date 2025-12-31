

CREATE DATABASE IF NOT EXISTS db_nailart CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_nailart;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    no_hp VARCHAR(15),
    role ENUM('pelanggan') DEFAULT 'pelanggan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE services (
    service_id INT AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10,2) NOT NULL,
    durasi_menit INT DEFAULT 60,
    gambar VARCHAR(255) DEFAULT 'default.jpg'
) ENGINE=InnoDB;

CREATE TABLE bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    service_id INT NOT NULL,
    tanggal DATE NOT NULL,
    waktu TIME NOT NULL,
    status ENUM('menunggu', 'dikonfirmasi', 'selesai', 'dibatalkan') DEFAULT 'menunggu',
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(service_id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO services (nama_layanan, deskripsi, harga, durasi_menit, gambar) VALUES
('Full Set Acrylic', 'Kuku palsu lengkap dengan akrilik', 150000, 90, 'acrylic.jpg'),
('Nail Art Simple', 'Desain sederhana di kuku alami', 75000, 60, 'simple_art.jpg'),
('Gel Polish', 'Cat kuku tahan lama dengan UV gel', 100000, 45, 'gel.jpg'),
('Nail Extension', 'Perpanjangan kuku dengan bentuk custom', 200000, 120, 'extension.jpg');

INSERT INTO users (nama, email, password, no_hp) VALUES
('Bunga Cantik', 'bunga@example.com', '$2y$10$YourActualHashHere', '081234567890'),
('Sari Indah', 'sari@example.com', '$2y$10$YourActualHashHere', '081234567891');