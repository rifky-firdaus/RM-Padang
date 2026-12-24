CREATE DATABASE IF NOT EXISTS db_restoran_padang;
USE db_restoran_padang;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'dapur', 'kasir', 'pelanggan') DEFAULT 'pelanggan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_menu VARCHAR(100) NOT NULL,
    kategori ENUM('Lauk Utama', 'Sayur', 'Minuman', 'Paket') NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    gambar VARCHAR(255) DEFAULT 'default.jpg',
    status ENUM('Tersedia', 'Habis') DEFAULT 'Tersedia'
);

CREATE TABLE pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_pesanan VARCHAR(20) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    total_harga INT NOT NULL,
    metode_bayar ENUM('Tunai', 'QRIS', 'Transfer Bank') NOT NULL,
    status_pesanan ENUM('Menunggu', 'Diproses Dapur', 'Siap Diantar', 'Selesai', 'Dibatalkan') DEFAULT 'Menunggu',
    bukti_transfer VARCHAR(255) DEFAULT NULL,
    rating TINYINT DEFAULT NULL,
    ulasan TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE detail_pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id INT NOT NULL,
    menu_id INT NOT NULL,
    qty INT NOT NULL,
    subtotal INT NOT NULL,
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES menu(id) ON DELETE CASCADE
);

-- Data awal aplikasi
INSERT INTO users (nama, email, password, role) VALUES
('Admin Restoran', 'admin@padang.com', '$2y$10$vHJ2VI8Sqebr.FDiai1mP.dNbZ4m/pI6WDFwY66FcZF1Ghl9r46/i', 'admin'),
('Petugas Dapur', 'dapur@padang.com', '$2y$10$JXo/dQUuLpNrXZjOu4InuevCWtk05EJNHTuQF.JgJQ3yfEkFo6sVS', 'dapur'),
('Kasir Restoran', 'kasir@padang.com', '$2y$10$Van/o53q/TWGyTAJgTpRUuNBxpriard7P37QOpk70ghN/mah4z3gW', 'kasir'),
('Budi Pelanggan', 'budi@gmail.com', '$2y$10$kiDVgI35qGO5P1oa496Iy.MKUADw0/ZubikegfCs2Jj5Nu38r7jOq', 'pelanggan');

INSERT INTO menu (nama_menu, kategori, harga, stok) VALUES
('Nasi Rendang Sapi', 'Lauk Utama', 25000, 20),
('Nasi Ayam Pop', 'Lauk Utama', 22000, 15),
('Nasi Kikil Tunjang', 'Lauk Utama', 28000, 10),
('Sayur Daun Singkong', 'Sayur', 8000, 30),
('Es Teh Manis', 'Minuman', 6000, 50);