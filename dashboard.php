<?php
require_once 'config.php';
if (!isLoggedIn()) { redirect(BASE_URL . '/login.php'); }
if (isAdmin()) { redirect(BASE_URL . '/admin/'); }

$uid = $_SESSION['user_id'];

// Statistik laporan milik user ini
$stats = [];
$res = $conn->prepare("SELECT s.id, s.nama_status, COUNT(l.id) AS total FROM status s LEFT JOIN laporan l ON l.status_id=s.id AND l.user_id=? GROUP BY s.id");
$res->bind_param('i', $uid);
$res->execute();
$res = $res->get_result();
while ($row = $res->fetch_assoc()) $stats[$row['id']] = $row;

$total_saya = $conn->prepare("SELECT COUNT(*) AS c FROM laporan WHERE user_id=?");
$total_saya->bind_param('i', $uid);
$total_saya->execute();
$total_saya = $total_saya->get_result()->fetch_assoc()['c'];

// Laporan milik user
$per_page = 8;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_page;

$stmt = $conn->prepare("SELECT l.*, s.nama_status, s.id AS sid FROM laporan l JOIN status s ON l.status_id=s.id WHERE l.user_id=? ORDER BY l.created_at DESC LIMIT ? OFFSET ?");
$stmt->bind_param('iii', $uid, $per_page, $offset);
$stmt->execute();
$laporan = $stmt->get_result();
$total_pages = ceil($total_saya / $per_page);

$page_title = 'Dashboard';
$active_menu = '';
?>
<?php require_once 'includes/header.php'; ?>

<div class="container" style="padding-top:28px;padding-bottom:48px">
  <?php $flash = getFlash(); if ($flash): ?>
    <div class="flash flash-<?= $flash['type'] ?>"><?= sanitize($flash['message']) ?></div>
  <?php endif; ?>

  <div class="page-header">
    <div>
      <h1>👋 Halo, <?= sanitize($_SESSION['nama']) ?>!</h1>
      <p>Kelola laporan jalan rusak yang telah Anda kirimkan</p>
    </div>
    <a href="<?= BASE_URL ?>/laporan_buat.php" class="btn btn-green">+ Buat Laporan Baru</a>
  </div>

  <div class="stats-grid" style="margin-bottom:28px">
    <div class="stat-card stat-total">
      <div class="stat-num"><?= $total_saya ?></div>
      <div class="stat-label">Total Laporan Saya</div>
    </div>
    <div class="stat-card stat-menunggu">
      <div class="stat-num"><?= $stats[1]['total'] ?? 0 ?></div>
      <div class="stat-label">Menunggu</div>
    </div>
    <div class="stat-card stat-proses">
      <div class="stat-num"><?= $stats[2]['total'] ?? 0 ?></div>
      <div class="stat-label">Dalam Proses</div>
    </div>
    <div class="stat-card stat-selesai">
      <div class="stat-num"><?= $stats[3]['total'] ?? 0 ?></div>
      <div class="stat-label">Selesai</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h2>📋 Laporan Saya</h2>
    </div>
    <div class="report-list">
      <?php if ($laporan->num_rows === 0): ?>
        <div class="empty-state">
          <div class="icon">📋</div>
          <h3>Belum ada laporan</h3>
          <p>Mulai buat laporan jalan rusak pertama Anda!</p>
          <a href="<?= BASE_URL ?>/laporan_buat.php" class="btn btn-green" style="margin-top:14px">+ Buat Laporan</a>
        </div>
      <?php else: ?>
        <?php while ($l = $laporan->fetch_assoc()):
          $icons = ['Ringan'=>'🟡','Sedang'=>'🟠','Parah'=>'🔴'];
          $iconClass = ['Ringan'=>'icon-ringan','Sedang'=>'icon-sedang','Parah'=>'icon-parah'];
        ?>
          <a class="report-item" href="<?= BASE_URL ?>/laporan_detail.php?id=<?= $l['id'] ?>">
            <div class="report-item-icon <?= $iconClass[$l['tingkat_kerusakan']] ?>">
              <?= $icons[$l['tingkat_kerusakan']] ?>
            </div>
            <div class="report-item-body">
              <h3><?= sanitize($l['judul']) ?></h3>
              <p><?= sanitize(substr($l['deskripsi'], 0, 110)) ?>...</p>
              <div class="report-meta">
                <span class="meta-tag">📍 <?= sanitize($l['kecamatan']) ?></span>
                <span class="meta-tag">🕐 <?= timeAgo($l['created_at']) ?></span>
                <?php if ($l['sid'] == 1): ?>
                  <span class="meta-tag" style="color:#059669">✏️ Bisa diedit</span>
                <?php endif; ?>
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

  <?php if ($total_pages > 1): ?>
    <div class="pagination">
      <?php if ($page > 1): ?><a href="?page=<?= $page-1 ?>">← Prev</a><?php endif; ?>
      <?php for ($i = max(1,$page-2); $i <= min($total_pages,$page+2); $i++): ?>
        <?php if ($i==$page): ?><span><?= $i ?></span>
        <?php else: ?><a href="?page=<?= $i ?>"><?= $i ?></a><?php endif; ?>
      <?php endfor; ?>
      <?php if ($page < $total_pages): ?><a href="?page=<?= $page+1 ?>">Next →</a><?php endif; ?>
    </div>
  <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
