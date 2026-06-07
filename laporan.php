<?php
require_once 'config.php';
$page_title = 'Semua Laporan';
$active_menu = 'laporan';

$per_page = 10;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_page;

$kecamatan = sanitize($_GET['kecamatan'] ?? '');
$status_filter = intval($_GET['status'] ?? 0);
$kerusakan = sanitize($_GET['kerusakan'] ?? '');
$cari = sanitize($_GET['cari'] ?? '');

$where = "WHERE 1=1";
$params = [];
$types = '';
if ($kecamatan) { $where .= " AND l.kecamatan = ?"; $params[] = $kecamatan; $types .= 's'; }
if ($status_filter) { $where .= " AND l.status_id = ?"; $params[] = $status_filter; $types .= 'i'; }
if ($kerusakan) { $where .= " AND l.tingkat_kerusakan = ?"; $params[] = $kerusakan; $types .= 's'; }
if ($cari) { $where .= " AND (l.judul LIKE ? OR l.lokasi LIKE ? OR l.deskripsi LIKE ?)"; $like = "%$cari%"; $params[] = $like; $params[] = $like; $params[] = $like; $types .= 'sss'; }

$count_stmt = $conn->prepare("SELECT COUNT(*) AS c FROM laporan l $where");
if ($types) $count_stmt->bind_param($types, ...$params);
$count_stmt->execute();
$total = $count_stmt->get_result()->fetch_assoc()['c'];
$total_pages = ceil($total / $per_page);

$stmt = $conn->prepare("SELECT l.*, u.nama AS pelapor, s.nama_status, s.id AS sid FROM laporan l JOIN users u ON l.user_id = u.id JOIN status s ON l.status_id = s.id $where ORDER BY l.created_at DESC LIMIT ? OFFSET ?");
$params[] = $per_page; $params[] = $offset; $types .= 'ii';
$stmt->bind_param($types, ...$params);
$stmt->execute();
$laporan = $stmt->get_result();

// Untuk dropdown kecamatan
$kecamatans = $conn->query("SELECT DISTINCT kecamatan FROM laporan ORDER BY kecamatan");
$all_status = $conn->query("SELECT * FROM status ORDER BY id");
?>
<?php require_once 'includes/header.php'; ?>

<div class="container">
  <div class="page-header">
    <div>
      <h1>📋 Semua Laporan Jalan Rusak</h1>
      <p>Total <?= $total ?> laporan ditemukan</p>
    </div>
    <?php if (isLoggedIn()): ?>
      <a href="<?= BASE_URL ?>/laporan_buat.php" class="btn btn-green">+ Buat Laporan</a>
    <?php endif; ?>
  </div>

  <form method="GET" class="filter-bar">
    <input type="text" name="cari" placeholder="🔍 Cari laporan..." value="<?= htmlspecialchars($cari) ?>" style="flex:1;min-width:180px">
    <select name="kecamatan">
      <option value="">Semua Kecamatan</option>
      <?php while($k = $kecamatans->fetch_assoc()): ?>
        <option value="<?= htmlspecialchars($k['kecamatan']) ?>" <?= $kecamatan === $k['kecamatan'] ? 'selected' : '' ?>><?= sanitize($k['kecamatan']) ?></option>
      <?php endwhile; ?>
    </select>
    <select name="status">
      <option value="0">Semua Status</option>
      <?php while($s = $all_status->fetch_assoc()): ?>
        <option value="<?= $s['id'] ?>" <?= $status_filter === $s['id'] ? 'selected' : '' ?>><?= sanitize($s['nama_status']) ?></option>
      <?php endwhile; ?>
    </select>
    <select name="kerusakan">
      <option value="">Semua Kerusakan</option>
      <?php foreach(['Ringan','Sedang','Parah'] as $k): ?>
        <option value="<?= $k ?>" <?= $kerusakan === $k ? 'selected' : '' ?>><?= $k ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-green btn-sm">Filter</button>
    <a href="<?= BASE_URL ?>/laporan.php" class="btn btn-outline-dark btn-sm">Reset</a>
  </form>

  <div class="card">
    <div class="report-list">
      <?php if ($laporan->num_rows === 0): ?>
        <div class="empty-state">
          <div class="icon">🔍</div>
          <h3>Tidak ada laporan ditemukan</h3>
          <p>Coba ubah filter pencarian Anda.</p>
        </div>
      <?php else: ?>
        <?php while ($l = $laporan->fetch_assoc()):
          $icons = ['Ringan' => '🟡', 'Sedang' => '🟠', 'Parah' => '🔴'];
          $iconClass = ['Ringan' => 'icon-ringan', 'Sedang' => 'icon-sedang', 'Parah' => 'icon-parah'];
        ?>
          <a class="report-item" href="<?= BASE_URL ?>/laporan_detail.php?id=<?= $l['id'] ?>">
            <div class="report-item-icon <?= $iconClass[$l['tingkat_kerusakan']] ?>">
              <?= $icons[$l['tingkat_kerusakan']] ?>
            </div>
            <div class="report-item-body">
              <h3><?= sanitize($l['judul']) ?></h3>
              <p><?= sanitize(substr($l['deskripsi'], 0, 120)) ?>...</p>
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

  <?php if ($total_pages > 1): ?>
    <div class="pagination">
      <?php if ($page > 1): ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">← Prev</a>
      <?php endif; ?>
      <?php for ($i = max(1, $page-2); $i <= min($total_pages, $page+2); $i++): ?>
        <?php if ($i == $page): ?><span><?= $i ?></span>
        <?php else: ?><a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
        <?php endif; ?>
      <?php endfor; ?>
      <?php if ($page < $total_pages): ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">Next →</a>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
