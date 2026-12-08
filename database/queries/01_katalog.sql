USE db_perpustakaan;

Soal 1a: buku terbit setelah tahun yang dipilih.
SELECT id_buku, judul, pengarang, penerbit, tahun_terbit, stok
FROM buku
WHERE tahun_terbit > 2020
ORDER BY tahun_terbit DESC;

Soal 1j: hitung peminjaman setiap buku, termasuk nol.
SELECT b.id_buku, b.judul,
       COUNT(p.id_pinjam) AS jumlah_dipinjam
FROM buku AS b
LEFT JOIN peminjaman AS p ON p.id_buku = b.id_buku
GROUP BY b.id_buku, b.judul
ORDER BY b.judul;