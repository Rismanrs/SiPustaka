USE db_perpustakaan;

Soal 1d: anggota yang belum pernah meminjam.
SELECT a.id_anggota, a.nama, a.alamat, a.tgl_daftar
FROM anggota AS a
LEFT JOIN peminjaman AS p ON p.id_anggota = a.id_anggota
WHERE p.id_pinjam IS NULL;

Soal 1f: jumlah judul per penerbit.
SELECT penerbit, COUNT(*) AS jumlah_judul
FROM buku
GROUP BY penerbit
ORDER BY penerbit;

Soal 1g: total stok per pengarang di atas 10.
SELECT pengarang, SUM(stok) AS total_stok
FROM buku
GROUP BY pengarang
HAVING SUM(stok) > 10
ORDER BY total_stok DESC;

Soal 1i: anggota yang pernah meminjam lebih dari 3 judul berbeda.
-- Sesuaikan definisi "anggota aktif" dengan kalimat lengkap soal pada PDF.
SELECT a.id_anggota, a.nama,
       COUNT(DISTINCT p.id_buku) AS jumlah_judul
FROM anggota AS a
INNER JOIN peminjaman AS p ON p.id_anggota = a.id_anggota
GROUP BY a.id_anggota, a.nama
HAVING COUNT(DISTINCT p.id_buku) > 3;
