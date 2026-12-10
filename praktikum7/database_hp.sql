-- Jalankan file ini melalui phpMyAdmin > Import
CREATE DATABASE IF NOT EXISTS toko_laptop
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE toko_laptop;

CREATE TABLE IF NOT EXISTS produk (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(120) NOT NULL,
    merek VARCHAR(60) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0
);

INSERT INTO produk (nama_produk, merek, harga, stok) VALUES
('ASUS VivoBook 14', 'ASUS', 7499000, 5),
('ASUS TUF Gaming F15', 'ASUS', 13999000, 3),
('Lenovo IdeaPad Slim 3', 'Lenovo', 6899000, 7),
('Lenovo LOQ 15', 'Lenovo', 12499000, 2),
('Acer Aspire 5', 'Acer', 8299000, 4),
('Acer Nitro V 15', 'Acer', 11999000, 1),
('HP 14s', 'HP', 6999000, 6),
('HP Victus 15', 'HP', 13499000, 2),
('MacBook Air M2', 'Apple', 16999000, 3),
('MacBook Pro 14', 'Apple', 28999000, 1);
