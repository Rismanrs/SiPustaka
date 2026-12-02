<?php

class BukuModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Menampilkan katalog buku beserta jumlah peminjaman
    public function getAll($tahun = '', $q = '')
    {
        $sql = "SELECT b.*, COUNT(p.id_pinjam) AS jumlah_dipinjam
                FROM buku b
                LEFT JOIN peminjaman p ON b.id_buku = p.id_buku
                WHERE 1=1";

        $params = [];
        $types = '';

        if ($tahun !== '') {
            $sql .= " AND b.tahun_terbit > ?";
            $params[] = (int)$tahun;
            $types .= 'i';
        }

        if ($q !== '') {
            $sql .= " AND (b.judul LIKE ? OR b.pengarang LIKE ? OR b.penerbit LIKE ?)";
            $like = "%$q%";
            array_push($params, $like, $like, $like);
            $types .= 'sss';
        }

        $sql .= " GROUP BY b.id_buku
                  ORDER BY b.tahun_terbit DESC, b.judul ASC";

        $stmt = $this->conn->prepare($sql);

        if ($params) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $rows;
    }

    // Mengambil satu buku berdasarkan ID
    public function findById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM buku WHERE id_buku = ?"
        );

        $stmt->bind_param('s', $id);
        $stmt->execute();

        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $data;
    }

    // Menambahkan buku baru
    public function create($id, $judul, $pengarang, $penerbit, $tahun, $stok)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO buku
             (id_buku, judul, pengarang, penerbit, tahun_terbit, stok)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            'ssssii',
            $id, $judul, $pengarang, $penerbit, $tahun, $stok
        );

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // Memperbarui data buku
    public function update($judul, $pengarang, $penerbit, $tahun, $stok, $id)
    {
        $stmt = $this->conn->prepare(
            "UPDATE buku
             SET judul=?, pengarang=?, penerbit=?,
                 tahun_terbit=?, stok=?
             WHERE id_buku=?"
        );

        $stmt->bind_param(
            'sssiis',
            $judul, $pengarang, $penerbit, $tahun, $stok, $id
        );

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // Menghapus buku
    public function delete($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM buku WHERE id_buku = ?"
        );

        $stmt->bind_param('s', $id);
        $stmt->execute();
        $stmt->close();
    }
}
