<?php

class SirkulasiModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Mengambil seluruh riwayat peminjaman
    public function getAll()
    {
        $sql = "SELECT
                    p.id_pinjam,
                    p.tgl_pinjam,
                    p.tgl_kembali,
                    p.status,
                    a.nama,
                    b.judul,
                    b.id_buku,
                    b.stok,
                    (
                        SELECT COUNT(*)
                        FROM peminjaman p2
                        WHERE p2.id_buku = b.id_buku
                        AND p2.status = 'dipinjam'
                    ) AS jumlah_aktif
                FROM peminjaman p
                INNER JOIN anggota a ON p.id_anggota = a.id_anggota
                INNER JOIN buku b ON p.id_buku = b.id_buku
                ORDER BY p.id_pinjam DESC";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Mengambil daftar anggota untuk pilihan peminjaman
    public function getAnggota()
    {
        $result = $this->conn->query(
            "SELECT id_anggota, nama
             FROM anggota
             ORDER BY nama"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Mengambil buku dan jumlah stok yang tersedia
    public function getBuku()
    {
        $sql = "SELECT
                    b.id_buku,
                    b.judul,
                    b.stok,
                    (
                        b.stok - COUNT(p.id_pinjam)
                    ) AS tersedia
                FROM buku b
                LEFT JOIN peminjaman p
                    ON b.id_buku = p.id_buku
                    AND p.status = 'dipinjam'
                GROUP BY b.id_buku, b.judul, b.stok
                ORDER BY b.judul";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Mencatat peminjaman dengan transaksi database
    public function createLoan($anggota, $buku, $tanggal)
    {
        $this->conn->begin_transaction();

        try {
            // Mengunci data buku agar stok tidak dipinjam bersamaan
            $stmt = $this->conn->prepare(
                "SELECT stok FROM buku
                 WHERE id_buku = ?
                 FOR UPDATE"
            );

            $stmt->bind_param('s', $buku);
            $stmt->execute();

            $book = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$book) {
                throw new RuntimeException('Buku tidak ditemukan.');
            }

            // Menghitung jumlah pinjaman yang belum dikembalikan
            $stmt = $this->conn->prepare(
                "SELECT COUNT(*) AS n
                 FROM peminjaman
                 WHERE id_buku = ?
                 AND status = 'dipinjam'"
            );

            $stmt->bind_param('s', $buku);
            $stmt->execute();

            $active = (int) $stmt->get_result()->fetch_assoc()['n'];
            $stmt->close();

            // Memeriksa ketersediaan stok
            if ((int)$book['stok'] - $active < 1) {
                throw new RuntimeException('Stok buku tidak tersedia.');
            }

            // Menyimpan transaksi peminjaman
            $stmt = $this->conn->prepare(
                "INSERT INTO peminjaman
                 (id_anggota, id_buku, tgl_pinjam, status)
                 VALUES (?, ?, ?, 'dipinjam')"
            );

            $stmt->bind_param('sss', $anggota, $buku, $tanggal);
            $stmt->execute();
            $stmt->close();

            $this->conn->commit();

            return true;

        } catch (Throwable $e) {
            $this->conn->rollback();
            throw $e;
        }
    }

    // Memproses pengembalian buku
    public function returnLoan($id)
    {
        $this->conn->begin_transaction();

        try {
            $stmt = $this->conn->prepare(
                "UPDATE peminjaman
                 SET status = 'dikembalikan',
                     tgl_kembali = CURDATE()
                 WHERE id_pinjam = ?
                 AND status = 'dipinjam'"
            );

            $stmt->bind_param('i', $id);
            $stmt->execute();

            if ($stmt->affected_rows < 1) {
                $stmt->close();

                throw new RuntimeException(
                    'Transaksi tidak ditemukan atau sudah dikembalikan.'
                );
            }

            $stmt->close();

            $this->conn->commit();

            return true;

        } catch (Throwable $e) {
            $this->conn->rollback();
            throw $e;
        }
    }
}
