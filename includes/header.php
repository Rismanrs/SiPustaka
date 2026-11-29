<?php require_once __DIR__ . '/functions.php'; ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title ?? APP_NAME) ?> | <?= APP_NAME ?></title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="layout">
<aside class="sidebar">

  <!-- LOGO SIPUSTAKA -->
  <a class="brand" href="<?= BASE_URL ?>/index.php?page=dashboard">
    <svg class="brand-icon" xmlns="http://www.w3.org/2000/svg"
         width="27" height="27" viewBox="0 0 24 24"
         fill="none" stroke="currentColor" stroke-width="1.7"
         stroke-linecap="round" stroke-linejoin="round"
         aria-hidden="true">
      <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
      <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
      <path d="M8 7h8M8 11h7"/>
    </svg>
    <span>SiPustaka</span>
  </a>

  <div class="sidebar-caption">MENU UTAMA</div>

  <nav>
    <a href="<?= BASE_URL ?>/index.php?page=dashboard">
      <span class="nav-icon">⌂</span> Dashboard
    </a>

    <a href="<?= BASE_URL ?>/index.php?page=buku">
      <span class="nav-icon">▤</span> Katalog Buku
    </a>

    <a href="<?= BASE_URL ?>/index.php?page=anggota">
      <span class="nav-icon">♙</span> Anggota
    </a>

    <a href="<?= BASE_URL ?>/index.php?page=sirkulasi">
      <span class="nav-icon">⇄</span> Sirkulasi
    </a>

    <a href="<?= BASE_URL ?>/index.php?page=laporan">
      <span class="nav-icon">▥</span> Laporan
    </a>
  </nav>

  <div class="sidebar-bottom">
    <small>Masuk sebagai</small>
    <strong><?= e($_SESSION['user']['nama'] ?? 'Petugas') ?></strong>
    <a href="<?= BASE_URL ?>/index.php?page=logout">Keluar</a>
  </div>

</aside>

<main class="main">

<header class="topbar">
  <div>
    <strong><?= e($page_title ?? 'Dashboard') ?></strong>
    <small> Sistem Informasi Perpustakaan</small>
  </div>
  <span><?= date('d F Y') ?></span>
</header>

<div class="content">
<?php show_flash(); ?>
