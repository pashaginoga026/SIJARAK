<?php
require_once 'config.php';
if (!isLoggedIn()) { redirect(BASE_URL . '/login.php'); }

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM laporan WHERE id=?");
$stmt->bind_param('i', $id);
$stmt->execute();
$l = $stmt->get_result()->fetch_assoc();

if (!$l) { flashMessage('error', 'Laporan tidak ditemukan.'); redirect(BASE_URL . '/laporan.php'); }
if (!isAdmin() && ($l['user_id'] != $_SESSION['user_id'] || $l['status_id'] != 1)) {
    flashMessage('error', 'Anda tidak dapat mengedit laporan ini.'); redirect(BASE_URL . '/laporan.php');
}

$errors = [];
$kecamatans = ['Bunaken','Bunaken Kepulauan','Malalayang','Mapanget','Paal Dua','Sario','Singkil','Tikala'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul  = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $lokasi = trim($_POST['lokasi'] ?? '');
    $kecamatan = trim($_POST['kecamatan'] ?? '');
    $lat = $_POST['latitude'] ? floatval($_POST['latitude']) : null;
    $lng = $_POST['longitude'] ? floatval($_POST['longitude']) : null;
    $tk = trim($_POST['tingkat_kerusakan'] ?? '');

    if (empty($judul)) $errors[] = 'Judul wajib diisi.';
    if (empty($deskripsi)) $errors[] = 'Deskripsi wajib diisi.';
    if (empty($lokasi)) $errors[] = 'Lokasi wajib diisi.';
    if (empty($kecamatan)) $errors[] = 'Kecamatan wajib dipilih.';

    $uploaded_files = [];
    if (!empty($_FILES['foto']['name'][0])) {
        $allowed = ['image/jpeg','image/png','image/webp','image/gif'];
        foreach ($_FILES['foto']['name'] as $i => $fname) {
            if ($_FILES['foto']['error'][$i] !== UPLOAD_ERR_OK) continue;
            if (!in_array($_FILES['foto']['type'][$i], $allowed)) { $errors[] = "File $fname bukan gambar yang valid."; continue; }
            if ($_FILES['foto']['size'][$i] > MAX_FILE_SIZE) { $errors[] = "File $fname terlalu besar (maks 5MB)."; continue; }
            $ext = pathinfo($fname, PATHINFO_EXTENSION);
            $new_name = uniqid('foto_', true) . '.' . strtolower($ext);
            $uploaded_files[] = ['tmp' => $_FILES['foto']['tmp_name'][$i], 'name' => $new_name];
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE laporan SET judul=?,deskripsi=?,lokasi=?,kecamatan=?,latitude=?,longitude=?,tingkat_kerusakan=? WHERE id=?");
        $stmt->bind_param('ssssddsi', $judul,$deskripsi,$lokasi,$kecamatan,$lat,$lng,$tk,$id);
        $stmt->execute();

        // Proses upload foto
        foreach ($uploaded_files as $f) {
            if (move_uploaded_file($f['tmp'], UPLOAD_DIR . $f['name'])) {
                $ins = $conn->prepare("INSERT INTO foto_laporan (laporan_id, nama_file) VALUES (?,?)");
                $ins->bind_param('is', $id, $f['name']);
                $ins->execute();
            }
        }

        flashMessage('success', 'Laporan berhasil diperbarui.');
        redirect(BASE_URL . '/laporan_detail.php?id=' . $id);
    }
} else {
    extract($l);
}

$page_title = 'Edit Laporan';
$active_menu = 'laporan';
?>
<?php require_once 'includes/header.php'; ?>
<div class="container-sm" style="padding-top:28px;padding-bottom:48px">
  <div class="page-header">
    <div><h1>✏️ Edit Laporan</h1><p>#<?= str_pad($id,4,'0',STR_PAD_LEFT) ?> — <?= sanitize($l['judul']) ?></p></div>
  </div>
  <?php if(!empty($errors)): ?><div class="flash flash-error"><ul style="margin:0 0 0 16px"><?php foreach($errors as $e): ?><li><?= sanitize($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <div class="card">
    <div class="card-body">
      <form method="POST" enctype="multipart/form-data">
        <div class="form-group"><label>Judul <span>*</span></label><input type="text" name="judul" class="form-control" value="<?= sanitize($l['judul']) ?>" required></div>
        <div class="form-row">
          <div class="form-group"><label>Kecamatan <span>*</span></label>
            <select name="kecamatan" class="form-control" required>
              <?php foreach($kecamatans as $k): ?><option value="<?= $k ?>" <?= $l['kecamatan']===$k?'selected':'' ?>><?= $k ?></option><?php endforeach; ?>
            </select></div>
          <div class="form-group"><label>Tingkat Kerusakan <span>*</span></label>
            <select name="tingkat_kerusakan" class="form-control" required>
              <?php foreach(['Ringan','Sedang','Parah'] as $tk): ?><option value="<?= $tk ?>" <?= $l['tingkat_kerusakan']===$tk?'selected':'' ?>><?= $tk ?></option><?php endforeach; ?>
            </select></div>
        </div>
        <div class="form-group"><label>Lokasi Detail <span>*</span></label><input type="text" name="lokasi" class="form-control" value="<?= sanitize($l['lokasi']) ?>" required></div>
        <div class="form-row">
          <div class="form-group"><label>Latitude</label><input type="number" name="latitude" class="form-control" step="0.0000001" value="<?= htmlspecialchars($l['latitude']) ?>"></div>
          <div class="form-group"><label>Longitude</label><input type="number" name="longitude" class="form-control" step="0.0000001" value="<?= htmlspecialchars($l['longitude']) ?>"></div>
        </div>
        <div class="form-group"><label>Deskripsi <span>*</span></label><textarea name="deskripsi" class="form-control" required><?= sanitize($l['deskripsi']) ?></textarea></div>
        <div class="form-group"><label>Tambah Foto Baru (opsional)</label>
          <div class="upload-zone" id="upload-zone"><div class="upload-icon">📷</div><p>Klik untuk unggah foto tambahan</p></div>
          <input type="file" id="foto" name="foto[]" accept="image/*" multiple style="display:none">
          <div id="preview-container"></div>
        </div>
        <div style="display:flex;gap:12px;justify-content:flex-end">
          <a href="<?= BASE_URL ?>/laporan_detail.php?id=<?= $id ?>" class="btn btn-outline-dark">Batal</a>
          <button type="submit" class="btn btn-green">💾 Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
