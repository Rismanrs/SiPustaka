<?php
declare(strict_types=1);

define('APP_NAME', 'SiPustaka');
define('BASE_URL', '/SiPustaka/public'); // Sesuaikan jika nama folder proyek berbeda.
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_sipustaka');

/*
 * Tanggal acuan demo sesuai brief: 2026-11-13.
 * Untuk mode produksi, ubah menjadi null agar memakai CURDATE().
 */
define('DEMO_REFERENCE_DATE', '2026-11-13');
define('LOAN_DAYS', 7);

date_default_timezone_set('Asia/Jakarta');