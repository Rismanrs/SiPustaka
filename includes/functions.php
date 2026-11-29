<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect kompatibel dengan format route lama dan route router baru.
 */
function redirect(string $path): never
{
    $path = ltrim($path, '/');

    $legacyRoutes = [
        'index.php' => '?page=dashboard',
        'login.php' => '?page=login',
        'logout.php' => '?page=logout',
        'buku/index.php' => '?page=buku',
        'buku/form.php' => '?page=buku&action=form',
        'buku/delete.php' => '?page=buku&action=delete',
        'anggota/index.php' => '?page=anggota',
        'anggota/form.php' => '?page=anggota&action=form',
        'anggota/delete.php' => '?page=anggota&action=delete',
        'sirkulasi/index.php' => '?page=sirkulasi',
        'sirkulasi/pinjam.php' => '?page=sirkulasi&action=pinjam',
        'sirkulasi/kembali.php' => '?page=sirkulasi&action=kembali',
        'laporan/index.php' => '?page=laporan',
    ];

    $url = $legacyRoutes[$path] ?? $path;
    if (str_starts_with($url, '?')) {
        header('Location: ' . BASE_URL . '/index.php' . $url);
    } else {
        header('Location: ' . BASE_URL . '/' . $url);
    }
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function show_flash(): void
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        echo '<div class="alert ' . e($f['type']) . '">' . e($f['message']) . '</div>';
        unset($_SESSION['flash']);
    }
}

function require_login(): void
{
    if (empty($_SESSION['user'])) {
        redirect('login.php');
    }
}

function reference_date(): string
{
    return DEMO_REFERENCE_DATE ?: date('Y-m-d');
}

function next_code(mysqli $conn, string $table, string $column, string $prefix): string
{
    // Nama tabel/kolom berasal dari kode internal, bukan input pengguna.
    $sql = "SELECT MAX(CAST(SUBSTRING($column, 2) AS UNSIGNED)) AS max_num FROM $table";
    $result = $conn->query($sql)->fetch_assoc();
    $next = ((int)($result['max_num'] ?? 0)) + 1;
    return $prefix . str_pad((string)$next, 3, '0', STR_PAD_LEFT);
}

function format_date(?string $date): string
{
    return $date ? date('d-m-Y', strtotime($date)) : '-';
}

function status_badge(string $status): string
{
    $class = $status === 'dipinjam' ? 'warning' : 'success';
    return '<span class="badge ' . $class . '">' . e(ucfirst($status)) . '</span>';
}
