<?php
// admin/includes/sidebar.php
$current = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>
<aside class="admin-sidebar">
  <div class="side-section">
    <div class="side-label">Menu Utama</div>
    <a href="<?= BASE_URL ?>/admin/" class="<?= $current==='index.php' && $current_dir==='admin' ? 'active' : '' ?>">
      <span class="icon">📊</span> Dashboard
    </a>
  </div>
  <div class="side-section">
    <div class="side-label">Konten</div>
    <a href="<?= BASE_URL ?>/admin/laporan.php" class="<?= $current==='laporan.php' ? 'active' : '' ?>">
      <span class="icon">📋</span> Kelola Laporan
    </a>
    <a href="<?= BASE_URL ?>/admin/laporan_tambah.php" class="<?= $current==='laporan_tambah.php' ? 'active' : '' ?>">
      <span class="icon">➕</span> Tambah Laporan
    </a>
  </div>
  <div class="side-section">
    <div class="side-label">Pengguna</div>
    <a href="<?= BASE_URL ?>/admin/users.php" class="<?= $current==='users.php' ? 'active' : '' ?>">
      <span class="icon">👥</span> Kelola Pengguna
    </a>
    <a href="<?= BASE_URL ?>/admin/users_tambah.php" class="<?= $current==='users_tambah.php' ? 'active' : '' ?>">
      <span class="icon">➕</span> Tambah Pengguna
    </a>
  </div>
  <div class="side-section" style="margin-top:auto;padding-top:16px;border-top:1px solid var(--border)">
    <a href="<?= BASE_URL ?>">
      <span class="icon">🌐</span> Lihat Website
    </a>
    <a href="<?= BASE_URL ?>/logout.php">
      <span class="icon">🚪</span> Keluar
    </a>
  </div>
</aside>
