<?php
require_once '../config.php';
if (!isAdmin()) { redirect(BASE_URL.'/login.php'); }

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM laporan WHERE id=?");
$stmt->bind_param('i', $id);
$stmt->execute();
$l = $stmt->get_result()->fetch_assoc();
if (!$l) { flashMessage('error','Laporan tidak ditemukan.'); redirect(BASE_URL.'/admin/laporan.php'); }

$errors = [];
$kecamatans = ['Bunaken','Bunaken Kepulauan','Malalayang','Mapanget','Paal Dua','Sario','Singkil','Tikala'];
$all_status = $conn->query("SELECT * FROM status ORDER BY id");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul      = trim($_POST['judul'] ?? '');
    $deskripsi  = trim($_POST['deskripsi'] ?? '');
    $lokasi     = trim($_POST['lokasi'] ?? '');
    $kecamatan  = trim($_POST['kecamatan'] ?? '');
    $lat        = $_POST['latitude'] !== '' ? floatval($_POST['latitude']) : null;
    $lng        = $_POST['longitude'] !== '' ? floatval($_POST['longitude']) : null;
    $tk         = trim($_POST['tingkat_kerusakan'] ?? '');
    $status_id  = intval($_POST['status_id'] ?? 1);
    $catatan    = trim($_POST['catatan_admin'] ?? '');

    if (empty($judul))     $errors[] = 'Judul wajib diisi.';
    if (empty($deskripsi)) $errors[] = 'Deskripsi wajib diisi.';
    if (empty($lokasi))    $errors[] = 'Lokasi wajib diisi.';
    if (empty($kecamatan)) $errors[] = 'Kecamatan wajib dipilih.';
    if (!in_array($tk,['Ringan','Sedang','Parah'])) $errors[] = 'Tingkat kerusakan tidak valid.';

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE laporan SET judul=?,deskripsi=?,lokasi=?,kecamatan=?,latitude=?,longitude=?,tingkat_kerusakan=?,status_id=?,catatan_admin=? WHERE id=?");
        $stmt->bind_param('ssssddssii', $judul,$deskripsi,$lokasi,$kecamatan,$lat,$lng,$tk,$status_id,$catatan,$id);
        // fix: catatan is string
        $stmt = $conn->prepare("UPDATE laporan SET judul=?,deskripsi=?,lokasi=?,kecamatan=?,latitude=?,longitude=?,tingkat_kerusakan=?,status_id=?,catatan_admin=? WHERE id=?");
        $stmt->bind_param('ssssddsisi', $judul,$deskripsi,$lokasi,$kecamatan,$lat,$lng,$tk,$status_id,$catatan,$id);
        $stmt->execute();

        // New photos
        if (!empty($_FILES['foto']['name'][0])) {
            $allowed = ['image/jpeg','image/png','image/webp'];
            foreach ($_FILES['foto']['name'] as $i2 => $fname) {
                if ($_FILES['foto']['error'][$i2] !== UPLOAD_ERR_OK) continue;
                if (!in_array($_FILES['foto']['type'][$i2], $allowed)) continue;
                if ($_FILES['foto']['size'][$i2] > MAX_FILE_SIZE) continue;
                $ext = pathinfo($fname, PATHINFO_EXTENSION);
                $new_name = uniqid('foto_', true) . '.' . strtolower($ext);
                if (move_uploaded_file($_FILES['foto']['tmp_name'][$i2], UPLOAD_DIR . $new_name)) {
                    $ins = $conn->prepare("INSERT INTO foto_laporan (laporan_id,nama_file) VALUES (?,?)");
                    $ins->bind_param('is', $id, $new_name);
                    $ins->execute();
                }
            }
        }

        // Delete individual photos
        if (!empty($_POST['hapus_foto'])) {
            foreach ($_POST['hapus_foto'] as $fid) {
                $fid = intval($fid);
                $fq = $conn->prepare("SELECT nama_file FROM foto_laporan WHERE id=? AND laporan_id=?");
                $fq->bind_param('ii', $fid, $id);
                $fq->execute();
                $fname_row = $fq->get_result()->fetch_assoc();
                if ($fname_row) {
                    $fpath = UPLOAD_DIR . $fname_row['nama_file'];
                    if (file_exists($fpath)) unlink($fpath);
                    $conn->prepare("DELETE FROM foto_laporan WHERE id=?")->bind_param('i',$fid);
                    $conn->prepare("DELETE FROM foto_laporan WHERE id=?")->execute() ;
                    $del = $conn->prepare("DELETE FROM foto_laporan WHERE id=?");
                    $del->bind_param('i', $fid);
                    $del->execute();
                }
            }
        }

        flashMessage('success','Laporan berhasil diperbarui.');
        redirect(BASE_URL.'/admin/laporan.php');
    }

    // Re-fetch for display if errors
    $l = array_merge($l, ['judul'=>$judul,'deskripsi'=>$deskripsi,'lokasi'=>$lokasi,'kecamatan'=>$kecamatan,'latitude'=>$lat,'longitude'=>$lng,'tingkat_kerusakan'=>$tk,'status_id'=>$status_id,'catatan_admin'=>$catatan]);
}

$fotos = $conn->prepare("SELECT * FROM foto_laporan WHERE laporan_id=?");
$fotos->bind_param('i', $id);
$fotos->execute();
$fotos = $fotos->get_result();
$page_title = 'Edit Laporan';
?>
<?php require_once '../includes/header.php'; ?>

