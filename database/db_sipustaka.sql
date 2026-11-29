
CREATE DATABASE IF NOT EXISTS db_sipustaka
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_sipustaka;

-- Tiga tabel inti mengikuti ERD dosen.
CREATE TABLE IF NOT EXISTS anggota (
    id_anggota VARCHAR(10) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    alamat TEXT,
    tgl_daftar DATE NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS buku (
    id_buku VARCHAR(10) PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    pengarang VARCHAR(100) NOT NULL,
    penerbit VARCHAR(100) NOT NULL,
    tahun_terbit YEAR NOT NULL,
    stok INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS peminjaman (
    id_pinjam INT AUTO_INCREMENT PRIMARY KEY,
    id_anggota VARCHAR(10) NOT NULL,
    id_buku VARCHAR(10) NOT NULL,
    tgl_pinjam DATE NOT NULL,
    tgl_kembali DATE DEFAULT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'dipinjam',
    CONSTRAINT fk_peminjaman_anggota FOREIGN KEY (id_anggota)
        REFERENCES anggota(id_anggota)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_peminjaman_buku FOREIGN KEY (id_buku)
        REFERENCES buku(id_buku)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_peminjaman_status (status),
    INDEX idx_peminjaman_tgl_pinjam (tgl_pinjam)
) ENGINE=InnoDB;

-- Tabel tambahan autentikasi petugas/admin.
CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Akun awal: admin / password123
INSERT IGNORE INTO users (username, password_hash, nama_lengkap)
VALUES ('admin', '$2y$12$XZuCJDVJf2WKbbsmyLHDxeKDJdB8D6FCny96F99kkDDKUpg.VvFRa', 'Administrator');

-- DATA ANGGOTA
INSERT IGNORE INTO anggota (id_anggota, nama, alamat, tgl_daftar) VALUES
('A001','Nadia Putri','Surabaya','2026-01-10'),
('A002','Raka Pratama','Sidoarjo','2026-02-12'),
('A003','Alya Safitri','Gresik','2026-03-05'),
('A004','Dimas Arya','Surabaya','2026-04-20'),
('A005','Keisha Anindya','Mojokerto','2026-05-15'),
('A006','Fajar Ramadhan','Malang','2026-06-08'),
('A007','Celine Maharani','Surabaya','2026-07-14'),
('A008','Rizky Firmansyah','Sidoarjo','2026-08-22');

-- DATA KOLEKSI NOVEL
INSERT IGNORE INTO buku
(id_buku, judul, pengarang, penerbit, tahun_terbit, stok) VALUES
('B001','Laskar Pelangi','Andrea Hirata','Bentang Pustaka',2005,5),
('B002','Bumi','Tere Liye','Gramedia Pustaka Utama',2014,4),
('B003','Laut Bercerita','Leila S. Chudori','Kepustakaan Populer Gramedia',2017,6),
('B004','Perahu Kertas','Dee Lestari','Bentang Pustaka',2009,3),
('B005','Hujan','Tere Liye','Gramedia Pustaka Utama',2016,5),
('B006','Dilan 1990','Pidi Baiq','Pastel Books',2014,4),
('B007','Pulang','Tere Liye','Republika',2015,3),
('B008','Negeri 5 Menara','Ahmad Fuadi','Gramedia Pustaka Utama',2009,5),
('B009','Ronggeng Dukuh Paruk','Ahmad Tohari','Gramedia Pustaka Utama',1982,2),
('B010','Harry Potter dan Batu Bertuah','J.K. Rowling','Gramedia Pustaka Utama',2000,4),
('B011','The Midnight Library','Matt Haig','Gramedia Pustaka Utama',2021,3),
('B012','Cantik Itu Luka','Eka Kurniawan','Gramedia Pustaka Utama',2002,4);

-- DATA TRANSAKSI PEMINJAMAN
INSERT IGNORE INTO peminjaman
(id_pinjam, id_anggota, id_buku, tgl_pinjam, tgl_kembali, status) VALUES
(1,'A001','B001','2026-11-01',NULL,'dipinjam'),
(2,'A002','B002','2026-11-02','2026-11-06','dikembalikan'),
(3,'A003','B003','2026-11-03',NULL,'dipinjam'),
(4,'A001','B004','2026-11-04',NULL,'dipinjam'),
(5,'A004','B005','2026-11-05','2026-11-10','dikembalikan'),
(6,'A005','B001','2026-11-06',NULL,'dipinjam'),
(7,'A006','B006','2026-11-07','2026-11-12','dikembalikan'),
(8,'A002','B001','2026-11-08',NULL,'dipinjam'),
(9,'A007','B007','2026-11-09',NULL,'dipinjam'),
(10,'A008','B008','2026-11-10','2026-11-13','dikembalikan'),
(11,'A003','B002','2026-11-11',NULL,'dipinjam'),
(12,'A004','B003','2026-11-12',NULL,'dipinjam'),
(13,'A005','B009','2026-11-13',NULL,'dipinjam'),
(14,'A006','B010','2026-11-14',NULL,'dipinjam'),
(15,'A007','B011','2026-11-15','2026-11-20','dikembalikan'),
(16,'A008','B012','2026-11-16',NULL,'dipinjam');
