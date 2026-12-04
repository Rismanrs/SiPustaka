<?php

class AnggotaModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Menampilkan data anggota dan jumlah pinjaman aktif
    public function getAll($q = '', $mode = 'semua')
    {
        $sql = "SELECT
                    a.*,
                    COUNT(DISTINCT CASE
                        WHEN p.status = 'dipinjam' THEN p.id_pinjam
                    END) AS pinjaman_aktif
                FROM anggota a
                LEFT JOIN peminjaman p
                    ON a.id_anggota = p.id_anggota
                WHERE 1=1";

        $params = [];
        $types = '';

        if ($q !== '') {
            $sql .= " AND (a.nama LIKE ? OR a.id_anggota LIKE ?)";
            $like = "%$q%";
            $params = [$like, $like];
            $types = 'ss';
        }

        if ($mode === 'belum') {
            $sql .= " AND p.id_pinjam IS NULL";
        }

        $sql .= " GROUP BY a.id_anggota";

        if ($mode === 'aktif') {
            $sql .= " HAVING COUNT(DISTINCT p.id_buku) > 3";
        }

        $sql .= " ORDER BY a.nama";

        $stmt = $this->conn->prepare($sql);

        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();

        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $rows;
    }

    // Mengambil satu anggota berdasarkan ID
    public function findById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM anggota WHERE id_anggota = ?"
        );

        $stmt->bind_param('s', $id);
        $stmt->execute();

        $data = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        return $data;
    }

    // Menambahkan anggota
    public function create($id, $nama, $alamat, $tgl)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO anggota
             (id_anggota, nama, alamat, tgl_daftar)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param('ssss', $id, $nama, $alamat, $tgl);

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // Memperbarui anggota
    public function update($nama, $alamat, $tgl, $id)
    {
        $stmt = $this->conn->prepare(
            "UPDATE anggota
             SET nama = ?, alamat = ?, tgl_daftar = ?
             WHERE id_anggota = ?"
        );

        $stmt->bind_param('ssss', $nama, $alamat, $tgl, $id);

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // Menghapus anggota
    public function delete($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM anggota WHERE id_anggota = ?"
        );

        $stmt->bind_param('s', $id);
        $stmt->execute();

        $stmt->close();
    }
}
