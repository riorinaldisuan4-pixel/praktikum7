
CREATE DATABASE IF NOT EXISTS toko_hp
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE toko_hp;

CREATE TABLE IF NOT EXISTS produk (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(120) NOT NULL,
    merek VARCHAR(60) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0
);

INSERT INTO produk (nama_produk, merek, harga, stok) VALUES
('Samsung Galaxy A15', 'Samsung', 2499000, 5),
('Samsung Galaxy A55 5G', 'Samsung', 5999000, 3),
('iPhone 13', 'Apple', 8999000, 4),
('iPhone 15', 'Apple', 12999000, 2),
('Xiaomi Redmi Note 13', 'Xiaomi', 2299000, 7),
('Xiaomi 14T', 'Xiaomi', 6499000, 3),
('OPPO A60', 'OPPO', 2499000, 6),
('OPPO Reno 12 5G', 'OPPO', 5999000, 2),
('Vivo Y28', 'Vivo', 2399000, 4),
('Vivo V40 5G', 'Vivo', 5999000, 1);
