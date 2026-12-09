# SiPustaka – Sistem Informasi Perpustakaan

SiPustaka merupakan aplikasi Sistem Informasi Perpustakaan berbasis web yang dikembangkan menggunakan PHP Native dan MySQL. Aplikasi ini dibuat untuk membantu pengelolaan data buku, anggota perpustakaan, transaksi peminjaman dan pengembalian, serta laporan perpustakaan.

## 1. Fitur Aplikasi

SiPustaka memiliki fitur utama sebagai berikut:

1. **Login** – autentikasi pengguna untuk mengakses aplikasi.
2. **Dashboard** – menampilkan ringkasan informasi dan statistik perpustakaan.
3. **Katalog Buku** – menampilkan daftar koleksi buku perpustakaan.
4. **Manajemen Buku** – menambah, melihat, mengubah, dan menghapus data buku.
5. **Manajemen Anggota** – mengelola data anggota perpustakaan.
6. **Sirkulasi** – mencatat transaksi peminjaman dan pengembalian buku.
7. **Laporan** – menampilkan informasi dan rekapitulasi data perpustakaan.

## 2. Teknologi yang Digunakan

- PHP Native
- MySQL / MariaDB
- HTML5
- CSS3
- JavaScript
- Apache Web Server atau PHP Built-in Server
- Git dan GitHub

## 3. Struktur Direktori

```text
SiPustaka/
│
├── app/
│   ├── controllers/
│   ├── models/
│   └── views/
│
├── config/
│   ├── config.php
│   └── database.php
│
├── database/
│   ├── db_perpustakaan.sql
│   └── queries/
│
├── includes/
│   ├── functions.php
│   ├── header.php
│   └── footer.php
│
├── public/
│   ├── assets/
│   │   ├── css/
│   │   └── js/
│   └── index.php
│
└── README.md
```

## 4. Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

- PHP dengan ekstensi MySQLi dan dukungan MySQL Native Driver (mysqlnd).
- MySQL atau MariaDB.
- Web server Apache atau PHP Built-in Server.
- Browser (Google Chrome, Mozilla Firefox, Safari, atau browser lainnya).
- Git (opsional, untuk clone repository).

**Catatan:** Pengguna tidak diwajibkan menggunakan XAMPP. Aplikasi dapat dijalankan menggunakan XAMPP, Laragon, MAMP, atau instalasi PHP dan MySQL/MariaDB secara terpisah.

## 5. Cara Instalasi dan Menjalankan Aplikasi

### A. Clone Repository

Buka terminal, kemudian jalankan perintah:

```bash
git clone https://github.com/Rismanrs/SiPustaka.git
```

Masuk ke direktori proyek:

```bash
cd SiPustaka
```

### B. Persiapan Database

1. Jalankan layanan MySQL atau MariaDB.
2. Buat database dengan nama `db_sipustaka`.
3. Import skrip SQL utama yang tersedia di folder `database/`.
4. Pastikan tabel dan data awal berhasil dibuat.

Jika menggunakan phpMyAdmin:
- Buka `http://localhost/phpmyadmin`.
- Pilih database `db_sipustaka` atau buat database tersebut terlebih dahulu.
- Pilih menu Import.
- Pilih file SQL utama dari folder `database/`.
- Jalankan proses import.

### C. Konfigurasi Database

Buka file:

```text
config/config.php
```

Sesuaikan konfigurasi database dengan lingkungan lokal:

```php
define('APP_NAME', 'SiPustaka');
define('BASE_URL', '/SiPustaka/public');

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_sipustaka');

date_default_timezone_set('Asia/Jakarta');
```

Keterangan:
- `DB_HOST`: alamat server database.
- `DB_USER`: username MySQL/MariaDB.
- `DB_PASS`: password database.
- `DB_NAME`: nama database aplikasi.

Sesuaikan nilai tersebut dengan konfigurasi database pada perangkat masing-masing.

### D. Menjalankan Menggunakan XAMPP, Laragon, atau MAMP

1. Aktifkan Apache dan MySQL/MariaDB.
2. Letakkan folder proyek di direktori web server.
3. Pastikan konfigurasi database sudah benar.
4. Sesuaikan `BASE_URL` dengan alamat proyek.

Untuk instalasi XAMPP di macOS, folder proyek dapat diletakkan di:

```text
/Applications/XAMPP/xamppfiles/htdocs/SiPustaka
```

Kemudian buka browser dan akses:

```text
http://localhost/SiPustaka/public/index.php
```

Jika menggunakan Laragon atau MAMP, sesuaikan lokasi folder proyek dan URL berdasarkan konfigurasi masing-masing.

### E. Menjalankan Menggunakan PHP Built-in Server

Alternatif ini dapat digunakan tanpa XAMPP, selama PHP dan MySQL/MariaDB sudah terpasang dan berjalan.

1. Buka terminal.
2. Masuk ke direktori utama proyek SiPustaka.
3. Pastikan layanan MySQL/MariaDB sudah aktif.
4. Jalankan perintah:

```bash
php -S localhost:8000 -t public
```

5. Buka browser dan akses:

```text
http://localhost:8000
```

Untuk metode ini, sesuaikan konfigurasi `BASE_URL` pada `config/config.php` menjadi:

```php
define('BASE_URL', '');
```

Dengan demikian, aplikasi dapat dijalankan menggunakan PHP Built-in Server tanpa Apache dari XAMPP.

## 6. Struktur Database

Aplikasi menggunakan database `db_sipustaka` dengan tabel utama sebagai berikut:

| Nama Tabel | Fungsi |
|---|---|
| `buku` | Menyimpan data koleksi buku. |
| `anggota` | Menyimpan data anggota perpustakaan. |
| `peminjaman` | Menyimpan transaksi peminjaman dan pengembalian buku. |
| `users` | Menyimpan data akun pengguna aplikasi. |

Selain tabel utama, database dapat menggunakan objek tambahan seperti VIEW sesuai kebutuhan aplikasi dan dokumen latihan.

## 7. Keamanan dan Pengelolaan Data

Aplikasi menerapkan beberapa mekanisme pengelolaan data dan keamanan, antara lain:

- Prepared statement untuk pemrosesan input pengguna.
- Transaksi database pada operasi yang membutuhkan konsistensi data.
- Validasi input untuk mengurangi kesalahan pengisian data.
- Penanganan kesalahan relasi foreign key.
- Penyimpanan password menggunakan password hashing.
- Penggunaan konfigurasi database terpisah dari kode utama aplikasi.

## 8. Pengembang

Aplikasi ini dikembangkan secara berkelompok sebagai bagian dari Final Project mata kuliah Basis Data Lanjut.

**Kelompok:** 5

**Anggota Kelompok:**
1. Fatwa Nurhikmah
2. Nikmal Maulina Arba'ani
3. Amanda Riyadhottul Jannah
4. Risma Nurus Sa'adah

## 9. Repository

Source code aplikasi SiPustaka dapat diakses melalui GitHub:

https://github.com/Rismanrs/SiPustaka

---

**SiPustaka – Sistem Informasi Perpustakaan Berbasis Web**