<div class="admin-layout">
  <?php include 'includes/sidebar.php'; ?>
  <main class="admin-main">
    <h1>✏️ Edit Laporan</h1>
    <p class="page-sub">#<?= str_pad($id,4,'0',STR_PAD_LEFT) ?> — <?= sanitize($l['judul']) ?></p>

    <?php if (!empty($errors)): ?>
      <div class="flash flash-error"><ul style="margin:0 0 0 16px"><?php foreach($errors as $e): ?><li><?= sanitize($e) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <div class="card">
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data">

          <div style="background:var(--brand-light);border:1px solid rgba(27,107,74,.2);border-radius:var(--radius);padding:16px 20px;margin-bottom:20px">
            <h3 style="font-size:14px;font-weight:700;color:var(--brand);margin-bottom:12px">🔄 Update Status Laporan</h3>
            <div class="form-row" style="grid-template-columns:1fr 1fr">
              <div class="form-group" style="margin:0">
                <label>Status</label>
                <select name="status_id" class="form-control">
                  <?php $all_status->data_seek(0); while($s=$all_status->fetch_assoc()): ?>
                    <option value="<?= $s['id'] ?>" <?= $l['status_id']==$s['id']?'selected':'' ?>><?= sanitize($s['nama_status']) ?></option>
                  <?php endwhile; ?>
                </select>
              </div>
              <div class="form-group" style="margin:0">
                <label>Catatan Admin (opsional)</label>
                <input type="text" name="catatan_admin" class="form-control" placeholder="Keterangan penanganan..." value="<?= sanitize($l['catatan_admin'] ?? '') ?>">
              </div>
            </div>
          </div>

          <div class="form-group"><label>Judul <span>*</span></label>
            <input type="text" name="judul" class="form-control" value="<?= sanitize($l['judul']) ?>" required>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Kecamatan <span>*</span></label>
              <select name="kecamatan" class="form-control" required>
                <?php foreach($kecamatans as $k): ?>
                  <option value="<?= $k ?>" <?= $l['kecamatan']===$k?'selected':'' ?>><?= $k ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group"><label>Tingkat Kerusakan <span>*</span></label>
              <select name="tingkat_kerusakan" class="form-control" required>
                <?php foreach(['Ringan','Sedang','Parah'] as $tk): ?>
                  <option value="<?= $tk ?>" <?= $l['tingkat_kerusakan']===$tk?'selected':'' ?>><?= $tk ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="form-group"><label>Lokasi Detail <span>*</span></label>
            <input type="text" name="lokasi" class="form-control" value="<?= sanitize($l['lokasi']) ?>" required>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Latitude</label>
              <input type="number" name="latitude" class="form-control" step="0.0000001" value="<?= htmlspecialchars($l['latitude'] ?? '') ?>">
            </div>
            <div class="form-group"><label>Longitude</label>
              <input type="number" name="longitude" class="form-control" step="0.0000001" value="<?= htmlspecialchars($l['longitude'] ?? '') ?>">
            </div>
          </div>
          <div class="form-group"><label>Deskripsi <span>*</span></label>
            <textarea name="deskripsi" class="form-control" required><?= sanitize($l['deskripsi']) ?></textarea>
          </div>

          <?php if ($fotos->num_rows > 0): ?>
            <div class="form-group">
              <label>Foto yang Ada (centang untuk hapus)</label>
              <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:8px">
                <?php while($f=$fotos->fetch_assoc()): ?>
                  <div style="position:relative">
                    <img src="<?= UPLOAD_URL.htmlspecialchars($f['nama_file']) ?>" style="width:90px;height:90px;object-fit:cover;border-radius:8px;border:1.5px solid var(--border)">
                    <label style="position:absolute;top:4px;right:4px;background:rgba(220,38,38,.85);border-radius:50%;width:22px;height:22px;display:flex;align-items:center;justify-content:center;cursor:pointer">
                      <input type="checkbox" name="hapus_foto[]" value="<?= $f['id'] ?>" style="display:none">
                      <span style="color:#fff;font-size:12px;line-height:1">✕</span>
                    </label>
                  </div>
                <?php endwhile; ?>
              </div>
              <p class="form-hint">Klik tanda ✕ merah untuk menandai foto yang akan dihapus</p>
            </div>
          <?php endif; ?>

          <div class="form-group">
            <label>Tambah Foto Baru (opsional)</label>
            <div class="upload-zone" id="upload-zone"><div class="upload-icon">📷</div><p>Klik untuk unggah foto tambahan</p></div>
            <input type="file" id="foto" name="foto[]" accept="image/*" multiple style="display:none">
            <div id="preview-container"></div>
          </div>

          <div style="display:flex;gap:12px;justify-content:flex-end">
            <a href="<?= BASE_URL ?>/admin/laporan.php" class="btn btn-outline-dark">Batal</a>
            <button type="submit" class="btn btn-green">💾 Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </main>
</div>

<script>
// Toggle checkbox photo delete visual
document.querySelectorAll('input[name="hapus_foto[]"]').forEach(function(cb) {
  cb.addEventListener('change', function() {
    const img = this.closest('div').querySelector('img');
    img.style.opacity = this.checked ? '0.35' : '1';
    img.style.border = this.checked ? '2px solid #dc2626' : '1.5px solid var(--border)';
  });
});
</script>

<?php require_once '../includes/footer.php'; ?>
