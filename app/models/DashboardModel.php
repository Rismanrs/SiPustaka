<?php

class DashboardModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Mengambil jumlah seluruh buku
    public function getTotalBuku()
    {
        $result = $this->conn->query(
            "SELECT COUNT(*) AS n FROM buku"
        );

        return (int) $result->fetch_assoc()['n'];
    }

    // Mengambil jumlah seluruh anggota
    public function getTotalAnggota()
    {
        $result = $this->conn->query(
            "SELECT COUNT(*) AS n FROM anggota"
        );

        return (int) $result->fetch_assoc()['n'];
    }

    // Mengambil jumlah peminjaman aktif
    public function getTotalAktif()
    {
        $result = $this->conn->query(
            "SELECT COUNT(*) AS n
             FROM peminjaman
             WHERE status = 'dipinjam'"
        );

        return (int) $result->fetch_assoc()['n'];
    }

    // Menghitung jumlah peminjaman terlambat
    public function getTotalTerlambat($ref, $days)
    {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS n
             FROM peminjaman
             WHERE status = 'dipinjam'
             AND DATEDIFF(?, tgl_pinjam) > ?"
        );

        $stmt->bind_param('si', $ref, $days);
        $stmt->execute();

        $result = $stmt->get_result();
        $total = (int) $result->fetch_assoc()['n'];

        $stmt->close();

        return $total;
    }

    // Mengambil daftar peminjaman yang terlambat
    public function getPeminjamanTerlambat($ref, $days)
    {
        $stmt = $this->conn->prepare(
            "SELECT
                p.id_pinjam,
                a.nama,
                b.judul,
                p.tgl_pinjam,
                DATEDIFF(?, p.tgl_pinjam) - ? AS hari_terlambat
             FROM peminjaman p
             INNER JOIN anggota a ON p.id_anggota = a.id_anggota
             INNER JOIN buku b ON p.id_buku = b.id_buku
             WHERE p.status = 'dipinjam'
             AND DATEDIFF(?, p.tgl_pinjam) > ?
             ORDER BY hari_terlambat DESC
             LIMIT 8"
        );

        $stmt->bind_param('sisi', $ref, $days, $ref, $days);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $data;
    }

    // Mengambil lima buku terpopuler
    public function getBukuTerpopuler()
    {
        $result = $this->conn->query(
            "SELECT
                b.id_buku,
                b.judul,
                COUNT(p.id_pinjam) AS jumlah_dipinjam
             FROM buku b
             LEFT JOIN peminjaman p ON b.id_buku = p.id_buku
             GROUP BY b.id_buku, b.judul
             ORDER BY jumlah_dipinjam DESC
             LIMIT 5"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Mengambil transaksi bulanan tahun 2026
    public function getTransaksiBulanan()
    {
        $result = $this->conn->query(
            "SELECT
                MONTH(tgl_pinjam) AS bulan,
                COUNT(*) AS total
             FROM peminjaman
             WHERE YEAR(tgl_pinjam) = 2026
             GROUP BY MONTH(tgl_pinjam)
             ORDER BY MONTH(tgl_pinjam)"
        );

        $months = array_fill(1, 12, 0);

        while ($row = $result->fetch_assoc()) {
            $months[(int) $row['bulan']] = (int) $row['total'];
        }

        return array_values($months);
    }
}
