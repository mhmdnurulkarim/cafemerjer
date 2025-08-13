-- Membuat Database
CREATE DATABASE db_kasir;

-- Menggunakan Database
USE db_kasir;

-- Tabel Pelanggan
CREATE TABLE Pelanggan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL
);

-- Tabel Meja
CREATE TABLE Meja (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nomor_meja INT NOT NULL,
    status VARCHAR(50) NOT NULL
);

-- Tabel Menu
CREATE TABLE Menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    harga FLOAT NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    image VARCHAR(255) NOT NULL
);

-- Tabel Kasir
CREATE TABLE Kasir (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL
);

-- Tabel Pesanan
CREATE TABLE Pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pelanggan_id INT NOT NULL,
    kasir_id INT NULL,
    meja_id INT NOT NULL,
    tgl_pesanan DATE NOT NULL,
    total_harga FLOAT,
    status BOOLEAN NOT NULL,
    FOREIGN KEY (pelanggan_id) REFERENCES Pelanggan(id),
    FOREIGN KEY (kasir_id) REFERENCES Kasir(id),
    FOREIGN KEY (meja_id) REFERENCES Meja(id)
);

-- Tabel SubPesanan
CREATE TABLE SubPesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id INT NOT NULL,
    menu_id INT NOT NULL,
    jumlah INT NOT NULL,
    subtotal FLOAT NOT NULL,
    FOREIGN KEY (pesanan_id) REFERENCES Pesanan(id),
    FOREIGN KEY (menu_id) REFERENCES Menu(id)
);

-- Tabel Pembayaran
CREATE TABLE Pembayaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id INT NOT NULL,
    total_harga FLOAT NOT NULL,
    total_uang FLOAT NULL,
    metode VARCHAR(50) NULL,
    tgl_pembayaran DATE NULL,
    status VARCHAR(50) NOT NULL,
    FOREIGN KEY (pesanan_id) REFERENCES Pesanan(id)
);

-- Data awal untuk tabel Pelanggan
-- INSERT INTO Pelanggan (nama) VALUES
-- ('John Doe'),
-- ('Jane Smith'),
-- ('Michael Johnson');

-- Data awal untuk tabel Meja
INSERT INTO Meja (nomor_meja, status) VALUES
(1, 'kosong'),
(2, 'kosong'),
(3, 'kosong');

-- Data awal untuk tabel Menu
INSERT INTO Menu (nama, harga, kategori, image) VALUES
('Nasi Goreng', 15000, 'Makanan','nasi-goreng.jpg'),
('Kopi Susu', 25000, 'Minuman','kopi-susu.jpg'),
('Es Teh', 5000, 'Minuman','es-teh.jpg');


-- Data awal untuk tabel Kasir
INSERT INTO Kasir (nama, username, password) VALUES
('Helmi Akrim', 'helmi', '123'),
('Rian Bobby Saputra', 'bobby', '123');

-- Data awal untuk tabel Pesanan (contoh)
-- INSERT INTO Pesanan (pelanggan_id, kasir_id, meja_id, tgl_pesanan, total_harga) VALUES
-- (1, 1, 2, '2024-07-24', 57000),
-- (2, 2, 3, '2024-07-24', 15000);

-- Data awal untuk tabel SubPesanan (contoh)
-- INSERT INTO SubPesanan (pesanan_id, menu_id, jumlah, subtotal) VALUES
-- (1, 1, 2, 30000),
-- (1, 2, 1, 12000),
-- (1, 3, 3, 15000);

-- Data awal untuk tabel Pembayaran (contoh)
-- INSERT INTO Pembayaran (pesanan_id, total_harga, total_uang, metode, tgl_pembayaran, status) VALUES
-- (1, 57000, 57000, 'Tunai', '2024-07-24', 'Berhasil'),
-- (2, 15000, 15000, 'Kartu Kredit', '2024-07-24', 'Berhasil');
