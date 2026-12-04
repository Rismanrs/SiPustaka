USE db_perpustakaan;

Soal 1b: daftar peminjaman yang masih aktif.
SELECT p.id_pinjam, a.nama, b.judul,
       p.tgl_pinjam, p.tgl_kembali, p.status
FROM peminjaman AS p
INNER JOIN anggota AS a ON a.id_anggota = p.id_anggota
INNER JOIN buku AS b ON b.id_buku = p.id_buku
WHERE p.status = 'dipinjam'
ORDER BY p.tgl_pinjam ASC;

Soal 1e: pinjaman aktif terlambat lebih dari 7 hari.
-- TANGGAL_ACUAN demo dari brief: 2026-11-13.
SELECT p.id_pinjam, a.nama, b.judul, p.tgl_pinjam,
       DATEDIFF('2026-11-13', p.tgl_pinjam) - 7 AS hari_terlambat
FROM peminjaman AS p
INNER JOIN anggota AS a ON a.id_anggota = p.id_anggota
INNER JOIN buku AS b ON b.id_buku = p.id_buku
WHERE p.status = 'dipinjam'
  AND DATEDIFF('2026-11-13', p.tgl_pinjam) > 7
ORDER BY hari_terlambat DESC;
