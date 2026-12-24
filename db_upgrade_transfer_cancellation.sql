USE db_restoran_padang;

ALTER TABLE pesanan
    MODIFY status_pesanan ENUM('Menunggu', 'Diproses Dapur', 'Siap Diantar', 'Selesai', 'Dibatalkan') DEFAULT 'Menunggu',
    ADD COLUMN bukti_transfer VARCHAR(255) DEFAULT NULL;
