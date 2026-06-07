<?php
require_once 'config.php';
$id = intval($_GET['id'] ?? 0);
if (!$id) { redirect(BASE_URL . '/laporan.php'); }

$stmt = $conn->prepare("SELECT l.*, u.nama AS pelapor, u.email AS email_pelapor, s.nama_status, s.id AS sid FROM laporan l JOIN users u ON l.user_id = u.id JOIN status s ON l.status_id = s.id WHERE l.id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$l = $stmt->get_result()->fetch_assoc();
if (!$l) { redirect(BASE_URL . '/laporan.php'); }

$fotos = $conn->prepare("SELECT * FROM foto_laporan WHERE laporan_id = ? ORDER BY uploaded_at");
$fotos->bind_param('i', $id);
$fotos->execute();
$fotos = $fotos->get_result();

$page_title = sanitize($l['judul']);
$active_menu = 'laporan';
?>
<?php require_once 'includes/header.php'; ?>

<div class="container" style="padding-top:28px">
  <div style="margin-bottom:16px">
    <a href="<?= BASE_URL ?>/laporan.php" style="color:var(--text-secondary);font-size:14px">← Kembali ke Daftar Laporan</a>
  </div>

  <div class="detail-grid">
    <div>
      <div class="card" style="margin-bottom:20px">
        <div class="card-body">
          <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:14px">
            <?= badgeStatus($l['sid'], $l['nama_status']) ?>
            <?= badgeKerusakan($l['tingkat_kerusakan']) ?>
          </div>
          <h1 style="font-size:20px;font-weight:700;margin-bottom:12px;line-height:1.4"><?= sanitize($l['judul']) ?></h1>
          <p style="font-size:14px;color:var(--text-secondary);line-height:1.75"><?= nl2br(sanitize($l['deskripsi'])) ?></p>

          <?php if ($l['catatan_admin']): ?>
            <div style="margin-top:20px;padding:14px 18px;background:var(--brand-light);border-radius:var(--radius);border-left:3px solid var(--brand)">
              <div style="font-size:12px;font-weight:700;color:var(--brand);margin-bottom:4px">CATATAN ADMIN</div>
              <p style="font-size:14px;color:var(--text-primary);margin:0"><?= nl2br(sanitize($l['catatan_admin'])) ?></p>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="card" style="margin-bottom:20px">
        <div class="card-header"><h2>📸 Foto Bukti</h2></div>
        <div class="card-body">
          <?php if ($fotos->num_rows === 0): ?>
            <div class="no-photo">📷 Tidak ada foto yang dilampirkan</div>
          <?php else: ?>
            <div class="detail-photos">
              <?php while ($f = $fotos->fetch_assoc()): ?>
                <img src="<?= UPLOAD_URL . htmlspecialchars($f['nama_file']) ?>" alt="Foto laporan" loading="lazy">
              <?php endwhile; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <?php if ($l['latitude'] && $l['longitude']): ?>
        <div class="card">
          <div class="card-header"><h2>🗺️ Lokasi di Peta</h2></div>
          <div class="card-body" style="padding:0">
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
            <div id="map" style="height:260px;border-radius:0 0 var(--radius-lg) var(--radius-lg)"></div>
            <script>
              document.addEventListener('DOMContentLoaded', function() {
                initMap(<?= $l['latitude'] ?>, <?= $l['longitude'] ?>, <?= json_encode(sanitize($l['judul'])) ?>);
              });
            </script>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <div>
      <div class="card" style="margin-bottom:16px">
        <div class="card-header"><h2>ℹ️ Informasi Laporan</h2></div>
        <div class="card-body" style="padding:8px 22px">
          <ul class="info-list">
            <li><span class="label">No. Laporan</span><span class="value">#<?= str_pad($l['id'], 4, '0', STR_PAD_LEFT) ?></span></li>
            <li><span class="label">Pelapor</span><span class="value"><?= sanitize($l['pelapor']) ?></span></li>
            <li><span class="label">Lokasi</span><span class="value" style="font-size:13px"><?= sanitize($l['lokasi']) ?></span></li>
            <li><span class="label">Kecamatan</span><span class="value"><?= sanitize($l['kecamatan']) ?></span></li>
            <li><span class="label">Tingkat</span><span class="value"><?= badgeKerusakan($l['tingkat_kerusakan']) ?></span></li>
            <li><span class="label">Status</span><span class="value"><?= badgeStatus($l['sid'], $l['nama_status']) ?></span></li>
            <li><span class="label">Tanggal Lapor</span><span class="value" style="font-size:13px"><?= date('d M Y H:i', strtotime($l['created_at'])) ?></span></li>
            <li><span class="label">Terakhir Update</span><span class="value" style="font-size:13px"><?= date('d M Y H:i', strtotime($l['updated_at'])) ?></span></li>
          </ul>
        </div>
      </div>

      <?php if (isLoggedIn() && ($l['user_id'] == $_SESSION['user_id'] || isAdmin())): ?>
        <div style="display:flex;flex-direction:column;gap:8px">
          <?php if (isAdmin()): ?>
            <a href="<?= BASE_URL ?>/admin/laporan_edit.php?id=<?= $l['id'] ?>" class="btn btn-warning" style="justify-content:center">✏️ Edit Laporan</a>
          <?php elseif ($l['sid'] == 1): ?>
            <a href="<?= BASE_URL ?>/laporan_edit.php?id=<?= $l['id'] ?>" class="btn btn-warning" style="justify-content:center">✏️ Edit Laporan</a>
          <?php endif; ?>
          <?php if (isAdmin() || ($l['user_id'] == $_SESSION['user_id'] && $l['sid'] == 1)): ?>
            <a href="<?= BASE_URL ?>/laporan_hapus.php?id=<?= $l['id'] ?>" class="btn btn-danger confirm-delete" style="justify-content:center">🗑️ Hapus Laporan</a>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if (!isLoggedIn()): ?>
        <div style="background:var(--brand-light);padding:16px;border-radius:var(--radius);text-align:center;font-size:13px;color:var(--text-secondary);margin-top:8px">
          <a href="<?= BASE_URL ?>/login.php" style="font-weight:600">Masuk</a> atau <a href="<?= BASE_URL ?>/register.php" style="font-weight:600">Daftar</a><br>untuk melaporkan jalan rusak
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
