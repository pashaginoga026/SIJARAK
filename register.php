<?php
require_once 'config.php';
if (isLoggedIn()) { redirect(BASE_URL . '/dashboard.php'); }

$errors = [];
$data = ['nama'=>'','email'=>'','no_hp'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['nama']     = trim($_POST['nama'] ?? '');
    $data['email']    = trim($_POST['email'] ?? '');
    $data['no_hp']    = trim($_POST['no_hp'] ?? '');
    $password         = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (empty($data['nama']))              $errors[] = 'Nama lengkap wajib diisi.';
    if (strlen($data['nama']) < 3)         $errors[] = 'Nama minimal 3 karakter.';
    if (empty($data['email']))             $errors[] = 'Email wajib diisi.';
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if (empty($password))                  $errors[] = 'Password wajib diisi.';
    if (strlen($password) < 6)             $errors[] = 'Password minimal 6 karakter.';
    if ($password !== $password_confirm)   $errors[] = 'Konfirmasi password tidak cocok.';

    if (empty($errors)) {
        // Cek email duplikat
        $cek = $conn->prepare("SELECT id FROM users WHERE email=?");
        $cek->bind_param('s', $data['email']);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            $errors[] = 'Email sudah terdaftar. Silakan gunakan email lain.';
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (nama,email,password,no_hp,role) VALUES (?,?,?,?,'member')");
        $stmt->bind_param('ssss', $data['nama'], $data['email'], $hash, $data['no_hp']);
        $stmt->execute();

        flashMessage('success', 'Pendaftaran berhasil! Silakan masuk dengan akun Anda.');
        redirect(BASE_URL . '/login.php');
    }
}

$page_title = 'Daftar Akun';
?>
<?php require_once 'includes/header.php'; ?>

<div class="auth-wrapper">
  <div class="auth-card" style="max-width:480px">
    <div class="auth-logo">
      <h1>SI<span>JARAK</span></h1>
      <p>Buat akun untuk mulai melapor</p>
    </div>
    <h2>Daftar Akun Baru</h2>
    <p class="subtitle">Gratis! Daftar dan mulai laporkan jalan rusak</p>

    <?php if (!empty($errors)): ?>
      <div class="flash flash-error">
        <div><strong>Perhatikan kesalahan berikut:</strong>
          <ul style="margin:6px 0 0 16px">
            <?php foreach ($errors as $e): ?><li><?= sanitize($e) ?></li><?php endforeach; ?>
          </ul>
        </div>
      </div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Nama Lengkap <span style="color:#dc2626">*</span></label>
        <input type="text" name="nama" class="form-control" placeholder="Nama Anda" value="<?= sanitize($data['nama']) ?>" required autofocus>
      </div>
      <div class="form-group">
        <label>Alamat Email <span style="color:#dc2626">*</span></label>
        <input type="email" name="email" class="form-control" placeholder="contoh@email.com" value="<?= sanitize($data['email']) ?>" required>
      </div>
      <div class="form-group">
        <label>Nomor HP (opsional)</label>
        <input type="tel" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" value="<?= sanitize($data['no_hp']) ?>">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Password <span style="color:#dc2626">*</span></label>
          <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
        </div>
        <div class="form-group">
          <label>Konfirmasi Password <span style="color:#dc2626">*</span></label>
          <input type="password" name="password_confirm" class="form-control" placeholder="Ulangi password" required>
        </div>
      </div>
      <button type="submit" class="btn btn-green" style="width:100%;justify-content:center;padding:12px">
        ✅ Buat Akun
      </button>
    </form>

    <div style="text-align:center;margin-top:20px;font-size:14px;color:var(--text-secondary)">
      Sudah punya akun? <a href="<?= BASE_URL ?>/login.php" style="font-weight:600">Masuk di sini</a>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
