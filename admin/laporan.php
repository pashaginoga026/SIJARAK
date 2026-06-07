<?php
require_once '../config.php';
if (!isAdmin()) { redirect(BASE_URL.'/login.php'); }

$per_page = 12;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_page;

$status_filter  = intval($_GET['status'] ?? 0);
$kecamatan      = sanitize($_GET['kecamatan'] ?? '');
$kerusakan      = sanitize($_GET['kerusakan'] ?? '');
$cari           = sanitize($_GET['cari'] ?? '');

$where = "WHERE 1=1";
$params = []; $types = '';
if ($status_filter) { $where .= " AND l.status_id=?"; $params[]=$status_filter; $types.='i'; }
if ($kecamatan)     { $where .= " AND l.kecamatan=?";  $params[]=$kecamatan;     $types.='s'; }
if ($kerusakan)     { $where .= " AND l.tingkat_kerusakan=?"; $params[]=$kerusakan; $types.='s'; }
if ($cari)          { $where .= " AND (l.judul LIKE ? OR l.lokasi LIKE ?)"; $like="%$cari%"; $params[]=$like; $params[]=$like; $types.='ss'; }

$count_stmt = $conn->prepare("SELECT COUNT(*) AS c FROM laporan l $where");
if ($types) $count_stmt->bind_param($types, ...$params);
$count_stmt->execute();
$total = $count_stmt->get_result()->fetch_assoc()['c'];
$total_pages = ceil($total / $per_page);

$stmt = $conn->prepare("SELECT l.*,u.nama AS pelapor,s.nama_status,s.id AS sid FROM laporan l JOIN users u ON l.user_id=u.id JOIN status s ON l.status_id=s.id $where ORDER BY l.created_at DESC LIMIT ? OFFSET ?");
$all_params = $params; $all_params[] = $per_page; $all_params[] = $offset;
$all_types = $types . 'ii';
$stmt->bind_param($all_types, ...$all_params);
$stmt->execute();
$laporan = $stmt->get_result();

$kecamatans = $conn->query("SELECT DISTINCT kecamatan FROM laporan ORDER BY kecamatan");
$all_status = $conn->query("SELECT * FROM status ORDER BY id");
$page_title = 'Kelola Laporan';
?>
<?php require_once '../includes/header.php'; ?>

<div class="admin-layout">
  <?php include 'includes/sidebar.php'; ?>
  <main class="admin-main">
    <h1>📋 Kelola Laporan</h1>
    <p class="page-sub">Total <?= $total ?> laporan ditemukan</p>

    <?php $flash = getFlash(); if ($flash): ?>
      <div class="flash flash-<?= $flash['type'] ?>"><?= sanitize($flash['message']) ?></div>
    <?php endif; ?>

    <div style="display:flex;gap:10px;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;margin-bottom:16px">
      <form method="GET" class="filter-bar" style="margin:0;flex:1">
        <input type="text" name="cari" placeholder="🔍 Cari judul/lokasi..." value="<?= htmlspecialchars($cari) ?>" style="min-width:160px">
        <select name="status">
          <option value="0">Semua Status</option>
          <?php $all_status->data_seek(0); while($s=$all_status->fetch_assoc()): ?>
            <option value="<?= $s['id'] ?>" <?= $status_filter==$s['id']?'selected':'' ?>><?= sanitize($s['nama_status']) ?></option>
          <?php endwhile; ?>
        </select>
        <select name="kecamatan">
          <option value="">Semua Kecamatan</option>
          <?php while($k=$kecamatans->fetch_assoc()): ?>
            <option value="<?= htmlspecialchars($k['kecamatan']) ?>" <?= $kecamatan===$k['kecamatan']?'selected':'' ?>><?= sanitize($k['kecamatan']) ?></option>
          <?php endwhile; ?>
        </select>
        <select name="kerusakan">
          <option value="">Semua Kerusakan</option>
          <?php foreach(['Ringan','Sedang','Parah'] as $k): ?>
            <option value="<?= $k ?>" <?= $kerusakan===$k?'selected':'' ?>><?= $k ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-green btn-sm">Filter</button>
        <a href="<?= BASE_URL ?>/admin/laporan.php" class="btn btn-outline-dark btn-sm">Reset</a>
      </form>
      <a href="<?= BASE_URL ?>/admin/laporan_tambah.php" class="btn btn-green btn-sm">+ Tambah Laporan</a>
    </div>

    <div class="card">
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Judul Laporan</th>
              <th>Pelapor</th>
              <th>Kecamatan</th>
              <th>Kerusakan</th>
              <th>Status</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($laporan->num_rows === 0): ?>
              <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted)">Tidak ada laporan ditemukan</td></tr>
            <?php else: ?>
              <?php while ($l = $laporan->fetch_assoc()): ?>
                <tr>
                  <td style="color:var(--text-muted);font-size:12px"><?= str_pad($l['id'],4,'0',STR_PAD_LEFT) ?></td>
                  <td class="td-title" style="max-width:220px">
                    <a href="<?= BASE_URL ?>/laporan_detail.php?id=<?= $l['id'] ?>" target="_blank"><?= sanitize(substr($l['judul'],0,55)) ?><?= strlen($l['judul'])>55?'...':'' ?></a>
                  </td>
                  <td><?= sanitize($l['pelapor']) ?></td>
                  <td><?= sanitize($l['kecamatan']) ?></td>
                  <td><?= badgeKerusakan($l['tingkat_kerusakan']) ?></td>
                  <td><?= badgeStatus($l['sid'],$l['nama_status']) ?></td>
                  <td style="white-space:nowrap;font-size:12px;color:var(--text-muted)"><?= date('d M Y',strtotime($l['created_at'])) ?></td>
                  <td>
                    <div class="td-actions">
                      <a href="<?= BASE_URL ?>/admin/laporan_edit.php?id=<?= $l['id'] ?>" class="btn btn-sm btn-warning">✏️</a>
                      <a href="<?= BASE_URL ?>/laporan_hapus.php?id=<?= $l['id'] ?>" class="btn btn-sm btn-danger confirm-delete">🗑️</a>
                    </div>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <?php if ($total_pages > 1): ?>
      <div class="pagination">
        <?php if ($page>1): ?><a href="?<?= http_build_query(array_merge($_GET,['page'=>$page-1])) ?>">← Prev</a><?php endif; ?>
        <?php for($i=max(1,$page-2);$i<=min($total_pages,$page+2);$i++): ?>
          <?php if($i==$page): ?><span><?= $i ?></span><?php else: ?><a href="?<?= http_build_query(array_merge($_GET,['page'=>$i])) ?>"><?= $i ?></a><?php endif; ?>
        <?php endfor; ?>
        <?php if($page<$total_pages): ?><a href="?<?= http_build_query(array_merge($_GET,['page'=>$page+1])) ?>">Next →</a><?php endif; ?>
      </div>
    <?php endif; ?>
  </main>
</div>

<?php require_once '../includes/footer.php'; ?>
