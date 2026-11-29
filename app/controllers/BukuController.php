
<?php

class BukuController
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function index()
    {
        $query = "
            SELECT
                b.*,
                (
                    SELECT COUNT(*)
                    FROM peminjaman p
                    WHERE p.id_buku = b.id_buku
                ) AS jumlah_dipinjam
            FROM buku b
            ORDER BY b.judul ASC
        ";

        $result = $this->conn->query($query);
        $rows = $result->fetch_all(MYSQLI_ASSOC);

        $page_title = 'Katalog Buku';

        require __DIR__ . '/../views/buku/index.php';
    }
}
