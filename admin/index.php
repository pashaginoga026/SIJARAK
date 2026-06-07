<?php
require_once '../config.php';
if (!isAdmin()) { flashMessage('error','Akses ditolak.'); redirect(BASE_URL.'/login.php'); }

// Statistik
$total_laporan  = $conn->query("SELECT COUNT(*) AS c FROM laporan")->fetch_assoc()['c'];
$total_users    = $conn->query("SELECT COUNT(*) AS c FROM users WHERE role='member'")->fetch_assoc()['c'];
$stats_status   = [];
$res = $conn->query("SELECT s.id, s.nama_status, COUNT(l.id) AS total FROM status s LEFT JOIN laporan l ON l.status_id=s.id GROUP BY s.id");
while ($r = $res->fetch_assoc()) $stats_status[$r['id']] = $r;

// Laporan terbaru
$terbaru = $conn->query("SELECT l.*,u.nama AS pelapor,s.nama_status,s.id AS sid FROM laporan l JOIN users u ON l.user_id=u.id JOIN status s ON l.status_id=s.id ORDER BY l.created_at DESC LIMIT 7");

// Laporan per kecamatan
$per_kec = $conn->query("SELECT kecamatan, COUNT(*) AS total FROM laporan GROUP BY kecamatan ORDER BY total DESC LIMIT 6");

$page_title = 'Admin Dashboard';
?>
<?php require_once '../includes/header.php'; ?>

<div class="admin-layout">
  <?php include 'includes/sidebar.php'; ?>
  <main class="admin-main">
    <h1>📊 Dashboard</h1>
    <p class="page-sub">Selamat datang di panel admin SIJARAK</p>

    <?php $flash = getFlash(); if ($flash): ?>
      <div class="flash flash-<?= $flash['type'] ?>"><?= sanitize($flash['message']) ?></div>
    <?php endif; ?>

    <div class="stats-grid" style="margin-bottom:24px">
      <div class="stat-card stat-total">
        <div class="stat-num"><?= $total_laporan ?></div>
        <div class="stat-label">Total Laporan</div>
      </div>
      <div class="stat-card stat-menunggu">
        <div class="stat-num"><?= $stats_status[1]['total'] ?? 0 ?></div>
        <div class="stat-label">Menunggu</div>
      </div>
      <div class="stat-card stat-proses">
        <div class="stat-num"><?= $stats_status[2]['total'] ?? 0 ?></div>
        <div class="stat-label">Dalam Proses</div>
      </div>
      <div class="stat-card stat-selesai">
        <div class="stat-num"><?= $stats_status[3]['total'] ?? 0 ?></div>
        <div class="stat-label">Selesai</div>
      </div>
      <div class="stat-card" style="border-color:var(--brand);background:var(--brand-light)">
        <div class="stat-num" style="color:var(--brand)"><?= $total_users ?></div>
        <div class="stat-label">Member Terdaftar</div>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start">
      <div class="card">
        <div class="card-header">
          <h2>📋 Laporan Terbaru</h2>
          <a href="<?= BASE_URL ?>/admin/laporan.php" class="btn btn-sm btn-outline-dark">Lihat Semua</a>
        </div>
        <div class="table-wrap">
          <table class="data-table">
            <thead><tr><th>#</th><th>Judul</th><th>Pelapor</th><th>Kecamatan</th><th>Status</th><th>Tanggal</th></tr></thead>
            <tbody>
              <?php while ($l = $terbaru->fetch_assoc()): ?>
                <tr>
                  <td style="color:var(--text-muted)"><?= str_pad($l['id'],4,'0',STR_PAD_LEFT) ?></td>
                  <td class="td-title"><a href="<?= BASE_URL ?>/laporan_detail.php?id=<?= $l['id'] ?>"><?= sanitize(substr($l['judul'],0,50)) ?>...</a></td>
                  <td><?= sanitize($l['pelapor']) ?></td>
                  <td><?= sanitize($l['kecamatan']) ?></td>
                  <td><?= badgeStatus($l['sid'],$l['nama_status']) ?></td>
                  <td style="white-space:nowrap;color:var(--text-muted);font-size:12px"><?= date('d M Y',strtotime($l['created_at'])) ?></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><h2>📍 Laporan per Kecamatan</h2></div>
        <div class="card-body" style="padding:14px 18px">
          <?php while ($k = $per_kec->fetch_assoc()):
            $pct = $total_laporan ? round($k['total']/$total_laporan*100) : 0;
          ?>
            <div style="margin-bottom:14px">
              <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:4px">
                <span><?= sanitize($k['kecamatan']) ?></span>
                <span style="font-weight:600;color:var(--brand)"><?= $k['total'] ?></span>
              </div>
              <div style="background:var(--bg);border-radius:4px;height:8px;overflow:hidden">
                <div style="background:var(--brand);height:100%;width:<?= $pct ?>%;border-radius:4px;transition:width .4s"></div>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      </div>
    </div>
  </main>
</div>

<?php require_once '../includes/footer.php'; ?>
