USE db_perpustakaan;
Soal 1c: buku populer dengan minimum peminjaman n.
Ganti 2 sesuai nilai minimum n yang dimasukkan.
SELECT b.id_buku, b.judul,
       COUNT(p.id_pinjam) AS jumlah_dipinjam
FROM buku AS b
LEFT JOIN peminjaman AS p ON p.id_buku = b.id_buku
GROUP BY b.id_buku, b.judul
HAVING COUNT(p.id_pinjam) >= 2
ORDER BY jumlah_dipinjam DESC;

Soal 1h: jumlah transaksi per bulan pada 2026.
SELECT MONTH(tgl_pinjam) AS bulan,
       COUNT(*) AS total_transaksi
FROM peminjaman
WHERE YEAR(tgl_pinjam) = 2026
GROUP BY MONTH(tgl_pinjam)
ORDER BY bulan;