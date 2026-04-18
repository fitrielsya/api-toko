-- File: database.sql
-- Silakan import file ini ke database Anda, misal di phpMyAdmin

CREATE DATABASE IF NOT EXISTS toko;
USE toko;

CREATE TABLE IF NOT EXISTS barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(255) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    stok INT NOT NULL
);

-- Masukkan beberapa data contoh
INSERT INTO barang (nama_barang, harga, stok) VALUES
('Buku Tulis', 5000.00, 100),
('Pulpen', 3000.00, 50),
('Penghapus', 2000.00, 30);
