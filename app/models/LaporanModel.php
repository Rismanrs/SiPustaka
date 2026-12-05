<?php

class LaporanModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Soal 1f: Menghitung jumlah judul buku per penerbit
    public function getJumlahJudulPerPenerbit()
    {
        $sql = "SELECT penerbit, COUNT(*) AS jumlah_judul
                FROM buku
                GROUP BY penerbit
                ORDER BY jumlah_judul DESC, penerbit";

        return $this->conn->query($sql);
    }

    // Soal 1g: Menghitung total stok buku per pengarang di atas 10
    public function getTotalStokPerPengarang()
    {
        $sql = "SELECT pengarang, SUM(stok) AS total_stok
                FROM buku
                GROUP BY pengarang
                HAVING SUM(stok) > 10
                ORDER BY total_stok DESC";

        return $this->conn->query($sql);
    }

    // Soal 1h: Menghitung transaksi peminjaman per bulan pada tahun 2026
    public function getTransaksiBulanan()
    {
        $sql = "SELECT MONTH(tgl_pinjam) AS bulan,
                       COUNT(*) AS total_transaksi
                FROM peminjaman
                WHERE YEAR(tgl_pinjam) = 2026
                GROUP BY MONTH(tgl_pinjam)
                ORDER BY MONTH(tgl_pinjam)";

        return $this->conn->query($sql);
    }
}
