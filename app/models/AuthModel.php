<?php

class AuthModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Mengambil data pengguna berdasarkan username
    public function findByUsername($username)
    {
        $stmt = $this->conn->prepare(
            "SELECT id_user, username, password_hash, nama_lengkap
             FROM users
             WHERE username = ?"
        );

        $stmt->bind_param('s', $username);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();

        return $user;
    }
}
