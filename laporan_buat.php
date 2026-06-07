<?php
require_once 'config.php';
if (!isLoggedIn()) { flashMessage('error', 'Silakan masuk terlebih dahulu.'); redirect(BASE_URL . '/login.php'); }

$errors = [];
$data = ['judul'=>'','deskripsi'=>'','lokasi'=>'','kecamatan'=>'','latitude'=>'','longitude'=>'','tingkat_kerusakan'=>'Sedang'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['judul']            = trim($_POST['judul'] ?? '');
    $data['deskripsi']        = trim($_POST['deskripsi'] ?? '');
    $data['lokasi']           = trim($_POST['lokasi'] ?? '');
    $data['kecamatan']        = trim($_POST['kecamatan'] ?? '');
    $data['latitude']         = trim($_POST['latitude'] ?? '');
    $data['longitude']        = trim($_POST['longitude'] ?? '');
    $data['tingkat_kerusakan']= trim($_POST['tingkat_kerusakan'] ?? 'Sedang');

    if (empty($data['judul']))       $errors[] = 'Judul laporan wajib diisi.';
    if (strlen($data['judul']) > 200) $errors[] = 'Judul maksimal 200 karakter.';
    if (empty($data['deskripsi']))   $errors[] = 'Deskripsi wajib diisi.';
    if (empty($data['lokasi']))      $errors[] = 'Lokasi/alamat wajib diisi.';
    if (empty($data['kecamatan']))   $errors[] = 'Kecamatan wajib dipilih.';
    if (!in_array($data['tingkat_kerusakan'], ['Ringan','Sedang','Parah'])) $errors[] = 'Tingkat kerusakan tidak valid.';

    $lat = $data['latitude'] ? floatval($data['latitude']) : null;
    $lng = $data['longitude'] ? floatval($data['longitude']) : null;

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
        // 1. Siapkan Query SQL dengan benar (9 kolom yang diisi termasuk status_id otomatis bernilai 1)
        $stmt = $conn->prepare("INSERT INTO laporan (user_id, judul, deskripsi, lokasi, kecamatan, latitude, longitude, tingkat_kerusakan, status_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)");
        
        // 2. Gunakan tipe data 'isssssdd' (8 karakter tipe data untuk 8 buah variabel)
        // i = integer, s = string, d = double/float
        $stmt->bind_param('ssssddsi', 
            $_SESSION['user_id'], 
            $data['judul'], 
            $data['deskripsi'], 
            $data['lokasi'], 
            $data['kecamatan'], 
            $lat, 
            $lng, 
            $data['tingkat_kerusakan']
        );
        
        $stmt->execute();
        $laporan_id = $conn->insert_id;

        // Proses upload gambar bawaan Anda tetap dilanjutkan di bawahnya...
        foreach ($uploaded_files as $f) {
            if (move_uploaded_file($f['tmp'], UPLOAD_DIR . $f['name'])) {
                $ins = $conn->prepare("INSERT INTO foto_laporan (laporan_id, nama_file) VALUES (?,?)");
                $ins->bind_param('is', $laporan_id, $f['name']);
                $ins->execute();
            }
        }

        flashMessage('success', 'Laporan berhasil dikirim! Kami akan segera memprosesnya.');
        redirect(BASE_URL . '/laporan_detail.php?id=' . $laporan_id);
    }
}

$kecamatans = ['Bunaken','Bunaken Kepulauan','Malalayang','Mapanget','Paal Dua','Sario','Singkil','Tikala'];
$page_title = 'Buat Laporan Baru';
$active_menu = 'laporan';
?>
<?php require_once 'includes/header.php'; ?>

<div class="container-sm" style="padding-top:28px;padding-bottom:48px">
  <div class="page-header">
    <div>
      <h1>📝 Buat Laporan Baru</h1>
      <p>Lengkapi detail kondisi jalan rusak yang ingin Anda laporkan</p>
    </div>
  </div>

  <?php if (!empty($errors)): ?>
    <div class="flash flash-error">
      <div><strong>Terdapat kesalahan:</strong><ul style="margin:6px 0 0 16px"><?php foreach($errors as $e): ?><li><?= sanitize($e) ?></li><?php endforeach; ?></ul></div>
    </div>
  <?php endif; ?>

  <div class="card">
    <div class="card-body">
      <form method="POST" enctype="multipart/form-data">

        <div class="form-group">
          <label>Judul Laporan <span>*</span></label>
          <input type="text" name="judul" class="form-control" placeholder="Contoh: Jalan berlubang di Jl. Pengayoman" value="<?= sanitize($data['judul']) ?>" required maxlength="200">
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Kecamatan <span>*</span></label>
            <select name="kecamatan" class="form-control" required>
              <option value="">-- Pilih Kecamatan --</option>
              <?php foreach($kecamatans as $k): ?>
                <option value="<?= $k ?>" <?= $data['kecamatan'] === $k ? 'selected' : '' ?>><?= $k ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Tingkat Kerusakan <span>*</span></label>
            <select name="tingkat_kerusakan" class="form-control" required>
              <?php foreach(['Ringan','Sedang','Parah'] as $tk): ?>
                <option value="<?= $tk ?>" <?= $data['tingkat_kerusakan'] === $tk ? 'selected' : '' ?>><?= $tk ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label>Alamat / Lokasi Detail <span>*</span></label>
          <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Jl. Pengayoman No. 5, depan SMA Negeri 17" value="<?= sanitize($data['lokasi']) ?>" required>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Latitude (opsional)</label>
            <input type="number" name="latitude" class="form-control" step="0.0000001" placeholder="-5.1477" value="<?= htmlspecialchars($data['latitude']) ?>">
          </div>
          <div class="form-group">
            <label>Longitude (opsional)</label>
            <input type="number" name="longitude" class="form-control" step="0.0000001" placeholder="119.4327" value="<?= htmlspecialchars($data['longitude']) ?>">
          </div>
        </div>

        <div class="form-group">
          <label>Deskripsi Kerusakan <span>*</span></label>
          <textarea name="deskripsi" class="form-control" placeholder="Jelaskan kondisi jalan rusak secara detail: ukuran lubang, penyebab, dampak, dll." required><?= sanitize($data['deskripsi']) ?></textarea>
        </div>

        <div class="form-group">
          <label>Foto Bukti (opsional, maks. 5 foto)</label>
          <div class="upload-zone" id="upload-zone">
            <div class="upload-icon">📷</div>
            <p>Klik atau seret foto ke sini<br><strong>JPG, PNG, WebP</strong> — maks. 5MB per foto</p>
          </div>
          <input type="file" id="foto" name="foto[]" accept="image/*" multiple style="display:none">
          <div id="preview-container"></div>
        </div>

        <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:8px">
          <a href="<?= BASE_URL ?>/laporan.php" class="btn btn-outline-dark">Batal</a>
          <button type="submit" class="btn btn-green">📤 Kirim Laporan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
