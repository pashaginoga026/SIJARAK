<?php
require_once '../config.php';
if (!isAdmin()) { redirect(BASE_URL.'/login.php'); }

$per_page = 15;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_page;
$cari = sanitize($_GET['cari'] ?? '');
$role_filter = sanitize($_GET['role'] ?? '');

$where = "WHERE 1=1";
$params = []; $types = '';
if ($cari) { $where .= " AND (nama LIKE ? OR email LIKE ?)"; $like="%$cari%"; $params[]=$like; $params[]=$like; $types.='ss'; }
if ($role_filter) { $where .= " AND role=?"; $params[]=$role_filter; $types.='s'; }

$count_stmt = $conn->prepare("SELECT COUNT(*) AS c FROM users $where");
if ($types) $count_stmt->bind_param($types, ...$params);
$count_stmt->execute();
$total = $count_stmt->get_result()->fetch_assoc()['c'];
$total_pages = ceil($total / $per_page);

$stmt = $conn->prepare("SELECT u.*, (SELECT COUNT(*) FROM laporan l WHERE l.user_id=u.id) AS total_laporan FROM users u $where ORDER BY u.created_at DESC LIMIT ? OFFSET ?");
$all_params = $params; $all_params[]=$per_page; $all_params[]=$offset;
$all_types = $types.'ii';
$stmt->bind_param($all_types, ...$all_params);
$stmt->execute();
$users = $stmt->get_result();

$page_title = 'Kelola Pengguna';
?>
<?php require_once '../includes/header.php'; ?>

<div class="admin-layout">
  <?php include 'includes/sidebar.php'; ?>
  <main class="admin-main">
    <h1>👥 Kelola Pengguna</h1>
    <p class="page-sub">Total <?= $total ?> pengguna terdaftar</p>

    <?php $flash = getFlash(); if ($flash): ?>
      <div class="flash flash-<?= $flash['type'] ?>"><?= sanitize($flash['message']) ?></div>
    <?php endif; ?>

    <div style="display:flex;gap:10px;justify-content:space-between;align-items:center;flex-wrap:wrap;margin-bottom:16px">
      <form method="GET" class="filter-bar" style="margin:0">
        <input type="text" name="cari" placeholder="🔍 Cari nama/email..." value="<?= htmlspecialchars($cari) ?>">
        <select name="role">
          <option value="">Semua Role</option>
          <option value="admin" <?= $role_filter==='admin'?'selected':'' ?>>Admin</option>
          <option value="member" <?= $role_filter==='member'?'selected':'' ?>>Member</option>
        </select>
        <button type="submit" class="btn btn-green btn-sm">Filter</button>
        <a href="<?= BASE_URL ?>/admin/users.php" class="btn btn-outline-dark btn-sm">Reset</a>
      </form>
      <a href="<?= BASE_URL ?>/admin/users_tambah.php" class="btn btn-green btn-sm">+ Tambah Pengguna</a>
    </div>

    <div class="card">
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr><th>#</th><th>Nama</th><th>Email</th><th>No. HP</th><th>Role</th><th>Total Laporan</th><th>Terdaftar</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            <?php if ($users->num_rows === 0): ?>
              <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted)">Tidak ada pengguna ditemukan</td></tr>
            <?php else: ?>
              <?php while ($u = $users->fetch_assoc()): ?>
                <tr>
                  <td style="color:var(--text-muted);font-size:12px"><?= str_pad($u['id'],3,'0',STR_PAD_LEFT) ?></td>
                  <td style="font-weight:500"><?= sanitize($u['nama']) ?></td>
                  <td style="font-size:13px;color:var(--text-secondary)"><?= sanitize($u['email']) ?></td>
                  <td style="font-size:13px"><?= sanitize($u['no_hp'] ?: '-') ?></td>
                  <td>
                    <?php if ($u['role']==='admin'): ?>
                      <span class="badge" style="background:#fee2e2;color:#991b1b">Admin</span>
                    <?php else: ?>
                      <span class="badge badge-proses">Member</span>
                    <?php endif; ?>
                  </td>
                  <td style="text-align:center;font-weight:600;color:var(--brand)"><?= $u['total_laporan'] ?></td>
                  <td style="font-size:12px;color:var(--text-muted);white-space:nowrap"><?= date('d M Y',strtotime($u['created_at'])) ?></td>
                  <td>
                    <div class="td-actions">
                      <a href="<?= BASE_URL ?>/admin/users_edit.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-warning">✏️</a>
                      <?php if ($u['id'] != $_SESSION['user_id']): ?>
                        <a href="<?= BASE_URL ?>/admin/users_hapus.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-danger confirm-delete">🗑️</a>
                      <?php endif; ?>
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
