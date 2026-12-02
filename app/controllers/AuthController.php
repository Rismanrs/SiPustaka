<?php

require_once __DIR__ . '/../models/AuthModel.php';

class AuthController
{
    private $authModel;

    public function __construct($conn)
    {
        $this->authModel = new AuthModel($conn);
    }

    public function login()
    {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = $this->authModel->findByUsername($username);

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);

                $_SESSION['user'] = [
                    'id'       => $user['id_user'],
                    'username' => $user['username'],
                    'nama'     => $user['nama_lengkap']
                ];

                redirect('index.php');
            }

            $error = 'Username atau password salah.';
        }

        return $error;
    }
}

