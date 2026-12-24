USE db_restoran_padang;

ALTER TABLE users
    MODIFY role ENUM('admin', 'dapur', 'kasir', 'pelanggan') DEFAULT 'pelanggan';

INSERT INTO users (nama, email, password, role) VALUES
('Petugas Dapur', 'dapur@padang.com', '$2y$10$JXo/dQUuLpNrXZjOu4InuevCWtk05EJNHTuQF.JgJQ3yfEkFo6sVS', 'dapur'),
('Kasir Restoran', 'kasir@padang.com', '$2y$10$Van/o53q/TWGyTAJgTpRUuNBxpriard7P37QOpk70ghN/mah4z3gW', 'kasir')
ON DUPLICATE KEY UPDATE
    nama = VALUES(nama),
    password = VALUES(password),
    role = VALUES(role);
