<?php
// includes/header.php
$page_title = isset($page_title) ? $page_title . ' — SIJARAK' : 'SIJARAK';
$active_menu = isset($active_menu) ? $active_menu : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($page_title) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css?v=<?= filemtime(__DIR__ . '/../css/style.css') ?>">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🛣️</text></svg>">
</head>
<body>

<nav class="navbar">
  <div class="navbar-inner">
    <a class="navbar-brand" href="<?= BASE_URL ?>">
      🛣️ SI<span>JARAK</span>
    </a>
    <div class="navbar-menu">
      <a href="<?= BASE_URL ?>" class="<?= $active_menu === 'home' ? 'active' : '' ?>">Beranda</a>
      <a href="<?= BASE_URL ?>/laporan.php" class="<?= $active_menu === 'laporan' ? 'active' : '' ?>">Semua Laporan</a>
      <a href="<?= BASE_URL ?>/kelompok.php" class="<?= $active_menu === 'kelompok' ? 'active' : '' ?>">Kelompok</a>
      <?php if (isAdmin()): ?>
        <a href="<?= BASE_URL ?>/admin/" class="<?= $active_menu === 'admin' ? 'active' : '' ?>">Admin Panel</a>
      <?php endif; ?>
    </div>
    <div class="navbar-user">
      <?php if (isLoggedIn()): ?>
        <span class="user-name">👤 <?= sanitize($_SESSION['nama']) ?></span>
        <?php if (isMember()): ?>
          <a href="<?= BASE_URL ?>/dashboard.php" class="btn-logout">Dashboard</a>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/logout.php" class="btn-logout">Keluar</a>
      <?php else: ?>
        <a href="<?= BASE_URL ?>/login.php" class="btn-logout">Masuk</a>
        <a href="<?= BASE_URL ?>/register.php" class="btn-logout">Daftar</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
