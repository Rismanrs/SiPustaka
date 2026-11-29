<?php
declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

// Login dan logout
if ($page === 'login') {
    require_once __DIR__ . '/../app/controllers/AuthController.php';

    if (!empty($_SESSION['user'])) {
        redirect('index.php');
    }

    $controller = new AuthController($conn);
    $error = $controller->login();
    require __DIR__ . '/../app/views/auth/Login.php';
    exit;
}

if ($page === 'logout') {
    unset($_SESSION['user']);
    session_regenerate_id(true);
    redirect('login.php');
}

// Semua halaman selain login wajib memiliki sesi
require_login();

switch ($page) {
    case 'dashboard':
        require_once __DIR__ . '/../app/controllers/DashboardController.php';
        (new DashboardController($conn))->index();
        break;

    case 'buku':
        require_once __DIR__ . '/../app/controllers/BukuController.php';
        $controller = new BukuController($conn);

        if ($action === 'form') {
            $controller->form();
        } elseif ($action === 'delete') {
            $controller->delete();
        } else {
            $controller->index();
        }
        break;

    case 'anggota':
        require_once __DIR__ . '/../app/controllers/AnggotaController.php';
        $controller = new AnggotaController($conn);

        if ($action === 'form') {
            $controller->form();
        } elseif ($action === 'delete') {
            $controller->delete();
        } else {
            $controller->index();
        }
        break;

    case 'sirkulasi':
        require_once __DIR__ . '/../app/controllers/SirkulasiController.php';
        $controller = new SirkulasiController($conn);

        if ($action === 'pinjam') {
            $controller->pinjam();
        } elseif ($action === 'kembali') {
            $controller->kembali();
        } else {
            $controller->index();
        }
        break;

    case 'laporan':
        require_once __DIR__ . '/../app/controllers/LaporanController.php';
        (new LaporanController($conn))->index();
        break;

    default:
        http_response_code(404);
        $page_title = 'Halaman tidak ditemukan';
        require __DIR__ . '/../includes/header.php';
        echo '<section class="panel"><h1>404</h1><p>Halaman yang kamu cari tidak tersedia.</p><a class="btn btn-primary" href="' . BASE_URL . '/index.php?page=dashboard">Kembali ke Dashboard</a></section>';
        require __DIR__ . '/../includes/footer.php';
        break;
}
