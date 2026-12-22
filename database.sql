CREATE DATABASE IF NOT EXISTS db_knn_toko_ban CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_knn_toko_ban;
CREATE TABLE IF NOT EXISTS data_latih (
 id INT AUTO_INCREMENT PRIMARY KEY, periode VARCHAR(20) NOT NULL, nama_ban VARCHAR(100) NOT NULL,
 harga DECIMAL(12,2) NOT NULL, stok_awal INT NOT NULL DEFAULT 0, promo TINYINT(1) NOT NULL DEFAULT 0,
 penjualan_bulan_lalu INT NOT NULL DEFAULT 0, jumlah_terjual INT NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS riwayat_prediksi (
 id INT AUTO_INCREMENT PRIMARY KEY, periode VARCHAR(20) NOT NULL, nama_ban VARCHAR(100) NOT NULL,
 harga DECIMAL(12,2) NOT NULL, stok_awal INT NOT NULL, promo TINYINT(1) NOT NULL,
 penjualan_bulan_lalu INT NOT NULL, nilai_k INT NOT NULL, prediksi_penjualan INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO data_latih (periode,nama_ban,harga,stok_awal,promo,penjualan_bulan_lalu,jumlah_terjual) VALUES
('2026-01','Ban Motor IRC 80/90',185000,30,0,18,20),
('2026-02','Ban Motor IRC 80/90',185000,32,1,20,25),
('2026-03','Ban Motor IRC 80/90',185000,35,0,25,23),
('2026-04','Ban Motor FDR 90/80',210000,28,1,22,29),
('2026-05','Ban Motor FDR 90/80',210000,30,0,29,27),
('2026-06','Ban Motor FDR 90/80',210000,34,1,27,33),
('2026-01','Ban Mobil GT Radial 175/70',570000,15,0,8,9),
('2026-02','Ban Mobil GT Radial 175/70',570000,18,1,9,14),
('2026-03','Ban Mobil GT Radial 175/70',570000,20,0,14,12),
('2026-04','Ban Mobil Bridgestone 185/70',760000,12,0,7,8),
('2026-05','Ban Mobil Bridgestone 185/70',760000,14,1,8,13),
('2026-06','Ban Mobil Bridgestone 185/70',760000,16,0,13,11),
('2026-01','Ban Mobil Michelin 195/65',890000,8,0,4,5),
('2026-02','Ban Mobil Michelin 195/65',890000,10,1,5,9),
('2026-03','Ban Mobil Michelin 195/65',890000,12,0,9,7),
('2026-04','Ban Motor Pirelli 90/80',320000,10,1,6,12),
('2026-05','Ban Motor Pirelli 90/80',320000,12,1,12,16),
('2026-06','Ban Motor Pirelli 90/80',320000,15,0,16,14);
