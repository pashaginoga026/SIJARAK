<?php
require_once '../config.php';
if (!isAdmin()) { redirect(BASE_URL.'/login.php'); }

$errors = [];
$data = ['judul'=>'','deskripsi'=>'','lokasi'=>'','kecamatan'=>'','latitude'=>'','longitude'=>'','tingkat_kerusakan'=>'Sedang','status_id'=>1,'catatan_admin'=>'','user_id'=>''];
$kecamatans = ['Bunaken','Bunaken Kepulauan','Malalayang','Mapanget','Paal Dua','Sario','Singkil','Tikala'];
$all_status = $conn->query("SELECT * FROM status ORDER BY id");
$members = $conn->query("SELECT id, nama, email FROM users WHERE role='member' ORDER BY nama");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $k => $v) {
        $data[$k] = trim($_POST[$k] ?? '');
    }

    if (empty($data['judul']))     $errors[] = 'Judul wajib diisi.';
    if (empty($data['deskripsi'])) $errors[] = 'Deskripsi wajib diisi.';
    if (empty($data['lokasi']))    $errors[] = 'Lokasi wajib diisi.';
    if (empty($data['kecamatan'])) $errors[] = 'Kecamatan wajib dipilih.';
    if (empty($data['user_id']))   $errors[] = 'Pelapor wajib dipilih.';

    if (empty($errors)) {
        $lat = $data['latitude'] !== '' ? floatval($data['latitude']) : null;
        $lng = $data['longitude'] !== '' ? floatval($data['longitude']) : null;
        $uid = intval($data['user_id']);
        $sid = intval($data['status_id']);

        $stmt = $conn->prepare("INSERT INTO laporan (user_id,judul,deskripsi,lokasi,kecamatan,latitude,longitude,tingkat_kerusakan,status_id,catatan_admin) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('issssddsss', $uid,$data['judul'],$data['deskripsi'],$data['lokasi'],$data['kecamatan'],$lat,$lng,$data['tingkat_kerusakan'],$sid,$data['catatan_admin']);
        // fix: status_id is int
        $stmt = $conn->prepare("INSERT INTO laporan (user_id,judul,deskripsi,lokasi,kecamatan,latitude,longitude,tingkat_kerusakan,status_id,catatan_admin) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('issssddsiss', $uid,$data['judul'],$data['deskripsi'],$data['lokasi'],$data['kecamatan'],$lat,$lng,$data['tingkat_kerusakan'],$sid,$data['catatan_admin']);
        // corrected: i s s s s d d s i s
        $stmt = $conn->prepare("INSERT INTO laporan (user_id,judul,deskripsi,lokasi,kecamatan,latitude,longitude,tingkat_kerusakan,status_id,catatan_admin) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('issssdds i s', $uid,$data['judul'],$data['deskripsi'],$data['lokasi'],$data['kecamatan'],$lat,$lng,$data['tingkat_kerusakan'],$sid,$data['catatan_admin']);
        $stmt = $conn->prepare("INSERT INTO laporan (user_id,judul,deskripsi,lokasi,kecamatan,latitude,longitude,tingkat_kerusakan,status_id,catatan_admin) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('issssddsis', $uid,$data['judul'],$data['deskripsi'],$data['lokasi'],$data['kecamatan'],$lat,$lng,$data['tingkat_kerusakan'],$sid,$data['catatan_admin']);
        $stmt->execute();
        $laporan_id = $conn->insert_id;

        if (!empty($_FILES['foto']['name'][0])) {
            $allowed = ['image/jpeg','image/png','image/webp'];
            foreach ($_FILES['foto']['name'] as $i => $fname) {
                if ($_FILES['foto']['error'][$i] !== UPLOAD_ERR_OK) continue;
                if (!in_array($_FILES['foto']['type'][$i], $allowed)) continue;
                if ($_FILES['foto']['size'][$i] > MAX_FILE_SIZE) continue;
                $ext = pathinfo($fname, PATHINFO_EXTENSION);
                $new_name = uniqid('foto_',true).'.'.strtolower($ext);
                if (move_uploaded_file($_FILES['foto']['tmp_name'][$i], UPLOAD_DIR.$new_name)) {
                    $ins = $conn->prepare("INSERT INTO foto_laporan (laporan_id,nama_file) VALUES (?,?)");
                    $ins->bind_param('is', $laporan_id, $new_name);
                    $ins->execute();
                }
            }
        }

        flashMessage('success','Laporan berhasil ditambahkan.');
        redirect(BASE_URL.'/admin/laporan.php');
    }
}

$page_title = 'Tambah Laporan';
?>
<?php require_once '../includes/header.php'; ?>

<div class="admin-layout">
  <?php include 'includes/sidebar.php'; ?>
  <main class="admin-main">
    <h1>➕ Tambah Laporan Baru</h1>
    <p class="page-sub">Input laporan jalan rusak oleh admin</p>

    <?php if (!empty($errors)): ?>
      <div class="flash flash-error"><ul style="margin:0 0 0 16px"><?php foreach($errors as $e): ?><li><?= sanitize($e) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <div class="card">
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
          <div class="form-row">
            <div class="form-group">
              <label>Pelapor <span>*</span></label>
              <select name="user_id" class="form-control" required>
                <option value="">-- Pilih Member --</option>
                <?php while($m=$members->fetch_assoc()): ?>
                  <option value="<?= $m['id'] ?>" <?= $data['user_id']==$m['id']?'selected':'' ?>><?= sanitize($m['nama']) ?> (<?= sanitize($m['email']) ?>)</option>
                <?php endwhile; ?>
              </select>
            </div>
            <div class="form-group">
              <label>Status Awal</label>
              <select name="status_id" class="form-control">
                <?php $all_status->data_seek(0); while($s=$all_status->fetch_assoc()): ?>
                  <option value="<?= $s['id'] ?>" <?= $data['status_id']==$s['id']?'selected':'' ?>><?= sanitize($s['nama_status']) ?></option>
                <?php endwhile; ?>
              </select>
            </div>
          </div>
          <div class="form-group"><label>Judul <span>*</span></label>
            <input type="text" name="judul" class="form-control" value="<?= sanitize($data['judul']) ?>" required>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Kecamatan <span>*</span></label>
              <select name="kecamatan" class="form-control" required>
                <option value="">-- Pilih --</option>
                <?php foreach($kecamatans as $k): ?>
                  <option value="<?= $k ?>" <?= $data['kecamatan']===$k?'selected':'' ?>><?= $k ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group"><label>Tingkat Kerusakan</label>
              <select name="tingkat_kerusakan" class="form-control">
                <?php foreach(['Ringan','Sedang','Parah'] as $tk): ?>
                  <option value="<?= $tk ?>" <?= $data['tingkat_kerusakan']===$tk?'selected':'' ?>><?= $tk ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="form-group"><label>Lokasi Detail <span>*</span></label>
            <input type="text" name="lokasi" class="form-control" value="<?= sanitize($data['lokasi']) ?>" required>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Latitude</label>
              <input type="number" name="latitude" class="form-control" step="0.0000001" value="<?= htmlspecialchars($data['latitude']) ?>">
            </div>
            <div class="form-group"><label>Longitude</label>
              <input type="number" name="longitude" class="form-control" step="0.0000001" value="<?= htmlspecialchars($data['longitude']) ?>">
            </div>
          </div>
          <div class="form-group"><label>Deskripsi <span>*</span></label>
            <textarea name="deskripsi" class="form-control" required><?= sanitize($data['deskripsi']) ?></textarea>
          </div>
          <div class="form-group"><label>Catatan Admin (opsional)</label>
            <input type="text" name="catatan_admin" class="form-control" value="<?= sanitize($data['catatan_admin']) ?>">
          </div>
          <div class="form-group"><label>Foto Bukti (opsional)</label>
            <div class="upload-zone" id="upload-zone"><div class="upload-icon">📷</div><p>Klik untuk unggah foto</p></div>
            <input type="file" id="foto" name="foto[]" accept="image/*" multiple style="display:none">
            <div id="preview-container"></div>
          </div>
          <div style="display:flex;gap:12px;justify-content:flex-end">
            <a href="<?= BASE_URL ?>/admin/laporan.php" class="btn btn-outline-dark">Batal</a>
            <button type="submit" class="btn btn-green">➕ Tambah Laporan</button>
          </div>
        </form>
      </div>
    </div>
  </main>
</div>

<?php require_once '../includes/footer.php'; ?>
