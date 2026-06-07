<?php
require_once 'config.php';
$page_title = 'Beranda';
$active_menu = 'home';

// Statistik
$stats = [];
$res = $conn->query("SELECT s.id, s.nama_status, COUNT(l.id) AS total FROM status s LEFT JOIN laporan l ON l.status_id = s.id GROUP BY s.id");
while ($row = $res->fetch_assoc()) $stats[$row['id']] = $row;
$total = $conn->query("SELECT COUNT(*) AS c FROM laporan")->fetch_assoc()['c'];

// Laporan terbaru (5)
$laporan = $conn->query("
  SELECT l.*, u.nama AS pelapor, s.nama_status, s.id AS sid
  FROM laporan l
  JOIN users u ON l.user_id = u.id
  JOIN status s ON l.status_id = s.id
  ORDER BY l.created_at DESC LIMIT 5
");
?>
<?php require_once 'includes/header.php'; ?>

<section class="hero">
  <div class="hero-inner">
    <div style="font-size:12px;opacity:.65;letter-spacing:2px;margin-bottom:12px">SISTEM INFORMASI JALAN RUSAK</div>
    <h1>Laporkan Jalan Rusak<br><span>di Sekitar Anda</span></h1>
    <p>Bantu pemerintah memprioritaskan perbaikan jalan. Laporkan kondisi jalan rusak secara online agar dapat dikelola lebih cepat dan terorganisir.</p>
    <div class="hero-btns">
      <?php if (isLoggedIn()): ?>
        <a href="<?= BASE_URL ?>/laporan_buat.php" class="btn btn-primary">+ Buat Laporan</a>
      <?php else: ?>
        <a href="<?= BASE_URL ?>/register.php" class="btn btn-primary">Daftar & Laporkan</a>
      <?php endif; ?>
      <a href="<?= BASE_URL ?>/laporan.php" class="btn btn-outline">Lihat Semua Laporan</a>
    </div>
  </div>
</section>

<div class="container">
  <?php $flash = getFlash(); if ($flash): ?>
    <div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
  <?php endif; ?>

  <div class="stats-grid">
    <div class="stat-card stat-total">
      <div class="stat-num"><?= $total ?></div>
      <div class="stat-label">Total Laporan</div>
    </div>
    <div class="stat-card stat-menunggu">
      <div class="stat-num"><?= $stats[1]['total'] ?? 0 ?></div>
      <div class="stat-label">Menunggu Tindakan</div>
    </div>
    <div class="stat-card stat-proses">
      <div class="stat-num"><?= $stats[2]['total'] ?? 0 ?></div>
      <div class="stat-label">Dalam Proses</div>
    </div>
    <div class="stat-card stat-selesai">
      <div class="stat-num"><?= $stats[3]['total'] ?? 0 ?></div>
      <div class="stat-label">Selesai Ditangani</div>
    </div>
  </div>

  <div class="card" style="margin-bottom:40px">
    <div class="card-header">
      <h2>📋 Laporan Terbaru</h2>
      <a href="<?= BASE_URL ?>/laporan.php" class="btn btn-sm btn-outline-dark">Lihat Semua →</a>
    </div>
    <div class="report-list">
      <?php if ($laporan->num_rows === 0): ?>
        <div class="empty-state">
          <div class="icon">📋</div>
          <h3>Belum ada laporan</h3>
          <p>Jadilah yang pertama melaporkan jalan rusak!</p>
        </div>
      <?php else: ?>
        <?php while ($l = $laporan->fetch_assoc()): ?>
          <?php
            $icons = ['Ringan' => '🟡', 'Sedang' => '🟠', 'Parah' => '🔴'];
            $iconClass = ['Ringan' => 'icon-ringan', 'Sedang' => 'icon-sedang', 'Parah' => 'icon-parah'];
          ?>
          <a class="report-item" href="<?= BASE_URL ?>/laporan_detail.php?id=<?= $l['id'] ?>">
            <div class="report-item-icon <?= $iconClass[$l['tingkat_kerusakan']] ?>">
              <?= $icons[$l['tingkat_kerusakan']] ?>
            </div>
            <div class="report-item-body">
              <h3><?= sanitize($l['judul']) ?></h3>
              <p><?= sanitize(substr($l['deskripsi'], 0, 130)) ?>...</p>
              <div class="report-meta">
                <span class="meta-tag">📍 <?= sanitize($l['kecamatan']) ?></span>
                <span class="meta-tag">👤 <?= sanitize($l['pelapor']) ?></span>
                <span class="meta-tag">🕐 <?= timeAgo($l['created_at']) ?></span>
              </div>
            </div>
            <div class="report-item-right">
              <?= badgeStatus($l['sid'], $l['nama_status']) ?>
              <?= badgeKerusakan($l['tingkat_kerusakan']) ?>
            </div>
          </a>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>
  </div>

  <div style="background:var(--brand-light);border-radius:var(--radius-lg);padding:32px;text-align:center;margin-bottom:40px;border:1px solid rgba(27,107,74,0.15)">
    <h2 style="color:var(--brand);font-size:20px;margin-bottom:8px">Bagaimana cara melaporkan?</h2>
    <p style="color:var(--text-secondary);margin-bottom:24px;font-size:14px">Mudah dan cepat! Ikuti langkah berikut.</p>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;max-width:700px;margin:0 auto">
      <?php foreach ([['1','Daftar Akun','Buat akun member gratis'],['2','Foto & Lokasi','Ambil foto jalan rusak'],['3','Isi Form','Lengkapi data laporan'],['4','Kirim!','Laporan terkirim ke admin']] as $s): ?>
        <div style="background:#fff;border-radius:12px;padding:20px;border:1px solid rgba(27,107,74,0.1)">
          <div style="font-size:28px;font-weight:800;color:var(--brand);margin-bottom:8px"><?= $s[0] ?></div>
          <div style="font-weight:600;margin-bottom:4px;font-size:14px"><?= $s[1] ?></div>
          <div style="font-size:12px;color:var(--text-secondary)"><?= $s[2] ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
