-- ============================================
-- SIJARAK - Sistem Informasi Jalan Rusak
-- Database: sijarak
-- ============================================

CREATE DATABASE IF NOT EXISTS sijarak CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sijarak;

-- Tabel status laporan
CREATE TABLE status (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_status VARCHAR(50) NOT NULL,
    keterangan VARCHAR(255)
) ENGINE=InnoDB;

INSERT INTO status (nama_status, keterangan) VALUES
('Menunggu', 'Laporan baru, belum diproses'),
('Dalam Proses', 'Laporan sedang ditangani oleh dinas terkait'),
('Selesai', 'Perbaikan telah selesai dilakukan');

-- Tabel pengguana
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','member') NOT NULL DEFAULT 'member',
    no_hp VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Password: admin123 (hashed)
INSERT INTO users (nama, email, password, role, no_hp) VALUES
('Administrator', 'admin@sijarak.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '081234567890'),
('Ahmad Rifaldi', 'ahmad@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', '082111222333'),
('Siti Nurhaliza', 'siti@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', '085333444555');

-- Tabel laporan
CREATE TABLE laporan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    judul VARCHAR(200) NOT NULL,
    deskripsi TEXT NOT NULL,
    lokasi VARCHAR(255) NOT NULL,
    kecamatan VARCHAR(100) NOT NULL,
    latitude DECIMAL(10,7),
    longitude DECIMAL(10,7),
    tingkat_kerusakan ENUM('Ringan','Sedang','Parah') NOT NULL DEFAULT 'Sedang',
    status_id INT NOT NULL DEFAULT 1,
    catatan_admin TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (status_id) REFERENCES status(id)
) ENGINE=InnoDB;

INSERT INTO laporan (user_id, judul, deskripsi, lokasi, kecamatan, latitude, longitude, tingkat_kerusakan, status_id, catatan_admin) VALUES
(2, 'Jalan berlubang di Jl. Piere Tendean', 'Terdapat lubang berdiameter kurang lebih 60cm di tengah jalan, sangat berbahaya terutama saat malam hari dan hujan. Sudah ada beberapa pengendara motor yang hampir terjatuh.', 'Jl. Piere Tendean, Sario', 'Sario', 1.4623, 124.8422, 'Parah', 2, 'Sudah dikoordinasikan dengan Dinas PU setempat.'),
(3, 'Aspal terkelupas di Jl. Sam Ratulangi', 'Lapisan aspal terkelupas akibat genangan air yang terus menerus. Kondisi ini membahayakan pengendara dan memperlambat arus lalu lintas.', 'Jl. Sam Ratulangi, Tikala', 'Tikala', 1.4915, 124.8487, 'Sedang', 1, NULL),
(2, 'Jalan retak di Jl. Sudirman', 'Terdapat retakan memanjang sekitar 15 meter dan amblas sekitar 5cm. Perlu penanganan segera sebelum semakin parah.', 'Jl. Sudirman, dekat Pasar Bersehati', 'Mapanget', 1.4862, 124.8284, 'Parah', 3, 'Telah selesai diperbaiki oleh tim Dinas PU pada 28 Mei 2026.'),
(3, 'Bahu jalan rusak di Jl. Boulevard', 'Bahu jalan kiri dan kanan rusak parah, batu-batu berserakan di badan jalan mengancam keselamatan pengendara.', 'Jl. Boulevard, Malalayang', 'Malalayang', 1.4759, 124.8310, 'Sedang', 1, NULL),
(2, 'Drainase tersumbat di Jl. Ring Road Paal Dua', 'Saluran drainase tersumbat sehingga air meluap ke jalan dan mengikis aspal. Sudah terjadi selama 2 bulan terakhir.', 'Jl. Ring Road, Paal Dua', 'Paal Dua', 1.4689, 124.8437, 'Ringan', 2, 'Tim survei sudah turun lapangan.'),
(3, 'Jalan berlubang di Kelurahan Maasing', 'Lubang besar muncul di sepanjang jalan lingkungan. Pengendara roda dua harus melebar ke bahu jalan untuk menghindari kecelakaan.', 'Jl. Pogidon, Kelurahan Maasing, Tuminting', 'Tuminting', 1.4795, 124.8642, 'Ringan', 2, 'Sudah diteruskan ke petugas setempat.');

-- Tabel foto laporan
CREATE TABLE foto_laporan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    laporan_id INT NOT NULL,
    nama_file VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (laporan_id) REFERENCES laporan(id) ON DELETE CASCADE
) ENGINE=InnoDB;
